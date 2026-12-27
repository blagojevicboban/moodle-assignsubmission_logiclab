<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace assignsubmission_logiclab;

use assign;
use assign_submission_logiclab;
use assignsubmission_logiclab\privacy\provider;
use context_module;
use core_privacy\local\metadata\collection;

/**
 * Unit tests for the LogicLab assignment submission plugin.
 *
 * @package    assignsubmission_logiclab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \assign_submission_logiclab
 */
final class locallib_test extends \advanced_testcase {
    /**
     * Create an assignment with LogicLab submission enabled and an enrolled student.
     *
     * @return array{assign: assign, plugin: assign_submission_logiclab, student: \stdClass}
     */
    private function create_assign_with_logiclab(): array {
        global $CFG;
        require_once($CFG->dirroot . '/mod/assign/locallib.php');

        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $instance = $this->getDataGenerator()->create_module('assign', [
            'course' => $course->id,
            'assignsubmission_logiclab_enabled' => 1,
        ]);
        $cm = get_coursemodule_from_instance('assign', $instance->id);
        $context = context_module::instance($cm->id);
        $assign = new assign($context, $cm, $course);
        $plugin = $assign->get_submission_plugin_by_type('logiclab');

        return ['assign' => $assign, 'plugin' => $plugin, 'student' => $student];
    }

    /**
     * Build a minimal valid logiclab-v1 JSON payload with the requested number of nodes.
     *
     * @param int $nodecount
     * @return string
     */
    private function sample_circuit(int $nodecount): string {
        $nodes = [];
        for ($i = 1; $i <= $nodecount; $i++) {
            $nodes[] = ['id' => 'g' . $i, 'type' => 'AND', 'x' => $i * 40, 'y' => 40];
        }
        return json_encode([
            'schema' => 'logiclab-v1',
            'nodes' => $nodes,
            'wires' => [],
        ]);
    }

    /**
     * Saving a valid circuit stores it, reports non-empty and formats the summary.
     */
    public function test_save_and_view_summary(): void {
        ['assign' => $assign, 'plugin' => $plugin, 'student' => $student] = $this->create_assign_with_logiclab();
        $submission = $assign->get_user_submission($student->id, true);

        $data = (object) [assign_submission_logiclab::FIELD => $this->sample_circuit(2)];
        $this->assertTrue($plugin->save($submission, $data));
        $this->assertFalse($plugin->is_empty($submission));

        $showviewlink = false;
        $summary = $plugin->view_summary($submission, $showviewlink);
        $this->assertTrue($showviewlink);
        $this->assertSame(get_string('summarycount', 'assignsubmission_logiclab', 2), $summary);

        // Updating the submission replaces the stored payload and component count.
        $updated = (object) [assign_submission_logiclab::FIELD => $this->sample_circuit(3)];
        $this->assertTrue($plugin->save($submission, $updated));
        $this->assertSame(
            get_string('summarycount', 'assignsubmission_logiclab', 3),
            $plugin->view_summary($submission, $showviewlink)
        );
    }

    /**
     * Empty, malformed, wrong-schema or node-less payloads are treated as empty submissions.
     */
    public function test_empty_and_invalid_payload(): void {
        ['assign' => $assign, 'plugin' => $plugin, 'student' => $student] = $this->create_assign_with_logiclab();
        $submission = $assign->get_user_submission($student->id, true);

        $this->assertTrue($plugin->is_empty($submission));

        $plugin->save($submission, (object) [assign_submission_logiclab::FIELD => 'not-json']);
        $this->assertTrue($plugin->is_empty($submission));

        $plugin->save($submission, (object) [
            assign_submission_logiclab::FIELD => json_encode(['schema' => 'wrong', 'nodes' => [['id' => 'g1']], 'wires' => []]),
        ]);
        $this->assertTrue($plugin->is_empty($submission));

        $plugin->save($submission, (object) [
            assign_submission_logiclab::FIELD => json_encode(['schema' => 'logiclab-v1', 'nodes' => [], 'wires' => []]),
        ]);
        $this->assertTrue($plugin->is_empty($submission));
    }

