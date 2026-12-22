# Changelog
All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](http://keepachangelog.com/en/1.0.0/)
and this project adheres to [Semantic Versioning](http://semver.org/spec/v2.0.0.html).

## [Unreleased]
### Changed
### Fixed
### Added
### Removed

## [102.5.15] - 2026-12-22
### Fixed
- fixed fatal error in `getCacheKeyInfo()` when the widget form is missing (https://github.com/Alekseon/magento2-widget-forms/pull/33)
- PHP 8.5: avoid null array offsets for fields without `group_code` or `frontend_input_width` (https://github.com/Alekseon/magento2-widget-forms/pull/34)

## [102.5.14] - 2026-12-01
### Added
- "Frontend View" fieldset in Widget Settings: drag & drop field order and field width (25 / 50 / 75 / 100%)
- fields grid wrapper (`.widget-form-fields-grid`) in form tab template

## [102.5.13] - 2026-11-21
### Changed
- moved `.control.multi-columns` styles (view/frontend/web/css/source/_module.less) to Alekseon_CustomFormsFrontend module
### Fixed
- submit controller rejects forms which are not allowed to be used in widget (`can_use_for_widget`)

## [102.5.12] - 2026-11-16
### Fixed
- fixed success page redirect ignoring widget options

## [102.5.11]
### Fixed
- fixed PHPStan error

## [102.5.10]
### Fixed
- improved Coding Standard

## [102.5.9]
### Fixed
- improved Coding Standard

## [102.5.8]
### Fixed
- fix cache key whe default value is array

## [102.5.7] - 2026-02-11
### Fixed
- fix error element ID already exists when Blocks HTML output cache is disabled.
### Changed
- cache key include default values, for ask about product, sku value were cached.

## [102.5.6] - 2025-06-17
### Fixed
- set form_id as required in widget
### Added
- "Not Selected" option in available forms options

## [102.5.5] - 2025-01-22
### Fixed
- widget option - Success display mode - some CS fixes

## [102.5.4] - 2025-01-17
### Added
- widget option - Success display mode - redirect to Success Page

## [102.5.3] - 2024-11-28
### changed
- revert last changes (use prepareLayout) - when widget has been added by admin/content/widgets, widget data was not set yet

## [102.5.2] - 2024-11-17
### changed
- use prepareLayout method instead of toHtml

## [102.5.1] - 2024-11-14
### Fixed
- fix for missing form title and description

## [102.5.0] - 2024-11-07
### Changed
- group tabs in tabs_container
### Added
- after_form blocks caontainer
- form object in alekseon_widget_form_after_submit event

## [102.4.4] - 2024-09-25
### Changed
- removed success cms block from widget configuration and allow cms block in Form Submit Success Message
### Added
- alekseon_widget_form_after_subscribe event

## [102.4.3] - 2024-06-24
### Added
- added success display mode option

## [102.4.2] - 2024-06-24
### Changed
- Translate labels (https://github.com/Alekseon/AlekseonEav/issues/45)

## [102.4.1] - 2024-02-26
### Fixed
- fix ajax error: "complete is not a function"

## [102.4.0] - 2023-12-03
### Changed
- refactoring - removed UI component on frontend

## [102.3.0] - 2023-06-21
### Changed
- frontend inputs moved from Alekseon_WidgetForms to Alekseon_CustonFormsFrontend
### Added
- form wrapper class

## [102.2.7] - 2023-05-02
### Changed
- changes for tests in github actions

## [102.2.6] - 2023-05-01
### Added
- added email validation for newsletter email input in admin
### Fixed
- code quality fixes (https://github.com/Alekseon/magento2-widget-forms/issues/17)

## [102.2.3] - 2023-03-28
### Added
- field containers css classes (for hyva)

## [102.2.2] - 2023-03-12
### Fixed
- fix for cache issue
- removed gap and fix label displaye in image input template

## [102.2.1] - 2023-03-12
### Added
- "*" for required fields
- cache tags
### Fixed
- select default value on radio button input
- stop opening first tab after submit if there is only one tab

## [102.2.0] - 2023-03-04
### Added
- rating type input (stars)
### Fixed
- default values for select
- fix widget html code

## [102.1.6] - 2023-02-27
### Fixed
- fix for backward compatibility

## [102.1.5] - 2022-11-22
### Added
- class "widget-form-fields-container" for div container

## [102.1.4] - 2022-11-19
### Changed
- modifications for native magento captcha
### Fixed
- decreased gap between form and submit button

## [102.1.3] - 2022-10-27
### Added
- email validation for logged in customers
- subsribe to newsletter as customer if logged in 
### Fixed
- fix for install data

## [102.1.2] - 2022-10-22
### Changed
- change widget block parameter identifier to form_identifier

## [102.1.1] - 2022-10-22
### Removed
- removed FormSubmitFailureMessage attribute
### Added
- added FormSubmitSuccessTitle attribute
### Changed
- changes in displaying success/error messages on form submit

## [102.1.0] - 2022-10-22
### Fixed
- fix infinite loading on submit where returned server error
## Added
- current product default value
- customer email default value
- hidden text input type block
- form identifier parameter for widget
- create getter methods for success and failure message
- current cms page default value provider
- default text defaul value provider

## [102.0.23]
### Fixed
- fix for warning in isSelected method for Select Field
- fix validation for newsletter email
### Changed
- TextFormAttribute source extends from CustomFormBuilder module

## [102.0.22] - 2022-10-06
### Fixed
- compatibility to attribute default values

## [102.0.21] - 2022-10-05
### Added
- compatibility to attribute default values

## [102.0.19] - 2022-10-04
### Changed
- changed composer requirements
- modification for input validations

## [102.0.18] - 2022-09-27
### Added
- images input
- max length for textarea

## [102.0.17] - 2022-09-02
### Added
- new template checkbox_vertical for multiselected checkbox  

## [102.0.16] - 2022-09-02
### Added
- allow to set tempate on frontend block by di.xml

## [102.0.15] - 2022-08-04
### Fixed
- fixed Magento 2.4.4 issue with closing the short tag in knockout templates 

## [102.0.14] - 2022-07-07
### Fixed
- form_key is now passed to Form from frontend

## [102.0.13] - 2022-07-07
### Added
- added input=date field to frontend

## [102.0.12] - 2022-06-15
### Fixed
- changed web template to render title and description as html

## [102.0.11] - 2022-06-14
### Fixed
- template rendering checkbox input when it is boolean type

## [102.0.10] - 2022-06-01
### Added
- added css className to the form wrapper element

## [102.0.9] - 2022-05-31
### Added
- added form submit failure message
### Changed
- form submit success message is now wysiwyg field
### Fixed
- some typos

## [102.0.8] - 2022-05-02
### Added
- checkbox intup block type for multiselect
- subscribe to newsetter
### Changed
- Removed widget forms from menu. Now its done by CustomFormsBuilder module

## [102.0.7] - 2022-04-14
### Fixed
- fix for widgets with non existing forms
- fix for non validated items in admin menu, for example with too long title

## [102.0.5] - 2022-04-01
### Added
- multiselect input

## [102.0.4] - 2022-04-01
### Added
- require for checkbox input

## [102.0.3]
### Changed
- rewrited widget forms to ui component on frontend
- changes to be campatible for recaptcha module
### Added
- empty option for select input
- log error during form submition
- form input types options (checkbox and radio buttons)

## [102.0.2] - 2020-10-15
### Added
- Added compatibility with Magento 2.4.0

## [101.0.0] - 2020-04-27
### Added
- init

