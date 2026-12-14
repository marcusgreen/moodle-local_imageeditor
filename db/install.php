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
 * Install steps for local_imageeditor.
 *
 * @package    local_imageeditor
 * @copyright  2026 Marcus Green
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Take over the AI settings from qtype_imageselect, which held the editor
 * before it became this plugin.
 *
 * Plugins are upgraded by type and local plugins come last, so this runs after
 * qtype_imageselect has upgraded to the version that uses this plugin.
 */
function xmldb_local_imageeditor_install() {
    foreach (['aigenerateimage', 'aibackend'] as $name) {
        $value = get_config('qtype_imageselect', $name);
        if ($value !== false) {
            set_config($name, $value, 'local_imageeditor');
            unset_config($name, 'qtype_imageselect');
        }
    }
    return true;
}