    /**
     * Payloads exceeding MAX_BYTES are rejected with an error instead of saving an empty record.
     */
    public function test_oversize_payload_rejected(): void {
        ['assign' => $assign, 'plugin' => $plugin, 'student' => $student] = $this->create_assign_with_logiclab();
        $submission = $assign->get_user_submission($student->id, true);

        $label = str_repeat('a', assign_submission_logiclab::MAX_BYTES + 100);
        $huge = json_encode([
            'schema' => 'logiclab-v1',
            'nodes' => [['id' => 'n1', 'type' => 'NOTE', 'label' => $label]],
            'wires' => [],
        ]);
        $result = $plugin->save($submission, (object) [assign_submission_logiclab::FIELD => $huge]);

        $this->assertFalse($result);
        $maxkb = (int) round(assign_submission_logiclab::MAX_BYTES / 1024);
        $expected = get_string('error_toolarge', 'assignsubmission_logiclab', $maxkb);
        $this->assertSame($expected, $plugin->get_error());
    }

    /**
     * The custom starter circuit is validated, stored and handed to the page in an attribute, not in the script call.
     */
    public function test_starter_circuit(): void {
        ['assign' => $assign, 'plugin' => $plugin, 'student' => $student] = $this->create_assign_with_logiclab();
        $this->assertTrue(assign_submission_logiclab::valid_starter(''));
        $this->assertTrue(assign_submission_logiclab::valid_starter($this->sample_circuit(1)));
        $this->assertFalse(assign_submission_logiclab::valid_starter('not-json'));
        $this->assertFalse(assign_submission_logiclab::valid_starter('{"schema":"logiclab-v1","nodes":[],"wires":[]}'));

        // More than the 1024 characters Moodle accepts as arguments of js_call_amd without a debugging message.
        $circuit = $this->sample_circuit(60);
        $plugin->save_settings((object) ['assignsubmission_logiclab_startercircuit' => $circuit]);
        $this->assertSame($circuit, $plugin->get_config('startercircuit'));

        $submission = $assign->get_user_submission($student->id, true);
        $mform = new \MoodleQuickForm('test', 'post', '');
        $plugin->get_form_elements($submission, $mform, new \stdClass());
        $this->assertStringContainsString(s($circuit), $mform->getElement('assignsubmission_logiclab_host')->toHtml());

        $plugin->save($submission, (object) [assign_submission_logiclab::FIELD => $circuit]);
        $this->assertStringContainsString(s($circuit), $plugin->view($submission));
        $this->assertDebuggingNotCalled();
    }

    /**
     * Copying, removing and deleting an assignment instance manage records cleanly.
     */
    public function test_copy_remove_and_delete_instance(): void {
        global $DB;
        ['assign' => $assign, 'plugin' => $plugin, 'student' => $student] = $this->create_assign_with_logiclab();
        $first = $assign->get_user_submission($student->id, true, 0);
        $second = $assign->get_user_submission($student->id, true, 1);

        $plugin->save($first, (object) [assign_submission_logiclab::FIELD => $this->sample_circuit(1)]);

        $this->assertTrue($plugin->copy_submission($first, $second));
        $this->assertFalse($plugin->is_empty($second));

        $this->assertTrue($plugin->remove($first));
        $this->assertTrue($plugin->is_empty($first));
        $this->assertFalse($plugin->is_empty($second));

        $this->assertTrue($plugin->delete_instance());
        $this->assertSame(0, $DB->count_records('assignsubmission_logiclab', [
            'assignment' => $assign->get_instance()->id,
        ]));
    }

    /**
     * Preset options return blank plus all 7 localized groups covering all 37 built-in exercises.
     */
    public function test_preset_options(): void {
        $groups = assign_submission_logiclab::preset_options();
        $this->assertCount(8, $groups);
        $total = 0;
        $hasbasic = false;
        foreach ($groups as $items) {
            foreach ($items as $key => $label) {
                if ($key !== '') {
                    $total++;
                }
                if ($key === 'p01_basic_gates') {
                    $hasbasic = true;
                }
            }
        }
        $this->assertSame(37, $total);
        $this->assertTrue($hasbasic);
    }

    /**
     * The privacy provider declares the assignsubmission_logiclab table.
     *
     * @covers \assignsubmission_logiclab\privacy\provider
     */
    public function test_privacy_metadata(): void {
        $collection = new collection('assignsubmission_logiclab');
        $result = provider::get_metadata($collection);
        $items = $result->get_collection();
        $this->assertCount(1, $items);
        $this->assertSame('assignsubmission_logiclab', $items[0]->get_name());
    }
}
