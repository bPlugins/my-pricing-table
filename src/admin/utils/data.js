import logo from '../assets/logo.png';
import thumbnail from '../assets/icon.svg';

const slug = 'my-pricing-table';

export const dashboardInfo = (info) => {
	const { version, adminUrl, googleFonts, googleFontsNonce } = info;

	return {
		name: `My Pricing Table`,
		displayName: `My Pricing Table - Create Responsive Pricing Tables`,
		description: 'A lightweight WordPress plugin that helps you create and embed beautiful, responsive pricing tables in minutes.',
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
			label: 'Add New Table',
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
			'Template fonts (Lato, Poppins, Roboto, Rubik) are now included in the plugin and no longer load from Google.',
			'Added a "Load Google Fonts" setting for the block editor.',
			'Styles load only on pages with a pricing table.',
			'Fixed a critical error on WordPress 6.5 to 6.7.',
			'The plugin no longer deactivates B Pricing Table Pro.',
			'Updated the Codestar Framework to 2.3.1.',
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
	keywords: ['5 Templates', 'Responsive', 'Color Schemes', 'Shortcode Ready'],
	keywordsLabel: 'Features',
	gettingStarted: {
		tabs: [
			{
				key: 'shortcode',
				label: 'ShortCode',
				steps: [
					{
						num: 1,
						title: 'Create a Pricing Table',
						body: 'Go to <strong>Pricing Table › Add New</strong> to configure your pricing plans and features.',
						link: { url: `${adminUrl}post-new.php?post_type=bppt-pricing-table`, label: 'Add New' }
					},
					{
						num: 2,
						title: 'Choose Style & Colors',
						body: 'Select from 5 responsive templates, set currency symbols, plan prices, and feature items.'
					},
					{
						num: 3,
						title: 'Copy Shortcode',
						body: 'Publish the table and copy the generated shortcode: <code>[bp-table id=POST_ID]</code>.',
						link: { url: `${adminUrl}edit.php?post_type=bppt-pricing-table`, label: 'View All Tables' }
					},
					{
						num: 4,
						title: 'Paste Anywhere',
						body: 'Paste your shortcode into any post, page, widget, or page builder (Gutenberg, Elementor, etc.).'
					}
				]
			}
		]
	},
	changelogs,
	changelogsLimit: 5,
	changelogsReadMoreLabel: 'View on WordPress.org'
});

export const demoInfo = {
	allInOneLabel: 'Live Demo Site',
	allInOneLink: 'https://pricing-table.bplugins.com',
	demos: [
		{
			title: 'Pricing Templates',
			children: [
				{
					title: 'Pricing Table Preview Style 1',
					type: 'image',
					url: 'https://pricing-table.bplugins.com/wp-content/uploads/2021/06/style-1.png'
				},
				{
					title: 'Pricing Table Preview Style 3',
					type: 'image',
					url: 'https://pricing-table.bplugins.com/wp-content/uploads/2021/06/style-3.png'
				},
				{
					title: 'Pricing Table Preview Style 4',
					type: 'image',
					url: 'https://pricing-table.bplugins.com/wp-content/uploads/2021/06/style-4.png'
				},
				{
					title: 'Pricing Table Preview Style 5',
					type: 'image',
					url: 'https://pricing-table.bplugins.com/wp-content/uploads/2021/06/style-5.png'
				}
			]
		},
		{
			title: 'Admin Settings',
			children: [
				{
					title: 'Add New Pricing Table',
					type: 'image',
					url: 'https://pricing-table.bplugins.com/wp-content/uploads/2021/06/pricing-dashboard.png'
				},
				{
					title: 'Pricing Table Settings',
					type: 'image',
					url: 'https://pricing-table.bplugins.com/wp-content/uploads/2021/06/pricing-settings.png'
				}
			]
		}
	]
};
