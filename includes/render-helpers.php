<?php
/**
 * Helpers for the block's front-end output (src/render.php).
 */

if (!defined('ABSPATH')) {
  exit;
}

/**
 * Whether a saved style value can be printed in the block's <style> element.
 *
 * Refuses anything that could end the declaration, the rule or the element. An image address is allowed in
 * url() without quotes: http(s), relative, or an embedded image. Quotes and "&" are refused: esc_attr() turns them into entities, and the ";" of an entity ends a declaration.
 * The editor uses the same rules: src/utils/cleanCSSValues.js.
 *
 * @param string $value Saved value: a colour, length, gradient, font name…
 * @return bool
 */
function bppt_is_safe_css_value($value) {
  // A plain image address is safe: take it out before the other checks.
  $value = preg_replace('~\burl\(\s*(?:(?:https?:)?[\w\-./%?=+,@\~#]+|data:image/[a-z+]+;base64,[a-z0-9+/=]+)\s*\)~i', '', $value);

  return !preg_match('~[;{}<>\\\\"\'&\x00-\x08\x0B\x0C\x0E-\x1F]|/\*|\*/|@import|javascript:|(?:url|src|element|expression|paint)\s*\(~i', $value)
    && substr_count($value, '(') === substr_count($value, ')');
}

/**
 * Removes a semicolon at the end of a value, as in "#ff0000;".
 *
 * @param string $value Saved value.
 * @return string
 */
function bppt_trim_css_end($value) {
  return preg_replace('~\s*;\s*$~D', '', $value);
}

/**
 * Removes unsafe values from saved styles, so the default is used for them. Safe values are not changed.
 *
 * @param mixed $values Saved styles: an array of any depth, or one value.
 * @return mixed The same styles without the unsafe values; an unsafe single value becomes ''.
 */
function bppt_clean_css_values($values) {
  if (is_string($values)) {
    $values = bppt_trim_css_end($values);

    return bppt_is_safe_css_value($values) ? $values : '';
  }

  if (!is_array($values)) {
    return $values;
  }

  foreach ($values as $key => $value) {
    if (is_string($value)) {
      $value = $values[$key] = bppt_trim_css_end($value);
    }

    if (is_string($value) && !bppt_is_safe_css_value($value)) {
      unset($values[$key]);
    } elseif (is_array($value)) {
      $values[$key] = bppt_clean_css_values($value);
    }
  }

  return $values;
}

/**
 * Keeps the parts of a saved list that are text or numbers. Anything else would print "Array" or stop PHP 8.
 *
 * @param array $values Saved list, for example one size per device.
 * @return array
 */
function bppt_keep_scalars($values) {
  return array_filter($values, 'is_scalar');
}

/**
 * Removes style values of a wrong type, so the default is used for them. Other values are not changed.
 *
 * @param array $styles   Saved styles of one theme.
 * @param array $defaults Default styles of the theme.
 * @return array
 */
function bppt_drop_wrong_style_types($styles, $defaults) {
  foreach ($styles as $key => $value) {
    if (!is_array($value)) {
      continue;
    }

    // One colour, size or keyword is expected.
    if (!is_array($defaults[$key] ?? '')) {
      unset($styles[$key]);
      continue;
    }

    foreach ($value as $part => $item) {
      if (!is_array($item)) {
        continue;
      }

      // Lists inside a style: a font size per device, and the shadows.
      if ('fontSize' === $part || is_int($part)) {
        $styles[$key][$part] = bppt_keep_scalars($item);
      } else {
        unset($styles[$key][$part]);
      }
    }
  }

  return $styles;
}

/**
 * Prepares a saved plan of the block for printing. The type of these values is not checked when a post is saved,
 * and PHP 8 stops with an error on a list where text is expected. A correct plan is not changed.
 *
 * @param mixed $plan Saved plan.
 * @return array
 */
function bppt_clean_plan($plan) {
  if (!is_array($plan)) {
    return [];
  }

  foreach (['name', 'price', 'currency', 'unit', 'badge', 'btnText', 'btnLink'] as $key) {
    if (isset($plan[$key]) && !is_scalar($plan[$key])) {
      unset($plan[$key]);
    }
  }

  foreach (['headerBg', 'priceBg', 'btnBg', 'btnColor', 'cardBg'] as $key) {
    if (isset($plan[$key])) {
      $color      = bppt_clean_css_values($plan[$key]);
      $plan[$key] = is_array($color) ? bppt_keep_scalars($color) : $color;
    }
  }

  if (isset($plan['features'])) {
    $plan['features'] = is_array($plan['features']) ? $plan['features'] : [];

    foreach ($plan['features'] as $index => $feature) {
      if (!is_array($feature)) {
        $plan['features'][$index] = [];
      } elseif (isset($feature['text']) && !is_scalar($feature['text'])) {
        unset($plan['features'][$index]['text']);
      }
    }
  }

  return $plan;
}

/**
 * Prepares the saved plans of a classic table for printing, for the same reason as bppt_clean_plan().
 *
 * Missing texts become empty, which prints the same. Correct plans are not changed.
 *
 * @param mixed $plans Saved plans.
 * @return array[]
 */
