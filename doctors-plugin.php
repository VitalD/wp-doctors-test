<?php
/**
 * Plugin Name: Doctors Custom Post Type
 * Version: 1.0
 * Text Domain: doctors-plugin
 */

if (!defined('ABSPATH')) exit;

if (!defined('DOCTORS_CPT')) {
  define('DOCTORS_CPT', 'doctors');
}

add_action('plugins_loaded', function() {
  load_plugin_textdomain('doctors-plugin', false, plugin_dir_path(__FILE__) . 'languages/');
});

register_activation_hook(__FILE__, 'doctors_plugin_activate');
function doctors_plugin_activate() {
  register_doctors_cpt_and_taxonomies();
  flush_rewrite_rules();
}

register_deactivation_hook(__FILE__, 'doctors_plugin_deactivate');
function doctors_plugin_deactivate() {
  flush_rewrite_rules();
}

add_filter('template_include', 'doctors_template_loader');
function doctors_template_loader($template) {
  if (is_singular(DOCTORS_CPT)) {
    $new_template = plugin_dir_path(__FILE__) . 'templates/single-doctors.php';
    if (file_exists($new_template)) return $new_template;
  } elseif (is_post_type_archive(DOCTORS_CPT) || is_tax(['spec', 'city'])) {
    $new_template = plugin_dir_path(__FILE__) . 'templates/archive-doctors.php';
    if (file_exists($new_template)) return $new_template;
  }
  return $template;
}

add_action('init', 'register_doctors_cpt_and_taxonomies');
function register_doctors_cpt_and_taxonomies() {
  $text_domain = 'doctors-plugin';

  register_post_type(DOCTORS_CPT, [
    'labels' => [
      'name' => __('Doctors', $text_domain),
      'singular_name' => __('Doctor', $text_domain),
      'all_items' => __('All doctors', $text_domain),
      'add_new_item' => __('Add new doctor', $text_domain)
    ],
    'has_archive' => true,
    'public' => true,
    'rewrite' => ['slug' => 'doctors'],
    'supports' => ['title', 'editor', 'thumbnail', 'excerpt'],
    'show_in_rest' => true
  ]);

  register_taxonomy('specialization', DOCTORS_CPT, [
    'labels' => [
      'name' => __('Specializations', $text_domain),
      'singular_name' => __('Specialization', $text_domain),
      'all_items' => __('All specializations', $text_domain)
    ],
    'hierarchical' => true,
    'public' => true,
    'show_ui' => true,
    'show_in_rest' => true,
    'rewrite' => ['slug' => 'specialization']
  ]);

  register_taxonomy('city', DOCTORS_CPT, [
    'labels' => [
      'name' => __('Cities', $text_domain),
      'singular_name' => __('City', $text_domain),
      'all_items' => __('All cities', $text_domain)
    ],
    'public' => true,
    'show_ui' => true,
    'show_in_rest' => true,
    'rewrite' => ['slug' => 'city']
  ]);
}

add_action('add_meta_boxes', 'doctors_add_meta_boxes');
function doctors_add_meta_boxes() {
  add_meta_box('doctors_meta', __('Doctor details', 'doctors-plugin'), 'doctors_mb_cb', DOCTORS_CPT, 'normal', 'default');
}

function doctors_mb_cb($post) {
  wp_nonce_field('doctors_save_meta', 'doctors_meta_nonce');

  $exp = get_post_meta($post->ID, '_doctor_exp', true);
  $price = get_post_meta($post->ID, '_doctor_price', true);
  $rate = get_post_meta($post->ID, '_doctor_rate', true);

  echo '<p><label>' . esc_html__('Experience', 'doctors-plugins') . '</label>';
  echo '<input type="number" min="0" name="doctor_exp" value="' . esc_attr($exp) . '"><span>' . esc_html__('years', 'doctors-plugin') . '</span></p>';

  echo '<p><label>' . esc_html__('Price', 'doctors-plugins') . '</label>';
  echo '<input type="number" min="0" name="doctor_price" value="' . esc_attr($price) . '"></p>';

  echo '<p><label>' . esc_html__('Raiting', 'doctors-plugins') . '</label>';
  echo '<input type="number" step="0.1" min="0" max="5" name="doctor_rate" value="' . esc_attr($rate) . '"></p>';
}

add_action('save_post', 'doctors_save_meta');
function doctors_save_meta($post_id) {
  if (!isset($_POST['doctors_meta_nonce']) || !wp_verify_nonce($_POST['doctors_meta_nonce'], 'doctors_save_meta')) return;
  if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
  if (!current_user_can('edit_post', $post_id)) return;

  if (isset($_POST['doctor_exp'])) {
    update_post_meta($post_id, '_doctor_exp', absint($_POST['doctor_exp']));
  }
  if (isset($_POST['doctor_price'])) {
    update_post_meta($post_id, '_doctor_price', absint($_POST['doctor_price']));
  }
  if (isset($_POST['doctor_rate'])) {
    $rate = floatval($_POST['doctor_rate']);
    if ($rate >= 0 && $rate <= 5) {
      update_post_meta($post_id, '_doctor_rate', round($rate, 1));
    }
  }
}

add_action('pre_get_posts', 'doctors_archive_filters');
function doctors_archive_filters($query) {
  if(!is_admin() && $query->is_main_query() && is_post_type_archive(DOCTORS_CPT)) {
    $meta_query = [];
    $order_by = 'date';
    $order = 'DESC';

    $sort = isset($_GET['sort']) ? sanitize_text_field($_GET['sort']) : '';

    if (in_array($sort, ['exp', 'price', 'rate'])) {
      $order_by = 'meta_value_num';
      $meta_query[] = ['key' => '_doctor_' . $sort, 'type' => 'NUMERIC'];
      if ($sort === 'price') {
        $order = 'ASC';
      }
    }

    if ($order_by === 'meta_value_num') {
      $query->set('meta_query', $meta_query);
      $query->set('orderby', $order_by);
      $query->set('order', $order);
    }

    foreach(['specialization', 'city'] as $tax_code) {
      if (!empty($_GET[$tax_code])) {
        $spec = sanitize_text_field($_GET[$tax_code]);
        $tax_query = $query->get('tax_query') ?: [];
        $tax_query[] = [
          'taxonomy' => $tax_code,
          'field' => 'slug',
          'terms' => $spec
        ];
        $query->set('tax_query', $tax_query);
      }
    }

    $query->set('posts_per_page', 9);
  }
}

add_action('after_setup_theme', function() {
  add_theme_support('post-thumbnails', [DOCTORS_CPT]);
});