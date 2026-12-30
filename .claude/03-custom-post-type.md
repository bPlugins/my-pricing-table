# Custom Post Type — `bppt-pricing-table`

> **Security and clean-up pass, 2026-12-29 (proposal, waits for the owner's approval). Where the text below differs, this note is right.**
> The copy button and the shortcode field have no inline handlers: `src/admin/post.js` listens to the events. The global `copybpptAdminShortcode` is kept.


> **Changed for 2.0.2 (2026-12-23), local and not released yet. Where the text below differs, this note is right.**
> No `menu_position`: the menu is now just after Comments (was just before). "Lagacy" is "Legacy". `register_cpt()` loads `wp-admin/includes/plugin.php` when needed. "Checking Notice" is gone.

## Registration

**File:** `includes/class-bpptCPT.php` → `BPPTAdmin::register_cpt()`  
**Hook:** `init`

### Post Type Arguments

| Parameter | Value |
|---|---|
| **Post Type Slug** | `bppt-pricing-table` |
| **Public** | `false` (not publicly queryable) |
| **Show UI** | `true` (visible in admin) |
| **Menu Icon** | `dashicons-list-view` |
| **Menu Position** | 20 |
| **Supports** | `['title']` only (no editor, no thumbnail) |
| **Has Archive** | `false` |
| **Hierarchical** | `false` |
| **Capability Type** | `post` |
| **Rewrite Slug** | `my-pricing-table` |

### Labels

| Key | Value |
|---|---|
| `name` | Pricing Table |
| `add_new` | Add New Pricing Table |
| `edit_item` | Edit Pricing Table |
| `view_item` | View Pricing Table |
| `all_items` | All Pricing Tables |
| `not_found` | Sorry, we couldn't find the Feed you are looking for. |

### Legacy Compatibility

The CPT label changes to **"Pricing Table - Lagacy"** (sic) when the `b-pricing-table` or `b-pricing-table-pro` plugin is also active and has an active licence. This prevents naming conflicts with the newer block-based pricing table plugin from the same author.

## Admin Submenu

**Method:** `BPPTAdmin::pricing_table_admin()`  
**Hook:** `admin_menu`

Adds a submenu page under the CPT:

| Parameter | Value |
|---|---|
| **Parent Slug** | `edit.php?post_type=bppt-pricing-table` |
| **Page Title** | Help - bPlugins |
| **Menu Title** | Help And Demo |
| **Capability** | `manage_options` |
| **Menu Slug** | `my-pricing-table` |
| **Callback** | `bppt_render_dashboard_page()` |

### Dashboard Page Render

The callback outputs a single `<div id='bpptDashboard'>` element with a `data-info` attribute containing JSON-encoded configuration:

```php
[
    'version'   => BPPT_PLUGIN_VERSION,
    'isPremium' => false,
    'adminUrl'  => admin_url(),
]
```

This div is hydrated by the React dashboard app (`build/admin/dashboard.js`).

## Admin Column Customization

**File:** `includes/class-bpptPricingTable.php`

### ShortCode Column

A custom "ShortCode" column is added to the CPT post list table:

- **Hook:** `manage_bppt-pricing-table_posts_columns` → adds `shortCode` column
- **Hook:** `manage_bppt-pricing-table_posts_custom_column` → renders clickable shortcode input with copy tooltip

Each row shows: `[bp-table id=XX]` as a styled clickable input that copies to clipboard on click.

### Row Actions Cleanup

- **Removes:** "View" and "Quick Edit" row actions (since posts aren't publicly viewable)
- **Hook:** `post_row_actions`

### Publishing Metabox

- Hides `#misc-publishing-actions` and `#minor-publishing-actions` via inline CSS
- Changes "Publish" button text to **"Save"**
- Shows custom updated message: "Shortcode updated"

### Shortcode Display (Editor)

After the post title in the editor, displays a styled block:
> "Copy this shortcode and paste it into your post, page, or text widget content"
> `[bp-table id=XX]` (read-only, selects-on-focus)

### Admin Footer

When viewing the CPT, replaces the default WordPress admin footer with a review request linking to the plugin's WordPress.org review page.

### Admin Notice

Displays a "Checking Notice" success notice on the `plugins.php` page. (This appears to be a development placeholder.)

## Verified for 2.0.1

- `show_in_rest` is `true`, but the type supports only `title`, so WordPress keeps the **classic editor** (`post_type_supports( ..., 'editor' )` is false). The shortcode copy button in the block's `ClipBoard.js` therefore never shows on this post type.
- Menu label "Lagacy" depends on `is_plugin_active()`, called on `init` on the frontend too. On core versions that do not load `wp-admin/includes/plugin.php` there, this is a fatal error (WP 7.2 loads it; older versions were not tested).
- Uncommitted change on 2026-12-23: an `is_object( bptb_fs() )` guard in `register_cpt()`.
- The "Publish" to "Save" change is a `gettext` filter that runs for every translated string and compares the *translation call's* source text with `Publish`.
- The post list copy button is `window.copybpptAdminShortcode` (`src/admin/post.js`), called from an inline `onclick`. Keep the global name.
