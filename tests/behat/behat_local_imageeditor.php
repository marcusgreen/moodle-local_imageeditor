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
 * Step definitions for the image editor.
 *
 * @package    local_imageeditor
 * @category   test
 * @copyright  2026 Marcus Green
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// NOTE: no MOODLE_INTERNAL test here, this file may be required by behat before including /config.php.

require_once(__DIR__ . '/../../../../lib/behat/behat_base.php');

use Behat\Mink\Element\NodeElement;
use Behat\Mink\Exception\ExpectationException;

/**
 * Step definitions for the image editor.
 *
 * Image editors are numbered from 1, in the order they appear on the page.
 *
 * @package    local_imageeditor
 * @category   test
 * @copyright  2026 Marcus Green
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class behat_local_imageeditor extends behat_base {
    /**
     * Get the fieldset that holds the Nth image editor on the page.
     *
     * @param int $number the editor number, starting at 1.
     * @return NodeElement
     */
    protected function get_editor_fieldset(int $number): NodeElement {
        return $this->find('xpath_element', "(//fieldset[@data-fieldtype='imageeditor'])[{$number}]");
    }

    /**
     * Get the editor wrapper (which carries the editor state) for an image editor.
     *
     * @param int $number the editor number, starting at 1.
     * @return NodeElement
     */
    protected function get_image_editor(int $number): NodeElement {
        return $this->find('css_element', '.imagehandler_wrapper', false, $this->get_editor_fieldset($number));
    }

    /**
     * Find the visible button in an image editor with the given accessible name or text.
     *
     * @param string $label the button's aria-label or visible text.
     * @param int $number the editor number, starting at 1.
     * @return NodeElement
     */
    protected function get_editor_button(string $label, int $number): NodeElement {
        $literal = behat_context_helper::escape($label);
        $xpath = ".//button[@aria-label = {$literal} or normalize-space(.) = {$literal}]";
        $container = $this->get_editor_fieldset($number);
        return $this->spin(
            function () use ($xpath, $container) {
                foreach ($container->findAll('xpath', $xpath) as $button) {
                    if ($button->isVisible()) {
                        return $button;
                    }
                }
                return false;
            },
            false,
            false,
            new ExpectationException("No visible \"{$label}\" button in image editor {$number}", $this->getSession())
        );
    }

    /**
     * Upload a file into an image editor, as if picked with the upload button.
     *
     * @When /^I upload "(?P<filepath_string>(?:[^"]|\\")*)" to image editor "(?P<number>\d+)"$/
     * @param string $filepath a path relative to $CFG->dirroot, or an absolute path.
     * @param int $number the editor number, starting at 1.
     */
    public function i_upload_to_image_editor(string $filepath, int $number): void {
        global $CFG;

        $filepath = str_replace('/', DIRECTORY_SEPARATOR, $filepath);
        if (!is_readable($filepath)) {
            $filepath = $CFG->dirroot . DIRECTORY_SEPARATOR . $filepath;
            if (!is_readable($filepath)) {
                throw new ExpectationException('The file to be uploaded does not exist.', $this->getSession());
            }
        }
        $input = $this->find(
            'css_element',
            'input[type=file][data-action=uploadimage]',
            false,
            $this->get_editor_fieldset($number)
        );
        $input->attachFile($filepath);
    }

    /**
     * Press a button (by its accessible name or text) in an image editor.
     *
     * @When /^I press "(?P<label_string>(?:[^"]|\\")*)" in image editor "(?P<number>\d+)"$/
     * @param string $label the button's aria-label or visible text.
     * @param int $number the editor number, starting at 1.
     */
    public function i_press_in_image_editor(string $label, int $number): void {
        $this->get_editor_button($label, $number)->click();
    }

    /**
     * Check whether a tool in an image editor is enabled.
     *
     * @Then /^the "(?P<label>(?:[^"]|\\")*)" tool in image editor "(?P<number>\d+)" should be (?P<state>enabled|disabled)$/
     * @param string $label the button's aria-label or visible text.
     * @param int $number the editor number, starting at 1.
     * @param string $state enabled or disabled.
     */
    public function the_tool_in_image_editor_should_be(string $label, int $number, string $state): void {
        $button = $this->get_editor_button($label, $number);
        $wantdisabled = ($state === 'disabled');
        $this->spin(
            function () use ($button, $wantdisabled) {
                return $button->hasAttribute('disabled') === $wantdisabled;
            },
            false,
            false,
            new ExpectationException("\"{$label}\" in image editor {$number} is not {$state}", $this->getSession())
        );
    }

    /**
     * Check whether an image editor shows an image or the empty drop zone.
     *
     * @Then /^image editor "(?P<number>\d+)" should (?P<state>show an image|be empty)$/
     * @param int $number the editor number, starting at 1.
     * @param string $state "show an image" or "be empty".
     */
    public function image_editor_should_show(int $number, string $state): void {
        $editor = $this->get_image_editor($number);
        $wantimage = ($state === 'show an image');
        $this->spin(
            function () use ($editor, $wantimage) {
                $hasimage = $editor->getAttribute('data-currentimage') !== '';
                $dropzone = $editor->find('css', '[data-region=dropzone]');
                return $hasimage === $wantimage && $dropzone->isVisible() !== $wantimage;
            },
            false,
            false,
            new ExpectationException("Image editor {$number} does not {$state}", $this->getSession())
        );
    }

    /**
     * Check whether an image editor has unsaved edits (the badge and the Save
     * changes / Discard buttons).
     *
     * @Then /^image editor "(?P<number>\d+)" should (?P<not>not )?have unsaved edits$/
     * @param int $number the editor number, starting at 1.
     * @param string $not "not " to check there are no unsaved edits.
     */
    public function image_editor_should_have_unsaved_edits(int $number, string $not = ''): void {
        $editor = $this->get_image_editor($number);
        $wantunsaved = empty($not);
        $this->spin(
            function () use ($editor, $wantunsaved) {
                return $editor->find('css', '[data-region=unsavedbadge]')->isVisible() === $wantunsaved
                    && $editor->find('css', '[data-action=savechanges]')->isVisible() === $wantunsaved;
            },
            false,
            false,
            new ExpectationException("Image editor {$number} should {$not}have unsaved edits", $this->getSession())
        );
    }

    /**
     * Check whether an image editor is in crop mode.
     *
     * @Then /^image editor "(?P<number>\d+)" should (?P<not>not )?be in crop mode$/
     * @param int $number the editor number, starting at 1.
     * @param string $not "not " to check it is not in crop mode.
     */
    public function image_editor_should_be_in_crop_mode(int $number, string $not = ''): void {
        $editor = $this->get_image_editor($number);
        $wantcrop = empty($not);
        $this->spin(
            function () use ($editor, $wantcrop) {
                return $editor->hasClass('cropping') === $wantcrop
                    && $editor->find('css', '[data-region=cropactions]')->isVisible() === $wantcrop;
            },
            false,
            false,
            new ExpectationException("Image editor {$number} should {$not}be in crop mode", $this->getSession())
        );
    }
}
