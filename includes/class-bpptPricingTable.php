<?php
if (!defined('ABSPATH')) {
  exit;
}

class BPPTPricingTable {
  public function __construct() {
    add_action('plugins_loaded', [__CLASS__, "load_dependencies"]);
    add_action('init', [__CLASS__, 'bppt_add_load_styles_option'], 5);
    add_action('wp_initialize_site', [__CLASS__, 'bppt_new_network_site'], 100);
    add_filter('pre_http_request', [__CLASS__, 'bppt_editor_style_from_disk'], 10, 3);
    add_action('init', [__CLASS__, 'bppt_register_assets'], 9);
    add_action('init', [__CLASS__, 'bppt_register_block'], 10);
    add_action('admin_enqueue_scripts', [__CLASS__, 'admin_enqueue_scripts']);
    add_action('admin_enqueue_scripts', [__CLASS__, 'bppt_admin_style']);
    add_action('wp_enqueue_scripts', [__CLASS__, 'bppt_register_assets']);
    add_action('enqueue_block_assets', [__CLASS__, 'bppt_enqueue_block_assets']);
    add_action('enqueue_block_editor_assets', [__CLASS__, 'bppt_block_editor_assets']);
    add_shortcode('bp-table', [__CLASS__, 'bppt_table_shortcode']);
    add_shortcode('bppt-table', [__CLASS__, 'bppt_table_shortcode']); // Same shortcode with the plugin prefix. [bp-table] stays: saved pages use it.
    if (is_admin()) {
      add_filter('post_row_actions', [__CLASS__, 'bppt_remove_row_actions'], 10, 2);
    }
    add_filter('post_updated_messages', [__CLASS__, 'bppt_updated_messages']);
    add_filter('gettext', [__CLASS__, 'bppt_change_publish_button'], 10, 2);
    add_filter('gettext_my-pricing-table', [__CLASS__, 'bppt_old_translation'], 10, 2);
    add_filter('admin_footer_text', [__CLASS__, 'bppt_admin_footer']);
    add_filter('manage_bppt-pricing-table_posts_columns', [__CLASS__, 'bppt_columns_head_only_pricing'], 10);
    add_action('manage_bppt-pricing-table_posts_custom_column', [__CLASS__, 'bppt_columns_content_only_pricing'], 10, 2);
    add_action('edit_form_after_title', [__CLASS__, 'bppt_shortcode_area']);
      }



  public static function load_dependencies() {
    require_once BPPT_PLUGIN_PATH . "includes/class-bpptCPT.php";

  }

  /**
   * Reads the dependencies and version of a built script.
   *
   * @param string $name Path in build/ without an extension.
   * @return array {dependencies, version}
   */
  private static function bppt_build_asset($name) {
    $path  = BPPT_PLUGIN_PATH . "build/$name.asset.php";
    $asset = file_exists($path) ? include $path : [];

    return [
      'dependencies' => $asset['dependencies'] ?? [],
      'version'      => $asset['version'] ?? BPPT_PLUGIN_VERSION,
    ];
  }

  public static function admin_enqueue_scripts($hook) {
    global $pagenow;

    // Dashboard ("Help And Demo")
    if ('bppt-pricing-table_page_my-pricing-table' === $hook) {
      $asset = self::bppt_build_asset('admin/dashboard');

      // wp-util: wp.ajax, used by the Settings page.
      wp_enqueue_script('bppt-admin-script', BPPT_PLUGIN_DIR . 'build/admin/dashboard.js', array_merge($asset['dependencies'], ['wp-util']), $asset['version'], true);
      wp_set_script_translations('bppt-admin-script', 'my-pricing-table');
      wp_enqueue_style('bppt-dashboard-style', BPPT_PLUGIN_DIR . 'build/admin/dashboard.css', [], $asset['version']);
    }

    // List of tables and the edit screen
    if (self::bppt_is_table_screen() && in_array($pagenow, ['edit.php', 'post.php', 'post-new.php'], true)) {
      $asset = self::bppt_build_asset('admin-post');

      wp_enqueue_style('bppt-admin-post-style', BPPT_PLUGIN_DIR . 'build/admin-post.css', [], $asset['version']);
      wp_enqueue_script('bppt-admin-post-script', BPPT_PLUGIN_DIR . 'build/admin-post.js', $asset['dependencies'], $asset['version'], true);
      wp_set_script_translations('bppt-admin-post-script', 'my-pricing-table');
    }
  }

