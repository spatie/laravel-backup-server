# Changelog

All notable changes to `laravel-backup-server` will be documented in this file

## 4.4.2 - 2026-12-07

### What's Changed

* Bump follow-redirects from 1.16.0 to 1.16.1 by @dependabot[bot] in https://github.com/spatie/laravel-backup-server/pull/138
* Bump actions/setup-node from 6 to 7 by @dependabot[bot] in https://github.com/spatie/laravel-backup-server/pull/139
* Bump follow-redirects from 1.16.1 to 1.16.2 by @dependabot[bot] in https://github.com/spatie/laravel-backup-server/pull/140
* Test PHP 8.6 alongside PHP 8.5 by @freekmurze in https://github.com/spatie/laravel-backup-server/pull/141
* correct documentation link in README by @fiammybe in https://github.com/spatie/laravel-backup-server/pull/142
* Fix backup age health check wording by @eugenefvdm in https://github.com/spatie/laravel-backup-server/pull/143

### New Contributors

* @fiammybe made their first contribution in https://github.com/spatie/laravel-backup-server/pull/142

**Full Changelog**: https://github.com/spatie/laravel-backup-server/compare/4.4.1...4.4.2

## 2026-12-03

- Fix backup age health check wording

## 4.4.1 - 2026-10-19

### Maintenance

