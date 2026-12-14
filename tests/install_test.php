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

namespace local_imageeditor;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/local/imageeditor/db/install.php');

/**
 * Tests for taking over the settings from qtype_imageselect on install.
 *
 * @package    local_imageeditor
 * @copyright  2026 Marcus Green
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversFunction('xmldb_local_imageeditor_install')]
final class install_test extends \advanced_testcase {
    public function test_moves_settings_from_imageselect(): void {
        $this->resetAfterTest();
        unset_all_config_for_plugin('local_imageeditor');
        set_config('aigenerateimage', 1, 'qtype_imageselect');
        set_config('aibackend', 'local_ai_manager', 'qtype_imageselect');

        xmldb_local_imageeditor_install();

        $this->assertSame('1', get_config('local_imageeditor', 'aigenerateimage'));
        $this->assertSame('local_ai_manager', get_config('local_imageeditor', 'aibackend'));
        $this->assertFalse(get_config('qtype_imageselect', 'aigenerateimage'));
        $this->assertFalse(get_config('qtype_imageselect', 'aibackend'));
    }

    public function test_keeps_defaults_without_imageselect_settings(): void {
        $this->resetAfterTest();
        set_config('aibackend', 'core_ai_subsystem', 'local_imageeditor');
        unset_config('aibackend', 'qtype_imageselect');

        xmldb_local_imageeditor_install();

        $this->assertSame('core_ai_subsystem', get_config('local_imageeditor', 'aibackend'));
    }
}
