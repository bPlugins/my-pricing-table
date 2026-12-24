# Admin dashboard (React)

> **Changed for 2.0.2 (2026-12-23), local and not released yet. Where the text below differs, this note is right.**
> The state of the Google Fonts switch lives in `useGoogleFonts()`, called in `App.js`, because the Settings page unmounts when another tab opens. The header menu is a hamburger below about 1600px.
> Routes: welcome, demos, settings. Own `Welcome.js` built from the bpl-tools parts, because its Free page links to a Pricing tab we do not have. Shows "Free Plan". Logo, picture and fonts are bundled: no remote request.
> Scripts and styles load only on this post type's screens.

Source is **`src/admin/`**. `inc/admin/` is an older copy without the deal page; webpack does not use it.

| Entry (`webpack.config.js`) | Output | Loaded on |
|---|---|---|
| `src/admin/dashboard.js` | `build/admin/dashboard.*` | `bppt-pricing-table_page_my-pricing-table` and `..._page_my-pricing-table-deal` |
| `src/admin/post.js` | `build/admin-post.*` | every `edit.php` and `post.php` screen, for all post types |

`public/css/custom-style.css` loads on all admin pages.

## Dashboard: `#bpptDashboard`
PHP (`BPPTAdmin::bppt_render_dashboard_page`) prints a div with `data-info` JSON: `version`, `isPremium` (false), `adminUrl`. `dashboard.js` parses it, mounts `App`, then removes the attribute. Capability: `manage_options`.

HashRouter routes in `Components/App.js`:

| Route | Screen (from bpl-tools/Admin) | In the menu |
|---|---|---|
| `/`, `/welcome` | `Welcome`: getting started, features, changelog | yes |
| `/demos` | `Demos`: 4 template and 2 settings images, live demo link | yes |
| `/our-plugins` | removed for 2.0.2 (SEC-9) | old links open Welcome |
| anything else | redirect to `/welcome` | |

`utils/data.js`: `dashboardInfo` (always sets `isPremium: true`, ignoring the PHP value, so upsell UI stays hidden), `welcomeInfo`, `demoInfo`, `changelogs`, `dealPageInfo`, `pricingInfo` (exported, not used by `App.js`). `Components/Welcome.js` is not used.

## Deal page: `#bpptDeal`
`includes/admin/Deal.php`. Submenu "Black Friday", slug `my-pricing-table-deal`, shown only until `Deal::END` (2026-12-07 23:59:59 UTC) and only without a `bptb_fs` licence. **It is now expired, so the menu is hidden.** Settings are class constants: `END`, `DISCOUNT` 45, `UP_TO` 0, `COUPON` BFCM2026. The page itself is bpl-tools `Admin/DealPage`, with prices from Freemius.

## Post list script
`window.copybpptAdminShortcode( id )` selects the input in `#bpptAdminShortcode-{id}`, copies with `execCommand`, and shows "Copied Successfully!" for 1.5 s.