- Upgrade the development dependency Symfony VarDumper from ^7.2 to ^8.1 (#128).
- Retain Pest ^5.3.3 and its type-coverage plugin ^5.0.3, with PHP ^8.5, Laravel ^13.0, and Testbench ^11.1 as the supported baseline. Older unsupported versions remain excluded.
- No runtime feature or public API changes. This is a maintenance release; support drops are treated as non-breaking under the approved release policy.

### Validation

Both lowest-compatible and stable dependency matrices passed 98 tests and 1,213 assertions, with four existing skips. The matrices exercised Symfony VarDumper 8.1.0 and 8.1.9 with Pest 5.3.3. PHP styling, JavaScript dependency integrity, and post-merge CI passed.

**Full changelog:** https://github.com/spatie/laravel-backup-server/compare/4.4.0...4.4.1

## 4.4.0 - 2026-10-19

### Custom models

You can now extend and configure the Backup, BackupLogItem, Destination, and Source models. Package queries, relationships, backup creation, console logging, and asynchronous deletion honor the configured subclasses.

Thanks to @fabio-ivona for implementing this feature in #131.

### Validation and maintenance

- Added six regression cases covering custom model relationships, foreign keys, global scopes, logging, and deletion, plus configuration documentation.
- Updated development tooling to Pest 5.3.3, its type-coverage plugin 5.0.3, and Pint 1.32.1.
- CI verifies PHP 8.5 / Laravel 13 with lowest-compatible and latest stable dependencies, alongside JavaScript dependency integrity.
- Fixed a disk-size test fixture so it reliably allocates additional storage.

This release requires PHP 8.5 and Laravel 13. Older Laravel support was dropped to align with current testing dependencies.

**Full changelog:** https://github.com/spatie/laravel-backup-server/compare/4.3.3...4.4.0

## 4.3.3 - 2026-10-19

### Fixed

- Update the development dependency brace-expansion from 1.1.16 to 1.1.21, incorporating additional denial-of-service protections (#135).
- Avoid Docker container-name reuse races in the backup and summary integration tests (#137).
- Skip Dependabot auto-merge when the repository has auto-merge disabled.

### Tooling and requirements

- Upgrade to Pest 5.3, its type-coverage plugin 5, and PHPUnit 13 configuration.
- Test PHP 8.5 and Laravel 13 against both lowest and stable dependencies; add pull-request coverage and frozen Yarn lockfile integrity validation.
- Laravel 13 is now required. Laravel 12 support was dropped because its Testbench requires Symfony Process 7, conflicting with Pest 5.3. PHP 8.5 remains the minimum requirement. The documented requirements have been aligned.

Validation: both dependency matrices passed 92 tests and 1,183 assertions, with four pre-existing skips; Yarn dependency validation and PHP styling also passed on the merged commit.

This release does not resolve the separate legacy Laravel Mix / webpack-dev-server security-update conflict.

**Full Changelog**: https://github.com/spatie/laravel-backup-server/compare/4.3.2...4.3.3

## 4.3.2 - 2026-10-15

### Fixed

* Add missing casts to the Destination model, fixing `willBeDeleted()` returning false after a destination is reloaded from the database. Closes #132 via #136.
* Cast destination retention and health settings to integers.

**Compatibility note:** `$destination->status` now returns a `DestinationStatus` enum instead of a string, consistent with the Source and Backup models. Use enum comparisons or `->value` where needed.

This release also includes the previously merged browserslist, js-yaml, compression, and proxy-addr dependency updates.

**Full Changelog**: https://github.com/spatie/laravel-backup-server/compare/4.3.1...4.3.2

## 4.3.1 - 2026-08-17

### What's Changed

* Bump js-yaml from 3.15.0 to 3.15.1 by @dependabot[bot] in https://github.com/spatie/laravel-backup-server/pull/126
* Fix `oldest()` deleting recent backups instead of old ones by @aerni in https://github.com/spatie/laravel-backup-server/pull/127

**Full Changelog**: https://github.com/spatie/laravel-backup-server/compare/4.3.0...4.3.1

## 4.3.0 - 2026-08-07

### What's Changed

* Bump @babel/core from 7.8.3 to 7.29.7 by @dependabot[bot] in https://github.com/spatie/laravel-backup-server/pull/118
* Bump js-yaml from 3.14.2 to 3.15.0 by @dependabot[bot] in https://github.com/spatie/laravel-backup-server/pull/121
* Bump ws from 6.2.3 to 6.2.4 by @dependabot[bot] in https://github.com/spatie/laravel-backup-server/pull/122
* Bump websocket-driver from 0.7.3 to 0.7.5 by @dependabot[bot] in https://github.com/spatie/laravel-backup-server/pull/123
* Bump brace-expansion from 1.1.11 to 1.1.16 by @dependabot[bot] in https://github.com/spatie/laravel-backup-server/pull/124
* Allow naming a source's backup directory by @aerni in https://github.com/spatie/laravel-backup-server/pull/125

### New Contributors

* @aerni made their first contribution in https://github.com/spatie/laravel-backup-server/pull/125

**Full Changelog**: https://github.com/spatie/laravel-backup-server/compare/4.2.1...4.3.0

## 4.2.1 - 2026-05-11

### What's Changed

* Bump dependabot/fetch-metadata from 2.5.0 to 3.0.0 by @dependabot[bot] in https://github.com/spatie/laravel-backup-server/pull/110
* Bump lodash from 4.17.23 to 4.18.1 by @dependabot[bot] in https://github.com/spatie/laravel-backup-server/pull/112
* Bump picomatch from 2.2.1 to 2.3.2 by @dependabot[bot] in https://github.com/spatie/laravel-backup-server/pull/113
* Bump follow-redirects from 1.15.6 to 1.16.0 by @dependabot[bot] in https://github.com/spatie/laravel-backup-server/pull/114
* Bump dependabot/fetch-metadata from 3.0.0 to 3.1.0 by @dependabot[bot] in https://github.com/spatie/laravel-backup-server/pull/115
* Update orchestra/testbench requirement from ^10.0 to ^11.1 by @dependabot[bot] in https://github.com/spatie/laravel-backup-server/pull/116

**Full Changelog**: https://github.com/spatie/laravel-backup-server/compare/4.2.0...4.2.1

## 4.2.0 - 2026-03-25

### What's Changed

* Add Laravel 13 support by @eugenefvdm in https://github.com/spatie/laravel-backup-server/pull/109

**Full Changelog**: https://github.com/spatie/laravel-backup-server/compare/4.1.3...4.2.0

## 4.1.3 - 2025-11-28

### What's Changed

* Bump sha.js from 2.4.11 to 2.4.12 by @dependabot[bot] in https://github.com/spatie/laravel-backup-server/pull/97
* Bump cipher-base from 1.0.4 to 1.0.6 by @dependabot[bot] in https://github.com/spatie/laravel-backup-server/pull/98
* Update issue template by @AlexVanderbist in https://github.com/spatie/laravel-backup-server/pull/99
* Fix typo by @fabio-ivona in https://github.com/spatie/laravel-backup-server/pull/100
* Bump js-yaml from 3.13.1 to 3.14.2 by @dependabot[bot] in https://github.com/spatie/laravel-backup-server/pull/103
* Added Symfony 8 support to all symfony/* packages. by @thecaliskan in https://github.com/spatie/laravel-backup-server/pull/104
* Bump stefanzweifel/git-auto-commit-action from 6 to 7 by @dependabot[bot] in https://github.com/spatie/laravel-backup-server/pull/102

### New Contributors

* @thecaliskan made their first contribution in https://github.com/spatie/laravel-backup-server/pull/104

**Full Changelog**: https://github.com/spatie/laravel-backup-server/compare/4.1.2...4.1.3

## 4.1.2 - 2025-09-05

### What's Changed

* Bump dependabot/fetch-metadata from 2.3.0 to 2.4.0 by @dependabot[bot] in https://github.com/spatie/laravel-backup-server/pull/90
* Bump pbkdf2 from 3.0.17 to 3.1.3 by @dependabot[bot] in https://github.com/spatie/laravel-backup-server/pull/91
* Bump aglipanci/laravel-pint-action from 2.5 to 2.6 by @dependabot[bot] in https://github.com/spatie/laravel-backup-server/pull/94
* Fix --progress flag in rsync command by @fabio-ivona in https://github.com/spatie/laravel-backup-server/pull/96
* Bump actions/checkout from 4 to 5 by @dependabot[bot] in https://github.com/spatie/laravel-backup-server/pull/95
* Bump stefanzweifel/git-auto-commit-action from 5 to 6 by @dependabot[bot] in https://github.com/spatie/laravel-backup-server/pull/93
* Update rector/rector requirement from ^1.1 to ^2.1 by @dependabot[bot] in https://github.com/spatie/laravel-backup-server/pull/92

### New Contributors

* @fabio-ivona made their first contribution in https://github.com/spatie/laravel-backup-server/pull/96

**Full Changelog**: https://github.com/spatie/laravel-backup-server/compare/4.1.1...4.1.2

## 4.1.1 - 2025-04-25

### What's Changed

* Refactor status() method for clarity and better inheritance support by @Ayoub-Mabrouk in https://github.com/spatie/laravel-backup-server/pull/88

### New Contributors

* @Ayoub-Mabrouk made their first contribution in https://github.com/spatie/laravel-backup-server/pull/88

**Full Changelog**: https://github.com/spatie/laravel-backup-server/compare/4.1.0...4.1.1

## 4.1.0 - 2025-04-08

### What's Changed

* Bump aglipanci/laravel-pint-action from 2.4 to 2.5 by @dependabot in https://github.com/spatie/laravel-backup-server/pull/85
* Bump elliptic from 6.6.0 to 6.6.1 by @dependabot in https://github.com/spatie/laravel-backup-server/pull/86
* Laravel 12 by @adrum in https://github.com/spatie/laravel-backup-server/pull/87

### New Contributors

* @adrum made their first contribution in https://github.com/spatie/laravel-backup-server/pull/87

**Full Changelog**: https://github.com/spatie/laravel-backup-server/compare/4.0.2...4.1.0

## 4.0.2 - 2025-02-05

### What's Changed

* Bump dependabot/fetch-metadata from 2.2.0 to 2.3.0 by @dependabot in https://github.com/spatie/laravel-backup-server/pull/83
* #82 issue fixed - type error by @SignetPlanet in https://github.com/spatie/laravel-backup-server/pull/84

### New Contributors

* @SignetPlanet made their first contribution in https://github.com/spatie/laravel-backup-server/pull/84

**Full Changelog**: https://github.com/spatie/laravel-backup-server/compare/4.0.1...4.0.2

## 4.0.1 - 2025-01-30

- add license

**Full Changelog**: https://github.com/spatie/laravel-backup-server/compare/4.0.0...4.0.1

## 4.0.0 - 2025-01-27

### What's Changed

* v4: Pause notifications by @Nielsvanpach in https://github.com/spatie/laravel-backup-server/pull/78
* V4 release by @Nielsvanpach in https://github.com/spatie/laravel-backup-server/pull/77
* Change internal links from /v1/ to /v3/ by @juukie in https://github.com/spatie/laravel-backup-server/pull/73

### New Contributors

* @juukie made their first contribution in https://github.com/spatie/laravel-backup-server/pull/73

**Full Changelog**: https://github.com/spatie/laravel-backup-server/compare/3.3.0...4.0.0

## 3.3.0 - 2024-06-12

### What's Changed

* introduce Dependabot by @Nielsvanpach in https://github.com/spatie/laravel-backup-server/pull/63
* Update github actions + run Pint by @Nielsvanpach in https://github.com/spatie/laravel-backup-server/pull/67
* Skeleton changes by @Nielsvanpach in https://github.com/spatie/laravel-backup-server/pull/68
* Migrate to PestPHP by @Nielsvanpach in https://github.com/spatie/laravel-backup-server/pull/69

**Full Changelog**: https://github.com/spatie/laravel-backup-server/compare/3.2.0...3.3.0

## 3.2.0 - 2024-03-15

### What's Changed

* Support Laravel 11
* Bump follow-redirects from 1.14.8 to 1.15.4 by @dependabot in https://github.com/spatie/laravel-backup-server/pull/55
* Bump browserify-sign from 4.0.4 to 4.2.2 by @dependabot in https://github.com/spatie/laravel-backup-server/pull/54
* Bump @babel/traverse from 7.8.3 to 7.23.2 by @dependabot in https://github.com/spatie/laravel-backup-server/pull/53
* Fix some problems by @mozex in https://github.com/spatie/laravel-backup-server/pull/58
* Bump follow-redirects from 1.15.4 to 1.15.6 by @dependabot in https://github.com/spatie/laravel-backup-server/pull/60
* Bump ip from 1.1.5 to 1.1.9 by @dependabot in https://github.com/spatie/laravel-backup-server/pull/59

### New Contributors

* @mozex made their first contribution in https://github.com/spatie/laravel-backup-server/pull/58

**Full Changelog**: https://github.com/spatie/laravel-backup-server/compare/3.1.3...3.2.0

## 3.1.3 - 2024-03-15

### What's Changed

* Bump semver from 5.7.1 to 5.7.2 by @dependabot in https://github.com/spatie/laravel-backup-server/pull/52
* Fix empty path error for Backup model by @kostamilorava in https://github.com/spatie/laravel-backup-server/pull/57

### New Contributors

* @kostamilorava made their first contribution in https://github.com/spatie/laravel-backup-server/pull/57

**Full Changelog**: https://github.com/spatie/laravel-backup-server/compare/3.1.2...3.1.3

## 3.1.2 - 2023-04-07

- support Laravel 10

## 3.1.1 - 2023-02-24

### What's Changed

- Bump json5 from 1.0.1 to 1.0.2 by @dependabot in https://github.com/spatie/laravel-backup-server/pull/44
- Bump express from 4.17.1 to 4.18.2 by @dependabot in https://github.com/spatie/laravel-backup-server/pull/43
- Bump decode-uri-component from 0.2.0 to 0.2.2 by @dependabot in https://github.com/spatie/laravel-backup-server/pull/42
- Bump minimatch from 3.0.4 to 3.1.2 by @dependabot in https://github.com/spatie/laravel-backup-server/pull/47
- Bump async from 2.6.3 to 2.6.4 by @dependabot in https://github.com/spatie/laravel-backup-server/pull/40
- Bump eventsource from 1.0.7 to 1.1.1 by @dependabot in https://github.com/spatie/laravel-backup-server/pull/39
- Allow timeout for backup collection size calculation to be configurable by @Harrisonbro in https://github.com/spatie/laravel-backup-server/pull/48

**Full Changelog**: https://github.com/spatie/laravel-backup-server/compare/3.1.0...3.1.1

## 3.1.0 - 2023-02-19

### What's Changed

- Allow timeout for backup size calculation to be configurable by @Harrisonbro in https://github.com/spatie/laravel-backup-server/pull/45

### New Contributors

- @Harrisonbro made their first contribution in https://github.com/spatie/laravel-backup-server/pull/45

**Full Changelog**: https://github.com/spatie/laravel-backup-server/compare/3.0.0...3.1.0

## 3.0.0 - 2022-04-01

- add support for Laravel 9

## 2.0.1 - 2021-07-26

- increase disk usage command timeout (#21)

## 2.0.0 - 2020-12-02

- use a cron expression to determine backup time
- drop support for PHP 7

## 1.0.5 - 2020-10-24

- remove dead code

## 1.0.4 - 2020-10-23

- remove `viewMailcoach` authorization gate
- rename `used_storage` in the `backup-server:list` command

## 1.0.3 - 2020-10-22

- fix sorting on `youngest_backup_size `, `backup_size ` and `used_storage` in the `backup-server:list` command (#10)

## 1.0.2 - 2020-10-22

- allow more fields to be sorted in `backup-server:list` command (#9)

## 1.0.1 - 2020-10-22

- add possibility to sort sources in `backup-server:list` command (#7)

## 1.0.0 - 2020-10-21

- initial release
