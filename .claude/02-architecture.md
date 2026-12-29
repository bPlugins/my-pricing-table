# Architecture

> **Security and clean-up pass, 2026-12-29 (proposal, waits for the owner's approval). Where the text below differs, this note is right.**
> `src/view.js` and `ClipBoard.js` are gone. `build/view.css` comes from the webpack entry `view` (`src/style.scss`); `tools/style-only-entry-plugin.js` removes its empty script. `tools/drop-pro-artwork-loader.js` keeps the crown and lock icons of bpl-tools out of the build.


> **Changed for 2.0.2 (2026-12-23), local and not released yet. Where the text below differs, this note is right.**
> New: `includes/render-helpers.php` (CSS checks and the `bppt_get_*_css()` helpers moved from `src/render.php`), `includes/class-bppt-settings.php`, `public/fonts/` with `public/css/bppt-fonts.css`, `src/utils/googleFonts.js`, `src/admin/Components/Settings.js`, `src/admin/fonts*`, `tools/`, `stage-dist.sh`, `.distignore`, `.github/scripts/check-block-contract.js`.
> Removed: `includes/admin/`, `inc/admin/`, both zips, `pricing-table-block.png`.

```
pricing-table.php                      bootstrap, constants, activation
includes/class-bpptPricingTable.php    BPPTPricingTable: hooks, assets, block registration, shortcode, list table
includes/class-bpptCPT.php             BPPTAdmin: post type, "Help And Demo" page (loaded on plugins_loaded)
includes/admin/Deal.php                BPPT\Admin\Deal: sale page
inc/metabox-options.php                Codestar fields for classic tables
inc/csf/                               bundled Codestar 2.3.1, bPlugins build v2.3.1-bpl.2 (third party, never edit)
inc/admin/                             STALE copy of src/admin. Not built, but shipped
public/css, public/img                 CSS and preview images of the classic templates
src/                                   block and dashboard source
  index.js, block.json, render.php, view.js, style.scss, editor.scss, themes/_theme-N.scss
  Components/Backend/{Edit,Theme,ClipBoard}.js, Settings/{Settings,General,Style}.js
  Components/Common/Style.js           editor CSS output
  utils/themeStyles.js                 style defaults, merge, CSS generator for the editor
  admin/                               dashboard, deal page, post-list script
build/                                 compiled output. This is what WordPress loads
```

## Boot order
1. `pricing-table.php` loads Codestar, the metabox fields, `BPPTPricingTable` (instantiated), `Deal` (instantiated).
2. `plugins_loaded`: `class-bpptCPT.php` is loaded and instantiates `BPPTAdmin`.
3. `init` 9: assets registered. `init` 10: block registered from `build/`, post type registered.

## Data flow
```
Classic:  metabox -> postmeta _bpptable_ (one serialized array) -> [bp-table id=N] -> bppt_bprincing_table() -> HTML + public/css
Block:    inspector -> attributes in the block comment (save() returns null) -> build/render.php -> HTML + inline <style> + view.css + public/css
Bridge:   block with tableId (or an undeclared "id" attribute) -> bppt_bprincing_table()
```

**The block has two implementations that must stay in step**: `render.php` (frontend) and `Theme.js` + `Common/Style.js` + `themeStyles.js` (editor). Markup, defaults, colour scheme fallback and CSS are written twice. The default style values were compared by script and are identical (0 differences; 39 or 40 keys per theme). The generated CSS is not: see 12.

`src/render.php` is copied to `build/render.php`. Edit `src/` and build.

## External services
Google Fonts (all frontend pages, and an `@import` inside `view.css`), jsDelivr (Font Awesome, by Codestar in admin), ps.w.org and pricing-table.bplugins.com images, WordPress.org plugin API and Freemius checkout (dashboard, through bpl-tools).
