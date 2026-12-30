/**
 * Makes saved plans and styles safe to show in the editor. The type of these values is not checked when a post is
 * saved, and a list where text is expected would crash the block. Same rules as bppt_clean_plan() and
 * bppt_drop_wrong_style_types() in includes/render-helpers.php: change both together.
 *
 * Correct attributes are returned as they are. Nothing is saved.
 */
import { DEFAULT_THEME_STYLES } from './themeStyles';

const isObject = value => typeof value === 'object' && value !== null;
const isPlain = value => isObject(value) && !Array.isArray(value);

const without = (object, isWrong) => {
	const entries = Object.entries(object);
	const kept = entries.filter(([key, value]) => !isWrong(value, key));
	return kept.length === entries.length ? object : Object.fromEntries(kept);
};

// Array.map() that returns the same array when no item changed.
const mapSame = (list, fn) => {
	const next = list.map(fn);
	return next.some((item, i) => item !== list[i]) ? next : list;
};

const cleanFeature = feature => isPlain(feature) ? without(feature, value => isObject(value)) : {};

const TEXTS = ['name', 'price', 'currency', 'unit', 'badge', 'colorScheme', 'btnText', 'btnLink'];

const cleanPlan = plan => {
	if (!isPlain(plan)) return {};

	const next = without(plan, (value, key) => isObject(value) && TEXTS.includes(key));
	if (!next.features) return next;

	const features = Array.isArray(next.features) ? mapSame(next.features, cleanFeature) : [];
	return features === next.features ? next : { ...next, features };
};

// A number or true saved as a font would crash the preview. 400 is the usual number.
const isWrongFont = (value, name) => !!value && typeof value !== 'string' && ('fontFamily' === name || ('fontVariant' === name && 400 !== value));

const cleanThemeStyles = (styles, defaults) => {
	// One colour, size or keyword is expected.
	let next = without(styles, (value, key) => isObject(value) && key in defaults && !isObject(defaults[key]));

	Object.entries(next).forEach(([key, value]) => {
		if (!isObject(value)) return;
		const cleaned = Array.isArray(value)
			? mapSame(value, item => isPlain(item) ? without(item, isObject) : {})
			: without(value, (part, name) => (isObject(part) && !['fontSize', 'image', 'video'].includes(name)) || isWrongFont(part, name));
		if (cleaned !== value) next = { ...next, [key]: cleaned };
	});

	return next;
};

export const cleanAttributes = attributes => {
	const { theme, tables, styles } = attributes;
	const nextTables = Array.isArray(tables) ? mapSame(tables, cleanPlan) : tables;
	const saved = styles?.[theme];
	const nextSaved = isPlain(saved) ? cleanThemeStyles(saved, DEFAULT_THEME_STYLES[theme] || DEFAULT_THEME_STYLES['demo-1']) : saved;

	return nextTables === tables && nextSaved === saved
		? attributes
		: { ...attributes, tables: nextTables, styles: { ...styles, [theme]: nextSaved } };
};