  /**
   * Whether the current admin screen belongs to the classic pricing tables.
   *
   * @return bool
   */
  private static function bppt_is_table_screen() {
    $screen = get_current_screen();

    return $screen && 'bppt-pricing-table' === $screen->post_type;
  }

  public static function bppt_admin_style($hook){
    if (self::bppt_is_table_screen()) {
      wp_enqueue_style('bppt-custom-style', BPPT_PLUGIN_DIR . 'public/css/custom-style.css', [], BPPT_PLUGIN_VERSION);

      // HIDE everything in PUBLISH metabox except Move to Trash & PUBLISH button
      if ('post.php' === $hook || 'post-new.php' === $hook) {
        wp_add_inline_style('bppt-custom-style', '#misc-publishing-actions,#minor-publishing-actions{display:none}');
      }
    }
  }

  public static function bppt_register_assets() {
    wp_register_style('bppt-fonts', BPPT_PLUGIN_DIR . 'public/css/bppt-fonts.css', [], BPPT_PLUGIN_VERSION);
    // The handle used up to 2.0.1, for code that enqueues it. It now loads the bundled fonts.
    wp_register_style('google_font', false, ['bppt-fonts'], BPPT_PLUGIN_VERSION);

    foreach (range(1, 5) as $n) {
      wp_register_style("bppt_pt_style_$n", BPPT_PLUGIN_DIR . self::bppt_css_dir() . "pricing-table-$n.css", [], BPPT_PLUGIN_VERSION);
    }
  }

  public static function bppt_register_block() {
    self::bppt_register_assets();
    if (function_exists('register_block_type') && file_exists(BPPT_PLUGIN_PATH . 'build/block.json')) {
      register_block_type(BPPT_PLUGIN_PATH . 'build');

      if (self::bppt_keeps_old_look()) {
        // The two rules of the block's own stylesheet that were not limited to tables.
        wp_add_inline_style('bppt-pricing-table-style', file_get_contents(BPPT_PLUGIN_PATH . self::bppt_css_dir() . 'block.css')); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- file of this plugin.
      }
    }
    if (is_admin()) {
      add_editor_style(BPPT_PLUGIN_DIR . self::bppt_css_dir() . 'pricing-table-1.css');
      add_editor_style(BPPT_PLUGIN_DIR . self::bppt_css_dir() . 'pricing-table-2.css');
      add_editor_style(BPPT_PLUGIN_DIR . self::bppt_css_dir() . 'pricing-table-3.css');
      add_editor_style(BPPT_PLUGIN_DIR . self::bppt_css_dir() . 'pricing-table-4.css');
      add_editor_style(BPPT_PLUGIN_DIR . self::bppt_css_dir() . 'pricing-table-5.css');
    }
  }

  /**
   * Enqueues the fonts and the styles of all five templates, in this order.
   *
   * Always the full set: the sheets share class names, so the look of a table depends on all of them
   * and on their order.
   */
  private static function bppt_enqueue_table_styles() {
    self::bppt_register_assets();
    wp_enqueue_style('bppt-fonts');
    foreach (range(1, 5) as $n) {
      wp_enqueue_style("bppt_pt_style_$n");
    }
  }

  /**
   * Loads the table styles in the block editor, and on the front end on pages with a pricing table.
   */
  public static function bppt_enqueue_block_assets() {
    if (is_admin() || self::bppt_page_has_table()) {
      self::bppt_enqueue_table_styles();
    }
  }

  public static function bppt_block_editor_assets() {
    self::bppt_enqueue_table_styles();
  }

