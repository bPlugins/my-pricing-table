# Build, CI and release

> **Changed for 2.0.2 (2026-12-23), local and not released yet. Where the text below differs, this note is right.**
> A clean checkout with bpl-tools `v3.1.2` builds after `npm ci && npm run build`, and the result is identical to `build/`. `npm start` writes a development build over `build/`: stop it and run `npm run build` before a release. `bash stage-dist.sh <folder>` makes the folder that ships.
> CI: PHPCS, Plugin Check (without `inc/csf`), and the saved-block guard.
> Before releasing: the readme names tag `v2.0.2` in `bPlugins/my-pricing-table`; it must exist and be public.

## Build
`npm run build` (or `npm start` to watch) with `@wordpress/scripts` 26. `webpack.config.js` adds the entries `admin/dashboard` and `admin-post`, removes the RTL CSS plugin, replaces the wp-scripts `optimization` settings with webpack defaults and runs ESLint without failing. The `i18n*` and `bundle` scripts are copied from another plugin and do not work here (`b-timeline`, gulp).

**`build/` is committed, and must be a production build.** On 2026-12-23 the working copy held a development build with source maps (uncommitted): run `npm run build` before committing it.

Immer is 11.2 (was 10.2) since 2027-01-02. React and React DOM come from WordPress. After changing a dependency, check the version in `node_modules` before building: `npm install` kept the old Immer once.

### bpl-tools
The source imports `../bpl-tools` (a sibling plugin folder, own Git repository, not part of this one). So a build depends on whatever version is checked out there and cannot be reproduced from this repository alone. Used: `ItemsPanel, Device, Label, ColorControl, Background, BoxControl, ColorsControl, Typography, ShadowControl`, `utils/{getCSS,data,options}`, `Admin/{Welcome,Demos,OurPlugins,Header,DealPage}` and `Admin/style.scss`.

⚠ bpl-tools is now 3.1.2 (2026-12-20), newer than the released 2.0.1 bundle. Verified difference: the released editor loads the chosen Google Font by default; **with 3.x Google Fonts are off** unless `setGoogleFonts()` is called, and Typography shows a note instead of the toggle. A plain rebuild therefore changes the editor for existing users. `admin/dashboard.css` differs too.

## CI: `.github/workflows/ci.yml`
On push to `main` and `development`, and on pull requests: PHPCS (`phpcs.xml.dist`: security, database, WordPress functions, PHP 7.2+; excludes `inc/csf` and `build`) and Plugin Check. Both currently fail on existing code (issue 21).

## Git
`origin` = shihab-shamim/my-pricing-table (public), `bplugins` = bPlugins/my-pricing-table. Work happens on `development`. `bplugins/old-main` holds 1.0.1.

## Release checklist
1. Regression run is clean, manual checklist done.
2. Same version in: `pricing-table.php` (header and constant), readme.txt (stable tag, changelog), `package.json`, `src/block.json`, `changelogs` in `src/admin/utils/data.js`.
3. Production build with the intended bpl-tools version.
4. The zip contains only: `build, inc, includes, public, pricing-table.php, readme.txt` (as in 2.0.0). No `.git`, `.claude`, `node_modules`, `src` or maps.
