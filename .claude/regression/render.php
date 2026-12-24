<?php
// phpcs:ignoreFile -- developer-only CLI harness, never shipped.
/**
 * Old-user regression harness. Renders saved-content fixtures through the real WordPress install.
 * Writes nothing to the database: block markup is rendered in memory and legacy
 * `_bpptable_` meta is injected with a `get_post_metadata` filter.
 *
 * Usage: php -c <Local php.ini> render.php <output-dir>
 */
if ( 'cli' !== PHP_SAPI ) { exit; }
error_reporting( E_ALL );
define( 'DISABLE_WP_CRON', true );
define( 'WP_USE_THEMES', false );
$out = rtrim( $argv[1], '/\\' );
$_SERVER += [ 'HTTP_HOST' => 'plugins.local', 'REQUEST_URI' => '/', 'REQUEST_METHOD' => 'GET', 'SERVER_NAME' => 'plugins.local', 'SERVER_PROTOCOL' => 'HTTP/1.1' ];
$_SERVER['HTTP_HOST'] = 'plugins.local';
// Load only this plugin, in memory. The site's real active_plugins option is not touched.
$GLOBALS['wp_filter'] = [ 'pre_option_active_plugins' => [ 10 => [ [ 'accepted_args' => 0, 'function' => function () { return [ 'my-pricing-table/pricing-table.php' ]; } ] ] ] ];
require dirname( __DIR__, 5 ) . '/wp-load.php';

if ( ! class_exists( 'BPPTPricingTable' ) ) { fwrite( STDERR, "Plugin is not active\n" ); exit( 2 ); }

$notices = [];
set_error_handler( function ( $no, $msg, $file, $line ) use ( &$notices, &$current ) {
	if ( false !== strpos( str_replace( '\\', '/', $file ), 'my-pricing-table' ) ) {
		$notices[ $current ][] = basename( $file ) . ":$line $msg";
	}
	return true;
} );