  /**
   * Uses a site's own translation for `bpricing`, the text domain up to 2.0.1, when there is no other.
   *
   * @param string $translation Translated text.
   * @param string $text        English text.
   * @return string
   */
  public static function bppt_old_translation($translation, $text) {
    return $translation === $text ? get_translations_for_domain('bpricing')->translate($text) : $translation;
  }

  /**
   * Decides once per site whether the table styles load on every page (option bppt_load_styles_everywhere).
   *
   * On (1) for sites that update from 2.0.1 or older. Those versions loaded the styles on every page, and a
   * site can depend on that in ways that cannot be detected: tables added with the REST API, loaded from
   * another page, or kept in a cache. Off (0) for a new site, see activation_redirect().
   *
   * It must run before the first page after the update is printed.
   *
   * @return void
   */
  public static function bppt_add_load_styles_option() {
    if (false === get_option('bppt_load_styles_everywhere')) {
      update_option('bppt_load_styles_everywhere', 1);
      update_option('bppt_page_wide_styles', 1);
    }
  }

  /**
   * Marks a site that is added to a network as new. The activation hook does not run there, so it would count as
   * a site that updates from 2.0.1 and get the page-wide styles of that version.
   *
   * @param WP_Site $site New site.
   * @return void
   */
  public static function bppt_new_network_site($site) {
    if (!function_exists('is_plugin_active_for_network')) {
      require_once ABSPATH . 'wp-admin/includes/plugin.php';
    }

    if (is_plugin_active_for_network(plugin_basename(BPPT_PLUGIN_PATH . 'pricing-table.php'))) {
      add_blog_option($site->blog_id, 'bppt_load_styles_everywhere', 0);
    }
  }

  /**
   * Whether this site updated from 2.0.1 or older. Its pages must keep the look they had: the styles that also
   * reach content outside the tables, and saved values that those versions did not print.
   *
   * @return bool
   */
  public static function bppt_keeps_old_look() {
    return (bool) get_option('bppt_page_wide_styles');
  }

  /**
   * Gives the block editor the template styles from the plugin's folder. WordPress asks for editor styles with an
   * address over HTTP, so every opened editor made the server send five requests to itself.
   *
   * @param false|array|WP_Error $response Response so far.
   * @param array                $args     Request arguments.
   * @param string               $url      Requested address.
   * @return false|array|WP_Error
   */
  public static function bppt_editor_style_from_disk($response, $args, $url) {
    $start = BPPT_PLUGIN_DIR . self::bppt_css_dir() . 'pricing-table-';

    if (false !== $response || !is_string($url) || 0 !== strpos($url, $start)) {
      return $response;
    }

    foreach (range(1, 5) as $n) {
      if ("$start$n.css" === $url) {
        return [
          'headers'  => [],
          'body'     => file_get_contents(BPPT_PLUGIN_PATH . self::bppt_css_dir() . "pricing-table-$n.css"), // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- file of this plugin.
          'response' => ['code' => 200, 'message' => 'OK'],
          'cookies'  => [],
          'filename' => null,
        ];
      }
    }

    return $response;
  }

  /**
   * Folder of the template styles. A site that updates from 2.0.1 or older keeps the styles of that version: they
   * also reach content outside the tables, and the look of its pages can depend on that.
   *
   * @return string
   */
  private static function bppt_css_dir() {
    return self::bppt_keeps_old_look() ? 'public/css/up-to-2.0.1/' : 'public/css/';
  }

  /** @var bool Whether a table was rendered in this request. */
  private static $table_rendered = false;

  /**
   * Called when a table is rendered. Tells bppt_page_has_table(), and covers tables it could not find.
   *
   * A table can come from a place that cannot be searched before the page starts (a theme file, a
   * page builder's header, a popup loaded with Ajax). Its styles then load late, in the footer, and
   * from the next page on they load in the head of every page, as they did up to 2.0.1.
   */
  public static function bppt_table_is_rendered() {
    self::$table_rendered = true;

    // The styles were already offered to this page. If they are missing, the site removed them on purpose.
    if (get_option('bppt_load_styles_everywhere')) {
      return;
    }

    $is_late = did_action('wp_enqueue_scripts') && !wp_style_is('bppt_pt_style_5', 'enqueued');

    // Table for a page that is open already. Editors are left out: the block editor also renders pages with REST.
    $is_rest = defined('REST_REQUEST') && REST_REQUEST && !current_user_can('edit_posts');

    if ($is_late || $is_rest || wp_doing_ajax()) {
      self::$send_styles = !$is_late && !current_user_can('edit_posts');
      update_option('bppt_load_styles_everywhere', 1);
    }

    if ($is_late) {
      self::bppt_enqueue_table_styles();
    }
  }

