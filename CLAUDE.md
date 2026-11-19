# Portfolio Theme

A classic (PHP template) WordPress theme for a portfolio site: work and blog custom post types, an About page template, and Customizer settings for SEO keywords, Matomo analytics, showcase animations and a Content Security Policy.

## Layout

- `functions.php` — theme bootstrap; `require_once`s every file in `php/`.
- `php/` — one feature per file: custom post types (`post-type-work.php`, `post-type-blog.php`), Customizer sections (`customize_*.php`), filters (`custom_*.php`), admin tweaks (`admin_*.php`) and the AJAX loader (`ajax.php`).
- Top-level `*.php` (`index.php`, `page.php`, `single-work.php`, …) are thin WordPress entry points that call `get_template_part( 'templates/index', … )`.
- `templates/` — the markup for each view. `pages/` — selectable page templates (About, Copyrights).
- `js/base.js` drives the single-page navigation and slides; `base.min.js` / `base.min.css` are committed minified copies and must be regenerated when the source changes.
- `css/`, `fonts/`, `img/` — static assets.

## Conventions

- Every PHP/JS file starts with the `@package` / `@version` / `@copyright` docblock; keep it when editing.
- Strings shown to users go through `__( '…', 'portfoliotheme' )`. Never call `__()` at file scope: WordPress 6.7+ warns when translations load before `init`, so build translated arrays inside a function or an `init` hook (see `get_content_security_settings()` and `build_work_meta_groups()`).
- Target PHP 8.x: initialise variables before appending to them and avoid removed functions such as `create_function`.
- Theme settings live in `theme_mods`; renaming a setting key orphans the saved value on existing sites.
- `templates/index-about.php` holds placeholder text on purpose. Real About content belongs on the site, not in this public repo.

## Repository rules

- `backups/` is git-ignored and holds local-only material: production snapshots, SQL dumps and credentials. Never commit or deploy it.
- Deploy with `git archive HEAD` (it skips ignored files). Do not copy the working folder to a server, or `backups/` goes with it.
- Commits are small, technical and incremental, with no trailers. Use the repo-local identity (`PhilipLeiva`, GitHub noreply email); never commit a real name or personal email.
- Record user-visible changes in `CHANGELOG.md` and planned work in `BACKLOG.md`.

## Checking changes

There is no build or test suite. Lint PHP with `php -l` (PHP 8.3, the production version), then load the home, About, a work item and a blog post in a local WordPress install and check the PHP error log and browser console.
