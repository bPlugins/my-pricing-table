<?php
// phpcs:ignoreFile -- developer-only CLI tests, never shipped.
/**
 * Security tests of the 2.0.2 fixes, in memory: nothing is written to the database.
 * Usage: php -c <Local php.ini> security.php    Exit code 1 when a test fails.
 */
if ( 'cli' !== PHP_SAPI ) { exit; }
error_reporting( E_ALL & ~E_DEPRECATED );
define( 'DISABLE_WP_CRON', true ); define( 'WP_USE_THEMES', false );
$_SERVER += [ 'HTTP_HOST' => 'plugins.local', 'REQUEST_URI' => '/', 'REQUEST_METHOD' => 'GET', 'SERVER_NAME' => 'plugins.local', 'SERVER_PROTOCOL' => 'HTTP/1.1' ];
$GLOBALS['wp_filter'] = [ 'pre_option_active_plugins' => [ 10 => [ [ 'accepted_args' => 0, 'function' => function () { return [ 'my-pricing-table/pricing-table.php' ]; } ] ] ] ];
require dirname( __DIR__, 5 ) . '/wp-load.php';
$fail = 0; $n = 0;
$t = function ( $name, $ok ) use ( &$fail, &$n ) { $n++; if ( ! $ok ) { $fail++; echo "FAIL $name\n"; } };
$block = function ( $a ) { return do_blocks( '<!-- wp:bppt/pricing-table ' . serialize_block_attributes( $a ) . ' /-->' ); };

/* 1. Attack values in every place that reaches the <style> element. */
$evil = [ 'EVIL;}body{display:none}x{', 'EVIL</style><script>alert(1)</script>', 'EVIL" position:fixed; top:0', "EVIL' position:fixed", 'EVIL& position:fixed', 'EVIL&quot; position:fixed', 'url("//evil.test/EVIL")', 'url(javascript:EVIL)', 'url(data:text/html;base64,EVIL)', 'url(//x.test/a) EVIL;}b{', 'url(a);EVIL:1', 'url(EVIL', 'url(a{EVIL})', 'EVIL\\3b color:red', 'EVIL/*', '@import EVIL', 'expression(EVIL)', 'image-set("EVIL")', "EVIL\x01", 'rgb(EVIL', 'javascript:EVIL' ];
$shadow = function ( $e ) { return [ [ 'hOffset' => $e, 'vOffset' => $e, 'blur' => $e, 'spreed' => $e, 'spread' => $e, 'color' => $e ] ]; };
foreach ( [ 'demo-1', 'demo-2', 'demo-3', 'demo-4', 'demo-5' ] as $th ) {
	foreach ( $evil as $e ) {
		$box = [ 'top' => $e, 'right' => $e, 'bottom' => $e, 'left' => $e ]; $dev = [ 'desktop' => $e, 'tablet' => $e, 'mobile' => $e ];
		$ty  = [ 'fontFamily' => $e, 'fontWeight' => $e, 'fontStyle' => $e, 'textTransform' => $e, 'lineHeight' => $e, 'letterSpace' => $e, 'fontSize' => $dev ];
		$col = [ 'color' => $e, 'bgType' => 'gradient', 'bg' => $e, 'gradient' => $e ]; $bg = [ 'type' => 'gradient', 'color' => $e, 'gradient' => $e ];
		$st  = [ 'wrapBg' => $bg, 'wrapPadding' => $box, 'wrapMargin' => $box, 'cardBg' => $bg, 'cardPadding' => $box, 'cardMargin' => $box, 'cardShadow' => $shadow( $e ), 'btnShadow' => $shadow( $e ), 'btnPadding' => $box, 'cardBorderStyle' => 'solid', 'btnBorderStyle' => 'solid' ];
		foreach ( [ 'wrapRadius', 'cardRadius', 'cardBorderWidth', 'cardBorderColor', 'headerBg', 'titleColor', 'titleAlign', 'priceColor', 'priceBg', 'unitColor', 'featureColor', 'featureDisabledColor', 'badgeColor', 'badgeBg', 'badgeHoverColor', 'badgeHoverBg', 'badgeRadius', 'btnRadius', 'btnBorderWidth', 'btnBorderColor' ] as $k ) { $st[ $k ] = $e; }
		foreach ( [ 'titleTypo', 'priceTypo', 'unitTypo', 'featureTypo', 'btnTypo' ] as $k ) { $st[ $k ] = $ty; }
		foreach ( [ 'badgeColors', 'badgeHoverColors', 'btnColors', 'btnHoverColors' ] as $k ) { $st[ $k ] = $col; }
		foreach ( [ $e, [ 'color' => $e ], [ 'bg' => $e ] ] as $plan ) {
			$h = $block( [ 'theme' => $th, 'columnGap' => $dev, 'rowGap' => $dev, 'columns' => $dev, 'styles' => [ $th => $st ], 'tables' => [ [ 'name' => 'P', 'headerBg' => $plan, 'priceBg' => $plan, 'btnBg' => $plan, 'btnColor' => $plan, 'cardBg' => $plan ] ] ] );
			preg_match( '~<style>(.*?)</style>~s', $h, $m );
			$t( "$th css: $e", isset( $m[1] ) && false === strpos( $m[1], 'EVIL' ) && substr_count( $m[1], '{' ) === substr_count( $m[1], '}' ) && false === strpos( $h, '<script' ) );
		}
	}
}
$own = wp_parse_url( home_url(), PHP_URL_HOST );
foreach ( [ "url(https://$own/a.jpg?v=1)" => 1, "url(//$own/a.jpg)" => 1, 'url(/a/b.png)' => 1, 'url(data:image/png;base64,iVBORw0KGgo=)' => 1, "linear-gradient(90deg, #fff, #000), url(https://$own/a.jpg)" => 1, 'image-set(url(a.png) 1x, url(b.png) 2x)' => 1,
	'url(https://x.test/a.jpg)' => 0, 'url(//x.test/a.jpg)' => 0, 'url(///x.test/a.jpg)' => 0, 'url(http:x.test/a.jpg)' => 0, "url(//$own@x.test/a.jpg)" => 0, "url(//$own.x.test/a.jpg)" => 0, 'image-set(url(//x.test/a) 1x)' => 0 ] as $v => $kept ) {
	$h = $block( [ 'theme' => 'demo-1', 'styles' => [ 'demo-1' => [ 'wrapBg' => [ 'type' => 'solid', 'color' => $v ] ] ], 'tables' => [ [ 'name' => 'P' ] ] ] );
	$t( "image: $v", (bool) $kept === ( false !== strpos( $h, "background: $v !important" ) ) && ( $kept || false === strpos( $h, 'x.test' ) ) );
}
$t( 'semicolon at the end', '#ff0000' === bppt_clean_css_values( '#ff0000;' ) && [ 'a' => '10px' ] === bppt_clean_css_values( [ 'a' => '10px; ' ] ) );
/* 2. HTML in text fields and links stays text. */
$h = $block( [ 'tables' => [ [ 'name' => '<script>x</script>', 'currency' => '<img src=x onerror=1>', 'price' => '<b>1', 'unit' => '"><i>', 'badge' => '<svg onload=1>', 'isFeatured' => true, 'btnText' => '<u>', 'btnLink' => 'javascript:alert(1)', 'btnNewTab' => '"><script>', 'features' => [ [ 'text' => '<script>y</script>' ] ] ] ] ] );
$t( 'block text escaped', ! preg_match( '~<(script|img|svg|b|i|u)\b|javascript:~i', $h ) );

