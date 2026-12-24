# My Pricing Table: rules for every task

**Absolute priority: existing users must not see any unintended change.** Not in content, styles, frontend, editor UI, options or saved data. Backward compatibility beats refactoring, modernising and "small improvements".

## Before changing code
1. Read [README.md](README.md) and the docs it lists for the area you are touching. Always read [11-old-user-baseline.md](11-old-user-baseline.md) and [12-known-issues.md](12-known-issues.md).
2. Say how the change could affect existing users.
3. Run the baseline: `bash .claude/regression/run.sh <before-dir>` ([13-testing.md](13-testing.md)).
4. Implement only what was asked. Do not fix other bugs on the way: many are visible to users, so fixing them changes live sites. Report them and ask.

## After changing code
5. Run `bash .claude/regression/run.sh <after-dir> <before-dir>`. Any difference that was not requested is a regression: fix it and run again. The task is not complete until then.
6. Check the block editor, the classic table edit screen and the frontend at desktop, tablet and mobile widths. The script does not cover the logged-in screens.
7. Update these docs with verified findings, test results and remaining risks.

## Never do without explicit permission
- Change a default in `src/block.json`, `DEFAULT_THEME_STYLES` (JS) or `$default_theme_styles` (PHP). Defaults are not stored in posts, so this restyles or rewrites existing blocks.
- Rename or remove: block name `bppt/pricing-table`, any attribute or style key, shortcode `bp-table`, post type `bppt-pricing-table`, meta key `_bpptable_`, any Codestar field id, theme ids `demo-1`..`demo-5`, colour scheme values (including the misspelled `ultimite` and `plan_recommded_text`), or CSS classes in the output.
- Remove a Codestar field definition. The next save of that table would delete its stored value.
- Rebuild `build/` with a different `bpl-tools` version without comparing the result ([14-build-and-release.md](14-build-and-release.md)).
