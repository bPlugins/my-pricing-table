=== My Pricing Table ===
Contributors: bplugins,shihabshamim
Tags: pricing table, comparison table, table, pricing, block
Requires at least: 6.5
Tested up to: 7.2
Stable tag: 2.0.2
Requires PHP: 7.2
Donate link: https://www.buymeacoffee.com/abuhayat
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html


A lightweight WordPress plugin to create beautiful, customizable, and fully responsive pricing tables in minutes.

== Description ==

**[Live Demo](https://pricing-table.bplugins.com "Demo")**

= Features =
* **Powerful Gutenberg Block**: Create and customize pricing tables visually inside the block editor with instant live preview.
* **5 Professionally Designed Themes**: Includes Circular Price Badge, Ribbon & Banner, Gradient Bar, Modern Card, and Arrow Banner Gradient styles.
* **Fully Responsive**: Dedicated responsive column controls for desktop, tablet, and mobile displays.
* **Container & Card Styling**: Background color, padding, margin and border radius for the container and the cards, plus a border and shadow for the cards.
* **Color Customization**: Built-in preset color schemes plus custom overrides for headers, cards, buttons, and badges.
* **Featured & Recommended Badge**: Highlight popular plans with custom badge text, background color, text color, and hover effects.
* **Typography Controls**: Customizable font size, weight, line-height, and text transform. Lato, Poppins, Roboto and Rubik are included.
* **Currency Symbols**: Any currency symbol in the block; $, ¥, €, ৳ and ﷼ in shortcode tables.
* **Feature List with Status**: Toggle individual plan features on or off with checkmark and cross indicators.
* **Action Buttons**: Custom button labels, links, target window attributes, colors, hover states, and border radius.
* **Universal Shortcodes**: Classic CPT shortcode generator `[bp-table id=...]` compatible with all popular page builders (Elementor, Divi, Beaver Builder, etc.).
* **Lightweight & Fast**: Clean code and minimal footprint without bloat.

= ShortCode =

Follow the steps below to generate a shortcode:

1. Go to **Pricing Table › Add New** from the WordPress admin menu.
2. Configure the pricing plans, features, and styling according to your preference.
3. Publish the table and copy the generated shortcode: `[bp-table id=POST_ID]`.
4. Paste the shortcode into any page, post, widget, or page builder!

= Feedback = 
Liked this plugin? Hate it? Want a new feature? Just let us know: [Send your feedback](https://bplugins.com/support/)  

= ⭐ Checkout our other WordPress Plugins = 

🔥 **[Html5 Audio Player](https://audioplayerwp.com/)** – Best audio player plugin for WordPress.

🔥 **[Html5 Video Player](https://wpvideoplayer.com/)** – Best video player plugin for WordPress.

🔥 **[PDF Poster](https://pdfposter.com/)** – A fully-featured PDF Viewer Plugin for WordPress.

🔥 **[StreamCast](https://wordpress.org/plugins/streamcast)** – A fully-featured Radio Player Plugin for WordPress.

🔥 **[3D Viewer](https://3d-viewer.bplugins.com/)** – Display interactive 3D models on the web.

== Installation ==

1. Upload the `my-pricing-table` folder to your `/wp-content/plugins/` directory.
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. Use the **Pricing Table** Gutenberg block in the editor, or use the generated shortcode `[bp-table id="..."]` anywhere on your site.
4. To embed via PHP in your theme template, use: `<?php echo do_shortcode('[bp-table id="YOUR_ID"]'); ?>`

== Frequently Asked Questions ==

= Is My Pricing Table free? =

Yes, My Pricing Table is a free plugin.

= How do I display a pricing table on a page? =

Create a table under **Pricing Table → Add New Pricing Table**, copy the generated shortcode, and paste it into any page, post, or widget.

= Can I change the currency symbol? =

Yes. The Pricing Table block accepts any symbol. Shortcode tables offer $, ¥, €, ৳ and ﷼.

= Can I customize the button text and link? =

Yes, each table supports a custom call-to-action text and link.

= Can I use my own colors? =

Yes. You can use your preferred colors and pick a color scheme to match your website.

= Which fonts can I use? =

Lato, Poppins, Roboto and Rubik are included in the plugin. In the block you can also choose another Google font. The page shows it if your theme or the visitor's device has it. To preview such a font in the block editor, turn on **Pricing Table → Help And Demo → Settings → Load Google Fonts**.

= The styles are missing when my theme or a custom script adds a table. What can I do? =

On a new site, the plugin loads its styles only on pages with a pricing table. If it cannot find a table before the page starts, the styles load with the table, and after that on every page. The same goes for a table that arrives with Ajax or the REST API. Sites that used version 2.0.1 or older load them on every page, as before. To always load them, add this to your theme: `add_filter( 'bppt_load_table_styles', '__return_true' );`

== External Services ==

Pages your visitors see make no request to another server through this plugin.

= Google Fonts =

The block editor can load a Google font that you choose in a Pricing Table block, so that you can preview it. This happens only while **Load Google Fonts** is on (Pricing Table → Help And Demo → Settings). The setting is off on new sites. It is on if your site already had a Pricing Table block when you updated from version 2.0.1 or earlier, because the editor loaded these fonts before.

While it is on, the block editor also requests Lato, Poppins, Roboto and Rubik from Google when a block uses them, although these fonts are included in the plugin.

While it is on, the browser of the person editing sends its IP address, its user agent and the name of the font to Google (fonts.googleapis.com and fonts.gstatic.com) when the editor shows a block that uses the font.

This service is provided by Google: [Terms of Service](https://developers.google.com/fonts/terms), [Privacy Policy](https://policies.google.com/privacy).

= Links =

The plugin's dashboard has links to bplugins.com, wordpress.org and facebook.com. Nothing is sent to these sites unless you click a link.

== Source Code & Build ==

The files in `build/` are compiled from the readable source in these public repositories:

* This plugin: [github.com/bPlugins/my-pricing-table](https://github.com/bPlugins/my-pricing-table), tag `v2.0.2`
* bpl-tools, the shared bPlugins components: [github.com/bPlugins/bpl-tools](https://github.com/bPlugins/bpl-tools), tag `v3.1.2`

To build, put both folders next to each other and run in `my-pricing-table`:

1. `npm ci`
2. `npm run build`

== Third-Party Libraries ==

* [Codestar Framework](https://codestarframework.com/) 2.3.1, Premium edition, modified by bPlugins (GPLv2 or later). The changes are listed in `inc/csf/CHANGES.md`.
* [Font Awesome Free](https://fontawesome.com/), in Codestar Framework (icons CC BY 4.0, fonts SIL OFL 1.1, code MIT)
* Lato, Poppins, Roboto and Rubik fonts (SIL OFL 1.1), licences in `public/fonts/`
* [React Router](https://reactrouter.com/) (MIT)
* [Immer](https://immerjs.github.io/immer/) (MIT)
* [dnd kit](https://dndkit.com/) (MIT)

== Changelog ==

= 2.0.2 =
* Security: Saved style values are checked before they are printed on the page.
* Security: Visitors no longer see shortcode tables that are drafts, private, password-protected or in the trash.
* Fixed: Critical error on WordPress 6.5 to 6.7.
* Fixed: Activating the plugin no longer deactivates B Pricing Table Pro.
* Fixed: Pricing table settings could be missing or lost when another plugin includes Codestar Framework.
* Fixed: Very large pricing tables lost plans when they were saved.
* Changed: Your pages use the included fonts Lato, Poppins, Roboto and Rubik and no longer load them from Google.
* Changed: On new sites, styles no longer affect other parts of the page and load only on pages with a pricing table. Existing sites keep the styles of version 2.0.1 on every page.
* Added: "Load Google Fonts" setting for the block editor. It is off on new sites. While it is on, the editor loads the fonts of your tables from Google.
* Added: Shortcode `[bppt-table]`. `[bp-table]` keeps working.
* Removed: The Black Friday page.
* Updated: Codestar Framework 2.3.1.
* Security: Only users who can edit posts can list pricing tables through the REST API.
* Fixed: On new sites, gradient backgrounds of cards and buttons, text decoration, and the text sizes for tablet and phone that you save in a block show on the page. Existing sites keep the look their tables have. To switch these settings on there, add this to your theme: `add_filter( 'bppt_print_all_settings', '__return_true' );`
* Fixed: A second copy of the plugin no longer ends in a critical error.

= 2.0.1 =
* Added a Black Friday deal page with live sale prices.

= 2.0.0 =
* Major release: Introduced Gutenberg Block with live visual editor.
* Added 5 responsive built-in theme styles (Circular Badge, Ribbon Banner, Gradient Bar, Modern Card, Arrow Banner).
* Added container styling controls for background, padding, margin, and border radius.
* Added custom color override controls for card background, header, button, and badge.
* Added responsive column layout controls for desktop, tablet, and mobile devices.
* Added modern React admin dashboard with live demo preview and guide.
* Performance optimizations and style enhancements.

= 1.0.1 =
* Updated Codestar Framework.

= 1.0.0 =
* Initial Release.

== Upgrade Notice ==

= 2.0.2 =
Security release. Shortcode tables that are not published are no longer shown to visitors.
