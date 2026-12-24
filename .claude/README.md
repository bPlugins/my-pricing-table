# My Pricing Table: documentation index

Describes version **2.0.1** (commit `ac3ac9f`), explored 2026-12-23. Changes for **2.0.2** (local, not committed) are in a note at the top of each file. Rules for changes: [CLAUDE.md](CLAUDE.md).

| Doc | Read it when touching |
|---|---|
| [01-project-overview.md](01-project-overview.md) | Identity, versions, features, free vs pro |
| [02-architecture.md](02-architecture.md) | File structure, boot order, data flow |
| [03-custom-post-type.md](03-custom-post-type.md) | Post type, list table, classic edit screen |
| [04-metabox-options.md](04-metabox-options.md) | Fields of the classic table, `_bpptable_` meta |
| [05-shortcode-and-templates.md](05-shortcode-and-templates.md) | `[bp-table]` output, `public/css` |
| [06-admin-dashboard.md](06-admin-dashboard.md) | React dashboard, deal page |
| [07-codestar-framework.md](07-codestar-framework.md) | Bundled `inc/csf` |
| [08-hooks-and-activation.md](08-hooks-and-activation.md) | Hooks, activation, enqueued assets |
| [09-gutenberg-block.md](09-gutenberg-block.md) | Block attributes, editor UI, every control |
| [10-block-frontend-and-styles.md](10-block-frontend-and-styles.md) | `render.php`, theme SCSS, cascade, responsive rules |
| [11-old-user-baseline.md](11-old-user-baseline.md) | **Every change.** What must stay the same |
| [12-known-issues.md](12-known-issues.md) | **Every change.** Verified bugs, not to be fixed silently |
| [13-testing.md](13-testing.md) | **Every change.** Harness and manual checklist |
| [14-build-and-release.md](14-build-and-release.md) | Build, bpl-tools, CI, versions, release |
| [15-file-inventory.md](15-file-inventory.md) | Finding a file |

The plugin has **two independent table systems**: classic tables (post type, Codestar metabox, shortcode; since 1.0.0) and the Gutenberg block (since 2.0.0). They share the theme ids and most CSS class names, but not their data or markup code.

- [WPORG-FIX-PLAN.md](WPORG-FIX-PLAN.md): plan for the 37 WordPress.org audit fails (2.0.2). **Phase 1 (security) is in the working tree, not committed.** The owner wants local work only: no commit, push or SVN unless asked.
