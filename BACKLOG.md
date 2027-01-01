# Backlog

Planned work for the theme, highest priority first. Move finished items to `CHANGELOG.md`.

## Bugs

1. **CSP image directive is invalid.** `php/customize_content_security.php` emits `image-src`, which browsers ignore. It should be `img-src`; migrate the saved value too.
2. **CSP rewrite drops `unsafe-inline` / `unsafe-eval`.** Sites that relied on them (inline scripts, Matomo `_paq` handlers) lose functionality after upgrading. Restore the options or move inline scripts to files.
3. **Version numbers disagree.** `style.css` says 0.4, most file headers say 0.5 and `templates/index-work_post.php` says 0.4 with a 2021 copyright. Pick one version and bump it on release.
4. **JavaScript onLoad** (README known issue): needs investigating and a reproducible description. An earlier debugging attempt (2024, never committed) logged around `jQuery(document).ready`, `initiateState()`, the `imagesLoaded` promise and `window.onload` in `js/base.js`; start there. `window.onload` is assigned inside the `ready()` callback, so it can miss the load event if the page has already loaded by then.
5. **Infinite scroll does not work.** `js/base.js` sends `offset` and no `postType`, but `php/ajax.php` reads `offsetPosts` and needs `postType`, so every request returns 404. It did before the access fix too, appending the 404 page to the list. (model: sonnet)
6. **Back button to About or a category page.** When the session starts on one of them, the saved history state does not match the page (`index-about.php` says `single` where the navigation uses `archive`; category pages have no `data-post-id`), so going back shows the 404 page. (model: sonnet)

## Improvements

7. **Move About content to the database.** Have the About template render `the_content()` (keeping the skills and roles layout) so site content survives theme updates and the repo needs no placeholder text.
8. **Customizer UX for the Content Security Policy** (README known issue).
9. **Matomo settings validation.** Warn when the tracker URL returns 404 instead of silently loading a missing script.
10. **Update "Tested up to"** in `style.css` after testing on the current WordPress release.
11. **Regenerate minified assets** (`base.min.js`, `base.min.css`) from source with a documented command, or drop them.

## Housekeeping

12. **Review the unmerged `copilot/fix-*` branches** on GitHub (tests, linting, CSP UX) and merge or delete each.
13. **Add PHP linting in CI** (`php -l` on PHP 8.3) to catch syntax and removed-function errors.
