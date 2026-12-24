# Block frontend and styles

## `src/render.php` in order
1. `tableId` / `id`: output the classic table and stop.
2. Read attributes, `array_merge` the user's theme styles over `$default_theme_styles[theme]` (**shallow** merge).
3. Helper functions, each behind `function_exists`: `bppt_get_effective_scheme`, `bppt_get_bg_css`, `bppt_get_box_css`, `bppt_get_typo_css`, `bppt_get_responsive_typo_css`, `bppt_get_shadow_css`, `bppt_get_border_css`.
4. No plans: output nothing.
5. Wrapper `div.bppt-pricing-table-block.bppt-theme-X.bppt-block-N` (N from `wp_unique_id()`).
6. Inline `<style>`: container, grid, tablet rules, mobile rules, badge, disabled features, theme switch, per-plan overrides.
7. Theme markup.

`view.js` has no behaviour. All interaction is CSS: button hover (0.3 s; theme 4 uses 0.5 s) and badge hover, which also triggers when the card is hovered.

## Markup per theme
| Theme | Container | Card | Badge parent | Unit |
|---|---|---|---|---|
| demo-1 | `.bppt_pricing` | `.plan > .plan-inner` | `.plan-inner` | `/unit` |
| demo-2 | `.bppt_container` | `.pricingTableTwo` | card | `/unit` |
| demo-3 | `.bppt_table3` | `.pricingTable` | card | `/unit` |
| demo-4 | `.priceTableBGBefore` | `.pricingTableFour > .pricingContent` | `.pricingContent` | `unit` |
| demo-5 | `.priceTableGradient` | `.pricingTable` | card | `/unit` |

Cards also get the scheme class and `bppt-plan-{index}`. Disabled features get `li.disable` (line-through in 1 to 3, cross icon in 4 and 5).

## Design defaults
| | Font | Card | Accent |
|---|---|---|---|
| 1 | Lato | white, circular price badge, page area `#f2f2f2` | `#20bada` |
| 2 | Rubik | `#f1f1f1`, ribbon header by clip-path | `#f53c25` |
| 3 | Poppins | white, price bar | `#2cc550` |
| 4 | Roboto | white, radius 20px, coloured shape behind | `#9fcd37` |
| 5 | Roboto | white, arrow header by clip-path | `#f89923` |

Full values: `DEFAULT_THEME_STYLES` in `src/utils/themeStyles.js`, repeated in `render.php`.

## Cascade, weakest to strongest
1. `public/css/pricing-table-N.css` (all pages)
2. `build/view.css` from `style.scss` and `themes/_theme-N.scss`
3. Inline global styles, mostly `!important`
4. Per-plan colours: `.bppt-plan-N:not(#_)` raises specificity to an id. `btnBg` beats `headerBg`, because it is printed later

In themes 2 to 5 the default button colour is printed without `!important` and only for unschemed cards, so scheme colours survive. A user-set `btnColors.bg` applies to all cards. Same idea for `titleColor` and `priceBg` in theme 3. In theme 1 the global button colour always applies.

`style.scss` forces white titles in themes 1 and 2, but the inline title colour is more specific and wins.

## Breakpoints
Block: tablet `max-width: 1024px`, mobile `max-width: 640px`. Theme SCSS and classic CSS: 300, 576, 577 to 700, 768, 769 to 992, 922 and 992px.
