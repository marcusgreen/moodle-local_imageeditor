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
 * Strings for component 'local_imageeditor', language 'en'.
 *
 * @package    local_imageeditor
 * @copyright  2026 Marcus Green
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aibackend'] = 'AI system for images';
$string['aibackend_core_ai_subsystem'] = 'Core AI subsystem';
$string['aibackend_desc'] = 'The AI system that generates the images. The core AI subsystem (Moodle 4.5 and later) uses the AI providers in Site administration > General > AI. Local AI manager (https://github.com/mebis-lp/moodle-local_ai_manager) uses its "Image generation" purpose, with its own tenants, quotas and limits. tool_aiconnect is not offered, as it cannot generate images.';
$string['aibackend_local_ai_manager'] = 'Local AI manager';
$string['aibackendnotinstalled'] = '{$a} (not installed)';
$string['aigenerateimage'] = 'Generate images with AI';
$string['aigenerateimage_desc'] = 'Let teachers generate images into image editors in forms that offer it, using the site\'s AI providers. A provider that can generate images must be enabled (Site administration > General > AI). Teachers need the capability local/imageeditor:generateimage, and must accept the AI policy first.';
$string['aiheading'] = 'AI images';
$string['aiheading_desc'] = 'Generating images with the site\'s AI providers.';
$string['ainotavailable'] = 'Generating images with AI is not available here.';
$string['aipolicynotaccepted'] = 'You need to accept the AI policy before generating images.';
$string['aipurposeplace'] = 'Generating images into the image editor, in forms that use it (such as the imageselect question form).';
$string['aistatus_backendmissing'] = 'Generating images with AI is not shown because the AI system chosen in the image editor settings is not installed.';
$string['aistatus_backendunavailable'] = 'Image generation is not available in the chosen AI system.';
$string['aistatus_courseoff'] = 'Generating images with AI is not shown because AI tools are turned off for this course.';
$string['aistatus_nocapability'] = 'Generating images with AI is not shown because you do not have the capability to use it here.';
$string['aistatus_nomodel'] = 'Generating images with AI is not shown because no AI provider that can generate images has a model set. Check the image generation settings in {$a}.';
$string['aistatus_noprovider'] = 'Generating images with AI is not shown because no AI provider is enabled for image generation. Set one up in {$a}.';
$string['aspectratio'] = 'Aspect ratio';
$string['aspectratiofree'] = 'Free';
$string['cropapplyhint'] = 'Apply crop (Enter)';
$string['cropcancelhint'] = 'Cancel crop (Esc)';
$string['cropimage'] = 'Crop image';
$string['cropoptions'] = 'Crop options';
$string['deleteimage'] = 'Delete image';
$string['discardchanges'] = 'Discard';
$string['dropimage'] = 'Drop an image here or click to upload';
$string['flipimagehorizontal'] = 'Flip horizontally';
$string['flipimagevertical'] = 'Flip vertically';
$string['imageeditor:generateimage'] = 'Generate images with AI in the image editor';
$string['imagetools'] = 'Image tools';
$string['pluginname'] = 'Image editor';
$string['privacy:metadata'] = 'The image editor stores no personal data. Images are saved in the user\'s draft area, which the form that uses the editor saves.';
$string['redoedit'] = 'Redo';
$string['replaceimage'] = 'Replace image';
$string['resetimage'] = 'Reset to original';
$string['resolutionlow'] = 'For best quality, we recommend a larger image of at least 512px width.';
$string['rotateimageleft'] = 'Rotate left';
$string['rotateimageright'] = 'Rotate right';
$string['savechanges'] = 'Save changes';
$string['undoedit'] = 'Undo';
$string['unsavededits'] = 'Unsaved edits';
$string['uploadimage'] = 'Upload image';
