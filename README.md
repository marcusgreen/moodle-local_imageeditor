# Image editor for Moodle forms

*by Marcus Green*

A Moodle form element for one image. Teachers can upload an image or drop one onto the element, then crop, rotate and flip it, with undo, redo and reset. Admins can also let teachers generate images with AI.

It was part of [qtype_imageselect](https://github.com/marcusgreen/moodle-qtype_imageselect), which uses it for its image slots. It is a separate plugin so that other plugins can use it too.

> **Status:** alpha. Expect changes before a stable release.

## Requirements

- Moodle 4.5 or later.
- Optional: an AI provider that can generate images, if you want to generate images with AI.

## Using it in a form

Register the element before the form class is defined, then add it like any other element. Its value is a draft item id, as for `filepicker`.

```php
\local_imageeditor\imageeditor::register_form_element();

class my_form extends moodleform {
    protected function definition() {
        $this->_form->addElement(\local_imageeditor\imageeditor::ELEMENT_TYPE, 'picture', get_string('picture'));
    }
}
```

The editor only ever saves images into the current user's draft area. Save the draft area into your own file area when the form is submitted, and prepare it when the form is shown:

```php
file_prepare_draft_area($draftitemid, $context->id, 'mod_example', 'picture', $itemid, $options);
// ...
file_save_draft_area_files($data->picture, $context->id, 'mod_example', 'picture', $itemid, $options);
```

Saved images are scaled down so their longest side is at most `imageeditor::MAX_SIZE` pixels.

## AI image generation

This is off by default. To turn it on, go to *Site administration > Plugins > Local plugins > Image editor*, tick **Generate images with AI**, and choose the AI system:

- the Moodle core AI subsystem, with a provider that supports the *Generate image* action, or
- [`local_ai_manager`](https://github.com/mebis-lp/moodle-local_ai_manager).

Users need the capability `local/imageeditor:generateimage`.

The plugin does not add a Generate button to the editor. A form that wants one checks `imageeditor::get_ai_status($context)`, then calls the `local_imageeditor_generate_image` web service with the editor's draft item id. qtype_imageselect does this.

## Installation

Place the files in `moodle/local/imageeditor`, where `moodle` is the web root of your install, then go to *Site administration > Notifications*.

## License

Licensed under the [GNU GPL v3 or later](https://www.gnu.org/licenses/gpl-3.0.html). Cropper.js is MIT licensed (see `thirdpartylibs.xml`).
