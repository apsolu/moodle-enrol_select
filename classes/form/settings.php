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

namespace enrol_select\form;

use local_apsolu\core\customfields;
use context;
use moodle_url;
use moodle_exception;
use moodleform;
use stdClass;
use html_writer;
use enrol_select\administration\college;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/formslib.php');

/**
 * Classe pour le formulaire permettant de gérér les paramètres généraux des inscriptions.
 *
 * @package    enrol_select
 * @copyright  2026 Université Rennes 2
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class settings extends moodleform {
    /**
     * Définit les champs du formulaire.
     *
     * @return void
     */
    public function definition() {
        $mform = $this->_form;

        [$defaults] = $this->_customdata;

        $inputname = 'use_a_detailed_no_activities_message';
        $mform->addElement('selectyesno', $inputname, get_string($inputname, 'enrol_select'));
        $mform->setType($inputname, PARAM_INT);
        $mform->addRule($inputname, get_string('required'), 'required', null, 'client');

        $customfields = customfields::getCustomFields();

        $inputname = sprintf('%s_description', $inputname);
        $params = new stdClass();
        $params->apsolumaintraining1 = $customfields['apsolumaintraining']->name;
        $params->apsolumaintraining2 = $customfields['apsolumaintraining']->name;
        $params->messsage_type_1 = get_string('your_account_does_not_appear_to_be_valid', 'enrol_select');
        $params->messsage_type_2 = get_string('your_status_XXX_does_not_grant_access_to_any_activities', 'enrol_select', 'L1 AES');
        $params->messsage_type_3 = get_string('your_status_does_not_grant_access_to_any_activities', 'enrol_select');
        $params->messsage_type_4 = get_string('no_activities', 'enrol_select');
        $params->apsolusesame = $customfields['apsolusesame']->name;

        $mform->addElement('static', $inputname, '', get_string($inputname, 'enrol_select', $params));

        // Submit buttons.
        $buttonarray[] = &$mform->createElement('submit', 'submitbutton', get_string('savechanges'));

        $mform->addGroup($buttonarray, 'buttonar', '', [' '], false);

        // Set default values.
        $this->set_data($defaults);
    }
}
