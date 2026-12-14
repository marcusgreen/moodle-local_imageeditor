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
 * A form with two image editors, for Behat tests only. Saving keeps the images
 * in the user's own file area, so they show again when the page is reloaded.
 *
 * @package    local_imageeditor
 * @copyright  2026 Marcus Green
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../../../config.php');
require_once($CFG->libdir . '/formslib.php');

defined('BEHAT_SITE_RUNNING') || die();

require_login();
$context = context_user::instance($USER->id);
$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/imageeditor/tests/fixtures/editor_form.php'));
$PAGE->set_title('Image editor test form');

\local_imageeditor\imageeditor::register_form_element();

/**
 * The test form.
 *
 * @package    local_imageeditor
 * @copyright  2026 Marcus Green
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class local_imageeditor_test_form extends moodleform {
    /**
     * Two image editors and a submit button.
     */
    protected function definition() {
        $mform = $this->_form;
        $type = \local_imageeditor\imageeditor::ELEMENT_TYPE;
        $mform->addElement($type, 'image1', 'Image 1', null, ['contextid' => $this->_customdata->id]);
        $mform->addElement($type, 'image2', 'Image 2', null, ['contextid' => $this->_customdata->id]);
        $this->add_action_buttons(false, 'Save form');
    }
}

$options = ['subdirs' => 0, 'maxfiles' => 1, 'accepted_types' => ['image']];
$form = new local_imageeditor_test_form(null, $context);
if ($data = $form->get_data()) {
    foreach ([1, 2] as $itemid) {
        file_save_draft_area_files($data->{'image' . $itemid}, $context->id, 'local_imageeditor', 'test', $itemid, $options);
    }
    redirect($PAGE->url, 'Images saved');
}

$data = new stdClass();
foreach ([1, 2] as $itemid) {
    $draftitemid = 0;
    file_prepare_draft_area($draftitemid, $context->id, 'local_imageeditor', 'test', $itemid, $options);
    $data->{'image' . $itemid} = $draftitemid;
}
$form->set_data($data);

echo $OUTPUT->header();
$form->display();
echo $OUTPUT->footer();