/* ---------- fixtures ---------- */
$themes = [ 'demo-1', 'demo-2', 'demo-3', 'demo-4', 'demo-5' ];
$typo   = function ( $f ) { return [ 'fontFamily' => $f, 'fontWeight' => 600, 'textTransform' => 'uppercase', 'lineHeight' => '40px', 'letterSpace' => '1px', 'fontSize' => [ 'desktop' => 26, 'tablet' => 22, 'mobile' => 19 ] ]; };
$box    = function ( $a, $b ) { return [ 'top' => $a, 'right' => $b, 'bottom' => $a, 'left' => $b ]; };
$custom = [
	'wrapBg' => [ 'type' => 'solid', 'color' => '#fdf6e3' ], 'wrapPadding' => $box( '25px', '15px' ), 'wrapMargin' => $box( '10px', '0px' ), 'wrapRadius' => '12px',
	'cardBg' => [ 'type' => 'solid', 'color' => '#eef7ff' ], 'cardPadding' => $box( '12px', '14px' ), 'cardMargin' => $box( '6px', '0px' ), 'cardRadius' => '16px',
	'cardShadow' => [ [ 'hOffset' => '2px', 'vOffset' => '4px', 'blur' => '9px', 'spreed' => '1px', 'color' => '#336699', 'isInset' => false ] ],
	'cardBorderStyle' => 'dashed', 'cardBorderWidth' => '3px', 'cardBorderColor' => '#aa3300',
	'titleColor' => '#112233', 'titleAlign' => 'left', 'titleTypo' => $typo( 'Lato' ),
	'priceColor' => '#223344', 'priceBg' => '#ffdd55', 'priceTypo' => $typo( 'Roboto' ), 'unitColor' => '#445566', 'unitTypo' => $typo( 'Rubik' ),
	'featureColor' => '#556677', 'featureDisabledColor' => '#cc0000', 'featureTypo' => $typo( 'Poppins' ),
	'badgeColors' => [ 'color' => '#000000', 'bgType' => 'solid', 'bg' => '#00ff99' ], 'badgeHoverColors' => [ 'color' => '#ffffff', 'bgType' => 'solid', 'bg' => '#009955' ], 'badgeRadius' => '8px',
	'btnColors' => [ 'color' => '#ffff00', 'bgType' => 'solid', 'bg' => '#550055' ], 'btnHoverColors' => [ 'color' => '#00ffff', 'bgType' => 'solid', 'bg' => '#220022' ],
	'btnTypo' => $typo( 'Lato' ), 'btnPadding' => $box( '9px', '21px' ), 'btnRadius' => '18px', 'btnBorderStyle' => 'solid', 'btnBorderWidth' => '2px', 'btnBorderColor' => '#009900',
	'btnShadow' => [ [ 'hOffset' => '0px', 'vOffset' => '3px', 'blur' => '6px', 'spreed' => '0px', 'color' => '#999999', 'isInset' => false ] ],
];
$feat  = [ [ 'text' => 'Enabled item', 'enabled' => true ], [ 'text' => 'Disabled item', 'enabled' => false ], [ 'text' => 'No flag' ] ];
$plans = [
	[ 'name' => 'Starter', 'price' => '9.99', 'currency' => '€', 'unit' => 'week', 'badge' => '', 'isFeatured' => true, 'colorScheme' => 'default', 'btnText' => 'Go', 'btnLink' => 'https://example.com/?a=1&b=2', 'btnNewTab' => true, 'features' => $feat ],
	[ 'name' => 'Team', 'price' => '29', 'currency' => '৳', 'unit' => 'month', 'badge' => 'Best <b>value</b>', 'isFeatured' => true, 'colorScheme' => 'purple', 'btnText' => 'Buy', 'btnLink' => '#', 'headerBg' => '#8800cc', 'btnBg' => '#cc0088', 'btnColor' => '#ffffee', 'cardBg' => '#fff0fa', 'features' => $feat ],
	[ 'name' => 'Pro', 'price' => '99', 'currency' => '$', 'unit' => 'year', 'colorScheme' => 'blue', 'btnText' => 'Order', 'btnLink' => '', 'features' => [] ],
	[ 'name' => 'Max', 'price' => '199', 'currency' => '$', 'unit' => 'year', 'colorScheme' => 'unknown', 'btnText' => 'Order', 'btnLink' => '/x', 'features' => $feat ],
];
$fx = [ 'block-untouched' => [] ]; // the comment a user gets when nothing is changed: `<!-- wp:bppt/pricing-table /-->`
foreach ( $themes as $t ) {
	$fx[ "block-default-$t" ] = [ 'theme' => $t ];
	$fx[ "block-custom-$t" ]  = [ 'theme' => $t, 'columns' => [ 'desktop' => 4, 'tablet' => 2, 'mobile' => 1 ], 'columnGap' => [ 'desktop' => '24px', 'tablet' => '12px', 'mobile' => '6px' ], 'rowGap' => [ 'desktop' => '18px', 'tablet' => '9px', 'mobile' => '5px' ], 'tables' => $plans, 'styles' => [ $t => $custom ] ];
}
$fx['edge-gradient-backgrounds'] = [ 'styles' => [ 'demo-1' => [ 'wrapBg' => [ 'type' => 'gradient', 'color' => '', 'gradient' => 'linear-gradient(90deg,#ff0000,#0000ff)' ], 'cardBg' => [ 'type' => 'gradient', 'color' => '#ffffff', 'gradient' => 'linear-gradient(90deg,#00ff00,#ffff00)' ] ] ] ];
$fx['edge-image-background']     = [ 'styles' => [ 'demo-1' => [ 'wrapBg' => [ 'type' => 'image', 'color' => '', 'image' => [ 'url' => 'http://plugins.local/x.png' ] ] ] ] ];
$fx['edge-gradient-button']      = [ 'styles' => [ 'demo-1' => [ 'btnColors' => [ 'color' => '#ffffff', 'bgType' => 'gradient', 'bg' => '#323232', 'gradient' => 'linear-gradient(90deg,#ff0000,#0000ff)' ] ] ] ];
$fx['edge-partial-typography']   = [ 'styles' => [ 'demo-1' => [ 'titleTypo' => [ 'fontSize' => [ 'desktop' => 31 ] ], 'btnPadding' => [ 'top' => '3px' ] ] ] ];
$fx['edge-numeric-columns']      = [ 'columns' => 2, 'columnGap' => '40px', 'rowGap' => '5px' ];
$fx['edge-empty-strings']        = [ 'tables' => [ [ 'name' => '', 'price' => '', 'currency' => '', 'unit' => '', 'btnText' => '', 'btnLink' => '', 'features' => [] ] ] ];
$fx['edge-no-tables']            = [ 'tables' => [] ];
$fx['edge-table-id']             = [ 'tableId' => '99000003' ];
$fx['edge-legacy-id-attribute']  = [ 'id' => 99000001 ];
$fx['edge-align-full']           = [ 'align' => 'full' ];

