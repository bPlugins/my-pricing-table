<?php
/**
 * Loads Codestar Framework for the settings panel of the classic tables, and guards the panel's data.
 *
 * Every plugin with Codestar uses the same class names, so the first copy that loads is used by all. On the
 * classic table screens this plugin's copy loads at once, as it did up to 2.0.1, before most other plugins.
 * On every other request it does not load, so other plugins keep the copy they had.
 *
 * The framework itself (inc/csf) is shared between plugins and is not edited here.
 */

if (!defined('ABSPATH')) {
  exit;
}

/**
 * Whether this request shows or saves the edit screen of a classic table. Works before `init`.
 *
 * @return bool
 */
function bppt_is_classic_editor() {
  static $is_editor = null;

  if (null !== $is_editor) {
    return $is_editor;
  }

  $page      = isset($GLOBALS['pagenow']) ? $GLOBALS['pagenow'] : '';
  $post_type = '';

  // phpcs:disable WordPress.Security.NonceVerification -- only decides which files load. Saving checks the nonce.
  if (is_admin() && 'post-new.php' === $page && isset($_GET['post_type'])) {
    $post_type = sanitize_key(wp_unslash($_GET['post_type']));
  } elseif (is_admin() && 'post.php' === $page) {
    $id        = isset($_POST['post_ID']) ? absint($_POST['post_ID']) : (isset($_GET['post']) ? absint($_GET['post']) : 0);
    $post_type = $id ? get_post_type($id) : '';
  }
  // phpcs:enable

  $is_editor = 'bppt-pricing-table' === $post_type;

  return $is_editor;
}

/**
 * Whether the loaded Codestar copy has all fields of the panel. Another plugin's copy can be cut down.
 *
 * @return bool
 */
function bppt_codestar_is_complete() {
  if (!class_exists('CSF') || !class_exists('CSF_Metabox') || !property_exists('CSF', 'dir')) {
    return false;
  }

  foreach (['button_set', 'checkbox', 'group', 'image_select', 'notice', 'subheading', 'switcher', 'text'] as $field) {
    if (!class_exists('CSF_Field_' . $field) && !file_exists(CSF::$dir . "/fields/$field/$field.php")) {
      return false;
    }
  }

  return true;
}

/**
 * Registers the settings panel. Runs before CSF::setup(), which is on `init` at priority 10.
 *
 * @return void
 */
function bppt_load_metabox() {
  // A panel with missing fields would post no data, and Codestar would then delete the saved table.
  if (!bppt_codestar_is_complete()) {
    add_action('admin_notices', 'bppt_codestar_notice');
    return;
  }

  require_once BPPT_PLUGIN_PATH . 'inc/metabox-options.php';

  bppt_accept_old_nonce();
}

/**
 * The active plugins with this plugin before the one that loaded an incomplete Codestar copy.
 *
 * @return string[] Empty when that would not help: the copy comes from a theme or a network plugin, or this plugin is first already.
 */
function bppt_order_before_codestar_owner() {
  if (!class_exists('CSF')) {
    return [];
  }

  $class  = new ReflectionClass('CSF');
  $folder = strtok(plugin_basename((string) $class->getFileName()), '/') . '/';
  $own    = plugin_basename(BPPT_PLUGIN_PATH . 'pricing-table.php');
  $active = array_values((array) get_option('active_plugins', []));
  $from   = array_search($own, $active, true);

  foreach ($active as $to => $plugin) {
    if (0 === strpos($plugin, $folder) && false !== $from && $from > $to) {
      array_splice($active, $from, 1);
      array_splice($active, $to, 0, [$own]);

      return $active;
    }
  }

  return [];
}

/**
 * The button of bppt_codestar_notice(): changes the order of the active plugins and opens the table again.
 *
 * @return void
 */
function bppt_load_before_codestar_owner() {
  check_admin_referer('bppt_load_first');

  if (!current_user_can('activate_plugins')) {
    wp_die(esc_html__('You do not have permission to change the order of plugins.', 'my-pricing-table'), '', ['response' => 403]);
  }

  $active = bppt_order_before_codestar_owner();

  if ($active) {
    update_option('active_plugins', $active);
  }

  wp_safe_redirect(admin_url('post.php?action=edit&post=' . (isset($_GET['post']) ? absint($_GET['post']) : 0)));
  exit;
}

/**
 * Puts the fields of a very large table back into the form data. See bppt_pack_large_form().
 *
 * Codestar checks the nonce and sanitizes the fields when it saves, as for any other table.
 *
 * @return void
 */
function bppt_unpack_large_form() {
  // phpcs:disable WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- see above.
  if (empty($_POST['bppt_large_form']) || !is_string($_POST['bppt_large_form'])) {
    return;
  }

  $fields = json_decode(wp_unslash($_POST['bppt_large_form']), true);
  // phpcs:enable
  $table  = [];

  foreach (is_array($fields) ? $fields : [] as $field) {
    if (!is_array($field) || 2 !== count($field) || !is_string($field[0]) || !is_string($field[1])) {
      continue;
    }

    if (!preg_match('/^_bpptable_((?:\[[^\[\]]*\])+)$/', $field[0], $match)) {
      continue;
    }

    $target = &$table;

    foreach (explode('][', substr($match[1], 1, -1)) as $key) {
      if (!is_array($target)) {
        $target = [];
      }

      if ('' === $key) {
        $target[] = null;
        end($target);
        $key = key($target);
      }

      if (!isset($target[$key])) {
        $target[$key] = null;
      }

      $target = &$target[$key];
    }

    $target = $field[1];
    unset($target);
  }

  if ($table) {
    $_POST['_bpptable_'] = wp_slash($table);
  }
}

