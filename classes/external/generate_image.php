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

namespace local_imageeditor\external;

use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_single_structure;
use core_external\external_value;
use local_imageeditor\ai;
use local_imageeditor\imageeditor;

/**
 * Generate an image with AI and put it into one of the current user's draft
 * areas, for the image editor. Uses the AI system chosen in the settings
 * (see ai\backend).
 *
 * @package    local_imageeditor
 * @copyright  2026 Marcus Green
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class generate_image extends external_api {
    /**
     * Parameters for execute().
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'contextid' => new external_value(PARAM_INT, 'The context the image is for'),
            'prompttext' => new external_value(PARAM_RAW, 'What the image should show'),
            'draftitemid' => new external_value(PARAM_INT, 'Draft item id of the editor to put the image in'),
            'maxsize' => new external_value(
                PARAM_INT,
                'Longest side to scale down to, 0 for the default',
                VALUE_DEFAULT,
                0
            ),
        ]);
    }

    /**
     * Generate the image and save it, scaled down to maxsize
     * (imageeditor::MAX_SIZE by default), as the only file in the draft area.
     *
     * @param int $contextid
     * @param string $prompttext
     * @param int $draftitemid
     * @param int $maxsize longest side in pixels, 0 for imageeditor::MAX_SIZE.
     * @return array see execute_returns().
     */
    public static function execute(int $contextid, string $prompttext, int $draftitemid, int $maxsize = 0): array {
        global $USER;

        [
            'contextid' => $contextid,
            'prompttext' => $prompttext,
            'draftitemid' => $draftitemid,
            'maxsize' => $maxsize,
        ] = self::validate_parameters(self::execute_parameters(), [
            'contextid' => $contextid,
            'prompttext' => $prompttext,
            'draftitemid' => $draftitemid,
            'maxsize' => $maxsize,
        ]);

        $context = \context::instance_by_id($contextid);
        self::validate_context($context);
        $status = imageeditor::get_ai_status($context);
        if (!$status->available) {
            throw new \moodle_exception('ainotavailable', imageeditor::COMPONENT);
        }
        $prompttext = trim($prompttext);
        if ($prompttext === '' || $draftitemid <= 0) {
            throw new \invalid_parameter_exception('A prompt and a draft item id are required.');
        }
        if ($status->disabled) {
            return ['success' => false, 'fileurl' => '', 'error' => $status->disabled];
        }
        $backend = ai\backend::get();
        if ($error = $backend->get_precondition_error($context)) {
            throw new \moodle_exception('aipolicynotaccepted', imageeditor::COMPONENT, '', null, $error);
        }

        $error = $backend->generate($context, $prompttext, $draftitemid, imageeditor::get_max_size($maxsize));
        if ($error !== null) {
            return ['success' => false, 'fileurl' => '', 'error' => $error];
        }
        $usercontextid = \context_user::instance($USER->id)->id;
        $files = get_file_storage()->get_area_files($usercontextid, 'user', 'draft', $draftitemid, 'id', false);
        $file = reset($files);
        $url = \moodle_url::make_draftfile_url($draftitemid, '/', $file->get_filename());
        return ['success' => true, 'fileurl' => $url->out(false), 'error' => ''];
    }

    /**
     * Return value of execute().
     *
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'success' => new external_value(PARAM_BOOL, 'Whether an image was generated and saved'),
            'fileurl' => new external_value(PARAM_URL, 'URL of the saved image, or empty'),
            'error' => new external_value(PARAM_TEXT, 'Why it failed, or empty'),
        ]);
    }
}
