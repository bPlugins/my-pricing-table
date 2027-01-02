import { escapeHTML } from '@wordpress/escape-html';
import { __ } from '@wordpress/i18n';

import logo from '../assets/logo.png';
import thumbnail from '../assets/icon.svg';

// The step texts are printed as HTML. Only the part given here may hold tags, never the translation.
const text = (translated, part = '') => escapeHTML(translated).replace('%s', () => part);

const slug = 'my-pricing-table';

export const dashboardInfo = (info) => {
	const { version, adminUrl, googleFonts, googleFontsNonce } = info;

	return {
		name: `My Pricing Table`,
		displayName: `My Pricing Table - Create Responsive Pricing Tables`,
		description: __('A lightweight WordPress plugin that helps you create and embed beautiful, responsive pricing tables in minutes.', 'my-pricing-table'),
		slug,
		version,
		isPremium: false,
		adminUrl,
		googleFonts,
		googleFontsNonce,
		media: { logo, thumbnail },
		pages: {
			org: `https://wordpress.org/plugins/${slug}/`,
			landing: `https://pricing-table.bplugins.com/`,
			docs: `https://bplugins.com/support/`,
			pricing: 'https://bplugins.com/products/b-pricing-table/pricing/',
		},
		startButton: {
			label: __('Add New Table', 'my-pricing-table'),
			url: `post-new.php?post_type=bppt-pricing-table`
		}
	};
};

export const changelogs = [
	{
		version: '2.0.2',
		type: 'update',
		list: [
			'Security: saved style values are checked before they are printed.',
			'Security: visitors no longer see tables that are drafts, private or in the trash.',
			'Your pages use the included fonts (Lato, Poppins, Roboto, Rubik) and no longer load them from Google.',
			'Added a "Load Google Fonts" setting for the block editor. While it is on, the editor loads the fonts of your tables from Google.',
			'New sites load the styles only on pages with a pricing table. Existing sites keep loading them on every page.',
			'Fixed a critical error on WordPress 6.5 to 6.7.',
			'The plugin no longer deactivates B Pricing Table Pro.',
			'Updated the Codestar Framework to 2.3.1.',
			'New sites: gradients, text decoration, and text sizes for tablet and phone that you save in a block show on the page.',
		]
	},
	{
		version: '2.0.1',
		type: 'new',
		list: [
			'Added a Black Friday deal page with live sale prices.',
		]
	},
	{
		version: '2.0.0',
		type: 'update',
		list: [
			'Major update: Added powerful Gutenberg Block for Pricing Tables',
			'5 professionally designed responsive themes (Circular Badge, Ribbon Banner, Gradient Bar, Modern Card, Arrow Banner)',
			'Added container background, padding, margin, and border-radius controls',
			'Custom color overrides for headers, cards, buttons, and badges',
			'Responsive column controls for desktop, tablet, and mobile',
			'Modern React admin dashboard with live demo preview'
		]
	},
	{
		version: '1.0.1',
		type: 'update',
		list: [
			'updated codestar framework'
		]
	},
	{
		version: '1.0.0',
		type: 'new',
		list: [
			'Initial Release'
		]
	}
];

export const welcomeInfo = (adminUrl) => ({
	keywords: [__('5 Templates', 'my-pricing-table'), __('Responsive', 'my-pricing-table'), __('Color Schemes', 'my-pricing-table'), __('Shortcode Ready', 'my-pricing-table')],
	keywordsLabel: __('Features', 'my-pricing-table'),
	gettingStarted: {
		tabs: [
			{
				key: 'shortcode',
				label: __('ShortCode', 'my-pricing-table'),
				steps: [
					{
						num: 1,
						title: __('Create a Pricing Table', 'my-pricing-table'),
						body: text(
							/* translators: %s: Menu path. */
							__('Go to %s to configure your pricing plans and features.', 'my-pricing-table'),
							`<strong>${text(__('Pricing Table › Add New', 'my-pricing-table'))}</strong>`
						),
						link: { url: `${adminUrl}post-new.php?post_type=bppt-pricing-table`, label: __('Add New', 'my-pricing-table') }
					},
					{
						num: 2,
						title: __('Choose Style & Colors', 'my-pricing-table'),
						body: text(__('Select from 5 responsive templates, set currency symbols, plan prices, and feature items.', 'my-pricing-table'))
					},
					{
						num: 3,
						title: __('Copy Shortcode', 'my-pricing-table'),
						body: text(
							/* translators: %s: Shortcode. */
							__('Publish the table and copy the generated shortcode: %s.', 'my-pricing-table'),
							'<code>[bp-table id=POST_ID]</code>'
						),
						link: { url: `${adminUrl}edit.php?post_type=bppt-pricing-table`, label: __('View All Tables', 'my-pricing-table') }
					},
					{
						num: 4,
						title: __('Paste Anywhere', 'my-pricing-table'),
						body: text(__('Paste your shortcode into any post, page, widget, or page builder (Gutenberg, Elementor, etc.).', 'my-pricing-table'))
					}
				]
			}
		]
	},
	changelogs,
	changelogsLimit: 5,
	changelogsReadMoreLabel: __('View on WordPress.org', 'my-pricing-table')
});

export const demoInfo = {
	allInOneLabel: __('Live Demo Site', 'my-pricing-table'),
	allInOneLink: 'https://pricing-table.bplugins.com',
	demos: [
		{
			title: __('Pricing Templates', 'my-pricing-table'),
			children: [
				{
					title: __('Pricing Table Preview Style 1', 'my-pricing-table'),
					type: 'image',
					url: 'https://pricing-table.bplugins.com/wp-content/uploads/2021/06/style-1.png'
				},
				{
					title: __('Pricing Table Preview Style 3', 'my-pricing-table'),
					type: 'image',
					url: 'https://pricing-table.bplugins.com/wp-content/uploads/2021/06/style-3.png'
				},
				{
					title: __('Pricing Table Preview Style 4', 'my-pricing-table'),
					type: 'image',
					url: 'https://pricing-table.bplugins.com/wp-content/uploads/2021/06/style-4.png'
				},
				{
					title: __('Pricing Table Preview Style 5', 'my-pricing-table'),
					type: 'image',
					url: 'https://pricing-table.bplugins.com/wp-content/uploads/2021/06/style-5.png'
				}
			]
		},
		{
			title: __('Admin Settings', 'my-pricing-table'),
			children: [
				{
					title: __('Add New Pricing Table', 'my-pricing-table'),
					type: 'image',
					url: 'https://pricing-table.bplugins.com/wp-content/uploads/2021/06/pricing-dashboard.png'
				},
				{
					title: __('Pricing Table Settings', 'my-pricing-table'),
					type: 'image',
					url: 'https://pricing-table.bplugins.com/wp-content/uploads/2021/06/pricing-settings.png'
				}
			]
		}
	]
};
