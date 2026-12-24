# Gutenberg block `bppt/pricing-table`

Dynamic block: `save: () => null`, rendered by `render.php`. apiVersion 3, category widgets, supports align wide and full, `html: false`. There are no `deprecated` versions or transforms.

## Attributes (`src/block.json`)

| Attribute | Type | Default |
|---|---|---|
| `theme` | string | `demo-1` |
| `columns` | object | desktop 3, tablet 2, mobile 1 |
| `columnGap` | object | 20px / 15px / 10px |
| `rowGap` | object | 30px / 20px / 15px |
| `styles` | object | `{}`; keyed by theme: `styles['demo-2'].titleColor` |
| `tables` | array | 3 plans: Basic $19, Standard $49 (featured, "Hot"), Premium $99 |
| `tableId` | string | empty; renders a classic table. **No control sets it** |
| `align` | string | `wide` |

WordPress does not store a value that equals the default. An untouched block is saved as `<!-- wp:bppt/pricing-table /-->`, so **its whole content comes from the current `block.json`**.

`render.php` also accepts an undeclared `id` attribute (same effect as `tableId`; verified). Its handling of a plain number in `columns` cannot be reached: WordPress drops a value of the wrong type and uses the default (verified).

### Plan object (`tables[]`)
`name, price, currency, unit, badge, isFeatured, colorScheme, btnText, btnLink, btnNewTab, headerBg, btnBg, btnColor, cardBg, features[{text, enabled}]`. The CSS code also reads `priceBg`, which has no control. The colour fields may be a string or an object with `color` or `bg`. A feature is disabled only when `enabled === false`.

### Colour schemes (`THEME_SCHEMES` in General.js, `bppt_get_effective_scheme()` in PHP)
| Theme | Valid | Used by column when `default`, missing or invalid |
|---|---|---|
| demo-1 | basic, standard, ultimite | default, standard, ultimite |
| demo-2 | lemon, purple, pink, sky, red | lemon, purple, pink, sky, red |
| demo-3 | purple, pink | default, purple, pink |
| demo-4 | purple, orange | default, purple, orange |
| demo-5 | green, blue | default, green, blue |

The list repeats after the last entry. So reordering plans can change their colours.

## Editor components
| File | Role |
|---|---|
| `Backend/Edit.js` | wrapper `.bppt-pricing-table-editor-wrapper.bppt-theme-X.bppt-{clientId}`. With `tableId`: `ServerSideRender`; otherwise `Theme` |
| `Backend/Theme.js` | editor markup of the 5 themes |
| `Common/Style.js` | `<style>`: theme CSS, then the grid rules |
| `Backend/ClipBoard.js` | shortcode button, only when editing the classic post type (not reachable, see 03) |
| `Settings/Settings.js` | inspector with General and Style tabs |

Links in the canvas have `pointer-events: none` (`editor.scss`).

## Inspector: General tab (`Settings/General.js`)
| Panel | Controls |
|---|---|
| Select Theme (open) | Theme Design. **Changing it overwrites every plan's `colorScheme`** with that theme's column defaults. `styles` of other themes are kept |
| Layout (open) | Columns 1 to 6, Column Gap, Row Gap (px, %, em), each per device |
| Pricing Columns / Plans | Sortable list with add, duplicate, remove (minimum 1) |

Per plan: Plan Name, Currency (empty shows `$`), Price, Billing Period / Unit, Color Scheme, Custom Column Colors (Header/Accent, Button Background, Button Text, Card Background), Featured / Hot Plan (fills badge "Hot" if empty), Badge Text (only when featured), Button Text, Button URL, Open Link in New Tab, Plan Features (checkbox, text, remove, add).

## Inspector: Style tab (`Settings/Style.js`)
Values are saved under `styles[theme][key]`, only for the current theme.

| Panel | Controls (key) |
|---|---|
| Container (open) | Background (`wrapBg`), Padding, Margin, Border Radius (`wrapPadding`, `wrapMargin`, `wrapRadius`) |
| Card | Background (`cardBg`), Padding, Margin, Border Style, Width and Color (shown when style is not none), Radius, Shadow (`cardShadow`) |
| Header & Title | Title Color, Alignment, Typography (`titleColor`, `titleAlign`, `titleTypo`) |
| Price & Period | Price Color, Price Badge / Bar Background (`priceBg`, themes 1 and 3 only), Price Typography, Unit Color, Unit Typography |
| Features List | Text Color, Disabled Color, Typography |
| Featured Badge | Colors, Hover Colors, Border Radius. Also writes the older flat keys `badgeColor`, `badgeBg`, `badgeHoverColor`, `badgeHoverBg` |
| Button | Colors, Hover Colors, Typography, Padding, Border Style, Width and Color, Radius, Shadow |

`headerBg` exists in the style defaults and CSS but has no control in this tab.

### Saved value shapes (controls from bpl-tools)
- Background: `{type: solid|gradient|image, color, gradient, image, position, attachment, repeat, size, overlayColor}`
- Colors: `{color, bgType: solid|gradient, bg, gradient}`
- Box: `{top, right, bottom, left}`
- Shadow: `[{hOffset, vOffset, blur, spreed, color, isInset}]` (`spreed` is the real key; the theme defaults use `spread` and `inset`)
- Typography: `{fontFamily, fontCategory, fontVariant, fontWeight, isUploadFont, fontSize{desktop,tablet,mobile}, fontStyle, textTransform, textDecoration, lineHeight, letterSpace}`
