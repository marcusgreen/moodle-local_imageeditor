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
 * Admin settings for local_imageeditor.
 *
 * @package    local_imageeditor
 * @copyright  2026 Marcus Green
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings = new admin_settingpage('local_imageeditor', new lang_string('pluginname', 'local_imageeditor'));
    $ADMIN->add('localplugins', $settings);

    if ($ADMIN->fulltree) {
        // Image generation with the site's AI providers.
        $settings->add(new admin_setting_heading(
            'local_imageeditor/aiheading',
            new lang_string('aiheading', 'local_imageeditor'),
            new lang_string('aiheading_desc', 'local_imageeditor')
        ));
        $settings->add(new admin_setting_configcheckbox(
            'local_imageeditor/aigenerateimage',
            new lang_string('aigenerateimage', 'local_imageeditor'),
            new lang_string('aigenerateimage_desc', 'local_imageeditor'),
            0
        ));
        // The AI system, as in qtype_aitext and assignfeedback_aif. Ones not installed are marked.
        $backends = [];
        foreach (\local_imageeditor\ai\backend::BACKENDS as $name => $class) {
            $label = get_string('aibackend_' . $name, 'local_imageeditor');
            $backends[$name] = $class::is_installed() ? $label : get_string('aibackendnotinstalled', 'local_imageeditor', $label);
        }
        $settings->add(new admin_setting_configselect(
            'local_imageeditor/aibackend',
            new lang_string('aibackend', 'local_imageeditor'),
            new lang_string('aibackend_desc', 'local_imageeditor'),
            \local_imageeditor\ai\backend::DEFAULT,
            $backends
        ));
        $settings->hide_if('local_imageeditor/aibackend', 'local_imageeditor/aigenerateimage');
    }
}
