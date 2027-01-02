# Known issues (2.0.1)

> **Security and clean-up pass, 2026-12-29 (proposal, waits for the owner's approval). Where the text below differs, this note is right.**
> Fixed: saved values of a wrong type stopped PHP 8 (`bppt_clean_plan()`, `bppt_clean_classic_plans()`, `bppt_drop_wrong_style_types()`; `src/utils/cleanAttributes.js` in the editor); `javascript:` button addresses in the editor (`src/utils/safeHref.js`).
> Not fixed, because saved tables may use it: a style value may contain an unquoted `url()` of another server (SEC-4). `ClipBoard.js` stays: a site can force the block editor for tables with the `use_block_editor_for_post` filter.
> Also not fixed, because the editor preview would change by a few pixels: with "Load Google Fonts" on, the block editor requests the four included fonts from Google too (PRV-3).
> `bppt_load_before_codestar_owner()` runs only for users with `manage_options`.
> Not fixed, because users would see it: issue 5 (gradients) and the rest of the list below.


> **Changed for 2.0.2 (2026-12-23), local and not released yet. Where the text below differs, this note is right.**
> Fixed: 13 (assets and fonts on every page), 14 (Checking Notice), 16 (fatal on WordPress 6.5 to 6.7), 23 (unused files, except `ClipBoard.js`). The visible layout issues are NOT fixed; they need the owner's permission.
> Side effect to know: on WordPress 6.5 the old `google_font` link loaded only its last family (Rubik). Pages with only a shortcode in a block theme showed Arial there and now show the intended Lato, Poppins or Roboto. WordPress 7.2 is not affected.

## Found in the 2.0.2 tests, fixed 2026-12-24 (local, not released)
All fixed in the plugin's own code; the framework in `inc/csf` was not edited for this.
- **Other plugins with Codestar** (Whols deleted `_bpptable_` on save; no settings panel beside WP ULike and Events Shortcodes; wp-admin fatal beside five tiny plugins): our copy now loads at plugin load, as in 2.0.1, but only on classic table edit screens and saves. See `includes/classic-editor.php`.
- If another copy still wins and lacks our fields, the screen shows a note and nothing is saved. An empty form never deletes a saved table.
- WordPress 6.5 dropping `checked`, and the lost trailing backslash on 6.5 to 6.9: handled by a `pre_kses` filter. Saves also pass with the unmodified field files of `bpl-codestar` v2.3.1-bpl.2, so a later sync does not bring the data loss back.
- Edits on a screen opened before the update are saved (old nonce action accepted).
- Plan heading after clearing the name, browsers without `:where()`, unquoted `url()` in hand-written block styles, and a site's own `bpricing` translations work as in 2.0.1.
- Tables fetched through REST by visitors turn on site-wide styles; a failed Settings save shows a message.
- Beside nine tiny plugins with an incomplete Codestar the panel was missing (also in 2.0.1). `bppt_load_before_codestar_owner()` now moves this plugin just before that plugin in `active_plugins` and opens the screen again. Only these sites are touched.
- Tables with more fields than `max_input_vars` lost plans on save (also in 2.0.1: 60 plans became 11). `bppt_pack_large_form()` sends them as one JSON field and `bppt_unpack_large_form()` restores it. Smaller forms are sent as before. Needs the `formdata` event (Safari 15, Chrome 77, Firefox 72); older browsers behave as in 2.0.1.
- On a new site, a table fetched through REST or Ajax by a visitor brings its styles along (`bppt_fetched_table_styles()`, after the table).

Still open:
- On that first visit only, a fetched template 2 table can sit left instead of centred (cascade order).
- `scroll-to-up` (bundles Codestar 1.x) gives HTTP 500 on the classic table screen, in 2.0.1 too: it passes arrays to `CSF_Options::instance()`. Not fixable from here.
- `wp-video-baker` HTTP 500 is its own error when Google's font API gives no answer; with an answer the panel works.
- Unstyled pages beside Autoptimize: all stylesheets of the site are missing, not only ours, when several pages are requested in parallel right after its cache is cleared. Same with 2.0.1 (8 of 30 pages). Not our bug.
- Quoted `url("...")` was already broken in 2.0.1. The visible layout issues below need the owner's decision.

Verified on 2026-12-23 by rendering (R) or by reading the code (C). **Do not fix any of these without permission.** Items marked ⚠ change what existing visitors see.

## WordPress.org checklist, fixed 2027-01-02 (version stays 2.0.2)
"Old site" = option `bppt_page_wide_styles` is set (updated from 2.0.1 or older). `BPPTPricingTable::bppt_keeps_old_look()` reads it.
- **REST:** `BPPT_REST_Tables_Controller` lets only users with `edit_posts` list or read tables (visitor 401, subscriber 403). Tables in a page are not affected.
- **Settings that had no effect (issues 5 and 6 below):** card and button gradients, text decoration, tablet and phone text sizes are printed on **new sites only**. Old sites keep their look; `add_filter( 'bppt_print_all_settings', '__return_true' )` switches it on. The editor follows `window.bpptPrintsAllSettings`.
- **Incomplete Codestar of another plugin:** the order of active plugins changes only after an administrator presses the button in the notice, no longer by itself.
- **Footer text** goes through `wp_kses`. **`align`** has an `enum` in `block.json`; an unknown value falls back to `wide`.
- **Activation redirect** waits for an administrator; Ajax calls and other users no longer use it up.
- **Second copy:** the copy that loads second stops. Open: 2.0.1 loading **after** this version still fails in its own code. WordPress sorts `my-pricing-table-*` folders first, so this needs an unusual order.
- **Network:** a site added to a network with this plugin network-active counts as new.
- **Editor styles** come from disk (`pre_http_request`); each opened editor made five requests to the server itself.
- **Smooth scrolling** is gone from `public/css/pricing-table-4.css` and `-5.css`; `up-to-2.0.1/` keeps it.
- Panel and dashboard texts are translatable; the English text is the same.

Left as it is, because old users would see a change. Needs a decision of the owner:
- Old sites that use the block keep "Load Google Fonts" on for the editor.
- Old sites keep the page-wide 2.0.1 styles.
- The Codestar language files stay: 2.0.1 ships and loads them.
- `menu_position` stays 20.

## Affects existing users
1. ⚠ **Block CSS changes the layout of classic tables (R).** `view.css` styles the same class names as the classic templates. When it loads on a page with a classic table:
   | Template | Without | With `view.css` |
   |---|---|---|
   | demo-2, 1280px | 3 cards of 342px | 1 card per row, 1200px wide |
   | demo-3, 1280px | 3 cards of 360px | 1 card per row, 1200px wide |
   | demo-1 | cards 280px, no shadow | cards about 195px, shadow, extra padding |
   | demo-4, 5 tablet | cards 300px, 270px | cards 267px, 237px |

   It loads when: the page also contains the block; a block uses `tableId`; or block styles are not loaded on demand (simulated here with the core filters; typical for classic themes on older WordPress). It does not load on a block theme page with only a shortcode. In 1.0.1 this sheet did not exist, so this is a regression from 2.0.0.
2. ⚠ **Tablet and mobile font sizes do not work on the frontend (R).** The media query rules use weaker selectors (`.UID h3`) and come before the desktop rule, which is also `!important`. Example, theme 2 price on mobile: 69px on the site, 38px in the editor CSS.
3. ⚠ **Default block layout overflows sideways (R).** With the page's content at full viewport width: theme 2 +39px, theme 3 +20px, theme 4 +60px, theme 5 +10px on tablet and mobile; theme 4 +20px on desktop. Cause: `width: 100%` plus card margin or padding. Actual overflow depends on the site theme's padding.
4. ⚠ **Side margins of cards differ (R).** The frontend applies the left and right `cardMargin` in themes 2 to 5; the editor CSS resets them to 0.
5. (New sites: gradients fixed, see above.) ⚠ **Gradient and image backgrounds (R).** A gradient is ignored on the frontend if a solid colour is also stored, which is normal for the card background. An image background never shows on the frontend. Both show in the editor.
6. (New sites: fixed, see above.) ⚠ **Button gradient does nothing, in the editor or on the frontend (R).** The badge gradient is supported (C).
7. ⚠ **Partly saved style objects lose their defaults on the frontend (R).** PHP merges shallowly, the editor deeply. Example: only a top padding saved for the button gives `3px 0 0` instead of `3px 30px 10px`.
8. ⚠ **Empty button text (R/C):** the frontend shows an empty button, the editor shows "Choose Plan".
9. ⚠ **Fonts chosen in Typography are not loaded on the frontend (C).** Only Lato, Poppins, Roboto and Rubik are, in a few weights.
10. ⚠ Classic demo-3 ignores its colour scheme (R).
11. ⚠ In theme 4 the feature typography differs between editor CSS and frontend: size and line height are weaker in the editor (R).
12. ⚠ Classic demo-5 titles are capitalised with 1px letter spacing instead of uppercase, because the demo-3 sheet now loads everywhere (R). Regression from 2.0.0.
13. All sheets and Google Fonts load on every page; generic selectors can collide with themes (R). Google Fonts also has privacy implications.

## Errors and robustness
14. "Checking Notice" is shown to all admins on the Plugins screen (C).
15. PHP warnings: classic demo-3 plan without features (undefined key and `foreach` on null, class-bpptPricingTable.php:252); table without `pricing_table` (line 143) (R).
16. **`is_plugin_active()` on `init` is fatal on the front end of WordPress 6.5 to 6.7 (R: 2.0.1 gives "critical error" on a clean 6.5).** Core loads that file on the front end from 6.8 on. Planned in Phase 4 (STD-3).
17. Deprecated dynamic properties in Codestar on PHP 8.2 (R).
18. Default card shadows use numbers without a unit, so the inline `box-shadow` is invalid and the stylesheet's shadow applies (R). Adding units would remove theme 4's second shadow.
19. `block.json` version is still 2.0.0, so browsers may keep a cached `view.css` after an update (C).
20. **Fixed for 2.0.2 (Phase 1).** Global style values are not all sanitized for CSS: `bppt_get_box_css` and `bppt_get_shadow_css` print values without their own escaping; box values are escaped where printed, shadow values are not (C). Attributes can be set by anyone who can edit posts.
21. **PHPCS part fixed for 2.0.2 (Phase 1).** PHPCS reports 166 unescaped outputs in `src/render.php`; Plugin Check fails too. CI is red for these reasons.
22. Translations do not load: wrong path and a text domain that differs from the slug (C).

## Housekeeping
23. Unused: `inc/admin/`, `ClipBoard.js` in practice, `src/admin/Components/Welcome.js`, `pricingInfo`, `$cols_class` for themes 1 to 3.
24. Two release zips are committed. `my-pricing-table.zip` contains a full `.git` folder (its config holds no credentials).
25. The deal page expired on 2026-12-07; its code remains.
26. The readme says any currency can be used. That is true for the block; classic tables offer 5.
