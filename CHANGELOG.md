# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [3.0.0] - 2026-12-21

### Added

- Changelog file to track version history
- Models whose schema allows additional properties (22, including `GetEmployeeResponse` and `Employee`) now keep fields the schema does not name — such as `displayName` or company custom fields — available via `getAdditionalProperties()`, `getAdditionalProperty($name)` and array access (`$employee['displayName']`). `setAdditionalProperty()` sends extra fields on requests, e.g. custom fields in `updateEmployee`.
- Model array access accepts API field names as well as property names, so `$employee['firstName']` and `$employee['first_name']` both work (previously only the snake_case name did, and the documented camelCase form returned `null`).

### Changed

- **BREAKING**: Minimum PHP version raised from 8.1 to 8.5.
- **BREAKING**: Regenerated from the latest public OpenAPI spec with OpenAPI Generator 7.28.0 (was 7.16.0). `getEmployee()` now returns `GetEmployeeResponse` instead of `Employee`; other models were added, renamed or removed to match the spec.
- **BREAKING**: `getEmployee()` arguments are now `($id, $fields = null, $only_current = true)` (was `($fields, $id, $only_current = false)`), because `fields` became optional in the spec. Existing calls that pass the field list first will request the wrong employee. See the v2 → v3 section of [MIGRATION.md](MIGRATION.md).
- **BREAKING**: 77 API methods were renamed or moved to match the spec's operation IDs (e.g. `addEmployee()` → `createEmployee()`, `getEmployeesList()` → `listEmployees()`, `accountInformation()->metadataGetAListOfFields()` → `fieldMetadata()->listFields()`). No endpoints were removed. The `tabularData()` and `lastChangeInformation()` accessors were removed in favour of `employeeTables()` and `changeTracking()`. See MIGRATION.md for the full map.
- **BREAKING**: `login()` and `requestCustomReport()` also take their required arguments first now.
- Fields absent from a response are no longer serialized back as `null`; only fields the API actually returned (including explicit `null`s) appear in `jsonSerialize()` output.

### Fixed

- `getEmployee()` returned only `firstName` and `lastName` regardless of the requested `fields` (BUGS-38012). Nullable `oneOf` fields are now plain scalars, and unnamed fields are no longer dropped.
- Values typed as a union of plain types (e.g. field metadata `id`, which is an integer or a dotted string) were deserialized into empty objects; they are now returned as the decoded value.

## [2.0.2] - 2026-07-09

### Changed

- Updated OAuth token-storage examples and authentication docs to use the MySQL row-alias form (`VALUES (...) AS new` / `new.column`) in `ON DUPLICATE KEY UPDATE` clauses, replacing the deprecated `VALUES()` function form. The function form is deprecated as of MySQL 8.0.20 and slated for removal in a future release; the row-alias form works on MySQL 8.0.19+. Affects `AUTHENTICATION.md`, `examples/02_oauth_with_auto_refresh.php`, and `examples/08_oauth_complete_flow.php`.

## [2.0.1] - 2025-12-09

### Added

- New `TransformedApiEmployeeGoalDetails` and `TransformedApiEmployeeGoalDetailsGoal` models for Goals API
- New endpoints in `DatasetsApi` for enhanced data querying
- New endpoints in `ApplicantTrackingApi` for improved ATS functionality

### Changed

- Updated API documentation with improved authentication examples
- Improved `Field` and `DataRequest` models with additional properties
- Updated `GoalsApi` with refined endpoint implementations
- Regenerated SDK from latest OpenAPI specifications

### Fixed

- Authentication documentation clarity across all API endpoint docs

## [2.0.0] - 2025-11-28

### Added

- Fluent API client interface for easier configuration and usage
- Convenience methods for accessing commonly used APIs (20+ API classes)
- Secure logging with automatic sensitive data redaction
- OAuth authentication support (recommended)
- OAuth automatic token refresh with `withOAuthRefresh()`
- Token refresh callbacks via `onTokenRefresh()`
- Retry configuration with `withRetries()`
- Configurable retry status codes with `setRetryableStatusCodes()`
- Debug mode with `withDebug()`
- Modern PHP 8.1+ features and type hints
- All public APIs now included (21 API classes covering 100+ endpoints)
- Comprehensive exception hierarchy with specific exception types for each HTTP status code
- Migration guide (MIGRATION.md) with detailed before/after examples
- Six practical migration examples covering common scenarios
- Extensive model classes (160+ data models) with proper type hints
- PHPStan static analysis support
- PHP_CodeSniffer integration for code quality
- Makefile for common development tasks

### Changed

- **BREAKING**: Minimum PHP version requirement increased to 8.1
- **BREAKING**: Namespace changed from `BambooHR\API\` to `BhrSdk\`
- **BREAKING**: Modernized API client architecture with fluent interface (builder pattern)
- **BREAKING**: Method return types changed
- **BREAKING**: Parameter order changes in some methods (e.g., fields before ID)
- Improved error handling and exception types with specific exceptions for each HTTP status code
- Enhanced documentation with comprehensive examples and API endpoint reference
- Updated authentication methods (OAuth now recommended over API keys)
- Better type hints throughout the codebase for improved IDE support

### Deprecated

- Direct configuration object manipulation (use fluent interface instead)
- Old namespace `BambooHR\API\` (use `BhrSdk\` instead)

### Removed

- **BREAKING**: Support for PHP 7.4 and 8.0
- **BREAKING**: Old `BambooAPI` class (replaced by `ApiClient`)
- **BREAKING**: Direct constructor-based configuration
- Legacy exception class `BambooHTTPException` (replaced by specific exception types)

### Fixed

- Improved error messages with detailed debugging information
- Better handling of rate limiting (429) responses
- Consistent response format across all API methods
- Type safety issues with strict typing enabled

### Security

- Automatic masking of sensitive data in logs (API keys, tokens, passwords)
- Improved OAuth token handling

## [1.x.x] - Previous Versions

For changes in version 1.x.x and earlier, please refer to the git commit history.

---

## Version History Links

[Unreleased]: https://github.com/BambooHR/bhr-api-php/compare/v3.0.0...HEAD
[3.0.0]: https://github.com/BambooHR/bhr-api-php/compare/v2.0.2...v3.0.0
[2.0.2]: https://github.com/BambooHR/bhr-api-php/compare/v2.0.1...v2.0.2
[2.0.1]: https://github.com/BambooHR/bhr-api-php/compare/v2.0.0...v2.0.1
[2.0.0]: https://github.com/BambooHR/bhr-api-php/releases/tag/v2.0.0