  /** @var bool Whether the open page of a visitor still needs the styles of the table it fetches. */
  private static $send_styles = false;

  /**
   * Returns the styles to send along with a table that a visitor's open page fetches (REST API or Ajax).
   *
   * That page is loaded already, so on a new site it can have no table styles. It happens only until
   * bppt_table_is_rendered() has switched the styles on for every page. Goes after the table: themes
   * give an element that follows another one more space.
   *
   * @param bool $is_block Whether the table is made with the block and needs its stylesheet too.
   * @return string
   */
  public static function bppt_fetched_table_styles($is_block = false) {
    if (!self::$send_styles) {
      return '';
    }

    self::$send_styles = false;
    self::bppt_enqueue_table_styles();

    $handles = ['bppt-fonts', 'bppt_pt_style_1', 'bppt_pt_style_2', 'bppt_pt_style_3', 'bppt_pt_style_4', 'bppt_pt_style_5'];

    if ($is_block) {
      array_splice($handles, 1, 0, ['bppt-pricing-table-style']);
    }

    ob_start();
    wp_styles()->do_items($handles);

    return ob_get_clean();
  }

  /**
   * The shortcodes [bp-table] and [bppt-table].
   *
   * @param array|string $atts Shortcode attributes.
   * @return string
   */
  public static function bppt_table_shortcode($atts) {
    return self::bppt_bprincing_table($atts) . self::bppt_fetched_table_styles();
  }

  /**
   * Whether the page being loaded shows a pricing table, or may show one.
   *
   * @return bool
   */
  private static function bppt_page_has_table() {
    $has_table = self::$table_rendered
      || get_option('bppt_load_styles_everywhere')
      || is_preview()
      || is_customize_preview()
      || self::bppt_is_page_builder()
      || self::bppt_query_has_table()
      || self::bppt_widgets_have_table();

    /**
     * Filters whether the pricing table styles load on the current page.
     *
     * @param bool $has_table Whether a table was found. Return true to load the styles on every page.
     */
    return (bool) apply_filters('bppt_load_table_styles', $has_table);
  }

  /**
   * Whether a page builder shows the page for editing: tables can be added there at any time.
   *
   * @return bool
   */
  private static function bppt_is_page_builder() {
    $keys = ['elementor-preview', 'et_fb', 'fl_builder', 'vc_editable', 'vc_action', 'ct_builder', 'bricks', 'breakdance', 'breakdance_iframe', 'tve', 'fb-edit', 'builder_id', 'zionbuilder-preview', 'brizy-edit-iframe', 'siteorigin_panels_live_editor'];

    foreach ($keys as $key) {
      // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only decides whether styles load.
      if (isset($_GET[$key])) {
        return true;
      }
    }

    return false;
  }

  /**
   * Whether a post of the main query has a table, in its content or in its meta (page builders).
   *
   * @return bool
   */
  private static function bppt_query_has_table() {
    global $wp_query;

    $posts = $wp_query instanceof WP_Query && is_array($wp_query->posts) ? $wp_query->posts : [];

    foreach ($posts as $post) {
      $post = get_post($post);

      if ($post && (self::bppt_text_has_table($post->post_content) || self::bppt_text_has_table(maybe_serialize(get_post_meta($post->ID))))) {
        return true;
      }
    }

    return false;
  }

