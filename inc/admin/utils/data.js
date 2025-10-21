const slug = 'my-pricing-table';
// import image  from '/src/admin/assets/pricing-table-block.png';

export const dashboardInfo = (info) => {
	const { version, isPremium, hasPro, adminUrl} = info;
	const proSuffix = isPremium ? ' Pro' : '';

	return {
		name: `Pricing Table Block${proSuffix}`,
		displayName: `Pricing Table Block${proSuffix} - Showcase Posts with Grid, List, Card Layouts and Filters`,
		description: 'Pricing Table Block is a powerful and flexible block plugin that allows you to display posts, display blog posts, and embed custom posts in a fully customizable and responsive layout.',
		slug,
		adminUrl,
		logo: `https://ps.w.org/${slug}/assets/icon-128x128.png`,
		banner: `https://ps.w.org/${slug}/assets/banner-772x250.png`,
		// banner: image,
		// video: 'https://www.youtube.com/watch?v=milYZrqLJsE',
		// isYoutube: true,
		// ...(isPremium && {
		// 	video: 'https://www.youtube.com/watch?v=milYZrqLJsE',
		// 	isYoutube: true,
		// }),
		version,
		isPremium,
		hasPro,
		pages: {
			org: `https://wordpress.org/plugins/${slug}/`,
			// landing: `https://bplugins.com/products/${slug}/`, //Learn More button aer jonno
			// docs: `https://bplugins.com/docs/${slug}/`,
			// pricing: `https://bplugins.com/products/${slug}/pricing`,
		},
		freemius: {
			product_id: 19836,
			plan_id: 32912,
			public_key: 'pk_a175d9d65767cc56ca88c39e031a9'
		}
	}
}

export const changelogs = [
	{
		version: '1.0.1',
		list: [
			'updated codestar framework'
		]
	},
	{
		version: '1.0.0',
		list: [
			'Initial Release'
		]
	}
];

export const pricingInfo = {
	cycles: [
		// {
		// 	cycle: 'monthly',
		// 	label: 'Monthly',
		// 	isDefault: false
		// },
		// {
		// 	cycle: 'annual',
		// 	label: 'Yearly',
		// 	isDefault: true
		// },
		{
			cycle: 'lifetime',
			label: 'Lifetime',
			isDefault: false
		}
	],
	plans: [
		{
			name: 'Single Site',
			quantity: 1,
			prices: {
				// monthly: '4.99',
				// annual: '47.88',
				lifetime: '29.99'
			},
			pricePrefix: '',
			priceSuffix: '',
			isFeatured: false,
			note: ''
		},
		{
			name: '3 Sites',
			quantity: 3,
			prices: {
				// monthly: '8.99',
				// annual: '83.88',
				lifetime: '59.99'
			},
			pricePrefix: '',
			priceSuffix: '',
			isFeatured: true,
			note: ''
		},
		{
			name: 'Unlimited Sites',
			quantity: 'null',
			prices: {
				// monthly: '33.99',
				// annual: '323.88',
				lifetime: '199.99'
			},
			pricePrefix: '',
			priceSuffix: '',
			isFeatured: false,
			note: ''
		}
	],
	features: [

		'Universal Shortcodes: Compatible with all page builders',
		'Powerful Gutenberg Block',
		'5 Built in template',
		'Responsive Design',
		'Use your preferred color',
		'Use custom currency symbol',
	],
	button: {
		label: 'Buy Now ➜'
	},
	featured: {
		text: 'Best Value'
	}
}

