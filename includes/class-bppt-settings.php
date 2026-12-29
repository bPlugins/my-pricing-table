<?php
/**
 * Plugin settings: "Load Google Fonts".
 */

if (!defined('ABSPATH')) {
  exit;
}

/**
 * Stores the settings (option bppt_settings) and saves the switch on the dashboard's Settings page.
 *
 * The fonts of the templates (Lato, Poppins, Roboto, Rubik) are bundled. The setting is about other Google
 * fonts chosen in a block's Typography: the block editor can load them from Google for its preview. The
 * front end never does.
 */
class BPPT_Settings {
  const OPTION = 'bppt_settings';

  const NONCE = 'bppt_google_fonts';

  public function __construct() {
    add_action('init', [__CLASS__, 'add_google_fonts_option'], 5);
    add_action('enqueue_block_editor_assets', [__CLASS__, 'print_google_fonts_setting'], 20);
    add_action('wp_ajax_bppt_save_google_fonts', [__CLASS__, 'save_google_fonts']);
  }

  /**
   * Whether the block editor may load fonts from Google.
   *
   * @return bool
   */
  public static function google_fonts() {
    $options = get_option(self::OPTION);

    return is_array($options) && !empty($options['google_fonts']);
  }

  /**
   * Gives the setting its first value, once per site: off on a new site, on where a Pricing Table block was
   * saved before the setting existed, so the editor of these sites looks the same after the update.
   *
   * @return void
   */
  public static function add_google_fonts_option() {
    $options = get_option(self::OPTION);

    if (is_array($options) && isset($options['google_fonts'])) {
      return;
    }

    update_option(self::OPTION, ['google_fonts' => self::site_has_block()]);
  }

  /**
   * Whether a post, pattern, template or widget has a Pricing Table block.
   *
   * @return bool
   */
  private static function site_has_block() {
    global $wpdb;

    // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- runs once per site.
    $id = $wpdb->get_var(
      $wpdb->prepare(
        "SELECT ID FROM {$wpdb->posts} WHERE post_content LIKE %s AND post_type <> 'revision' LIMIT 1",
        '%' . $wpdb->esc_like('<!-- wp:bppt/pricing-table') . '%'
      )
    );

    return $id || false !== strpos(maybe_serialize(get_option('widget_block', [])), '<!-- wp:bppt/pricing-table');
  }

  /**
   * Whether the site has a classic pricing table, in any status, or a Pricing Table block.
   *
   * @return bool
   */
  public static function site_has_table() {
    global $wpdb;

    // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- runs on activation only.
    $id = $wpdb->get_var("SELECT ID FROM {$wpdb->posts} WHERE post_type = 'bppt-pricing-table' AND post_status <> 'auto-draft' LIMIT 1");

    return $id || self::site_has_block();
  }

  /**
   * Passes the setting to the block editor (src/utils/googleFonts.js), and the hosts block styles may load images from.
   *
   * @return void
   */
  public static function print_google_fonts_setting() {
    $data = [
      'enabled'     => self::google_fonts(),
      'settingsUrl' => current_user_can('manage_options') ? admin_url('edit.php?post_type=bppt-pricing-table&page=my-pricing-table#/settings') : '',
    ];

    // The second value is for src/utils/cleanCSSValues.js.
    wp_add_inline_script('bppt-pricing-table-editor-script', 'window.bpptGoogleFonts = ' . wp_json_encode($data) . '; window.bpptImageHosts = ' . wp_json_encode(bppt_image_hosts()) . ';', 'before');
  }

  /**
   * Saves the switch: Ajax action bppt_save_google_fonts.
   *
   * @return void
   */
  public static function save_google_fonts() {
    check_ajax_referer(self::NONCE, 'nonce');

    if (!current_user_can('manage_options')) {
      wp_send_json_error(['message' => __('You do not have permission to change this setting.', 'my-pricing-table')], 403);
    }

    $enabled = isset($_POST['enabled']) && 'true' === sanitize_text_field(wp_unslash($_POST['enabled']));

    update_option(self::OPTION, ['google_fonts' => $enabled]);

    wp_send_json_success([
      'enabled' => $enabled,
      'message' => $enabled
        ? __('Google Fonts are on. The block editor loads the chosen fonts from Google.', 'my-pricing-table')
        : __('Google Fonts are off. Nothing is loaded from Google.', 'my-pricing-table'),
    ]);
  }
}

new BPPT_Settings();