  /**
   * Whether an active widget has a table.
   *
   * @return bool
   */
  private static function bppt_widgets_have_table() {
    $sidebars = (array) get_option('sidebars_widgets', []);
    unset($sidebars['wp_inactive_widgets'], $sidebars['array_version']);
    $types = [];

    foreach ($sidebars as $widgets) {
      foreach ((array) $widgets as $id) {
        $types[preg_replace('/-\d+$/', '', (string) $id)] = true;
      }
    }

    foreach (array_keys($types) as $type) {
      if (self::bppt_text_has_table(maybe_serialize(get_option("widget_$type")))) {
        return true;
      }
    }

    return false;
  }

  /**
   * Whether a text has the block or the shortcode, also inside the synced patterns it uses.
   *
   * @param mixed $text  Post content, or serialized settings.
   * @param array $seen  IDs of the patterns already searched.
   * @return bool
   */
  private static function bppt_text_has_table($text, $seen = []) {
    $text = is_scalar($text) ? (string) $text : '';

    if (preg_match('~bppt\\\\*/pricing-table|\[(?:bp|bppt)-table\b~', $text)) {
      return true;
    }

    if (preg_match_all('~wp:block \{[^}]*"ref":\s*(\d+)~', $text, $refs)) {
      foreach (array_diff(array_unique($refs[1]), $seen) as $ref) {
        $seen[]  = $ref;
        $pattern = get_post((int) $ref);

        if ($pattern && self::bppt_text_has_table($pattern->post_content, $seen)) {
          return true;
        }
      }
    }

    return false;
  }

  /**
   * Whether the current visitor may see a classic table.
   *
   * Published tables are public. Any other status shows only to users who can read the table, and a
   * password-protected table only to users who can edit it.
   *
   * @param int $id Table ID.
   * @return bool
   */
  private static function bppt_can_view_table($id) {
    $post = $id ? get_post($id) : null;

    if (!$post || 'bppt-pricing-table' !== $post->post_type) {
      return false;
    }

    if (post_password_required($post) && !current_user_can('edit_post', $post->ID)) {
      return false;
    }

    return 'publish' === $post->post_status || current_user_can('read_post', $post->ID);
  }

  /**
   * Note for users who can fix it: visitors do not see this table.
   *
   * @param int $id Table ID.
   * @return void
   */
  private static function bppt_hidden_table_notice($id) {
    $post = $id ? get_post($id) : null;

    if (!$post || 'bppt-pricing-table' !== $post->post_type || !current_user_can('edit_post', $post->ID)) {
      return;
    }

    if ('publish' !== $post->post_status || '' !== $post->post_password) {
      echo '<p class="bppt-table-notice"><em>' . esc_html__('Visitors cannot see this pricing table because it is not published or has a password. Only you and other editors see this note.', 'my-pricing-table') . '</em></p>';
    }
  }

