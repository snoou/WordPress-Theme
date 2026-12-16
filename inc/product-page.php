<?php
/** اسکریپت صفحه محصول + فیلد رنگ برای ویژگی «رنگ» (pa_color) */
defined('ABSPATH') || exit;

add_action('wp_enqueue_scripts', function () {
    if (!is_product()) return;
    $f = '/assets/js/single-product.js';
    wp_enqueue_script('ns-product', get_template_directory_uri() . $f, array('jquery', 'wc-add-to-cart-variation'), filemtime(get_template_directory() . $f), true);
    $colors = array();
    $terms = taxonomy_exists('pa_color') ? get_terms(array('taxonomy' => 'pa_color', 'hide_empty' => false)) : array();
    foreach ($terms as $t) {
        $c = get_term_meta($t->term_id, 'ns_color', true);
        if ($c) $colors[$t->slug] = $c;
    }
    wp_localize_script('ns-product', 'nsColors', $colors);
});

function ns_color_input($value = '') {
    echo '<input type="text" name="ns_color" placeholder="کد رنگ (hex)" dir="ltr" value="' . esc_attr($value) . '">';
}
add_action('pa_color_add_form_fields', function () {
    echo '<div class="form-field"><label>کد رنگ</label>'; ns_color_input(); echo '</div>';
});
add_action('pa_color_edit_form_fields', function ($term) {
    echo '<tr class="form-field"><th>کد رنگ</th><td>'; ns_color_input(get_term_meta($term->term_id, 'ns_color', true)); echo '</td></tr>';
});
function ns_save_color($id) {
    if (isset($_POST['ns_color']) && current_user_can('manage_product_terms'))
        update_term_meta($id, 'ns_color', sanitize_hex_color(wp_unslash($_POST['ns_color'])));
}
add_action('created_pa_color', 'ns_save_color');
add_action('edited_pa_color', 'ns_save_color');
