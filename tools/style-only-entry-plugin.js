/**
 * Removes the empty script that webpack makes for the entry "view", which is only a stylesheet (build/view.css).
 */
class StyleOnlyEntryPlugin {
	apply(compiler) {
		const { Compilation } = compiler.webpack;

		compiler.hooks.thisCompilation.tap('StyleOnlyEntryPlugin', (compilation) => {
			compilation.hooks.processAssets.tap(
				{ name: 'StyleOnlyEntryPlugin', stage: Compilation.PROCESS_ASSETS_STAGE_REPORT },
				() => {
					['view.js', 'view.js.map', 'view.asset.php'].filter((file) => compilation.getAsset(file)).forEach((file) => compilation.deleteAsset(file));
				}
			);
		});
	}
}

module.exports = StyleOnlyEntryPlugin;
