/**
 * The address of a plan button for the editor preview. The front end uses esc_url().
 *
 * Any user who can write a post can save a `javascript:` address, which would run for the next person who opens
 * the post. Only the addresses that can carry a script are replaced. Every other link stays as it was saved.
 */
const decodeEntities = text => {
	const element = document.createElement('textarea');
	element.innerHTML = text;
	return element.value;
};

// Browsers ignore control characters and spaces in and before the scheme.
// eslint-disable-next-line no-control-regex
const isScript = link => /^(?:javascript|vbscript|data):/i.test(link.replace(/[\u0000-\u0020\u007F-\u00A0\s]+/g, ''));

/**
 * @param {*} link Saved address.
 * @return {string} The same address, or '#' when it is empty or can carry a script.
 */
export const safeHref = link => {
	if (typeof link !== 'string' || !link) return '#';

	return isScript(link) || isScript(decodeEntities(link)) ? '#' : link;
};
