# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [4.5.0] - 2026-12-15

### Removed

- Support for PHP 7.4 – minimal supported version is now PHP 8.0 (`php: 8.0 - 8.5`).
- Support for Dibi 4 – Dibi 5 is now required (`dibi/dibi: ^5.0`). See [Dibi releases](https://github.com/dg/dibi/releases) for upgrade notes.
- Support for `nette/di` < 3.0.6 and `nette/robot-loader` < 3.2.4 (and 3.3.0) in Nette DI extension (declared as conflicts) – these versions are not compatible with PHP 8.0.

Applications which don't meet these requirements stay on Lean Mapper 4.4.x (Composer resolves it automatically).

## [4.4.1] - 2026-12-15

### Fixed

- Reflection: types imported by `use` statement with leading backslash (e.g. `use \Foo\Bar;`) were resolved incorrectly on PHP 8

## [4.4.0] - 2026-12-12

This is the last minor version supporting PHP 7.4.

### Removed

- Support for Nette 2.4 in Nette DI extension – `nette/di` < 3.0.1 is now declared as conflict. Applications on Nette 2.4 stay on Lean Mapper 4.3.x.

## [4.3.2] - 2026-12-11

### Fixed

- Entity: hasOne relationship returned stale value (`null`) after foreign key change, when entity was accessed via another instance sharing the same result ([#172](https://github.com/Tharos/LeanMapper/pull/172))

## [4.3.1] - 2026-12-11

### Changed

- Minimal supported Dibi 4 version is now 4.1.3 (`dibi/dibi: ^4.1.3 || ^5.0`). CI now tests the lowest supported Dibi version; older Dibi 4 releases were never tested and hit a bug in Dibi's SQLite driver on PHP 7.4. Applications locked to Dibi < 4.1.3 stay on Lean Mapper 4.3.0 (Composer resolves it automatically).

### Fixed

- Repository: persistence (update, delete & M:N relationships) of entity with non-scalar primary key, e.g. UUID object returned by custom getter ([#173](https://github.com/Tharos/LeanMapper/pull/173))

## [4.3.0] - 2025-11-27

### Added

- Support for PHP 8.5

## [4.2.2] - 2025-09-15

### Fixed

- Result: fixed double SQL translation ([#170](https://github.com/Tharos/LeanMapper/issues/170))

## [4.2.1] - 2025-02-21

### Changed

- Reverted "Entity: fixed order of type check & setter pass" from 4.1.0

## [4.2.0] - 2025-01-05

### Added

- Support for PHP 8.4
- Support for `nette/robot-loader` 4.x in Nette DI extension

### Removed

- Support for PHP 7.2 & 7.3

## [4.1.0] - 2024-09-04

### Added

- Trait `LeanMapper\Initialize` - adds static `initialize()` which creates & initializes entity instance from given `Row` or data
- Support for `non-empty-string` type in property annotations
- Support for nullable type syntactic sugar (`?type`) in property annotations

### Changed

- `IEntityFactory::createCollection()` returns `iterable<Entity>` (phpDoc)
- `DefaultEntityReflectionProvider` uses singleton
- Entity: `settype()` replaced by `Helpers::convertType()`

### Fixed

- Entity: `get()` - fixed converting of value type
- Entity: fixed order of type check & setter pass

## [4.0.5] - 2023-11-28

### Added

- Support for PHP 8.3

## [4.0.4] - 2023-08-15

### Added

- Support for Dibi 5.x

Older versions: see [GitHub Releases](https://github.com/Tharos/LeanMapper/releases).

[Unreleased]: https://github.com/Tharos/LeanMapper/compare/v4.5.0...HEAD
[4.5.0]: https://github.com/Tharos/LeanMapper/compare/v4.4.1...v4.5.0
[4.4.1]: https://github.com/Tharos/LeanMapper/compare/v4.4.0...v4.4.1
[4.4.0]: https://github.com/Tharos/LeanMapper/compare/v4.3.2...v4.4.0
[4.3.2]: https://github.com/Tharos/LeanMapper/compare/v4.3.1...v4.3.2
[4.3.1]: https://github.com/Tharos/LeanMapper/compare/v4.3.0...v4.3.1
[4.3.0]: https://github.com/Tharos/LeanMapper/compare/v4.2.2...v4.3.0
[4.2.2]: https://github.com/Tharos/LeanMapper/compare/v4.2.1...v4.2.2
[4.2.1]: https://github.com/Tharos/LeanMapper/compare/v4.2.0...v4.2.1
[4.2.0]: https://github.com/Tharos/LeanMapper/compare/v4.1.0...v4.2.0
[4.1.0]: https://github.com/Tharos/LeanMapper/compare/v4.0.5...v4.1.0
[4.0.5]: https://github.com/Tharos/LeanMapper/compare/v4.0.4...v4.0.5
[4.0.4]: https://github.com/Tharos/LeanMapper/compare/v4.0.3...v4.0.4
