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
 * Serbian (Latin) strings for assignsubmission_logiclab.
 *
 * @package    assignsubmission_logiclab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['default'] = 'Uključeno podrazumevano';
$string['default_help'] = 'Ako je uključeno, ovaj tip predaje biće podrazumevano aktivan za sve nove zadatke.';
$string['enabled'] = 'LogicLab logičko kolo';
$string['enabled_help'] = 'Ako je uključeno, učenici mogu da naprave i simuliraju digitalno logičko kolo direktno kao predaju zadatka.';
$string['error_startercircuit'] = 'Prilagođeno početno kolo mora biti ispravan logiclab-v1 JSON sa najmanje jednom komponentom i najviše {$a} KB.';
$string['error_toolarge'] = 'Predato kolo prelazi najveću dozvoljenu veličinu ({$a} KB).';
$string['pluginname'] = 'LogicLab logičko kolo';
$string['preset'] = 'Početna vežba';
$string['preset_blank'] = 'Prazna radna površina';
$string['preset_help'] = 'Opciona ugrađena LogicLab vežba koja se unapred učitava učenicima. Ignoriše se ako je zadato prilagođeno početno kolo.';
$string['privacy:metadata:assignmentid'] = 'ID zadatka.';
$string['privacy:metadata:payloadpurpose'] = 'Podaci predaje (LogicLab logičko kolo) koje je učenik poslao.';
$string['privacy:metadata:submissionpurpose'] = 'ID predaje koji povezuje zapis sa korisnikom.';
$string['privacy:metadata:summarycountpurpose'] = 'Broj stavki u predatom radu.';
$string['privacy:metadata:tablepurpose'] = 'Čuva rad (LogicLab logičko kolo) predat za svaki pokušaj zadatka.';
$string['showanalyzer'] = 'Prikaži tablicu istinitosti i analizator';
$string['showanalyzer_help'] = 'Prikazuje tablicu istinitosti, Karnoovu mapu i Bulove izraze u radnom prostoru učenika.';
$string['showpresets'] = 'Dozvoli ugrađene primere';
$string['showpresets_help'] = 'Dozvoljava učenicima da učitaju ugrađene primere kola u radnom prostoru.';
$string['startercircuit'] = 'Prilagođeno početno kolo (JSON)';
$string['startercircuit_help'] = 'Opcioni logiclab-v1 JSON kola koje se unapred učitava umesto ugrađene vežbe. Ostavite prazno da se koristi izabrana vežba ili prazna površina.';
$string['submissionlabel'] = 'LogicLab logičko kolo';
$string['summarycount'] = '{$a} elemenata';
