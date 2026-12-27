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
 * Serbian (Cyrillic) strings for assignsubmission_logiclab.
 *
 * @package    assignsubmission_logiclab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['default'] = 'Укључено подразумевано';
$string['default_help'] = 'Ако је укључено, овај тип предаје биће подразумевано активан за све нове задатке.';
$string['enabled'] = 'LogicLab логичко коло';
$string['enabled_help'] = 'Ако је укључено, ученици могу да направе и симулирају дигитално логичко коло директно као предају задатка.';
$string['error_startercircuit'] = 'Прилагођено почетно коло мора бити исправан logiclab-v1 JSON са најмање једном компонентом и највише {$a} KB.';
$string['error_toolarge'] = 'Предато коло прелази највећу дозвољену величину ({$a} KB).';
$string['pluginname'] = 'LogicLab логичко коло';
$string['preset'] = 'Почетна вежба';
$string['preset_blank'] = 'Празна радна површина';
$string['preset_help'] = 'Опциона уграђена LogicLab вежба која се унапред учитава ученицима. Игнорише се ако је задато прилагођено почетно коло.';
$string['privacy:metadata:assignmentid'] = 'ID задатка.';
$string['privacy:metadata:payloadpurpose'] = 'Подаци предаје (LogicLab логичко коло) које је ученик послао.';
$string['privacy:metadata:submissionpurpose'] = 'ID предаје који повезује запис са корисником.';
$string['privacy:metadata:summarycountpurpose'] = 'Број ставки у предатом раду.';
$string['privacy:metadata:tablepurpose'] = 'Чува рад (LogicLab логичко коло) предат за сваки покушај задатка.';
$string['showanalyzer'] = 'Прикажи таблицу истинитости и анализатор';
$string['showanalyzer_help'] = 'Приказује таблицу истинитости, Карноову мапу и Булове изразе у радном простору ученика.';
$string['showpresets'] = 'Дозволи уграђене примере';
$string['showpresets_help'] = 'Дозвољава ученицима да учитају уграђене примере кола у радном простору.';
$string['startercircuit'] = 'Прилагођено почетно коло (JSON)';
$string['startercircuit_help'] = 'Опциони logiclab-v1 JSON кола које се унапред учитава уместо уграђене вежбе. Оставите празно да се користи изабрана вежба или празна површина.';
$string['submissionlabel'] = 'LogicLab логичко коло';
$string['summarycount'] = '{$a} елемената';
