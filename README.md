# Waldrum

Monorepo for the Waldrum ecosystem of independent Laravel packages.

## Package roadmap

- `wurzel` — ecosystem contracts;
- `stamm` — shared runtime;
- `rudel` — users;
- `eule` — events and email;
- `nest` — files;
- `luchs` — images;
- `hain` — pages;
- `wabe` — info boxes;
- `krone` — galleries;
- `eichel` — backups.

## Requirements

- PHP `^8.2`;
- Composer `^2`.

## Structure

Packages live in `packages/*` and are loaded by the root `composer.json` through path repositories. Install development dependencies with `composer install`.

Individual packages will be published to Packagist after being split into separate repositories.

## Conventions

- README files and code comments are written in English.
- User-facing messages must use Laravel translation keys.