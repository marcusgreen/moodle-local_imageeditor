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
 * Web services for local_imageeditor.
 *
 * @package    local_imageeditor
 * @copyright  2026 Marcus Green
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$functions = [
    'local_imageeditor_update_image' => [
        'classname' => \local_imageeditor\external\update_image::class,
        'description' => 'Save an edited image into the current user\'s draft area, for the image editor.',
        'type' => 'write',
        'ajax' => true,
    ],
    'local_imageeditor_generate_image' => [
        'classname' => \local_imageeditor\external\generate_image::class,
        'description' => 'Generate an image with AI into the current user\'s draft area, for the image editor.',
        'type' => 'write',
        'ajax' => true,
        'capabilities' => 'local/imageeditor:generateimage',
    ],
];
