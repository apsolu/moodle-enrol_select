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
 * Contrôleur pour les pages de gestion du paramétrage général.
 *
 * @package    enrol_select
 * @copyright  2026 Université Rennes 2
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use enrol_select\form\settings as enrol_select_settings_form;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/local/apsolu/configuration/messaging_form.php');

// Chargement des préférences.
$attributes = [
    'use_a_detailed_no_activities_message',
    ];

$defaults = new stdClass();
foreach ($attributes as $attribute) {
    $defaults->{$attribute} = get_config('enrol_select', $attribute);
}

// Build form.
$customdata = [$defaults];
$mform = new enrol_select_settings_form($PAGE->url->out(false), $customdata);

if ($data = $mform->get_data()) {
    foreach ($attributes as $attribute) {
        if (isset($data->{$attribute}) === false) {
            continue;
        }

        if ($data->{$attribute} == $defaults->{$attribute}) {
            // La valeur n'a pas été modifiée.
            continue;
        }

        add_to_config_log($attribute, $defaults->{$attribute}, $data->{$attribute}, 'enrol_select');
        set_config($attribute, $data->{$attribute}, 'enrol_select');
    }

    echo $OUTPUT->notification(get_string('changessaved'), 'notifysuccess');
}

$mform->display();