function bppt_clean_classic_plans($plans) {
  $texts = ['plan_name', 'plan_price', 'plan_currency', 'plan_price_unit', 'plan_color_opt1', 'plan_color_opt2', 'plan_color_opt3', 'plan_color_opt4', 'plan_color_opt5', 'plan_recommended', 'plan_recommded_text', 'plan_btn_text', 'plan_btn_link'];
  $clean = [];

  foreach (is_array($plans) ? $plans : [] as $plan) {
    if (!is_array($plan)) {
      continue;
    }

    foreach ($texts as $key) {
      $plan[$key] = isset($plan[$key]) && is_scalar($plan[$key]) ? $plan[$key] : '';
    }

    if (isset($plan['plan_features'])) {
      $features = is_array($plan['plan_features']) ? array_filter($plan['plan_features'], 'is_array') : [];

      foreach ($features as $index => $feature) {
        foreach (['feat_item', 'feat_item_chk'] as $key) {
          $features[$index][$key] = isset($feature[$key]) && is_scalar($feature[$key]) ? $feature[$key] : '';
        }
      }

      $plan['plan_features'] = $features;
    }

    $clean[] = $plan;
  }

  return $clean;
}

// Color scheme mapper for each theme
function bppt_get_effective_scheme( $theme, $scheme, $index ) {
	$schemes = [
		'demo-1' => [ 'basic', 'standard', 'ultimite' ],
		'demo-2' => [ 'lemon', 'purple', 'pink', 'sky', 'red' ],
		'demo-3' => [ 'purple', 'pink' ],
		'demo-4' => [ 'purple', 'orange' ],
		'demo-5' => [ 'green', 'blue' ],
	];
	$defaults = [
		'demo-1' => [ 'default', 'standard', 'ultimite' ],
		'demo-2' => [ 'lemon', 'purple', 'pink', 'sky', 'red' ],
		'demo-3' => [ 'default', 'purple', 'pink' ],
		'demo-4' => [ 'default', 'purple', 'orange' ],
		'demo-5' => [ 'default', 'green', 'blue' ],
	];
	$valid = $schemes[ $theme ] ?? [];
	if ( ! empty( $scheme ) && 'default' !== $scheme && in_array( $scheme, $valid, true ) ) {
		return $scheme;
	}
	$def = $defaults[ $theme ] ?? $defaults['demo-1'];
	return $def[ $index % count( $def ) ];
}

// Helper functions for CSS generation
function bppt_get_bg_css( $bg ) {
	if ( empty( $bg ) ) {
		return '';
	}
	if ( is_string( $bg ) ) {
		return 'background: ' . esc_attr( $bg ) . ' !important;';
	}
	// The block keeps the plain colour in the saved value when a gradient is chosen.
	$is_gradient = is_array( $bg ) && ! empty( $bg['type'] ) && 'gradient' === $bg['type'] && ! empty( $bg['gradient'] );
	if ( is_array( $bg ) && ! empty( $bg['color'] ) && ! ( $is_gradient && bppt_prints_all_settings() ) ) {
		return 'background: ' . esc_attr( $bg['color'] ) . ' !important;';
	}
	if ( $is_gradient ) {
		return 'background: ' . esc_attr( $bg['gradient'] ) . ' !important;';
	}
	return '';
}

// Whether card and button gradients, text decoration and the tablet and phone text sizes are printed. Up to 2.0.1
// these settings were saved but had no effect on the page. A site that updates from there keeps the look its pages
// have. The filter switches them on for such a site.
function bppt_prints_all_settings() {
	return (bool) apply_filters( 'bppt_print_all_settings', ! BPPTPricingTable::bppt_keeps_old_look() );
}

// Background of a saved "Colors" value (text colour with a plain or gradient background).
function bppt_get_colors_bg( $colors ) {
	if ( ! empty( $colors['bgType'] ) && 'gradient' === $colors['bgType'] && ! empty( $colors['gradient'] ) && bppt_prints_all_settings() ) {
		return $colors['gradient'];
	}
	return ! empty( $colors['bg'] ) ? $colors['bg'] : '';
}

// Tablet or phone text sizes that are saved in the block. The class is repeated because the desktop rules are longer
// and have !important too. Sizes that are not saved stay as they are, so other tables keep their look.
function bppt_get_saved_sizes_css( $unique_id, $saved, $device ) {
	if ( ! bppt_prints_all_settings() ) {
		return '';
	}

	$parts = [
		'titleTypo'   => [ 'h3', '.title' ],
		'priceTypo'   => [ '.price', '.price-value', '.amount' ],
		'unitTypo'    => [ '.price span', '.price-value span', '.duration' ],
		'featureTypo' => [ 'li' ],
		'btnTypo'     => [ 'a' ],
	];
	$block = str_repeat( '.' . sanitize_html_class( $unique_id ), 6 );
	$css   = '';

	foreach ( $parts as $key => $selectors ) {
		$size = bppt_get_responsive_typo_css( $saved[ $key ] ?? [], $device );

		if ( $size ) {
			$css .= $block . ' ' . implode( ", $block ", $selectors ) . " { $size }\n";
		}
	}

	return $css;
}

