# Changelog

Notable changes to this theme. The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/). Releases before this file existed are grouped by date from the git history.

## [Unreleased]

### Added
- `CLAUDE.md`, `CHANGELOG.md` and `BACKLOG.md`.
- `backups/` ignored for local-only snapshots, dumps and credentials (replaces the earlier `archive/` entry).

### Fixed
- Translations no longer load before `init`: CSP settings and the work meta groups are built lazily, removing the WordPress 6.7+ "textdomain loaded too early" notice.
- Undefined `$thelist` warning in `custom_the_category` on PHP 8.

## 2026-07

### Changed
- Slide image URLs are reduced to their path, so images load on test and staging hosts.
- README reorganised.

### Added
- `*.code-workspace` ignored.

## 2024-10

### Added
- Known issues section in the README.

## 2024-03

### Changed
- Content Security Policy settings rebuilt as a data-driven list, adding font and image sources. The unsafe-inline and unsafe-eval options were removed.
- Admin scripts and styles for the work post type load from one hook, keyed on the current screen.

### Fixed
- Presentation groups were drawn from the product list.
- Undefined variable warning in the work index.
- PHP 8 crash from the removed `create_function` in `functions.php`.

## 2022-02

### Added
- Shortlink filter.
- Blog category elements and a call-to-action link to refresh the page.

### Changed
- Loading screen animation, example content, README and tips updated; tested up to WordPress 5.9.

### Fixed
- Slide height parsing in `adjustSlideHeight`.

## 2021-12

### Added
- Content Security Policy section in the Customizer.
- Translation support.
- Pagination links and styles for paginated posts.

### Changed
- Matomo tracking moved to the `wp_footer` hook.

## 2021-09 — 0.5

### Changed
- Version 0.5, with updated password form and blockquote styles and recommended plug-ins.