export const filterDemoInfo={
	categories:[
		{label: 'All', value: 'all',  col: 2, height: '330px',overflow: "hidden"},
		{label: 'Default',value: 'default',  col: 2, height: '20rem'},
		{label: 'Horizontal',value: 'horizontal',  col: 1, height: '30rem'},
		{label: 'Minimal',value: 'minimal',  col: 1, height: '30rem'},
		{label: 'Dark',value: 'dark',  col: 1, height: '30rem'},
		{label: 'Switchable',value: 'switchable',  col: 1,height: '30rem'},
		{label: 'Dark Minimalist',value: 'darkMinimalist',  col: 1, height: '30rem'}
	],
	demos: [
		{
			title: 'Default Pricing Table Basic Style',
			categories:['default'],
			url:'https://templates.bplugins.com/wp-content/uploads/2025/10/image.png'
		},
		{
			title: 'Default Pricing Table Standard Style',
			categories:['default'],
			url:'https://templates.bplugins.com/wp-content/uploads/2025/09/pricing-table-standard-demo.png'
		},
		{
			title: 'Default Pricing Table Ultimate Style',
			categories:['default'],
			url:'https://templates.bplugins.com/wp-content/uploads/2025/09/pricing-table-ultimate-demo.png'
		},
		{
			title: 'Horizontal Pricing Table Style',
			categories:['horizontal'],
			url:'https://templates.bplugins.com/wp-content/uploads/2025/09/horizantal.png'
		},
		{
			title: 'Minimal Pricing Table Style',
			categories:['minimal'],
			url:'https://templates.bplugins.com/wp-content/uploads/2025/09/test-–-test-2.png'
		},
		{
			title: 'Dark Pricing Table Style',
			categories:['dark'],
			url:'https://templates.bplugins.com/wp-content/uploads/2025/09/test-–-test-3.png'
		},
		{
			title: 'Switchable Pricing Table Style',
			categories:['switchable'],
			url:'https://templates.bplugins.com/wp-content/uploads/2025/09/test-–-test-4.png'
		},
		{
			title: 'DarkMinimalist Pricing Table Style ',
			categories:['darkMinimalist'],
			url:'https://templates.bplugins.com/wp-content/uploads/2025/09/pricing-table-darkminimakist.png'
		},
	]
}

// export const demoInfo = {
// 	title: 'Live Overview',
// 	description: 'Click on any style to view it live',
// 	allInOneLabel: 'See All Demo',
// 	allInOneLink: 'https://bblockswp.com/pricing-table-all-demos/',
// 	demos: [
// 		{
// 			icon: '',
// 			title: 'Pricing Table- Default Style',
// 			description: '',
// 			category: '',
// 			type: 'iframe',
// 			url: 'https://bblockswp.com/demo/pricing-table-default-style/'
// 		},
// 		{
// 			icon: '',
// 			title: 'Pricing Table- Default Style Two',
// 			description: '',
// 			category: '',
// 			type: 'iframe',
// 			url: 'https://bblockswp.com/demo/pricing-table-default-style-two/'
// 		},
// 		{
// 			icon: '',
// 			title: 'Pricing Table- Default Style Three',
// 			description: '',
// 			category: '',
// 			type: 'iframe',
// 			url: 'https://bblockswp.com/demo/pricing-table-default-style-three/'
// 		},
// 		{
// 			icon: '',
// 			title: 'Pricing Table- Horizontal Style',
// 			description: '',
// 			category: '',
// 			type: 'iframe',
// 			url: 'https://bblockswp.com/demo/pricing-table-horizontal-style/'
// 		},
// 		{
// 			icon: '',
// 			title: 'Pricing Table- Minimal Style',
// 			description: '',
// 			category: '',
// 			type: 'iframe',
// 			url: 'https://bblockswp.com/demo/pricing-table-minimal-style/'
// 		},
// 		{
// 			icon: '',
// 			title: 'Pricing Table- Dark Style',
// 			description: '',
// 			category: '',
// 			type: 'iframe',
// 			url: 'https://bblockswp.com/demo/pricing-table-dark-style/'
// 		},
// 		{
// 			icon: '',
// 			title: 'Pricing Table- Switchable Style',
// 			description: '',
// 			category: '',
// 			type: 'iframe',
// 			url: 'https://bblockswp.com/demo/pricing-table-switchable-style/'
// 		},
// 		{
// 			icon: '',
// 			title: 'Pricing Table- DarkMinimalist Style',
// 			description: '',
// 			category: '',
// 			type: 'iframe',
// 			url: 'https://bblockswp.com/demo/pricing-table-darkminimalist-style/'
// 		}
// 	]
// }

