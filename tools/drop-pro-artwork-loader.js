/**
 * Webpack loader (see webpack.config.js) for three bpl-tools files. This plugin has no Pro features, so it never
 * shows the crown, lock and key icons or the "on sale" text of bpl-tools, but they were in the build: icons share one
 * file with icons the plugin uses. Each of these icons becomes null, and the .onSale rules are removed. bpl-tools itself is not edited.
 *
 * @param {string} source    Source of an icons file, or compiled CSS.
 * @param {Object} sourceMap Source map, passed on untouched.
 * @param {Object} meta      Loader meta data, passed on untouched.
 */
module.exports = function dropProArtwork( source, sourceMap, meta ) {
	const result = /\.js$/.test( this.resourcePath )
		? source.replace( /(export const (?:crownIcon|upgradeProIcon|lockIcon|keyIcon) = )<svg[\s\S]*?<\/svg>;?/g, '$1null;' )
		: source
			.replace( /[^{}/;]*\.onSale\b[^{}]*\{[^{}]*\}/g, '' )
			// The "Upgrade" button of the dashboard header. This plugin has no such button.
			.replace( /[^{}/;]*\.bPlButton\.upgrade\b[^{}]*\{[^{}]*\}/g, '' )
			// Rules for the whole editor, not only for this block.
			.replace( /\.edit-post-visual-editor \.editor-styles-wrapper\s*\{[^{}]*\}/g, '' )
			.replace( /\.block-editor-block-list__block\[data-align=['"]?full['"]?\],\s*\.wp-block\[data-align=['"]?full['"]?\]\s*\{[^{}]*\}/g, '' )
			.replace( /\.components-button\.has-icon \.dashicon\s*\{[^{}]*\}/g, '' );

	this.callback( null, result, sourceMap, meta );
};
