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

/**
 * LogicLab submission plugin for Moodle Assignments.
 *
 * @package    assignsubmission_logiclab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */


/**
 * Library class for the LogicLab submission plugin.
 *
 * @package    assignsubmission_logiclab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class assign_submission_logiclab extends assign_submission_plugin {
    /** @var string Name of the form field holding the serialized submission payload. */
    const FIELD = 'assignsubmission_logiclab_data';

    /** @var int Maximum serialized submission size in bytes (256 KB). */
    const MAX_BYTES = 262144;

    /**
     * Get the name of the submission plugin.
     *
     * @return string
     */
    public function get_name() {
        return get_string('pluginname', 'assignsubmission_logiclab');
    }

    /**
     * Fetch the submission record from assignsubmission_logiclab.
     *
     * @param int $submissionid
     * @return stdClass|false
     */
    private function get_record(int $submissionid) {
        global $DB;
        return $DB->get_record('assignsubmission_logiclab', ['submission' => $submissionid]);
    }

    /**
     * Validate and count items in the submitted payload.
     *
     * @param string $raw
     * @return array [string $cleanpayload, int $count]
     */
    protected static function parse_payload(string $raw): array {
        $trimmed = trim($raw);
        if ($trimmed === '' || strlen($trimmed) > self::MAX_BYTES) {
            return ['', 0];
        }
        $decoded = json_decode($trimmed, true);
        if (
            !is_array($decoded) || ($decoded['schema'] ?? '') !== 'logiclab-v1'
            || !is_array($decoded['nodes'] ?? null) || !is_array($decoded['wires'] ?? null)
        ) {
            return ['', 0];
        }
        $count = count($decoded['nodes']);
        return $count > 0 ? [$trimmed, $count] : ['', 0];
    }

    /**
     * Form rule: is the custom starter circuit empty or a valid circuit?
     *
     * @param mixed $value
     * @return bool
     */
    public static function valid_starter($value): bool {
        $value = trim((string) $value);
        return $value === '' || self::parse_payload($value)[1] > 0;
    }

    /**
     * Grouped starter circuit presets using filter_logiclab localized titles.
     *
     * @return array<string, array<string, string>>
     */
    public static function preset_options(): array {
        $groups = [
            'group_basic' => [
                'p01_basic_gates', 'p02_xor_xnor', 'p03_de_morgan', 'p04_nand_universal',
                'p05_nor_universal', 'p06_minimisation',
            ],
            'group_arith' => [
                'p07_half_adder', 'p08_full_adder', 'p09_adder_2bit', 'p10_adder_4bit', 'p11_comparator_2bit',
            ],
            'group_msi' => [
                'p12_mux_2to1', 'p13_mux_4to1', 'p14_decoder_2to4', 'p15_bcd_7seg', 'p16_majority',
                'p28_tristate_bus', 'p29_ic_full_adder', 'p30_bus_inverter', 'p31_alu', 'p33_rom_display',
            ],
            'group_seq' => [
                'p17_sr_latch', 'p18_d_flip_flop', 'p19_jk_flip_flop', 'p20_ripple_counter_2bit',
                'p21_sync_counter_3bit', 'p22_shift_register', 'p32_ram',
            ],
            'group_project' => [
                'p23_code_lock', 'p24_traffic_light', 'p25_alarm',
            ],
            'group_debug' => [
                'p26_fix_full_adder', 'p27_fix_counter',
            ],
            'group_dc' => [
                'p34_dc_ohms_law', 'p35_dc_voltage_divider', 'p36_dc_parallel_kcl', 'p37_dc_led_switch',
            ],
        ];
        $options = [
            '' => ['' => get_string('preset_blank', 'assignsubmission_logiclab')],
        ];
        foreach ($groups as $groupkey => $keys) {
            $grouplabel = get_string($groupkey, 'filter_logiclab');
            $items = [];
            foreach ($keys as $key) {
                $items[$key] = get_string("preset_{$key}_title", 'filter_logiclab');
            }
            $options[$grouplabel] = $items;
        }
        return $options;
    }

    /**
     * Settings for this submission plugin in the assignment form.
     *
     * @param MoodleQuickForm $mform
     * @return void
     */
    public function get_settings(MoodleQuickForm $mform) {
        $mform->addElement(
            'selectgroups',
            'assignsubmission_logiclab_preset',
            get_string('preset', 'assignsubmission_logiclab'),
            self::preset_options()
        );
        $mform->addHelpButton('assignsubmission_logiclab_preset', 'preset', 'assignsubmission_logiclab');
        $mform->setDefault('assignsubmission_logiclab_preset', (string) $this->get_config('preset'));
        $mform->hideIf('assignsubmission_logiclab_preset', 'assignsubmission_logiclab_enabled', 'notchecked');

        $mform->addElement(
            'textarea',
            'assignsubmission_logiclab_startercircuit',
            get_string('startercircuit', 'assignsubmission_logiclab'),
            ['rows' => 4, 'cols' => 60, 'class' => 'text-monospace']
        );
        $mform->setType('assignsubmission_logiclab_startercircuit', PARAM_RAW);
        $mform->addRule(
            'assignsubmission_logiclab_startercircuit',
            get_string('error_startercircuit', 'assignsubmission_logiclab', (int) round(self::MAX_BYTES / 1024)),
            'callback',
            [self::class, 'valid_starter']
        );
        $mform->addHelpButton('assignsubmission_logiclab_startercircuit', 'startercircuit', 'assignsubmission_logiclab');
        $mform->setDefault('assignsubmission_logiclab_startercircuit', (string) $this->get_config('startercircuit'));
        $mform->hideIf('assignsubmission_logiclab_startercircuit', 'assignsubmission_logiclab_enabled', 'notchecked');

        $mform->addElement(
            'advcheckbox',
            'assignsubmission_logiclab_showanalyzer',
            get_string('showanalyzer', 'assignsubmission_logiclab')
        );
        $mform->addHelpButton('assignsubmission_logiclab_showanalyzer', 'showanalyzer', 'assignsubmission_logiclab');
        $val = $this->get_config('showanalyzer');
        $mform->setDefault('assignsubmission_logiclab_showanalyzer', $val === false ? 1 : (int) $val);
        $mform->hideIf('assignsubmission_logiclab_showanalyzer', 'assignsubmission_logiclab_enabled', 'notchecked');

        $mform->addElement(
            'advcheckbox',
            'assignsubmission_logiclab_showpresets',
            get_string('showpresets', 'assignsubmission_logiclab')
        );
        $mform->addHelpButton('assignsubmission_logiclab_showpresets', 'showpresets', 'assignsubmission_logiclab');
        $mform->setDefault('assignsubmission_logiclab_showpresets', (int) $this->get_config('showpresets'));
        $mform->hideIf('assignsubmission_logiclab_showpresets', 'assignsubmission_logiclab_enabled', 'notchecked');
    }

    /**
     * Save the settings for the LogicLab submission plugin.
     *
     * @param stdClass $data
     * @return bool
     */
    public function save_settings(stdClass $data) {
        $this->set_config('preset', trim((string) ($data->assignsubmission_logiclab_preset ?? '')));
        // The form rule has already rejected an invalid circuit with a message.
        [$starter] = self::parse_payload((string) ($data->assignsubmission_logiclab_startercircuit ?? ''));
        $this->set_config('startercircuit', $starter);
        $this->set_config('showanalyzer', empty($data->assignsubmission_logiclab_showanalyzer) ? 0 : 1);
        $this->set_config('showpresets', empty($data->assignsubmission_logiclab_showpresets) ? 0 : 1);
        return true;
    }

    /**
     * Add form elements for the student submission editor.
     *
     * @param mixed $submission
     * @param MoodleQuickForm $mform
     * @param stdClass $data
     * @return bool
     */
    public function get_form_elements($submission, MoodleQuickForm $mform, stdClass $data) {
        global $PAGE;
        $stored = '';
        if ($submission) {
            $rec = $this->get_record((int) $submission->id);
            if ($rec && !empty($rec->payload)) {
                $stored = (string) $rec->payload;
            }
        }
        $mform->addElement('hidden', self::FIELD, $stored);
        $mform->setType(self::FIELD, PARAM_RAW);
        $hostid = 'assignsubmission_logiclab_editor_' . ($submission ? (int) $submission->id : 0);
        $mform->addElement(
            'static',
            'assignsubmission_logiclab_host',
            get_string('submissionlabel', 'assignsubmission_logiclab'),
            html_writer::div('', 'assignsubmission_logiclab_container', [
                'id' => $hostid,
                'data-circuit' => (string) $this->get_config('startercircuit'),
            ])
        );
        $show = $this->get_config('showanalyzer');
        $args = [
            $hostid,
            self::FIELD,
            (string) $this->get_config('preset'),
            $show === false ? true : !empty($show),
            !empty($this->get_config('showpresets')),
        ];
        $PAGE->requires->js_call_amd('assignsubmission_logiclab/editor', 'initEditor', $args);
        return true;
    }

    /**
     * Save the student's submission.
     *
     * @param stdClass $submission
     * @param stdClass $data
     * @return bool
     */
    public function save(stdClass $submission, stdClass $data) {
        global $DB;
        $raw = (string) ($data->{self::FIELD} ?? '');
        if (strlen(trim($raw)) > self::MAX_BYTES) {
            $maxkb = (int) round(self::MAX_BYTES / 1024);
            $this->set_error(get_string('error_toolarge', 'assignsubmission_logiclab', $maxkb));
            return false;
        }
        [$payload, $count] = self::parse_payload($raw);
        $existing = $this->get_record((int) $submission->id);
        if ($existing) {
            $existing->payload = $payload;
            $existing->summarycount = $count;
            return $DB->update_record('assignsubmission_logiclab', $existing);
        }
        $rec = (object) [
            'assignment' => (int) $this->assignment->get_instance()->id,
            'submission' => (int) $submission->id,
            'payload' => $payload,
            'summarycount' => $count,
        ];
        return $DB->insert_record('assignsubmission_logiclab', $rec) > 0;
    }

    /**
     * Short summary in the grading table (links to the full interactive view).
     *
     * @param stdClass $submission
     * @param bool $showviewlink
     * @return string
     */
    public function view_summary(stdClass $submission, &$showviewlink) {
        $rec = $this->get_record((int) $submission->id);
        if (!$rec || empty($rec->payload) || (int) $rec->summarycount === 0) {
            return '';
        }
        $showviewlink = true;
        return get_string('summarycount', 'assignsubmission_logiclab', (int) $rec->summarycount);
    }

    /**
     * Full interactive view for the teacher (in Grader) and the student.
     *
     * @param stdClass $submission
     * @return string
     */
    public function view(stdClass $submission) {
        global $PAGE;
        $rec = $this->get_record((int) $submission->id);
        if (!$rec || empty($rec->payload)) {
            return '';
        }
        $hostid = 'assignsubmission_logiclab_view_' . (int) $submission->id;
        $PAGE->requires->js_call_amd('assignsubmission_logiclab/editor', 'initViewer', [$hostid]);
        return html_writer::div('', 'assignsubmission_logiclab_container', [
            'id' => $hostid,
            'data-circuit' => (string) $rec->payload,
        ]);
    }

    /**
     * Whether the submission is empty.
     *
     * @param stdClass $submission
     * @return bool
     */
    public function is_empty(stdClass $submission) {
        $rec = $this->get_record((int) $submission->id);
        return !$rec || empty($rec->payload) || (int) $rec->summarycount === 0;
    }

    /**
     * Copy submission data to a new attempt.
     *
     * @param stdClass $sourcesubmission
     * @param stdClass $destsubmission
     * @return bool
     */
    public function copy_submission(stdClass $sourcesubmission, stdClass $destsubmission) {
        global $DB;
        $rec = $this->get_record((int) $sourcesubmission->id);
        if ($rec) {
            unset($rec->id);
            $rec->submission = (int) $destsubmission->id;
            $DB->insert_record('assignsubmission_logiclab', $rec);
        }
        return true;
    }

    /**
     * Remove a single submission record.
     *
     * @param stdClass $submission
     * @return bool
     */
    public function remove(stdClass $submission) {
        global $DB;
        $DB->delete_records('assignsubmission_logiclab', ['submission' => (int) $submission->id]);
        return true;
    }

    /**
     * Delete all records when the assignment instance is deleted.
     *
     * @return bool
     */
    public function delete_instance() {
        global $DB;
        $DB->delete_records('assignsubmission_logiclab', ['assignment' => (int) $this->assignment->get_instance()->id]);
        return true;
    }
}