function bppt_get_box_css( $box ) {
	if ( empty( $box ) || ! is_array( $box ) ) {
		return '';
	}
	$t = ! empty( $box['top'] ) ? $box['top'] : '0px';
	$r = ! empty( $box['right'] ) ? $box['right'] : '0px';
	$b = ! empty( $box['bottom'] ) ? $box['bottom'] : '0px';
	$l = ! empty( $box['left'] ) ? $box['left'] : '0px';
	return "{$t} {$r} {$b} {$l}";
}

function bppt_get_typo_css( $typo, $device = 'desktop' ) {
	if ( empty( $typo ) || ! is_array( $typo ) ) {
		return '';
	}
	$css = '';
	if ( ! empty( $typo['fontFamily'] ) && 'Default' !== $typo['fontFamily'] ) {
		$css .= 'font-family: "' . esc_attr( $typo['fontFamily'] ) . '", sans-serif !important; ';
	}
	if ( ! empty( $typo['fontWeight'] ) ) {
		$css .= 'font-weight: ' . esc_attr( $typo['fontWeight'] ) . ' !important; ';
	}
	if ( ! empty( $typo['fontStyle'] ) ) {
		$css .= 'font-style: ' . esc_attr( $typo['fontStyle'] ) . ' !important; ';
	}
	if ( ! empty( $typo['textTransform'] ) ) {
		$css .= 'text-transform: ' . esc_attr( $typo['textTransform'] ) . ' !important; ';
	}
	if ( ! empty( $typo['textDecoration'] ) && bppt_prints_all_settings() ) {
		$css .= 'text-decoration: ' . esc_attr( $typo['textDecoration'] ) . ' !important; ';
	}
	if ( ! empty( $typo['lineHeight'] ) ) {
		$lh = is_numeric( $typo['lineHeight'] ) ? $typo['lineHeight'] . 'px' : $typo['lineHeight'];
		$css .= 'line-height: ' . esc_attr( $lh ) . ' !important; ';
	}
	if ( ! empty( $typo['letterSpace'] ) ) {
		$ls = is_numeric( $typo['letterSpace'] ) ? $typo['letterSpace'] . 'px' : $typo['letterSpace'];
		$css .= 'letter-spacing: ' . esc_attr( $ls ) . ' !important; ';
	}
	if ( ! empty( $typo['fontSize'] ) ) {
		$fs = is_array( $typo['fontSize'] ) ? ( $typo['fontSize'][$device] ?? $typo['fontSize']['desktop'] ?? '' ) : $typo['fontSize'];
		if ( ! empty( $fs ) ) {
			$fs = is_numeric( $fs ) ? $fs . 'px' : $fs;
			$css .= 'font-size: ' . esc_attr( $fs ) . ' !important; ';
		}
	}
	return $css;
}

function bppt_get_responsive_typo_css( $typo, $device = 'desktop' ) {
	if ( empty( $typo ) || ! is_array( $typo ) || empty( $typo['fontSize'] ) ) {
		return '';
	}
	$fs = is_array( $typo['fontSize'] ) ? ( $typo['fontSize'][$device] ?? '' ) : ( 'desktop' === $device ? $typo['fontSize'] : '' );
	if ( empty( $fs ) ) {
		return '';
	}
	$fs = is_numeric( $fs ) ? $fs . 'px' : $fs;
	return 'font-size: ' . esc_attr( $fs ) . ' !important; ';
}

function bppt_get_shadow_css( $shadows ) {
	if ( empty( $shadows ) || ! is_array( $shadows ) ) {
		return '';
	}
	$parts = [];
	foreach ( $shadows as $s ) {
		if ( ! is_array( $s ) ) {
			continue;
		}
		$h     = ! empty( $s['hOffset'] ) ? $s['hOffset'] : '0px';
		$v     = ! empty( $s['vOffset'] ) ? $s['vOffset'] : '0px';
		$b     = ! empty( $s['blur'] ) ? $s['blur'] : '0px';
		$sp    = ! empty( $s['spread'] ) ? $s['spread'] : ( ! empty( $s['spreed'] ) ? $s['spreed'] : '0px' );
		$c     = ! empty( $s['color'] ) ? $s['color'] : 'rgba(0,0,0,0.1)';
		$inset = ! empty( $s['inset'] ) || ! empty( $s['isInset'] ) ? 'inset' : '';
		$parts[] = trim( "{$h} {$v} {$b} {$sp} {$c} {$inset}" );
	}
	return ! empty( $parts ) ? 'box-shadow: ' . implode( ', ', $parts ) . ' !important;' : '';
}

function bppt_get_border_css( $style, $width, $color ) {
	if ( empty( $style ) || 'none' === $style ) {
		return '';
	}
	$w = ! empty( $width ) ? $width : '1px';
	$c = ! empty( $color ) ? $color : '#e0e0e0';
	return 'border: ' . esc_attr( $w ) . ' ' . esc_attr( $style ) . ' ' . esc_attr( $c ) . ' !important;';
}
