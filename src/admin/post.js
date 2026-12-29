// !Adjusted with post.scss
import { __ } from '@wordpress/i18n';

import './post.scss';

// List of tables: a click on the shortcode copies it.
const copyShortcode = input => {
	const tooltip = input.parentElement.querySelector('.tooltip');
	input.select();
	input.setSelectionRange(0, 30);
	document.execCommand('copy');
	tooltip.textContent = __('Copied Successfully!', 'my-pricing-table');
	setTimeout(() => {
		tooltip.textContent = __('Copy To Clipboard', 'my-pricing-table');
	}, 1500);
};

// Kept for code that calls it. The plugin itself listens to the click below.
window.copybpptAdminShortcode = id => copyShortcode(document.querySelector('#bpptAdminShortcode-' + id + ' input'));

document.addEventListener('click', e => {
	if (e.target.matches?.('.bpptAdminShortcode input')) {
		copyShortcode(e.target);
	}
});

// Edit screen: the shortcode field selects its text.
document.addEventListener('focusin', e => {
	if (e.target.id === 'bppt_shortcode') {
		e.target.select();
	}
});
