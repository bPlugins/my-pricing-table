<?php
if (!defined('ABSPATH')) {
    exit;
}

require_once BPPT_PLUGIN_PATH . 'includes/class-bppt-rest-tables-controller.php';

class BPPTAdmin
{
    public function __construct()
    {
      add_action('init', [__CLASS__, "register_cpt"]);
      add_action('admin_menu', [__CLASS__, 'pricing_table_admin']);
    }

    public static function register_cpt() {
        // On the front end WordPress loads this file itself only since 6.8.
        if (!function_exists('is_plugin_active')) {
            require_once ABSPATH . 'wp-admin/includes/plugin.php';
        }

        $isPricingTableActiveLicence = true;
        if(function_exists("bptb_fs") && is_object(bptb_fs()) && bptb_fs()->can_use_premium_code()) {
            $isPricingTableActiveLicence = false;
        }

        $labels = [
            'name'           => __('Pricing Table', 'my-pricing-table'),
            'menu_name'      => ((is_plugin_active("b-pricing-table/index.php") || is_plugin_active("b-pricing-table-pro/index.php") ) && $isPricingTableActiveLicence) ? __('Pricing Table - Legacy', 'my-pricing-table')  :  __('Pricing Table', 'my-pricing-table'),
            'name_admin_bar' => __('Pricing Table', 'my-pricing-table'),
            'add_new'        => __('Add New Pricing Table', 'my-pricing-table'),
            'add_new_item'   => __('Add New Pricing Table ', 'my-pricing-table'),
            'new_item'       => __('New Pricing Table ', 'my-pricing-table'),
            'edit_item'      => __('Edit Pricing Table ', 'my-pricing-table'),
            'view_item'      => __('View Pricing Table ', 'my-pricing-table'),
            'all_items'      => __('All Pricing Tables', 'my-pricing-table'),
            'not_found'      => __('No pricing tables found.', 'my-pricing-table'),
        ];
        $args = [
            'labels'          => $labels,
            'description'     => __('Pricing Table Options.', 'my-pricing-table'),
            'public'          => false,
            'show_ui'         => true,
            'show_in_menu'    => true,
            'menu_icon'       => 'dashicons-list-view',
            'query_var'       => true,
            'rewrite'         => ['slug' => 'my-pricing-table'],
            'capability_type' => 'post',
            'has_archive'     => false,
            'hierarchical'    => false,
            'menu_position'   => 20,
            'supports'        => ['title'],
            'show_in_rest'    => true,
            'rest_controller_class' => 'BPPT_REST_Tables_Controller',
        ];
        register_post_type('bppt-pricing-table', $args);
    }

    public static function pricing_table_admin() {
        add_submenu_page(
            'edit.php?post_type=bppt-pricing-table',
            __('Help - bPlugins', 'my-pricing-table'),
            __('Help And Demo', 'my-pricing-table'),
            'manage_options',
            'my-pricing-table',
            [__CLASS__, 'bppt_render_dashboard_page']
        );
    }

    public static function bppt_render_dashboard_page(){
      ?>
      <div id='bpptDashboard' data-info='<?php echo esc_attr( wp_json_encode( [
                    'version' => BPPT_PLUGIN_VERSION,
                    'isPremium' => false,
                    'adminUrl' => admin_url(),
                    'googleFonts' => BPPT_Settings::google_fonts(),
                    'googleFontsNonce' => wp_create_nonce(BPPT_Settings::NONCE),
                ] ) ); ?>'></div>
      <?php
    }
}

new BPPTAdmin();
