
Changelog
=========

Unreleased
----------

### Changed

 - Require PHP ^8.3 and contao-bootstrap/core ^3.3

3.1.1 (2026-12-08)
------------------

### Changed

 - Raise the minimum version of doctrine/dbal 3 to 3.10.

### Fixed

 - Conflict with terminal42/escargot 1.6.0, which requires the Composer plugin terminal42/contao-build-tools
   and aborts the installation.

3.1.0 (2026-04-29)
------------------

### Deprecated

 - Legacy content elements `bs_accordion_start`, `bs_accordion_end`,
   `bs_accordion_group_start` and `bs_accordion_group_end` are deprecated.
   Use `bs_accordion_wrapper` and `bs_accordion_group_wrapper` instead.

### Added

 - Bundle configuration option `enable_legacy_elements` (default: `true`) to
   disable legacy content elements.
 - Add new content element `bs_accordion_wrapper` and `bs_accordion_group_wrapper`. Enable migration with bundle configuration.

3.0.0
-----

### Changed

 - Change name from panel to accordion
 - Use new accordion component of Bootstrap 5

2.2.0
-----

### Changed

 - Bump minimum PHP version to 7.4
 - Bump Symfony requirements to ^4.4 or ^5.4
 - Bump Contao requirements to ^4.9 or ^4.13
 - Changed coding standard
 - Rewrite content elements to fragment controller

[Full Changelog](https://github.com/contao-bootstrap/panel/compare/2.1.3...2.2.0)

2.1.2 (2020-01-21)
------------------

[Full Changelog](https://github.com/contao-bootstrap/panel/compare/2.1.1...2.1.2)

### Changed

 - Allow `symfony/templating ^5.0`
 - Avoid potential security issues of `symfony/dependency-injection`

### Fixed

 - Panel single element is not rendered in the backend

2.1.1 (2019-07-22)
------------------

[Full Changelog](https://github.com/contao-bootstrap/panel/compare/2.1.0...2.1.1)

### Fixed

 - Fix broken add image to panel single element
 - Add missing role attributes to accordion group, panel single and panel start element

2.1.0 (2019-01-29)
------------------

[Full Changelog](https://github.com/contao-bootstrap/panel/compare/2.0.4...2.1.0)

### Added

 - Add new class `ContaoBootstrap\Panel\Components\ContentElement\AbstractPanelStartElement`
 - Add new panel single content element

### Fixed

 - Fix travis configuration

2.0.4 (2018-08-31)
------------------

[Full Changelog](https://github.com/contao-bootstrap/panel/compare/2.0.3...2.0.4)

 - Fix missing css id of group element if no custom id is given (@kehr-solutions)
 - Fix expanded checking in panel start template (@kehr-solutions)
 - Add css id and class to panel start element (@kehr-solutions)

2.0.3 (2018-08-24)
------------------

[Full Changelog](https://github.com/contao-bootstrap/panel/compare/2.0.2...2.0.3)

 - Require netzmacht/contao-toolkit and rewrite content elements to achieve Symfony v4 support.
 - Mark classes as final. Infrastructure classes are not meant to be inherited.

2.0.2 (2018-08-07)
------------------

[Full Changelog](https://github.com/contao-bootstrap/panel/compare/2.0.1...2.0.2)

 - Fix missing closing div tag for panel group.
 - Fix invalid CHANGELOG.md (leftover copy of grid)

2.0.1 (2018-07-19)
------------------

 - Fix broken headline tag in ce_bs_panel_start
