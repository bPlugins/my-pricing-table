# Project overview

> **Changed for 2.0.2 (2026-12-23), local and not released yet. Where the text below differs, this note is right.**
> Version 2.0.2 everywhere. Text domain `my-pricing-table`. Requires WP 6.5 and PHP 7.2 in both the header and the readme.
> The Deal page is gone. The plugin no longer deactivates Pro; both can be active.

| | |
|---|---|
| Name / slug | My Pricing Table / `my-pricing-table` |
| Version | 2.0.1 (`pricing-table.php`, readme stable tag). `package.json` and `src/block.json` still say 2.0.0 |
| Text domain | `bpricing` (differs from the slug) |
| Requires | Header: WP 5.2, PHP 7.2. readme.txt: WP 6.5, PHP 7.1. They disagree; WordPress.org shows the header values |
| Published on WordPress.org | 1.0.0, 1.0.1, 2.0.0, 2.0.1 |
| Constants | `BPPT_PLUGIN_DIR` (a **URL**, despite the name), `BPPT_PLUGIN_PATH`, `BPPT_PLUGIN_VERSION` |

## Features
- Classic tables: 5 templates, colour schemes per template, 5 currencies, badge (template 1 only), feature on/off (templates 4 and 5), shortcode `[bp-table id=N]`. See 04 and 05.
- Block `bppt/pricing-table`: the same 5 designs with responsive columns and gaps, per-theme styling, per-plan colour overrides, badge in all themes. See 09 and 10.
- React dashboard ("Help And Demo") and a time-limited Black Friday page. See 06.

## Free and pro
There is **no pro code, licence check or locked option in this plugin**. Everything is available to every user. The "pro" is a separate product, Pricing Table Block (`b-pricing-table`, Freemius function `bptb_fs()`). Contact points:
- `BPPTAdmin::register_cpt()` changes the menu name to "Pricing Table - Lagacy" (sic) when `b-pricing-table/index.php` or `b-pricing-table-pro/index.php` is active and has no active licence.
- Activating this plugin **deactivates `b-pricing-table-pro/index.php`**.
- `Deal::isActive()` hides the sale from users with a `bptb_fs` licence.
- Freemius ids in `src/admin/utils/data.js` (product 19836, plan 32912) are only for the checkout link.

## Version history that matters
| Version | Change for users |
|---|---|
| 1.0.1 | Classic tables only. Only the used template's CSS was loaded |
| 2.0.0 | Block added. All 5 template sheets and Google Fonts now load on every page. Metabox fields, `public/css` and the shortcode markup did not change |
| 2.0.1 | Deal page, dashboard asset handling. Block files are the same as 2.0.0 except the compiled editor bundle |
