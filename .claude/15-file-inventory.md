# File inventory

> **Changed for 2.0.2 (2026-12-23), local and not released yet. Where the text below differs, this note is right.**
> See the note in [02-architecture.md](02-architecture.md) for added and removed files.

Tracked files, without `.claude/`. Codestar is grouped because it is unmodified third-party code used only for the metabox.

| File | Lines or size | Purpose |
|---|---|---|
| `.eslintrc.js` | 52 | Lint rules |
| `.github/workflows/ci.yml` | 68 | CI |
| `.gitignore` | 2 | Ignores node_modules |
| `build/admin-post.asset.php` | 1 | Compiled |
| `build/admin-post.css` | 50 | Compiled |
| `build/admin-post.js` | 81 | Compiled |
| `build/admin/dashboard.asset.php` | 1 | Compiled |
| `build/admin/dashboard.css` | 2977 | Compiled |
| `build/admin/dashboard.js` | 15505 | Compiled |
| `build/admin/dashboard.js.LICENSE.txt` | deleted in working copy | Compiled |
| `build/block.json` | 191 | Compiled |
| `build/bpl-icons-bootstrap.js` | 14 | Compiled |
| `build/bpl-icons-fontawesome.js` | 14 | Compiled |
| `build/bpl-icons-lucid.js` | 14 | Compiled |
| `build/images/save-45.f141ed92.png` | 30 KB | Compiled |
| `build/images/save-60.d950a68b.png` | 32 KB | Compiled |
| `build/index.asset.php` | 1 | Compiled |
| `build/index.css` | 3672 | Compiled |
| `build/index.js` | 65644 | Compiled |
| `build/index.js.LICENSE.txt` | deleted in working copy | Compiled |
| `build/render.php` | 1353 | Compiled |
| `build/view.asset.php` | 1 | Compiled |
| `build/view.css` | 1025 | Compiled |
| `build/view.js` | 76 | Compiled |
| `inc/admin/Components/App.js` | 29 | Stale copy of src/admin |
| `inc/admin/Components/Layout.js` | 35 | Stale copy of src/admin |
| `inc/admin/Components/Welcome.js` | 3 | Stale copy of src/admin |
| `inc/admin/assets/pricing-table-block.png` | 1249 KB | Stale copy of src/admin |
| `inc/admin/dashboard.js` | 10 | Stale copy of src/admin |
| `inc/admin/dashboard.scss` | 20 | Stale copy of src/admin |
| `inc/admin/post.js` | 14 | Stale copy of src/admin |
| `inc/admin/post.scss` | 51 | Stale copy of src/admin |
| `inc/admin/utils/data.js` | 179 | Stale copy of src/admin |
| `inc/metabox-options.php` | 222 | Classic table fields |
| `includes/admin/Deal.php` | 156 | Sale page |
| `includes/class-bpptCPT.php` | 72 | Post type and dashboard page |
| `includes/class-bppt-rest-tables-controller.php` | 37 | REST access to tables: only users who can edit posts |
| `includes/class-bpptPricingTable.php` | 499 | Main class: hooks, assets, shortcode |
| `my-pricing-table.2.0.0.zip` | 2211 KB | 2.0.0 package |
| `my-pricing-table.zip` | 11694 KB | Old package, includes .git |
| `package-lock.json` | 20212 | Locked dependencies |
| `package.json` | 35 | Scripts and dependencies |
| `phpcs.xml.dist` | 38 | PHPCS rules |
| `pricing-table.php` | 31 | Bootstrap |
| `public/css/custom-style.css` | 35 | Classic edit screen styles |
| `public/css/pricing-table-1.css` | 151 | Classic template CSS |
| `public/css/pricing-table-2.css` | 243 | Classic template CSS |
| `public/css/pricing-table-3.css` | 116 | Classic template CSS |
| `public/css/pricing-table-4.css` | 231 | Classic template CSS |
| `public/css/pricing-table-5.css` | 230 | Classic template CSS |
| `public/img/demo-1.png` | 30 KB | Template preview |
| `public/img/demo-2.png` | 34 KB | Template preview |
| `public/img/demo-3.png` | 26 KB | Template preview |
| `public/img/demo-4.png` | 29 KB | Template preview |
| `public/img/demo-5.png` | 25 KB | Template preview |
| `readme.txt` | 104 | WordPress.org readme |
| `src/Components/Backend/ClipBoard.js` | 74 | Shortcode copy button |
| `src/Components/Backend/Edit.js` | 45 | Block edit |
| `src/Components/Backend/Settings/General.js` | 400 | General tab, schemes, plan editor |
| `src/Components/Backend/Settings/Settings.js` | 35 | Inspector tabs |
| `src/Components/Backend/Settings/Style.js` | 425 | Style tab |
| `src/Components/Backend/Theme.js` | 236 | Editor markup, 5 themes |
| `src/Components/Common/Style.js` | 83 | Editor style output |
| `src/admin/Components/App.js` | 28 | Routes |
| `src/admin/Components/Layout.js` | 35 | Header and nav |
| `src/admin/Components/Welcome.js` | 3 | Unused |
| `src/admin/assets/pricing-table-block.png` | 1249 KB | Image |
| `src/admin/dashboard.js` | 39 | Mounts dashboard and deal page |
| `src/admin/dashboard.scss` | 20 | Dashboard styles |
| `src/admin/post.js` | 14 | List table copy function |
| `src/admin/post.scss` | 51 | Copy button styles |
| `src/admin/pricing-table-block.png` | 1249 KB | Image, same size as the one in assets |
| `src/admin/utils/data.js` | 236 | Dashboard and deal content |
| `src/block.json` | 146 | Block definition and defaults |
| `src/editor.scss` | 26 | Editor-only styles |
| `src/index.js` | 11 | Block registration |
| `src/render.php` | 1353 | Block frontend |
| `src/style.scss` | 80 | Shared block styles, badge, list resets |
| `src/themes/_theme-1.scss` | 177 | Block theme styles |
| `src/themes/_theme-2.scss` | 308 | Block theme styles |
| `src/themes/_theme-3.scss` | 129 | Block theme styles |
| `src/themes/_theme-4.scss` | 204 | Block theme styles |
| `src/themes/_theme-5.scss` | 251 | Block theme styles |
| `src/utils/icons.js` | 9 | Block icon |
| `src/utils/themeStyles.js` | 1090 | Style defaults, merge, editor CSS generator |
| `src/view.js` | 8 | Frontend script (no behaviour) |
| `webpack.config.js` | 24 | Build |

## `inc/csf` (Codestar 2.2.6 up to 2.0.1; now 2.3.1, see 07)

| Folder | Files |
|---|---|
| `inc/csf (root)` | 2 |
| `inc/csf/assets` | 28 |
| `inc/csf/classes` | 12 |
| `inc/csf/fields` | 48 |
| `inc/csf/functions` | 6 |
| `inc/csf/languages` | 41 |
| `inc/csf/samples` | 9 |
| `inc/csf/views` | 9 |

Total tracked files without `.claude/`: 241.

## Added for 2.0.2, Phase 1
- `includes/classic-editor.php` (2026-12-24): loads Codestar on classic table screens and protects saved tables. See 07.
- `includes/render-helpers.php`: style value checks for `render.php`
- `src/utils/cleanCSSValues.js`: the same checks in the editor
- `tools/asset-php-guard-plugin.js`: ABSPATH guard in built `*.asset.php`
- `.claude/regression/security.php`: security tests
