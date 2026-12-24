// !Adjusted with post.scss
import { __ } from '@wordpress/i18n';

import './post.scss';

window.copybpptAdminShortcode = id => {
	var input = document.querySelector('#bpptAdminShortcode-' + id + ' input');
	var tooltip = document.querySelector('#bpptAdminShortcode-' + id + ' .tooltip');
	input.select();
	input.setSelectionRange(0, 30);
	document.execCommand('copy');
	tooltip.textContent = __('Copied Successfully!', 'my-pricing-table');
	setTimeout(() => {
		tooltip.textContent = __('Copy To Clipboard', 'my-pricing-table');
	}, 1500);
}