/* legacy CPT meta exactly as Codestar saves it */
$legacy = [];
foreach ( $themes as $n => $t ) {
	$legacy[ 99000001 + $n ] = [ 'pricing_demo' => $t, 'pricing_table' => array_map( function ( $i ) {
		$c1 = [ 'none', 'basic', 'standard', 'ultimite' ]; $c2 = [ 'none', 'pink', 'purple', 'lemon' ]; $c3 = [ 'none', 'purple', 'pink', 'none' ]; $c4 = [ 'none', 'orange', 'purple', 'none' ]; $c5 = [ 'none', 'green', 'blue', 'none' ];
		return [ 'plan_name' => "Plan $i", 'plan_price' => (string) ( 22 + $i ), 'plan_currency' => [ '$', '¥', '€', '৳' ][ $i ], 'plan_price_unit' => 'Per Month',
			'plan_color_opt1' => $c1[ $i ], 'plan_color_opt2' => $c2[ $i ], 'plan_color_opt3' => $c3[ $i ], 'plan_color_opt4' => $c4[ $i ], 'plan_color_opt5' => $c5[ $i ],
			'plan_recommended' => 1 === $i ? '1' : '', 'plan_recommded_text' => 'Hot', 'plan_btn_text' => 'Order Now', 'plan_btn_link' => 'https://example.com',
			'plan_features' => [ [ 'feat_item_chk' => '1', 'feat_item' => 'On' ], [ 'feat_item_chk' => '', 'feat_item' => 'Off' ] ] ];
	}, [ 0, 1, 2, 3 ] ) ];
}
$min = [ 'plan_name' => 'P', 'plan_price' => '1', 'plan_currency' => '$', 'plan_price_unit' => 'mo', 'plan_color_opt1' => 'none', 'plan_color_opt3' => 'none', 'plan_recommended' => '', 'plan_btn_text' => 'B', 'plan_btn_link' => '' ];
$legacy[99000011] = [ 'pricing_demo' => 'demo-3', 'pricing_table' => [ $min ] ];          // demo-3, plan without features
$legacy[99000012] = [ 'pricing_demo' => 'demo-1', 'pricing_table' => '' ];                // no plans added yet
$legacy[99000013] = [ 'pricing_demo' => 'demo-1' ];                                       // key missing
// The tables as published posts, in memory only (the shortcode checks the post since 2.0.2).
$put_post = function ( $id, $props = [] ) {
	wp_cache_set( $id, new WP_Post( (object) ( $props + [ 'ID' => $id, 'post_type' => 'bppt-pricing-table', 'post_status' => 'publish', 'post_password' => '', 'post_author' => '1', 'post_title' => 'T', 'filter' => 'raw' ] ) ), 'posts' );
};
foreach ( array_keys( $legacy ) as $id ) { $put_post( $id ); }
add_filter( 'get_post_metadata', function ( $v, $id, $key, $single ) use ( $legacy ) {
	return ( '_bpptable_' === $key && isset( $legacy[ $id ] ) ) ? [ $legacy[ $id ] ] : $v;
}, 10, 4 );