/* 3. Who sees which table. */
$pid = 97000000; $GLOBALS['cap'] = '';
$mk  = function ( $props ) use ( &$pid ) { $pid++; wp_cache_set( $pid, new WP_Post( (object) ( $props + [ 'ID' => $pid, 'post_type' => 'bppt-pricing-table', 'post_status' => 'publish', 'post_password' => '', 'post_author' => '999', 'post_title' => 'T', 'filter' => 'raw' ] ) ), 'posts' ); return $pid; };
add_filter( 'get_post_metadata', function ( $v, $id, $k ) { return $id > 97000000 && $id < 97001000 && '_bpptable_' === $k ? [ [ 'pricing_demo' => 'demo-1', 'pricing_table' => [ [ 'plan_name' => 'SECRET', 'plan_price' => '1', 'plan_currency' => '$', 'plan_price_unit' => 'm', 'plan_color_opt1' => 'none', 'plan_recommended' => '', 'plan_btn_text' => 'B', 'plan_btn_link' => '' ] ] ] ] : $v; }, 10, 3 );
add_filter( 'user_has_cap', function ( $c ) { foreach ( 'editor' === $GLOBALS['cap'] ? [ 'read', 'edit_posts', 'edit_others_posts', 'edit_published_posts', 'edit_private_posts', 'read_private_posts' ] : ( 'subscriber' === $GLOBALS['cap'] ? [ 'read' ] : [] ) as $x ) { $c[ $x ] = true; } return $c; } );
$cases = [ // props => [ visitor sees, editor sees, editor gets the note ]
	'publish'  => [ [], 1, 1, 0 ], 'draft' => [ [ 'post_status' => 'draft' ], 0, 1, 1 ], 'pending' => [ [ 'post_status' => 'pending' ], 0, 1, 1 ], 'private' => [ [ 'post_status' => 'private' ], 0, 1, 1 ],
	'future'   => [ [ 'post_status' => 'future' ], 0, 1, 1 ], 'trash' => [ [ 'post_status' => 'trash' ], 0, 1, 1 ], 'auto-draft' => [ [ 'post_status' => 'auto-draft' ], 0, 1, 1 ],
	'password' => [ [ 'post_password' => 'x' ], 0, 1, 1 ], 'other post type' => [ [ 'post_type' => 'post' ], 0, 0, 0 ],
];
foreach ( $cases as $name => $c ) {
	$id = $mk( $c[0] );
	foreach ( [ '' => $c[1], 'subscriber' => $c[1], 'editor' => $c[2] ] as $who => $sees ) {
		$GLOBALS['cap'] = $who;
		foreach ( [ 'shortcode' => do_shortcode( "[bp-table id=$id]" ), 'quoted id' => do_shortcode( "[bp-table id=\"$id\"]" ), 'tableId' => $block( [ 'tableId' => (string) $id ] ), 'id attribute' => $block( [ 'id' => $id ] ) ] as $via => $h ) {
			$t( "$name / " . ( $who ?: 'visitor' ) . " / $via", (bool) $sees === ( false !== strpos( $h, 'SECRET' ) ) );
			$t( "$name / " . ( $who ?: 'visitor' ) . " / $via note", ( 'editor' === $who && $c[3] ) === ( false !== strpos( $h, 'bppt-table-notice' ) ) );
		}
	}
}
$GLOBALS['cap'] = '';
$t( 'no Codestar on the front end', ! class_exists( 'CSF' ) );
$t( 'no Codestar ajax handlers without a login check', ! has_action( 'wp_ajax_nopriv_csf-export' ) && ! has_action( 'wp_ajax_nopriv_csf-import' ) );
echo "$n tests, $fail failed\n"; exit( $fail ? 1 : 0 );
