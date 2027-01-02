# Testing and regression

> **Changed for 2.0.2 (2026-12-23), local and not released yet. Where the text below differs, this note is right.**
> **2026-12-24, final code of 2.0.2 (newest results):**
> - Harness against the code before the last fixes: saved HTML identical, 0 computed styles and 0 of 123 screenshots changed.
> - `security.php` 541 of 541; PHPCS 0 errors.
> - Classic saves in the browser, WordPress 7.2: same stored data as 2.0.1 for 5 templates; also beside Whols + WooCommerce, WP ULike, Events Shortcodes and Blueocean (demo-2 and demo-5). WordPress 6.5: same as 2.0.1.
> - 106 plugins that bundle Codestar, each beside 2.0.1 and 2.0.2 (edit screen and one other admin page, HTTP only, not saved): none worse than 2.0.1.
> - Real Chrome 80: 10 templates and themes, 0 differences from 2.0.1.
> - After the last fixes: harness again 0 computed styles and 0 screenshots changed, HTML identical, notices differ only in line numbers; `security.php` 541 of 541; PHPCS 0.
> - The nine plugins with an incomplete Codestar: 244 fields, and the same saved data as with this plugin alone.
> - 60 plans saved completely in Chromium and Firefox. In WebKit only the packing script was tested on a plain form; the WordPress screen did not finish in the test tool.
> - Real PHP 7.2.34 with WordPress 6.5.15: all PHP files lint, 12 pages load, classic saves for 4 templates, demo-2 data equal to 2.0.1.
> - Autoptimize with WP Super Cache: 21 page loads styled. Kadence Blocks 3.9.5 row with shortcode and with block: styled.
> - Not tested: Divi and other paid plugins, PHP 7.3.
> Results for 2.0.2 (released commit against the new code):
> - Harness: see the last line. `google_font` has no file any more and there is no page query, so `render.php` uses the filter and follows the alias. A production build writes `90deg` for `to right` and `0px` for a hidden gradient stop: same pixels.
> - WordPress 7.2/PHP 8.2 and 6.5/PHP 7.4, logged in: classic screens of 5 templates (74 fields, same values, same saved data), computed editor styles of 5 themes (same), front end (same on 7.2).
> - Clicked in the editor: add, duplicate, remove, change theme, typography, save. Same in both versions.
> - Which styles load where: block theme and classic theme, page without a table, synced pattern, meta, late table.
> - Real Pro beside it: both stay active, no error. Plugin Check: 0 errors without `inc/csf` (its own domain `csf` gives 164).
> **Lesson: always run the classic screens on the oldest supported WordPress too.** Phase 1 compared them only on the newest and missed the lost `checked` (07). Measure the editor only after fonts and styles have settled.
> Not tested: drag sorting, page builders, RTL, PHP 7.2 itself.
> - **2026-12-24, after the style and Settings fixes:** in-place update 2.0.1 to 2.0.2 on a disposable WordPress 7.2 site: posts and meta identical, option set on the first request, 36 of 36 pages identical to 2.0.1 on the first visit (REST, footer, 4 strengths of custom CSS, all templates at 3 widths); removed styles stay removed, as in 2.0.1. Harness: 0 of 123 screenshots, saved HTML identical. `security.php` 444 of 444, PHPCS 0 errors.
> - Harness, final code: 0 of 123 screenshots changed, no HTML change except whitespace and quote style, 36 computed values that are the gradient spelling above. `security.php` 444 of 444, PHPCS 0 errors.

## Automated: `regression/run.sh`
```bash
bash .claude/regression/run.sh /path/before              # before the change
bash .claude/regression/run.sh /path/after /path/before  # after, with comparison
```
Takes about 20 seconds. Needs the Local site running (id `_wIVAn_es`, override with `LOCAL_SITE_ID`), `node_modules`, Playwright's headless Chromium, and Python with Pillow. Write output outside the plugin folder.

- `render.php` (CLI only) renders 31 fixtures through the real WordPress. **It writes nothing to the database**: the plugin is made active in memory and classic meta is injected with a filter. It loads only this plugin, with the site's current theme.
- `browser.cjs` takes 123 screenshots at 1280, 800 and 390px, saves computed styles, compares editor CSS with frontend CSS (`parity.json`), and classic tables under three stylesheet sets (`legacy-css.json`: `v101`, shortcode only, `blockcss`).
- `compare.py` and `run.sh` list changed HTML, PHP notices, computed styles and screenshots, and exit with 1 if anything changed. Text width rounding up to 0.05px and faint anti-aliasing differences are ignored.
- "RUN NOT VALID" means a font or stylesheet did not load: run it again.
- Transitions are switched off while measuring.