/* ---------- render ---------- */
@mkdir( "$out/fragments", 0777, true );
@mkdir( "$out/pages", 0777, true );
$jobs = [];
foreach ( $fx as $name => $attrs ) { $jobs[ $name ] = '<!-- wp:bppt/pricing-table ' . ( $attrs ? serialize_block_attributes( $attrs ) . ' ' : '' ) . '/-->'; }
foreach ( $themes as $n => $t ) { $jobs[ "legacy-$t" ] = '[bp-table id=' . ( 99000001 + $n ) . ']'; }
$jobs += [ 'legacy-demo-3-no-features' => '[bp-table id=99000011]', 'legacy-no-plans' => '[bp-table id=99000012]', 'legacy-plans-key-missing' => '[bp-table id=99000013]', 'legacy-unknown-id' => '[bp-table id=98999999]', 'legacy-no-id' => '[bp-table]' ];
$html = [];
foreach ( $jobs as $name => $content ) {
	$current = $name;
	try { $html[ $name ] = do_shortcode( do_blocks( $content ) ); }
	catch ( Throwable $e ) { $html[ $name ] = ''; $notices[ $name ][] = 'FATAL ' . get_class( $e ) . ': ' . $e->getMessage() . ' at ' . basename( $e->getFile() ) . ':' . $e->getLine(); }
	$html[ $name ] = preg_replace( '/bppt-block-\d+/', 'bppt-block-N', $html[ $name ] );
	file_put_contents( "$out/fragments/$name.html", str_replace( "\r", '', $html[ $name ] ) );
}
$current = 'wp_head';
add_filter( 'bppt_load_table_styles', '__return_true' ); // there is no page query here
ob_start(); do_action( 'wp_enqueue_scripts' ); wp_print_styles(); $css = ob_get_clean();
$link = function ( $handle ) { $o = wp_styles()->registered[ $handle ]; if ( ! $o->src ) { $o = wp_styles()->registered[ $o->deps[0] ]; } // google_font: an alias of bppt-fonts since 2.0.2
	 return "<link rel='stylesheet' id='$handle-css' href='" . $o->src . "'>\n"; };
$page = function ( $file, $css, $h ) use ( $out ) {
	file_put_contents( "$out/pages/$file.html", '<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">' . $css . "</head><body class=\"wp-embed-responsive\"><div class=\"wp-site-blocks\"><main class=\"entry-content\" style=\"max-width:1200px;margin:40px auto\">$h</main></div></body></html>" );
};
$theme_css = preg_replace( "/<link[^>]*(?:bppt|google_font)[^>]*>\s*/", '', $css );
foreach ( $html as $name => $h ) {
	if ( ! preg_match( '/^legacy-demo-(\d)$/', $name, $n ) ) { $page( $name, $css, $h ); continue; }
	$own  = $link( "bppt_pt_style_{$n[1]}" );
	$rest = $link( 'google_font' ); foreach ( range( 1, 5 ) as $i ) { if ( $i !== (int) $n[1] ) { $rest .= $link( "bppt_pt_style_$i" ); } }
	$page( "$name~v101", $theme_css . $own . $link( 'google_font' ), $h ); // layout as in 1.0.1: only the template's own sheet
	$page( $name, $theme_css . $own . $rest, $h );                                                       // shortcode only, block assets on demand (block themes)
	$page( "$name~blockcss", $theme_css . $own . $link( 'bppt-pricing-table-style' ) . $rest, $h );      // block CSS also present: classic themes, block on the page, or block with tableId
}
preg_match_all( "/id='([^']+)-css'/", $css . '', $m );
preg_match_all( '/id="([^"]+)-css"/', $css . '', $m2 );
ksort( $notices );
file_put_contents( "$out/fixtures.json", json_encode( $fx, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) );
file_put_contents( "$out/php-notices.json", json_encode( array_map( function ( $n ) { return array_values( array_unique( $n ) ); }, $notices ), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES ) );
$db = $GLOBALS['wpdb'];
echo json_encode( [ 'wp' => $GLOBALS['wp_version'], 'php' => PHP_VERSION, 'plugin' => BPPT_PLUGIN_VERSION, 'rendered' => count( $html ), 'theme' => get_stylesheet(), 'styles_on_page' => array_values( array_filter( array_merge( $m[1], $m2[1] ), function ( $s ) { return preg_match( '/bppt|google_font|pricing/', $s ); } ) ),
	'local_tables' => (int) $db->get_var( "SELECT COUNT(*) FROM {$db->posts} WHERE post_type='bppt-pricing-table'" ), 'block_supports_editor' => post_type_supports( 'bppt-pricing-table', 'editor' ), 'is_plugin_active_defined_on_front' => function_exists( 'is_plugin_active' ) ], JSON_PRETTY_PRINT ), "\n";
