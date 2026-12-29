/**
 * The address of a plan button for the editor preview. The front end uses esc_url().
 *
 * Any user who can write a post can save a `javascript:` address, which would run for the next person who opens
 * the post. The browser itself reads the address here, so spaces, tabs and capital letters cannot hide it.
 *
 * @param {*} link Saved address.
 * @return {string} The same address, or '#' when it is empty or not a normal link.
 */
export const safeHref = link => {
	if (typeof link !== 'string' || !link) return '#';

	try {
		return ['http:', 'https:', 'mailto:', 'tel:'].includes(new URL(link, window.location.href).protocol) ? link : '#';
	} catch (e) {
		return '#';
	}
};