  public static function bppt_bprincing_table($atts){
    $a = shortcode_atts(array(
      'id' => null,
    ), $atts);
    ob_start(); ?>

    <?php
    // Pricing table meta data
    $table_id      = absint($a['id']);
    $pricing_metas = self::bppt_can_view_table($table_id) ? get_post_meta($table_id, '_bpptable_', true) : '';
    self::bppt_hidden_table_notice($table_id);
    ?>

    <?php if (!empty($pricing_metas) && is_array($pricing_metas)):

      self::bppt_table_is_rendered();

      $myPricingMetas  = bppt_clean_classic_plans($pricing_metas['pricing_table'] ?? []);
      $pricing_metas['pricing_demo'] = $pricing_metas['pricing_demo'] ?? '';

    ?>

      <?php if ($pricing_metas['pricing_demo'] === 'demo-1'):
        wp_enqueue_style('bppt_pt_style_1');
        wp_enqueue_style('bppt-fonts');
      ?>
        <div class="bppt_pricing">
          <?php

          foreach ($myPricingMetas as $pricing_meta):
            $color_scheme1 = $pricing_meta['plan_color_opt1'] ? $pricing_meta['plan_color_opt1'] : '';
          ?>
            <!--price tab-->
            <div class="plan <?php echo esc_attr($color_scheme1); ?>">
              <div class="plan-inner">

                <?php if ($pricing_meta['plan_recommended'] === '1'): ?>
                  <div class="hot"><?php echo esc_html($pricing_meta['plan_recommded_text']); ?></div>
                <?php endif; ?>

                <div class="plan-entry-title">
                  <h3><?php echo esc_html($pricing_meta['plan_name']); ?></h3>
                  <div class="price"><?php echo esc_html($pricing_meta['plan_currency']); ?><?php echo esc_html($pricing_meta['plan_price']); ?><span>/<?php echo esc_html($pricing_meta['plan_price_unit']); ?></span>
                  </div>
                </div>

                <?php if (isset($pricing_meta['plan_features'])): ?>
                  <div class="plan-entry-content">
                    <ul>
                      <?php foreach ($pricing_meta['plan_features'] as $features_item): ?>
                        <li><?php echo esc_html($features_item['feat_item']); ?></li>
                      <?php endforeach; ?>
                    </ul>
                  </div>
                <?php endif; ?>

                <div class="bttn">
                  <a href="<?php echo esc_url($pricing_meta['plan_btn_link']); ?>"><?php echo esc_html($pricing_meta['plan_btn_text']); ?></a>
                </div>

              </div>
            </div>
            <!-- end of price tab-->
          <?php endforeach; ?>


        </div>
      <?php endif; ?>

      <!-- Pricing table demo-2 -->
      <?php if ($pricing_metas['pricing_demo'] === 'demo-2'):
        wp_enqueue_style('bppt_pt_style_2'); ?>

        <div class="bppt_container">

          <?php foreach ($myPricingMetas as $pricing_meta):
            $color_scheme2 = $pricing_meta['plan_color_opt2'] ? $pricing_meta['plan_color_opt2'] : '';   ?>

            <div class="pricingTableTwo <?php echo esc_attr($color_scheme2); ?>">
              <div>
                <div class="pricingTable-header">
                  <h3 class="title"><?php echo esc_html($pricing_meta['plan_name']); ?></h3>
                </div>
                <div class="price-value"><?php echo esc_html($pricing_meta['plan_currency']); ?><?php echo esc_html($pricing_meta['plan_price']); ?><span>/<?php echo esc_html($pricing_meta['plan_price_unit']); ?></span>
                </div>

                <?php if (!empty($pricing_meta['plan_features'])): ?>
                  <div class="pricing-content">
                    <ul>
                      <?php foreach ($pricing_meta['plan_features'] as $features_item): ?>
                        <li><?php echo esc_html($features_item['feat_item']); ?></li>
                      <?php endforeach; ?>
                    </ul>
                  </div>
                <?php endif; ?>

                <div class="pricingTable-signup">
                  <a href="<?php echo esc_url($pricing_meta['plan_btn_link']); ?>"><?php echo esc_html($pricing_meta['plan_btn_text']); ?></a>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
      <!--End Pricing table demo-2 -->

      <!--Pricing table demo-3 -->
      <?php if ($pricing_metas['pricing_demo'] === 'demo-3'):
        wp_enqueue_style('bppt_pt_style_3'); ?>

        <div class="bppt_table3">
          <?php foreach ($myPricingMetas as $pricing_meta):
            $color_scheme3 = $pricing_meta['plan_color_opt3'] ? $pricing_meta['plan_color_opt3'] : '';
          ?>

            <div class="pricingTable">
              <div class="pricingTable-header">
                <h3 class="title"><?php echo esc_html($pricing_meta['plan_name']); ?></h3>
              </div>

              <div class="price-value">
                <span class="amount"><?php echo esc_html($pricing_meta['plan_currency']); ?><?php echo esc_html($pricing_meta['plan_price']); ?></span>
                <span class="duration"><?php echo esc_html($pricing_meta['plan_price_unit']); ?></span>
              </div>

              <div class="pricing-content">
                <ul>
                  <?php foreach ($pricing_meta['plan_features'] ?? [] as $features_item): ?>
                    <li><?php echo esc_html($features_item['feat_item']); ?></li>
                  <?php endforeach; ?>
                </ul>

              </div>

              <div class="pricingTable-signup-three">
                <a href="<?php echo esc_url($pricing_meta['plan_btn_link']); ?>"><?php echo esc_html($pricing_meta['plan_btn_text']); ?></a>
              </div>
            </div>

          <?php endforeach; ?>
        </div>

      <?php endif; ?>
      <!--End Pricing table demo-3 -->


      <!--Pricing table demo-4 -->
      <div class='priceTableBGBefore columns-3 columns-tablet-2 columns-mobile-1'>

        <?php if ($pricing_metas['pricing_demo'] === 'demo-4'):
          wp_enqueue_style('bppt_pt_style_4'); ?>

          <?php foreach ($myPricingMetas as $pricing_meta):
            $color_scheme4 = $pricing_meta['plan_color_opt4'] ? $pricing_meta['plan_color_opt4'] : '';

          ?>
            <div class='pricingTableFour <?php echo esc_attr($color_scheme4); ?>'>
              <div class='pricingContent'>
                <div>
                  <div class='pricingHeader'>
                    <h3 class='title'><?php echo esc_html($pricing_meta['plan_name']); ?></h3>
                  </div>
                  <?php if (!empty($pricing_meta['plan_features'])): ?>

                    <ul class='pricingFeatures'>
                      <?php foreach ($pricing_meta['plan_features'] as $features_item): ?>
                        <?php if ($features_item['feat_item_chk'] === '1'): ?>
                          <li><?php echo esc_html($features_item['feat_item']); ?></li>
                        <?php else: ?>
                          <li class='disable'><?php echo esc_html($features_item['feat_item']); ?></li>
                        <?php endif ?>
                      <?php endforeach; ?>
                    </ul>

                  <?php endif; ?>
                </div>
                <div>
                  <div class='pricingValue'><span class='amount'><?php echo wp_kses_post($pricing_meta['plan_currency']); ?><?php echo esc_html($pricing_meta['plan_price']); ?></span>
                    <span class='duration'><?php echo esc_html($pricing_meta['plan_price_unit']); ?></span>
                  </div>
                  <div class='pricingSignUp'>
                    <a href="<?php echo esc_url($pricing_meta['plan_btn_link']); ?>"><?php echo esc_html($pricing_meta['plan_btn_text']); ?></a>
                  </div>
                </div>
              </div>
            </div><!-- Pricing Table -->
          <?php endforeach; ?>

        <?php endif; ?>
        <!--End Pricing table demo-4 -->

      </div>
      <!-- Pricing Table Container-->


      <div class='priceTableGradient columns-3 columns-tablet-2 columns-mobile-1'>
        <!--Pricing table demo-5 -->
        <?php if ($pricing_metas['pricing_demo'] === 'demo-5'):
          wp_enqueue_style('bppt_pt_style_5');
        ?>

          <?php foreach ($myPricingMetas as $pricing_meta):
            $color_scheme5 = $pricing_meta['plan_color_opt5'] ? $pricing_meta['plan_color_opt5'] : ''; ?>

            <div class='pricingTable <?php echo esc_attr($color_scheme5); ?>'>
              <div>
                <div class='pricingHeader'>
                  <h3 class='title'><?php echo esc_html($pricing_meta['plan_name']); ?></h3>
                </div>
                <div class='pricingValue'>
                  <span class='amount'><?php echo esc_html($pricing_meta['plan_currency']); ?><?php echo esc_html($pricing_meta['plan_price']); ?></span>
                  <span class='duration'>/<?php echo esc_html($pricing_meta['plan_price_unit']); ?></span>
                </div>

                <?php if (!empty($pricing_meta['plan_features'])): ?>
                  <ul class='pricingFeatures'>

                    <?php foreach ($pricing_meta['plan_features'] as $features_item): ?>
                      <?php if ($features_item['feat_item_chk'] === '1'): ?>
                        <li><?php echo esc_html($features_item['feat_item']); ?></li>
                      <?php else: ?>
                        <li class='disable'><?php echo esc_html($features_item['feat_item']); ?></li>
                      <?php endif ?>
                    <?php endforeach; ?>

                  </ul>
                <?php endif; ?>
              </div>

              <div class='pricingSignUp'>
                <a href="<?php echo esc_url($pricing_meta['plan_btn_link']); ?>"><?php echo esc_html($pricing_meta['plan_btn_text']); ?></a>
              </div>
            </div>
          <?php endforeach; ?>

        <?php endif; ?>
        <!--End Pricing table demo-5 -->
      </div>

    <?php endif; ?>

    <?php
    return ob_get_clean();
  }

