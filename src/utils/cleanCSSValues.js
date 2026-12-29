// Same rules as bppt_is_safe_css_value() in includes/render-helpers.php: change both together.
// eslint-disable-next-line no-control-regex
const UNSAFE = /[;{}<>\\"'&\u0000-\u0008\u000B\u000C\u000E-\u001F]|\/\*|\*\/|@import|javascript:|(?:url|src|element|expression|paint)\s*\(/i;

// A plain image address is safe: http(s), relative, or an embedded image, without quotes.
const IMAGE = /\burl\(\s*(?:(?:https?:)?[\w\-./%?=+,@~#]+|data:image\/[a-z+]+;base64,[a-z0-9+/=]+)\s*\)/gi;

const isSafe = saved => {
	const value = saved.replace(IMAGE, '');
	return !UNSAFE.test(value) && value.split('(').length === value.split(')').length;
};

// "#ff0000;" is saved in some old blocks.
const trimEnd = value => typeof value === 'string' ? value.replace(/\s*;\s*$/, '') : value;

/**
 * Removes unsafe values from saved styles, so the default is used for them. Safe values are not changed.
 *
 * @param {*} values Saved styles: an object or array of any depth, or one value.
 * @return {*} The same styles without the unsafe values.
 */
export const cleanCSSValues = values => {
	if (typeof values === 'string') return isSafe(trimEnd(values)) ? trimEnd(values) : '';
	if (Array.isArray(values)) return values.map(cleanCSSValues);
	if (!values || typeof values !== 'object') return values;

	return Object.fromEntries(
		Object.entries(values)
			.map(([key, value]) => [key, trimEnd(value)])
			.filter(([, value]) => typeof value !== 'string' || isSafe(value))
			// Background files: bpl-tools getBackgroundCSS() cleans their address, which may contain "&".
			.map(([key, value]) => [key, ['image', 'video'].includes(key) ? value : cleanCSSValues(value)])
	);
};