// !
// export const featureCompareInfo = {
// 	title: 'Features',
// 	plans: [
// 		{
// 			id: 'ztbk4ex2fyi',
// 			name: 'Free Plan',
// 			color: '#485781'
// 		},
// 		{
// 			id: 'lhmjqhkeyi',
// 			name: `<span style='color: #485781;'>Pro Start from </span><span style='font-size: 1.3em;'>47.88/y</span>`,
// 			color: '#146EF5'
// 		}
// 	],
// 	features: [
// 		{
// 			label: 'Multiple Layouts (Grid, Masonry, Ticker, and Slider)',
// 			plans: ['ztbk4ex2fyi', 'lhmjqhkeyi']
// 		},
// 		{
// 			label: 'Sub Layout (Left/Right Image, Overlay Box, Title Meta, and more)',
// 			plans: ['ztbk4ex2fyi', 'lhmjqhkeyi']
// 		},
// 		{
// 			label: 'More Layouts and Sub Layouts',
// 			plans: ['lhmjqhkeyi']
// 		},
// 		{
// 			label: 'Customization for Post Ticker layout',
// 			plans: ['lhmjqhkeyi']
// 		},
// 		{
// 			label: 'Shortcode to display the posts block anywhere',
// 			plans: ['lhmjqhkeyi']
// 		},
// 		{
// 			label: 'Post Query (filter by post type, categories, author, post count, and order)',
// 			plans: ['ztbk4ex2fyi', 'lhmjqhkeyi']
// 		},
// 		{
// 			label: 'Display Pages & Custom Post Types',
// 			plans: ['lhmjqhkeyi']
// 		},
// 		{
// 			label: 'Advanced Filtering (filter by tag, taxonomy, author, and more)',
// 			plans: ['lhmjqhkeyi']
// 		},
// 		{
// 			label: 'Post Offset (skip the first [n] posts)',
// 			plans: ['lhmjqhkeyi']
// 		},
// 		{
// 			label: 'Include/Exclude Posts by IDs and Exclude Current Post',
// 			plans: ['lhmjqhkeyi']
// 		},
// 		{
// 			label: 'Custom Post Query Hook',
// 			plans: ['lhmjqhkeyi']
// 		},
// 		{
// 			label: 'Show/Hide Post Elements (feature image, title, metadata, excerpt, and read more button)',
// 			plans: ['ztbk4ex2fyi', 'lhmjqhkeyi']
// 		},
// 		{
// 			label: 'Customize/Style Post Element (feature image, title, metadata, excerpt, and read more button)',
// 			plans: ['ztbk4ex2fyi', 'lhmjqhkeyi']
// 		},
// 		{
// 			label: 'Fully Responsiveness for mobile, tablet, and desktop',
// 			plans: ['ztbk4ex2fyi', 'lhmjqhkeyi']
// 		},
// 		{
// 			label: 'Customizable Pagination',
// 			plans: ['lhmjqhkeyi']
// 		},
// 		{
// 			label: 'Rearrange/Sort post title and metadata',
// 			plans: ['lhmjqhkeyi']
// 		},
// 		{
// 			label: 'Feature Image custom size',
// 			plans: ['lhmjqhkeyi']
// 		},
// 		{
// 			label: 'Display Reading Time',
// 			plans: ['lhmjqhkeyi']
// 		},
// 		{
// 			label: 'Show Excerpt from Main Content',
// 			plans: ['lhmjqhkeyi']
// 		},
// 		{
// 			label: 'Enable/Disable Meta Author link',
// 			plans: ['lhmjqhkeyi']
// 		},
// 		{
// 			label: 'Custom Meta icons',
// 			plans: ['lhmjqhkeyi']
// 		}
// 	]
// }