  public static function bppt_remove_row_actions($idtions){
    global $post;
    if ($post->post_type == 'bppt-pricing-table') {
      unset($idtions['view']);
      unset($idtions['inline hide-if-no-js']);
    }
    return $idtions;
  }

  public static function bppt_updated_messages($messages){
    $messages['bppt-pricing-table'][1] = __('Shortcode updated ', 'my-pricing-table');
    return $messages;
  }

  public static function bppt_change_publish_button($translation, $text){
    if ('bppt-pricing-table' == get_post_type()) {
      if ($text == 'Publish') {
        return __('Save', 'my-pricing-table');
      }
    }

    return $translation;
  }

  public static function bppt_admin_footer($text){
    if ('bppt-pricing-table' == get_post_type()) {
      $url = 'https://wordpress.org/support/plugin/my-pricing-table/reviews/#new-post';
      /* translators: %s: Address of the review page. */
      $text = sprintf(__('If you like <strong> My Pricing Table </strong> please leave us a <a href="%s" target="_blank">&#9733;&#9733;&#9733;&#9733;&#9733;</a> rating. Your Review is very important to us as it helps us to grow more. ', 'my-pricing-table'), esc_url($url));
      // A translation can hold any HTML, and the footer prints the text as it is.
      $text = wp_kses($text, ['strong' => [], 'a' => ['href' => [], 'target' => []]]);
    }

    return $text;
  }

