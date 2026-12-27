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
 * English strings for assignsubmission_logiclab.
 *
 * @package    assignsubmission_logiclab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['default'] = 'Enabled by default';
$string['default_help'] = 'If set, this submission method will be enabled by default for all new assignments.';
$string['enabled'] = 'LogicLab circuit';
$string['enabled_help'] = 'If enabled, students can design and simulate a digital logic circuit directly as their assignment submission.';
$string['error_startercircuit'] = 'The custom starter circuit must be a valid logiclab-v1 JSON with at least one component and at most {$a} KB.';
$string['error_toolarge'] = 'The submitted circuit exceeds the maximum allowed size ({$a} KB).';
$string['pluginname'] = 'LogicLab circuit';
$string['preset'] = 'Starter preset';
$string['preset_blank'] = 'Blank canvas';
$string['preset_help'] = 'Optional built-in LogicLab exercise to preload for students. Ignored when a custom starter circuit is provided.';
$string['privacy:metadata:assignmentid'] = 'Assignment ID.';
$string['privacy:metadata:payloadpurpose'] = 'The LogicLab circuit data submitted by the student.';
$string['privacy:metadata:submissionpurpose'] = 'The submission ID that links to submissions for the user.';
$string['privacy:metadata:summarycountpurpose'] = 'Number of items in the submitted work.';
$string['privacy:metadata:tablepurpose'] = 'Stores the LogicLab circuit work submitted for each assignment attempt.';
$string['showanalyzer'] = 'Show truth table and analyzer';
$string['showanalyzer_help'] = 'Display truth table, Karnaugh map and Boolean expression tools inside the student workspace.';
$string['showpresets'] = 'Allow built-in presets';
$string['showpresets_help'] = 'Allow students to load built-in example circuits in the workspace.';
$string['startercircuit'] = 'Custom starter circuit (JSON)';
$string['startercircuit_help'] = 'Optional logiclab-v1 JSON circuit to preload instead of a built-in preset. Leave empty to use the selected preset or a blank canvas.';
$string['submissionlabel'] = 'LogicLab circuit';
$string['summarycount'] = '{$a} elements';
