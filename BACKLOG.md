# Backlog

Planned work for the theme, highest priority first. Move finished items to `CHANGELOG.md`.

## Bugs

1. **CSP image directive is invalid.** `php/customize_content_security.php` emits `image-src`, which browsers ignore. It should be `img-src`; migrate the saved value too.
2. **CSP rewrite drops `unsafe-inline` / `unsafe-eval`.** Sites that relied on them (inline scripts, Matomo `_paq` handlers) lose functionality after upgrading. Restore the options or move inline scripts to files.
3. **Version numbers disagree.** `style.css` says 0.4, most file headers say 0.5 and `templates/index-work_post.php` says 0.4 with a 2021 copyright. Pick one version and bump it on release.
4. **JavaScript onLoad** (README known issue): needs investigating and a reproducible description. An earlier debugging attempt (2024, never committed) logged around `jQuery(document).ready`, `initiateState()`, the `imagesLoaded` promise and `window.onload` in `js/base.js`; start there. `window.onload` is assigned inside the `ready()` callback, so it can miss the load event if the page has already loaded by then.

## Improvements

5. **Move About content to the database.** Have the About template render `the_content()` (keeping the skills and roles layout) so site content survives theme updates and the repo needs no placeholder text.
6. **Customizer UX for the Content Security Policy** (README known issue).
7. **Matomo settings validation.** Warn when the tracker URL returns 404 instead of silently loading a missing script.
8. **Update "Tested up to"** in `style.css` after testing on the current WordPress release.
9. **Regenerate minified assets** (`base.min.js`, `base.min.css`) from source with a documented command, or drop them.

## Housekeeping

10. **Review the unmerged `copilot/fix-*` branches** on GitHub (tests, linting, CSP UX) and merge or delete each.
11. **Add PHP linting in CI** (`php -l` on PHP 8.3) to catch syntax and removed-function errors.