It tests what is in **`build/`**, so build first after changing `src/`. The editor CSS is taken from `src/`.

To compare HTML with the stored release baseline: `diff -r .claude/regression/baseline-2.0.1/fragments <dir>/fragments`. Update that folder only when a visible change was approved.

## Security: `regression/security.php`
Same `php.ini` as the harness, about 5 seconds, writes nothing. 541 checks: 15 attack values in every style field of the 5 themes, HTML in text fields, and which user sees a table in each post status through the shortcode, `tableId` and `id`. Run it after touching `render.php`, `render-helpers.php` or the shortcode.

`src/utils/cleanCSSValues.js` and `includes/render-helpers.php` hold the same rules: change both together.

## Results on 2026-12-23
| Check | Result |
|---|---|
| 31 fixtures render | no fatal errors; notices only for issues 15 and 17 |
| Two more runs, at the same time, compared with a first | no changes in HTML, notices, computed styles or 123 screenshots |
| Deliberately altered result (one font size, one 10px square) | both detected |
| `block-untouched` = `block-default-demo-1`; `id` attribute = shortcode | identical |
| JS and PHP default styles | 0 differences |
| `src` and `build`: `render.php`, `block.json` | identical |
| Working and committed `view.css` | same rules, only whitespace differs |
| Editor CSS and frontend CSS | differ in 38 fixture and width combinations (issues 2, 4, 5, 7, 11). The two `edge-numeric-columns` style differences are not real: the harness passes the invalid value straight to the editor code |

## Phase 1 results (2026-12-23)
- Harness: 0 computed style changes, 0 of 123 screenshots changed. HTML differs only in quote style in the two table-id fixtures. PHP notices: Codestar's deprecations are gone from the front end, no new ones.
- `security.php`: 444 checks, 0 failed. PHPCS: 0 errors (was 166), 1 old warning.
- Logged in, on disposable WordPress sites (`@wp-playground/cli`), 2.0.1 against the new code: classic screen of all 5 templates (74 fields each, same values and visibility, same saved `_bpptable_`), block editor of all 5 themes (valid, same computed styles and sidebar texts), list table copy button, dashboard. Also WordPress 6.5 with PHP 7.4 (theme 1 only), with core's `plugin.php` loaded by hand because of issue 16.
- Visible differences: the Our Plugins button is gone; Codestar's copy, close and tick icons are drawn slightly differently (Font Awesome 7, local instead of a CDN).
- Front page heights vary by 1px between runs of the same code there (remote fonts); the HTML is identical.
- Another product's full Codestar next to this plugin (loaded as plugin, by the theme, or late): both keep all their settings.
- Not tested: clicking every editor control, add/sort/remove of plans, page builders, real Pro next to it, RTL, PHP 7.2 at run time (syntax rules only).

## Checklist fixes (2027-01-02)
Isolated WordPress 7.2 sites (PHP 8.2, SQLite) with the same content: 2.0.1, the build before the fixes, the new build; each as old site and as new site.
- Old site, 38 pages at 1440, 900 and 390px: 112 of 114 pictures identical, HTML identical. The other 2 differ by 1 to 3 pixels between two runs of one build as well.
- Table list, 5 classic screens, menu order, block editor of 14 old posts, sidebar: identical. Saving all 5 classic tables stores the same data with both builds.
- 24 popups of the Style tab (gradient, shadow, typography, colour) used with Immer 10 and 11: same saved values.
- New site: only blocks with a saved gradient, decoration or tablet or phone size change.
- `security.php` 541 of 541, PHPCS 0 errors, ESLint 0 errors, Plugin Check 0 errors (only the known prefix warnings of `render.php`).
- WordPress 6.5 with PHP 8.2: classic screen, dashboard, block editor and page load without errors. Network: a new site gets `bppt_load_styles_everywhere` 0.
- Not tested: PHP 7.2 to 8.1 at run time (syntax rules only), page builders, RTL, real Pro next to it.
- A site without `bppt_page_wide_styles` counts as new, the development site too. There `run.sh` shows the gradient and size fixtures as changed.

## Not covered: check by hand while logged in
- **Block editor:** insert the block, change each control in 09, switch theme and back, device preview, sort, duplicate and remove plans, save, reload: no "invalid content" message and the same values.
- **Old post:** open and save without editing; the block comment in `post_content` must not change.
- **Classic screen:** open an old table, save without changes, compare `_bpptable_` before and after. Test every template and dependent field.
- **List table** copy button, dashboard routes, activation redirect.
- Page builders, classic themes, other WordPress and PHP versions, RTL.
- Hover states and transitions (only the CSS is compared).
