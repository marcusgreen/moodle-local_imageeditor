@local @local_imageeditor @_file_upload @javascript
Feature: Edit images in the image editor
  As a teacher
  In order to prepare images in a form
  I need to be able to upload, crop, rotate, undo and delete images

  Background:
    Given the following "users" exist:
      | username |
      | teacher  |
    And I log in as "teacher"
    And I visit "/local/imageeditor/tests/fixtures/editor_form.php"

  @accessibility
  Scenario: Upload an image into an empty editor
    Then image editor "1" should be empty
    And the "#id_image1_fieldset" "css_element" should meet accessibility standards with "best-practice" extra tests
    When I upload "local/imageeditor/tests/fixtures/sampleimages/square_600x600.jpg" to image editor "1"
    And I press "Save" in image editor "1"
    Then image editor "1" should show an image
    And image editor "1" should not have unsaved edits
    And image editor "2" should be empty
    And the "#id_image1_fieldset" "css_element" should meet accessibility standards with "best-practice" extra tests

  Scenario: Crop an image and apply the crop
    Given I upload "local/imageeditor/tests/fixtures/sampleimages/wide_900x300.jpg" to image editor "1"
    And I press "Save" in image editor "1"
    And image editor "1" should show an image
    When I press "Crop image" in image editor "1"
    Then image editor "1" should be in crop mode
    When I press "1:1" in image editor "1"
    And I press "Apply" in image editor "1"
    Then image editor "1" should not be in crop mode
    And image editor "1" should have unsaved edits

  Scenario: Cancel a crop with the Escape key
    Given I upload "local/imageeditor/tests/fixtures/sampleimages/square_600x600.jpg" to image editor "1"
    And I press "Save" in image editor "1"
    And image editor "1" should show an image
    When I press "Crop image" in image editor "1"
    Then image editor "1" should be in crop mode
    When I press the escape key
    Then image editor "1" should not be in crop mode
    And image editor "1" should not have unsaved edits

  Scenario: Rotate an image and undo the rotation
    Given I upload "local/imageeditor/tests/fixtures/sampleimages/square_600x600.jpg" to image editor "1"
    And I press "Save" in image editor "1"
    And image editor "1" should show an image
    And the "Undo" tool in image editor "1" should be disabled
    When I press "Rotate right" in image editor "1"
    Then image editor "1" should have unsaved edits
    And the "Undo" tool in image editor "1" should be enabled
    When I press "Undo" in image editor "1"
    Then image editor "1" should not have unsaved edits
    And the "Undo" tool in image editor "1" should be disabled
    And the "Redo" tool in image editor "1" should be enabled

  Scenario: Reset an edited image to the original
    Given I upload "local/imageeditor/tests/fixtures/sampleimages/square_600x600.jpg" to image editor "1"
    And I press "Save" in image editor "1"
    And image editor "1" should show an image
    When I press "Rotate left" in image editor "1"
    And I press "Flip horizontally" in image editor "1"
    Then image editor "1" should have unsaved edits
    When I press "Reset to original" in image editor "1"
    Then image editor "1" should not have unsaved edits
    And the "Reset to original" tool in image editor "1" should be disabled

  Scenario: Delete an image after confirming
    Given I upload "local/imageeditor/tests/fixtures/sampleimages/square_600x600.jpg" to image editor "1"
    And I press "Save" in image editor "1"
    And image editor "1" should show an image
    When I press "Delete image" in image editor "1"
    And I press "Delete" in image editor "1"
    Then image editor "1" should be empty

  Scenario: Images are still shown after the form is saved
    Given I upload "local/imageeditor/tests/fixtures/sampleimages/large_1200x800.jpg" to image editor "2"
    And I press "Save" in image editor "2"
    And image editor "2" should show an image
    When I press "Save form"
    Then I should see "Images saved"
    And image editor "1" should be empty
    And image editor "2" should show an image
