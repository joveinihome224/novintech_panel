# Changelog

## [1.1.0] - 2026-05-15 10:00:00

### Added
- Introduced **Menu Builder** service for dynamically generating the admin sidebar.
- Added support for modular menu registration via `menu.php` files inside core and module directories.
- Implemented `Menu` and `MenuItem` builders with chainable API (`icon()`, `route()`, `children()`, `sort()`, `can()`).
- Added `MenuLoader` service to automatically discover and merge menus from core modules.
- Enabled dynamic sidebar rendering in admin views using shared `$adminMenu` data.


## [1.2.0] - 2026-05-15 15:27:00

### Added
- Refactored the Service Provider to a functional approach for improved readability and maintainability.
- Added functional view loading helpers to simplify view registration and customization.
- Introduced dedicated functions for handling and registering translations.
- Enhanced configuration structure by extracting each config section into independent functions for more flexibility and improved testability.

### Improved
- Service Provider structure is now cleaner and more modular, reducing internal dependencies.
- Improved the package bootstrap process with better extensibility.

### Refactored
- Moved the logic for loading views, configuration, and translations into reusable standalone functions.

## [1.2.1] - 2026-05-15 17:35:00
### Fix: Menu Translations

Menu translations were not being resolved correctly and translation keys were displayed instead of translated text.

This issue has been fixed by correcting the loading order so that module translations are registered before menu items are generated.


