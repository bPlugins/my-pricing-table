<?php
/**
 * REST API of the classic pricing tables (/wp/v2/bppt-pricing-table).
 */

if (!defined('ABSPATH')) {
  exit;
}

/**
 * The tables are not public, so only users who can edit posts may read them here. Without this WordPress lists
 * the title, slug and dates of every published table to everybody. Shortcodes and blocks do not use this route.
 */
class BPPT_REST_Tables_Controller extends WP_REST_Posts_Controller {
  /**
   * @param WP_REST_Request $request Request.
   * @return true|WP_Error
   */
  public function get_items_permissions_check($request) {
    return current_user_can('edit_posts') ? parent::get_items_permissions_check($request) : $this->forbidden();
  }

  /**
   * @param WP_REST_Request $request Request.
   * @return bool|WP_Error
   */
  public function get_item_permissions_check($request) {
    return current_user_can('edit_posts') ? parent::get_item_permissions_check($request) : $this->forbidden();
  }

  /**
   * @return WP_Error
   */
  private function forbidden() {
    return new WP_Error('rest_forbidden', __('Sorry, you are not allowed to do that.', 'my-pricing-table'), ['status' => rest_authorization_required_code()]);
  }
}