/**
 * Sends a table with more fields than PHP accepts (max_input_vars, usually 1000) as one field.
 *
 * PHP drops the rest without an error, and the last plans of the table would be lost. Smaller forms are not changed.
 *
 * @return void
 */
function bppt_pack_large_form() {
  $limit = (int) ini_get('max_input_vars');

  wp_add_inline_script(
    'csf',
    '(function(max){var form=document.getElementById("post");if(!form){return;}' .
    'form.addEventListener("formdata",function(e){var data=e.formData,all=0,own=[],names={};' .
    'data.forEach(function(value,name){all++;if(name.indexOf("_bpptable_[")===0&&typeof value==="string"){own.push([name,value]);names[name]=1;}});' .
    'if(all<max){return;}' .
    'Object.keys(names).forEach(function(name){data.delete(name);});data.append("bppt_large_form",JSON.stringify(own));});' .
    '})(' . ($limit > 0 ? $limit : 1000) . ');'
  );
}

/**
 * Tells why the settings panel is missing.
 *
 * @return void
 */
function bppt_codestar_notice() {
  $button = '';

  if (current_user_can('activate_plugins') && bppt_order_before_codestar_owner()) {
    $url    = wp_nonce_url(admin_url('admin-post.php?action=bppt_load_first&post=' . get_the_ID()), 'bppt_load_first');
    $button = '<p><a class="button button-primary" href="' . esc_url($url) . '">' . esc_html__('Load My Pricing Table before that plugin', 'my-pricing-table') . '</a></p>';
  }

  echo '<div class="notice notice-error"><p>' . esc_html__('The pricing table settings cannot be shown because another plugin or the theme loads an incomplete copy of Codestar Framework. Your table is safe. To edit it, deactivate that plugin for a moment.', 'my-pricing-table') . '</p>' . wp_kses_post($button) . '</div>';
}

/**
 * Saves a form that was opened before the update from 2.0.1, whose nonce has the action of that version.
 *
 * @return void
 */
function bppt_accept_old_nonce() {
  $name  = 'csf_metabox_nonce_bpptable_';
  $nonce = isset($_POST[$name]) ? sanitize_text_field(wp_unslash($_POST[$name])) : '';

  if ($nonce && !wp_verify_nonce($nonce, $name) && wp_verify_nonce($nonce, 'csf_metabox_nonce')) {
    $_POST[$name] = wp_create_nonce($name);
  }
}

/**
 * Keeps the saved table when a form arrives without any table data. Codestar would delete it.
 *
 * @param array $data    Data to save.
 * @param int   $post_id Table ID.
 * @return array
 */
function bppt_keep_table_data($data, $post_id) {
  if (empty($data)) {
    $saved = get_post_meta($post_id, '_bpptable_', true);

    return is_array($saved) ? $saved : $data;
  }

  return $data;
}

/**
 * Prepares the inputs of the panel for wp_kses() of WordPress 6.5 to 6.9.
 *
 * It drops a `checked` that touches the closing slash, and a backslash before a closing quote. The next save
 * would then store the changed value.
 *
 * @param string $html HTML that wp_kses() is about to filter.
 * @return string
 */
function bppt_protect_inputs($html) {
  if (!is_string($html) || false === strpos($html, '<input ')) {
    return $html;
  }

  return preg_replace(['~(?<=\S)/>~', '~\\\\(?=")~'], [' />', '&#92;'], $html);
}

/**
 * Clears the heading of a plan or feature when its name is cleared, as up to 2.0.1.
 *
 * @return void
 */
function bppt_clear_empty_headings() {
  wp_add_inline_script(
    'csf',
    "jQuery(function($){\$(document).on('change keyup csf','.csf-cloneable-content :input[data-depend-id]',function(){" .
    "var item=\$(this).closest('.csf-cloneable-item'),by=[].concat(item.parent().data('title-by')||[]);" .
    "if(by.indexOf(\$(this).data('depend-id'))<0){return;}" .
    "var inputs=item.children('.csf-cloneable-content').find(':input[data-depend-id]').filter(function(){return by.indexOf(\$(this).data('depend-id'))>=0&&\$(this).closest('.csf-cloneable-item').is(item);});" .
    "if(!inputs.filter(function(){return !!\$(this).val();}).length){item.children('.csf-cloneable-title').find('.csf-cloneable-value').text('');}});});"
  );
}

add_action('admin_post_bppt_load_first', 'bppt_load_before_codestar_owner');

if (bppt_is_classic_editor()) {
  if (!class_exists('CSF')) {
    require_once BPPT_PLUGIN_PATH . 'inc/csf/codestar-framework.php';
  }

  add_action('init', 'bppt_unpack_large_form', 8);
  add_action('init', 'bppt_load_metabox', 9);
  add_filter('csf__bpptable__save', 'bppt_keep_table_data', 10, 2);
  add_filter('pre_kses', 'bppt_protect_inputs');
  add_action('admin_enqueue_scripts', 'bppt_clear_empty_headings', 99);
  add_action('admin_enqueue_scripts', 'bppt_pack_large_form', 99);
}
