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

/**
 * An image upload form element with crop, rotate, flip, undo and redo, and
 * optionally image generation with AI.
 *
 * To use it in a form, call register_form_element() before the form class is
 * defined, then add an element of type ELEMENT_TYPE. Its value is a draft item
 * id, as for filepicker. Images are only ever written to the current user's
 * draft area, like the core file picker, so the form saves the draft area into
 * its own file area with file_save_draft_area_files().
 *
 * AI image generation is off unless the admin turns on SETTING_AI. A form can
 * check get_ai_status() and offer its own way to generate an image, calling
 * the WS_GENERATE web service with the editor's draft item id.
 *
 * @package    local_imageeditor
 * @copyright  2026 Marcus Green
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class imageeditor {
    /** The component that holds the editor's templates, strings and JavaScript. */
    const COMPONENT = 'local_imageeditor';

    /** The QuickForm element type name. */
    const ELEMENT_TYPE = 'imageeditor';

    /** The web service the JavaScript calls to save an edited image. */
    const WS_FUNCTION = self::COMPONENT . '_update_image';

    /** Longest side, in pixels, that saved images are scaled down to. */
    const MAX_SIZE = 563;

    /** The largest maxsize a form may ask for, whatever the client sends. */
    const MAX_SIZE_LIMIT = 2000;

    /** The web service that generates an image with AI into an editor. */
    const WS_GENERATE = self::COMPONENT . '_generate_image';

    /** The admin setting (in COMPONENT) that turns AI image generation on. */
    const SETTING_AI = 'aigenerateimage';

    /** The capability needed to generate images with AI. */
    const CAP_GENERATE = 'local/imageeditor:generateimage';

    /**
     * Register the form element, so forms can add it by ELEMENT_TYPE.
     */
    public static function register_form_element(): void {
        \MoodleQuickForm::registerElementType(self::ELEMENT_TYPE, __DIR__ . '/form_element.php', form_element::class);
    }

    /** The admin setting (in COMPONENT) that picks the AI system, see ai\backend::BACKENDS. */
    const SETTING_BACKEND = 'aibackend';

    /** Reason codes from get_ai_status(), each with an aistatus_* string. */
    const AI_SETTING_OFF = 'settingoff';
    /** The user lacks CAP_GENERATE. */
    const AI_NO_CAPABILITY = 'nocapability';
    /** Core AI: no enabled provider has image generation turned on and configured. */
    const AI_NO_PROVIDER = 'noprovider';
    /** Core AI: providers have image generation turned on, but none has a model set. */
    const AI_NO_MODEL = 'nomodel';
    /** Core AI: AI tools are turned off for the course. */
    const AI_COURSE_OFF = 'courseoff';
    /** The chosen AI system is not installed. */
    const AI_BACKEND_MISSING = 'backendmissing';
    /** The chosen AI system says image generation is not available; see the status message. */
    const AI_BACKEND_UNAVAILABLE = 'backendunavailable';

    /**
     * Whether the current user can generate images with AI in this context.
     *
     * @param \context $context the context the images are for.
     * @return bool
     */
    public static function can_generate_images(\context $context): bool {
        return self::get_ai_status($context)->available;
    }

    /**
     * Whether AI image generation is available here, and if not, why not.
     *
     * Checks this plugin's setting and the capability, then asks the AI
     * system chosen in SETTING_BACKEND (see ai\backend). Only settings are
     * checked; nothing is sent to the AI system.
     *
     * @param \context $context the context the images are for.
     * @return \stdClass with available (bool), reason (one of the AI_* codes, or null),
     *     message (why it is not available, for admins, or null) and disabled
     *     (why Generate is disabled, such as a limit reached, or null).
     */
    public static function get_ai_status(\context $context): \stdClass {
        if (!get_config(self::COMPONENT, self::SETTING_AI)) {
            return (object) ['available' => false, 'reason' => self::AI_SETTING_OFF, 'message' => null, 'disabled' => null];
        }
        if (!has_capability(self::CAP_GENERATE, $context)) {
            return (object) ['available' => false, 'reason' => self::AI_NO_CAPABILITY, 'message' => null, 'disabled' => null];
        }
        return ai\backend::get()->get_status($context);
    }

    /**
     * The longest side, in pixels, to scale a saved image down to.
     *
     * @param int $maxsize the size a form asked for, or 0 for the default MAX_SIZE.
     * @return int between 1 and MAX_SIZE_LIMIT.
     */
    public static function get_max_size(int $maxsize = 0): int {
        if ($maxsize <= 0) {
            return self::MAX_SIZE;
        }
        return min($maxsize, self::MAX_SIZE_LIMIT);
    }

    /**
     * Get one of the editor's strings.
     *
     * @param string $identifier the string name.
     * @param mixed $a value to put into the string.
     * @return string
     */
    public static function get_string(string $identifier, $a = null): string {
        return get_string($identifier, self::COMPONENT, $a);
    }
}
