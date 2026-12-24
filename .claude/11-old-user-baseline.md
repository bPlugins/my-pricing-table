# Old-user baseline

What existing sites have, and what must not change. "Old users" are two groups: classic table users (since 1.0.0) and block users (since 2.0.0).

## Saved data contract
| Item | Must stay |
|---|---|
| Shortcode | `[bp-table id=N]`, `id` only |
| Post type, meta | `bppt-pricing-table`, `_bpptable_` (serialized) |
| Meta keys | `pricing_demo`, `pricing_table[]`: `plan_name, plan_price, plan_currency, plan_price_unit, plan_color_opt1..5, plan_recommended, plan_recommded_text, plan_btn_text, plan_btn_link, plan_features[]: feat_item_chk, feat_item` |
| Meta values | `demo-1..5`; colours `none, basic, standard, ultimite, pink, purple, sky, lemon, orange, green, blue`; switches `'1'` or `''` |
| Block | `bppt/pricing-table`, every attribute, plan key and style key in 09, `tableId` and undeclared `id` |
| CSS classes | all output classes: users target them with custom CSS |

## Why defaults are user content
Unchanged values are not stored. Changing a default plan, column count, gap or style value changes live pages of users who never edited that setting. New options must therefore default to "same output as today", and a missing key must mean the old behaviour.

## Reference behaviour of 2.0.1
Stored in `regression/baseline-2.0.1/`: 31 rendered fixtures, their attributes and the PHP notices.

| Fixtures | Cover |
|---|---|
| `block-untouched` | block with no attributes; equals `block-default-demo-1` |
| `block-default-demo-1..5` | each theme with defaults |
| `block-custom-demo-1..5` | every Style key set, 4 plans, all per-plan overrides, new tab, invalid scheme, empty features |
| `edge-*` | gradients, image background, partial typography, numeric columns, empty strings, no plans, `tableId`, `id`, full width |
| `legacy-demo-1..5` | classic tables with all colour schemes, badge, enabled and disabled features |
| `legacy-*` others | no features, no plans, missing key, unknown id, no id |

### Layout at 1280 / 800 / 390 px
Block: 3 / 2 / 1 columns by default. Classic, shortcode only, in a 1200px container: theme 1 wraps 280px cards; theme 2 three cards (342px); theme 3 three cards (360px); theme 4 two cards per row (the `columns-3` width plus padding does not fit three); theme 5 three cards per row.

These are the *current* results, including the faults in 12. A fault that users see is part of the baseline until its fix is approved.

## Risk by type of change
| Change | Risk |
|---|---|
| `public/css/*`, `src/themes/*`, `style.scss` | High: affects classic tables, blocks and other content on every page |
| `render.php`, `themeStyles.js` | High: every block. Change both sides together |
| Defaults | High: see above |
| `metabox-options.php` | High: can lose stored values on save |
| Load fewer styles | High: sites may rely on the current order or on sheets loading everywhere |
| Rebuild with newer bpl-tools | Medium to high: editor behaviour changes, see 14 |
| Escaping output for PHPCS | Medium: `esc_html` or `esc_attr` on CSS can break quoted font names and `>` selectors. Compare fragments |
| Dashboard, deal page | Low |