  //! CREATE TWO FUNCTIONS TO HANDLE THE COLUMN
  public static function bppt_columns_head_only_pricing($defaults){
    unset($defaults['date']);
    $defaults['shortCode'] = __('ShortCode', 'my-pricing-table');
    $defaults['date'] = __('Date', 'my-pricing-table');
    return $defaults;
  }

  public static function bppt_columns_content_only_pricing($column_name, $post_ID){
    if ($column_name == 'shortCode') {
      //! show content of 'directors_name' column
      echo '<div class="bpptAdminShortcode" id="bpptAdminShortcode-' . esc_attr( $post_ID ) . '">
        <input value="[bp-table id=' . esc_attr( $post_ID ) . ']">
          <span class="tooltip">' . esc_html__( 'Copy To Clipboard', 'my-pricing-table' ) . '</span>
      </div>';

    }
  }

  public static function bppt_shortcode_area(){
    global $post;
    if ($post->post_type == 'bppt-pricing-table'): ?>
      <div class="shortcode_gen">
        <label for="bppt_shortcode"><?php esc_html_e('Copy this shortcode and paste it into your post, page, or text widget content', 'my-pricing-table') ?>:</label>

        <span>
          <input type="text" id="bppt_shortcode" readonly="readonly" value="[bp-table id=<?php echo esc_attr($post->ID); ?>]" />
        </span>

      </div>
    <?php endif;
  }

  // redirected function
  public static function activation_redirect() {
    add_option('bppt_do_activation_redirect', true);

    // A new site: load the table styles only where a table is found. Any other site keeps loading them everywhere.
    if (false === get_option('bppt_load_styles_everywhere') && !BPPT_Settings::site_has_table()) {
      update_option('bppt_load_styles_everywhere', 0);
    }
  }

  public static function do_redirect_to_dashboard() {
    // Wait for the administrator: Ajax calls and other users must not use the redirect up.
    if (!wp_doing_ajax() && current_user_can('manage_options') && get_option('bppt_do_activation_redirect')) {
        delete_option('bppt_do_activation_redirect');
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only checks that several plugins were activated at once.
        if (!is_network_admin() && !isset($_GET['activate-multi'])) {
            wp_safe_redirect(admin_url('edit.php?post_type=bppt-pricing-table&page=my-pricing-table#/welcome'));
          exit;
        }
    }
  }
}
