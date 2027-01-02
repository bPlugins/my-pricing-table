<?php

/**
 * Plugin Name:       My Pricing Table
 * Plugin URI:        https://wordpress.org/plugins/my-pricing-table
 * Description:       Make beautiful Pricing table with this plugin.
 * Version:           2.0.2
 * Requires at least: 6.5
 * Requires PHP:      7.2
 * Author:            bPlugins
 * Author URI:        https://bplugins.com
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       my-pricing-table
 */

if (!defined('ABSPATH')) {
  exit;
}

// Another copy of this plugin is active already. Both would use the same constants and files.
if (defined('BPPT_PLUGIN_VERSION')) {
  return;
}

//  Initialize Plugin
define('BPPT_PLUGIN_DIR', plugin_dir_url(__FILE__));
define('BPPT_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('BPPT_PLUGIN_VERSION', '2.0.2');

require_once BPPT_PLUGIN_PATH . 'includes/render-helpers.php';
require_once BPPT_PLUGIN_PATH . 'includes/class-bppt-settings.php';
require_once BPPT_PLUGIN_PATH . 'includes/classic-editor.php';

//admin file includes
require_once BPPT_PLUGIN_PATH . 'includes/class-bpptPricingTable.php';
new BPPTPricingTable();

// Redirect to Dashboard After Activation
register_activation_hook(__FILE__, ['BPPTPricingTable', 'activation_redirect']);
add_action('admin_init', ['BPPTPricingTable', 'do_redirect_to_dashboard']);
