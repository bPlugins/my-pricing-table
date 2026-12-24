# Hooks, assets and activation

> **Changed for 2.0.2 (2026-12-23), local and not released yet. Where the text below differs, this note is right.**
> **2026-12-24.** Both shortcodes now call `bppt_table_shortcode()`. New hooks live in `includes/classic-editor.php` (see 07) and in the main class: a REST render by a visitor sets `bppt_load_styles_everywhere`; `gettext_my-pricing-table` falls back to a site's own `bpricing` translation.
> **Styles.** `bppt_enqueue_block_assets()` loads the full set (`bppt-fonts`, then `bppt_pt_style_1..5`, always all and in this order) only when `bppt_page_has_table()` is true: content, synced patterns and post meta of the main query, active widgets, previews, page builder URLs. In block themes the content renders first and `bppt_table_is_rendered()` reports it. If a table renders after the head, its styles load late and the option `bppt_load_styles_everywhere` turns on loading on every page from then on. Filter: `bppt_load_table_styles`.
> **Existing sites (added 2026-12-24).** `bppt_add_load_styles_option()` on `init` 5 sets `bppt_load_styles_everywhere` to 1 when it is missing, so a site that updates loads the styles on every page from the first request, like 2.0.1. `activation_redirect()` sets it to 0 when the plugin is activated on a site without a table or block. While it is 1, `bppt_table_is_rendered()` does nothing, so styles a site removes on purpose stay removed. On a new site (0), a table inserted through REST or from another page still has no styles: use the filter.
> `google_font` is an empty handle that depends on `bppt-fonts`. In classic themes, WordPress 6.5 still loads the styles of every block on every page; that is core.
> **Settings.** Option `bppt_settings` (`google_fonts`), first value set on `init` 5: on when a Pricing Table block is saved on the site, else off. Editor only. Ajax `bppt_save_google_fonts`.
> Removed: `bppt_textdomain`, `bppt_admin_notice`, `deactivate_plugins()`, all Deal hooks.

All callbacks are static methods of `BPPTPricingTable` unless noted.

| Hook (priority) | Callback | Purpose |
|---|---|---|
| `plugins_loaded` | `load_dependencies` | loads `class-bpptCPT.php` |
| `init` (9) and `wp_enqueue_scripts` | `bppt_register_assets` | registers `google_font`, `bppt_pt_style_1..5` |
| `init` (10) | `bppt_register_block` | registers `build/block.json`; in admin adds 5 editor styles |
| `init` | `BPPTAdmin::register_cpt` | post type |
| `admin_menu`, and (20) | `BPPTAdmin::pricing_table_admin`, `Deal::adminMenu` | submenus |
| `admin_enqueue_scripts` | `admin_enqueue_scripts`, `bppt_admin_style` | admin assets (see 06) |
| `enqueue_block_assets` | `bppt_enqueue_block_assets` | **all 5 sheets + Google Fonts, every frontend page and the editor** |
| `enqueue_block_editor_assets` | `bppt_block_editor_assets` | same sheets (the unused `window.bpptTables` list was removed for 2.0.2) |
| `post_row_actions` | `bppt_remove_row_actions` | removes View and Quick Edit |
| `admin_head-post.php`, `admin_head-post-new.php` | `bppt_hide_publishing_actions` | hides publish options |
| `post_updated_messages` | `bppt_updated_messages` | "Shortcode updated" |
| `gettext` | `bppt_change_publish_button` | "Publish" becomes "Save" |
| `admin_footer_text` | `bppt_admin_footer` | review request |
| `manage_bppt-pricing-table_posts_columns` / `_custom_column` | `bppt_columns_*` | ShortCode column |
| `edit_form_after_title` | `bppt_shortcode_area` | shortcode under the title |
| `admin_notices` | `bppt_admin_notice` | "Checking Notice" on the Plugins screen (leftover test code) |
| `plugin_loaded` | `bppt_textdomain` | calls `load_textdomain` with a URL to a folder that does not exist: no effect |
| `admin_init` | `do_redirect_to_dashboard` | redirect after activation |
| shortcode `bp-table` | `bppt_bprincing_table` | classic table |

No custom actions or filters are offered to other developers. No REST routes, cron events, custom tables or uninstall routine.

## Activation
`activation_redirect()` adds option `bppt_do_activation_redirect`, and deactivates `b-pricing-table-pro/index.php` if active. On the next `admin_init` the option is deleted and the user goes to `#/welcome`, except in network admin or bulk activation.

## Stored data
| Where | Key |
|---|---|
| `posts` | type `bppt-pricing-table` |
| `postmeta` | `_bpptable_`; `_csf_errors__bpptable_` for validation errors |
| `options` | `bppt_do_activation_redirect` (temporary) |
| `post_content` | `<!-- wp:bppt/pricing-table {...} /-->` and `[bp-table id=N]` |

Deactivating or deleting the plugin removes none of it.
