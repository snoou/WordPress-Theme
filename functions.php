<?php
/**
 * Nasim Style — Theme Functions
 * Prefix: ns_ / nasim_
 *
 * ساختار:
 *   01. Setup & Enqueue
 *   02. WooCommerce — حذف سایدبار
 *   03. WooCommerce — فیلترهای فعال
 *   04. WooCommerce — گالری Swiper تک محصول
 *   05. WooCommerce — اسکریپت‌های فروشگاه و موبایل
 *   06. WooCommerce — Checkout fields
 *   07. Account — Phone-only system
 *   08. Cart — اسکریپت +/-
 *   09. OTP Login (Digits Integration)
 *   10. Search — جستجوی محصولات
 *   11. AJAX Add to Cart + Branded Toast
 *   12. Empty Cart / Empty Shop
 *   13. Guest Checkout Redirect
 *   14. Price Format
 *   15. Single Product — خرید (اقساط، نوار خرید موبایل، تخفیف) ← inc/product-buy.php
 */

if (!defined('ABSPATH'))
    exit;


/* =========================================================
   01. SETUP & ENQUEUE
   ========================================================= */

function ns_enqueue_style_file($handle, $path, $deps = array())
{
    $file = get_template_directory() . $path;
    wp_enqueue_style($handle, get_template_directory_uri() . $path, $deps, file_exists($file) ? filemtime($file) : null);
}

function nasim_enqueue_theme_assets()
{
    global $template;
    $tpl      = $template ? basename($template) : '';
    $wc       = function_exists('is_woocommerce');
    $front    = is_front_page();
    $shop     = $wc && is_woocommerce();
    $cart     = $wc && is_cart();
    $checkout = $wc && is_checkout();
    $account  = $wc && is_account_page();
    $product  = $wc && is_product();
    $content  = is_singular('post') || is_search() || is_404();

    if ($front || $product) {
        wp_enqueue_style('swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css', array(), null);
        wp_enqueue_script('swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js', array(), null, true);
    }

    // Order matters for the cascade
    $styles = array(
        'base/_variables'            => true,
        'base/_reset'                => true,
        'base/_utilities'            => true,
        'layout/_header'             => true,
        'layout/_separator'          => $front,
        'layout/_footer'             => true,
        'components/_search'         => true,
        'components/_mobile-nav'     => true,
        'components/_hero'           => $front,
        'components/_categories'     => $front,
        'components/_features'       => $front,
        'components/_product-card'   => true,
        'components/_best-sellers'   => $front,
        'components/_sale'           => $front,
        'components/_new-arrivals'   => $front,
        'components/_blog-vip'       => $front,
        'components/_blog'           => 'page-blog.php' === $tpl || $content,
        'components/_socials'        => $front,
        'woocommerce/_archive'       => true,
        'woocommerce/_single-product' => $shop || $cart || is_search(),
        'woocommerce/_filters'       => $shop || $front,
        'woocommerce/_cart'          => $cart || $checkout || $account,
        'woocommerce/_checkout'      => $checkout || $account,
        'account/_my-account'        => $account,
        'otp/_otp-login'             => $account && !is_user_logged_in(),
        'contact/_contact'           => 'page-contact.php' === $tpl,
        'about/_about'               => 'page-about.php' === $tpl,
        'components/_content'        => true,
        'main'                       => true,
    );
    $deps = array();
    foreach ($styles as $name => $load) {
        if (!$load) {
            continue;
        }
        $handle = 'main' === $name ? 'nasim-main' : 'ns-' . sanitize_title(str_replace(array('/', '_'), '-', $name));
        ns_enqueue_style_file($handle, '/assets/css/' . $name . '.css', $deps);
        $deps = array($handle);
    }
    ns_enqueue_style_file('nasim-style', '/style.css', array('nasim-main'));
}
add_action('wp_enqueue_scripts', 'nasim_enqueue_theme_assets');

function nasim_style_setup()
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('woocommerce');
    remove_theme_support('wc-product-gallery-zoom');
    remove_theme_support('wc-product-gallery-lightbox');
    remove_theme_support('wc-product-gallery-slider');
    register_nav_menus(array(
        'primary_menu' => 'منوی صفحات اصلی (راست)',
        'category_menu' => 'منوی دسته‌بندی‌ها (چپ)',
    ));
}
add_action('after_setup_theme', 'nasim_style_setup');


/* =========================================================
   02. WOOCOMMERCE — حذف سایدبارهای مزاحم
   ========================================================= */

add_action('wp', 'ns_remove_all_sidebars');
function ns_remove_all_sidebars()
{
    if (is_woocommerce() || is_shop() || is_product_category() || is_product()) {
        remove_action('woocommerce_sidebar', 'woocommerce_get_sidebar', 10);
    }
}


/* =========================================================
   03. WOOCOMMERCE — فیلترهای فعال (بالای محصولات)
   ========================================================= */

add_action('woocommerce_product_query', 'ns_fix_empty_price_filter', 5);
function ns_fix_empty_price_filter($q)
{
    if (is_admin())
        return;
    if (isset($_GET['min_price']) && trim((string) $_GET['min_price']) === '')
        unset($_GET['min_price']);
    if (isset($_GET['max_price']) && trim((string) $_GET['max_price']) === '')
        unset($_GET['max_price']);
}

add_filter('woocommerce_product_query_meta_query', 'ns_remove_empty_price_meta_query', 10, 2);
function ns_remove_empty_price_meta_query($meta_query, $q)
{
    if (is_admin())
        return $meta_query;
    $min = isset($_GET['min_price']) ? trim((string) $_GET['min_price']) : '';
    $max = isset($_GET['max_price']) ? trim((string) $_GET['max_price']) : '';
    if ($min === '' && $max === '' && is_array($meta_query)) {
        foreach ($meta_query as $key => $query) {
            if (isset($query['key']) && $query['key'] === '_price')
                unset($meta_query[$key]);
        }
        $meta_query = array_values($meta_query);
    }
    return $meta_query;
}


add_action('woocommerce_product_query', 'ns_filter_on_sale');
function ns_filter_on_sale($q)
{
    if (!empty($_GET['on_sale'])) {
        $q->set('post__in', array_merge(array(0), wc_get_product_ids_on_sale()));
    }
}


/* =========================================================
   04. WOOCOMMERCE — گالری Swiper صفحه محصول
   ========================================================= */

remove_action('woocommerce_before_single_product_summary', 'woocommerce_show_product_images', 20);
add_action('woocommerce_before_single_product_summary', 'ns_custom_swiper_gallery', 20);

function ns_custom_swiper_gallery()
{
    global $product;
    $main_image_id = $product->get_image_id();
    $gallery_image_ids = $product->get_gallery_image_ids();
    $all_ids = array();
    if ($main_image_id)
        $all_ids[] = $main_image_id;
    if (!empty($gallery_image_ids))
        $all_ids = array_merge($all_ids, $gallery_image_ids);
    if (empty($all_ids)) {
        echo '<div class="ns-custom-gallery"><img src="' . wc_placeholder_img_src() . '" alt="Placeholder"/></div>';
        return;
    }
    $count = count($all_ids);
    $thumb_size = (function_exists('has_image_size') && has_image_size('woocommerce_gallery_thumbnail')) ? 'woocommerce_gallery_thumbnail' : 'woocommerce_thumbnail';

    echo '<div class="ns-custom-gallery-wrapper">';
    echo '<div class="swiper ns-main-swiper"><div class="swiper-wrapper">';
    foreach ($all_ids as $index => $id) {
        $alt = get_post_meta($id, '_wp_attachment_image_alt', true) ?: $product->get_name();
        // نمایش با سایز large (سبک‌تر)، نسخهٔ کامل فقط برای نمای بزرگ (data-full)
        $attr = array(
            'alt' => $alt,
            'sizes' => '(max-width: 767px) 92vw, (max-width: 1024px) 48vw, 560px',
            'data-full' => wp_get_attachment_image_url($id, 'full'),
            'decoding' => 'async',
            'loading' => $index ? 'lazy' : 'eager',
        );
        if (!$index) {
            $attr['fetchpriority'] = 'high';
        }
        $img = wp_get_attachment_image($id, 'large', false, $attr);
        if ($img) {
            echo '<div class="swiper-slide">' . $img . '</div>';
        }
    }
    echo '</div>';
    if ($count > 1) {
        echo '<div class="swiper-pagination"></div>';
    }
    echo '</div>';
    if ($count > 1) {
        // نوار تصاویر کوچک (هم دسکتاپ هم موبایل) تا کاربر بداند عکس‌های دیگر هم هست
        echo '<div class="swiper ns-thumb-swiper" aria-label="تصاویر محصول"><div class="swiper-wrapper">';
        foreach ($all_ids as $id) {
            $thumb = wp_get_attachment_image($id, $thumb_size, false, array('alt' => '', 'loading' => 'lazy', 'decoding' => 'async'));
            if ($thumb) {
                echo '<div class="swiper-slide">' . $thumb . '</div>';
            }
        }
        echo '</div></div>';
    }
    echo '</div>';
    ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof Swiper === 'undefined') return;
            var thumbEl = document.querySelector('.ns-thumb-swiper');
            var thumbSwiper = thumbEl ? new Swiper(thumbEl, {
                spaceBetween: 8, slidesPerView: 5.3, freeMode: true, watchSlidesProgress: true,
                breakpoints: { 768: { slidesPerView: 4, spaceBetween: 10 } }
            }) : null;
            var mainOpts = { spaceBetween: 10, effect: 'slide' };
            if (document.querySelector('.ns-main-swiper .swiper-pagination')) mainOpts.pagination = { el: '.ns-main-swiper .swiper-pagination', clickable: true };
            if (thumbSwiper) mainOpts.thumbs = { swiper: thumbSwiper };
            var mainSwiper = new Swiper('.ns-main-swiper', mainOpts);

            // تصویر تنوع انتخاب‌شده در اسلاید اول؛ با پاک کردن انتخاب، تصویر اصلی برمی‌گردد
            var firstImg = document.querySelector('.ns-main-swiper .swiper-slide:first-child img');
            var firstThumb = document.querySelector('.ns-thumb-swiper .swiper-slide:first-child img');
            var saved = null;
            function snap(el) {
                return el ? { src: el.getAttribute('src'), srcset: el.getAttribute('srcset'), full: el.getAttribute('data-full') } : null;
            }
            function put(el, o) {
                if (!el || !o) return;
                if (o.src) el.setAttribute('src', o.src);
                o.srcset ? el.setAttribute('srcset', o.srcset) : el.removeAttribute('srcset');
                if (o.full) el.setAttribute('data-full', o.full);
            }
            jQuery(document).on('found_variation', 'form.variations_form', function (event, variation) {
                if (!variation || !variation.image || !variation.image.src || !firstImg) return;
                if (!saved) saved = { main: snap(firstImg), thumb: snap(firstThumb) };
                put(firstImg, { src: variation.image.src, srcset: variation.image.srcset, full: variation.image.full_src });
                if (firstThumb && variation.image.gallery_thumbnail_src) put(firstThumb, { src: variation.image.gallery_thumbnail_src, srcset: '' });
                mainSwiper.slideTo(0);
            });
            jQuery(document).on('reset_data', 'form.variations_form', function () {
                if (!saved) return;
                put(firstImg, saved.main);
                put(firstThumb, saved.thumb);
                saved = null;
            });
        });
    </script>
    <?php
}


/* =========================================================
   05. WOOCOMMERCE — اسکریپت‌های فروشگاه و موبایل
   ========================================================= */

add_action('wp_footer', 'ns_shop_toolbar_and_mobile_menu_script', 99);
function ns_shop_toolbar_and_mobile_menu_script()
{
    $min_price = isset($_GET['min_price']) ? esc_attr($_GET['min_price']) : '';
    $max_price = isset($_GET['max_price']) ? esc_attr($_GET['max_price']) : '';
    $current_cat = isset($_GET['product_cat']) ? wc_clean($_GET['product_cat']) : '';
    $shop_url = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');
    ?>
    <script>
        jQuery(document).ready(function ($) {
            $('body').on('click', '.hamburger-btn', function (e) {
                e.preventDefault();
                $('.mobile-sidebar, .mobile-sidebar-overlay').addClass('active');
                $('body').css('overflow', 'hidden');
            });
            $('body').on('click', '.close-sidebar-btn, .mobile-sidebar-overlay', function (e) {
                e.preventDefault();
                $('.mobile-sidebar, .mobile-sidebar-overlay').removeClass('active');
                $('body').css('overflow', 'auto');
            });
            let timeout;
            $('body').on('change', 'input.qty', function () {
                if (timeout !== undefined) clearTimeout(timeout);
                timeout = setTimeout(function () {
                    $('[name="update_cart"]').prop('disabled', false).trigger('click');
                }, 500);
            });
            if ($('.woocommerce-result-count').length || $('.woocommerce-ordering').length || $('.ns-filter-btn').length) {
                if (!$('.ns-shop-toolbar').length && $('.woocommerce-ordering').length) {
                    $('<div class="ns-shop-toolbar"></div>').insertBefore('.woocommerce-result-count');
                    var filterBtn = $('<button class="ns-filter-btn"><svg class="ns-filter-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg> فیلتر محصولات</button>');
                    var leftGroup = $('<div class="ns-toolbar-left"></div>').append(filterBtn);
                    var rightGroup = $('<div class="ns-toolbar-right"></div>').append($('.woocommerce-result-count')).append($('.woocommerce-ordering'));
                    $('.ns-shop-toolbar').append(leftGroup).append(rightGroup);
                }
                $('body').on('click', '.ns-filter-btn', function (e) {
                    e.preventDefault();
                    $('.ns-offcanvas-filter, .ns-filter-overlay').addClass('active');
                    $('body').css('overflow', 'hidden');
                });
                $('body').on('click', '.ns-filter-close, .ns-filter-overlay', function (e) {
                    if ($(this).hasClass('mobile-sidebar-overlay')) return;
                    e.preventDefault();
                    $('.ns-offcanvas-filter, .ns-filter-overlay').removeClass('active');
                    $('body').css('overflow', 'auto');
                });
            }
        });
    </script>
    <?php
    if (is_woocommerce() || is_shop() || is_product_category()): ?>
        <div class="ns-filter-overlay"></div>
        <div class="ns-offcanvas-filter">
            <div class="ns-filter-header">
                <h3 class="ns-filter-title">فیلتر محصولات</h3><button class="ns-filter-close">×</button>
            </div>
            <div class="ns-filter-content">
                <form action="<?php echo esc_url($shop_url); ?>" method="GET" class="ns-custom-filter-form">
                    <div class="ns-filter-group"><label>دسته‌بندی محصولات</label><?php wp_dropdown_categories(array('taxonomy' => 'product_cat', 'name' => 'product_cat', 'show_option_none' => 'همه دسته‌بندی‌ها', 'option_none_value' => '', 'value_field' => 'slug', 'selected' => $current_cat, 'class' => 'ns-custom-select', 'hierarchical' => true, 'hide_empty' => true)); ?>
                    </div>
                    <div class="ns-filter-group"><label>محدوده قیمت (تومان)</label>
                        <div class="ns-price-inputs"><input type="number" name="min_price" placeholder="از مبلغ"
                                value="<?php echo $min_price; ?>"><span>تا</span><input type="number" name="max_price"
                                placeholder="تا مبلغ" value="<?php echo $max_price; ?>"></div>
                    </div>
                    <div class="ns-filter-actions"><button type="submit" class="ns-filter-submit">اعمال فیلتر</button><a
                            href="<?php echo esc_url($shop_url); ?>" class="ns-filter-reset">پاک کردن فیلترها</a></div>
                </form>
            </div>
        </div>
    <?php endif;
}


/* =========================================================
   06. WOOCOMMERCE — Checkout fields
   ========================================================= */

add_filter('woocommerce_checkout_fields', 'ns_custom_override_checkout_fields', 9999);
function ns_custom_override_checkout_fields($fields)
{
    unset($fields['billing']['billing_company']);
    unset($fields['billing']['billing_address_2']);
    unset($fields['billing']['billing_email']);

    $fields['billing']['billing_first_name']['class'] = array('form-row-first');
    $fields['billing']['billing_first_name']['priority'] = 10;

    $fields['billing']['billing_last_name']['class'] = array('form-row-last');
    $fields['billing']['billing_last_name']['priority'] = 20;

    if (isset($fields['billing']['billing_country'])) {
        $fields['billing']['billing_country']['priority'] = 30;
    }

    $fields['billing']['billing_state']['label'] = 'استان';
    $fields['billing']['billing_state']['required'] = true;
    $fields['billing']['billing_state']['class'] = array('form-row-first');
    $fields['billing']['billing_state']['priority'] = 40;

    $fields['billing']['billing_city']['label'] = 'شهر';
    $fields['billing']['billing_city']['required'] = true;
    $fields['billing']['billing_city']['class'] = array('form-row-last');
    $fields['billing']['billing_city']['priority'] = 50;

    $fields['billing']['billing_address_1']['label'] = 'خیابان و آدرس دقیق';
    $fields['billing']['billing_address_1']['placeholder'] = 'خیابان، کوچه، پلاک، واحد';
    $fields['billing']['billing_address_1']['required'] = true;
    $fields['billing']['billing_address_1']['class'] = array('form-row-wide');
    $fields['billing']['billing_address_1']['priority'] = 60;

    $fields['billing']['billing_postcode']['label'] = 'کد پستی';
    $fields['billing']['billing_postcode']['required'] = true;
    $fields['billing']['billing_postcode']['class'] = array('form-row-first');
    $fields['billing']['billing_postcode']['priority'] = 70;

    $fields['billing']['billing_phone']['label'] = 'شماره موبایل';
    $fields['billing']['billing_phone']['required'] = true;
    $fields['billing']['billing_phone']['class'] = array('form-row-last');
    $fields['billing']['billing_phone']['priority'] = 80;
    $fields['billing']['billing_phone']['placeholder'] = 'مثلا ۰۹۱۲۱۲۳۴۵۶۷';

    $fields['order']['order_comments']['placeholder'] = 'اگر یادداشتی برای تحویل کالا دارید اینجا بنویسید...';

    return $fields;
}

add_filter('woocommerce_default_address_fields', 'ns_custom_default_address_fields');
function ns_custom_default_address_fields($fields)
{
    $fields['state']['priority'] = 40;
    $fields['city']['priority'] = 50;
    $fields['address_1']['priority'] = 60;
    $fields['postcode']['priority'] = 70;
    return $fields;
}

function ns_normalize_mobile($value)
{
    $digits = ns_acc_convert_persian_numbers((string) $value);
    if (strpos($digits, '0098') === 0) {
        $digits = '0' . substr($digits, 4);
    } elseif (strlen($digits) === 12 && strpos($digits, '98') === 0) {
        $digits = '0' . substr($digits, 2);
    }
    return $digits;
}

add_filter('woocommerce_checkout_posted_data', 'ns_normalize_checkout_numbers');
function ns_normalize_checkout_numbers($data)
{
    if (!empty($data['billing_phone'])) {
        $data['billing_phone'] = ns_normalize_mobile($data['billing_phone']);
    }
    foreach (array('billing_postcode', 'shipping_postcode') as $key) {
        if (!empty($data[$key])) {
            $data[$key] = ns_acc_convert_persian_numbers($data[$key]);
        }
    }
    return $data;
}

add_action('woocommerce_after_checkout_validation', 'ns_validate_checkout_mobile', 10, 2);
function ns_validate_checkout_mobile($data, $errors)
{
    if (!empty($data['billing_phone']) && !preg_match('/^09[0-9]{9}$/', $data['billing_phone'])) {
        $errors->add('billing_phone_validation', 'شماره موبایل معتبر نیست. مثال: 09123456789', array('id' => 'billing_phone'));
    }
}

add_filter('woocommerce_order_button_text', 'ns_custom_button_text');
function ns_custom_button_text()
{
    return 'تکمیل و پرداخت نهایی';
}


/* =========================================================
   07. ACCOUNT — Phone-only system
   ========================================================= */

function ns_acc_convert_persian_numbers($string)
{
    $persian = array('۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹');
    $arabic = array('٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩');
    $english = array('0', '1', '2', '3', '4', '5', '6', '7', '8', '9');
    $string = str_replace($persian, $english, $string);
    $string = str_replace($arabic, $english, $string);
    return preg_replace('/[^0-9]/', '', $string);
}

function ns_acc_get_user_phone($user_id)
{
    $meta_keys = array('billing_phone', 'digits_phone_no', 'digits_phone', 'mobile');
    foreach ($meta_keys as $key) {
        $phone = get_user_meta($user_id, $key, true);
        if (!empty($phone)) {
            return $phone;
        }
    }
    $user = get_userdata($user_id);
    if ($user && preg_match('/^09[0-9]{9}$/', $user->user_login)) {
        return $user->user_login;
    }
    return '';
}

add_filter('woocommerce_save_account_details_required_fields', 'ns_acc_email_not_required');
function ns_acc_email_not_required($fields)
{
    if (!wp_get_current_user()->user_email) {
        unset($fields['account_email']);
    }
    return $fields;
}

add_action('woocommerce_save_account_details_errors', 'ns_acc_handle_phone_only_account', 5, 2);
function ns_acc_handle_phone_only_account(&$errors, &$user)
{
    $current_user = wp_get_current_user();
    $raw_phone = isset($_POST['account_billing_phone']) ? wp_unslash($_POST['account_billing_phone']) : '';
    $phone = ns_acc_convert_persian_numbers($raw_phone);
    if (empty($phone) || !preg_match('/^09[0-9]{9}$/', $phone)) {
        $errors->add('billing_phone_error', 'لطفاً یک شماره موبایل معتبر ۱۱ رقمی (مثال: 09123456789) وارد نمایید.');
    } else {
        $existing_users = get_users(array('meta_key' => 'billing_phone', 'meta_value' => $phone, 'exclude' => array($current_user->ID), 'number' => 1, 'fields' => 'ID'));
        if (!empty($existing_users)) {
            $errors->add('billing_phone_exists', 'این شماره موبایل پیش‌تر برای حساب کاربری دیگری ثبت شده است.');
        } else {
            $_POST['account_billing_phone'] = $phone;
        }
    }
    $first_name = isset($_POST['account_first_name']) ? sanitize_text_field(wp_unslash($_POST['account_first_name'])) : '';
    $last_name = isset($_POST['account_last_name']) ? sanitize_text_field(wp_unslash($_POST['account_last_name'])) : '';
    if (!empty($first_name) || !empty($last_name)) {
        $full_name = trim($first_name . ' ' . $last_name);
        $_POST['account_display_name'] = $full_name;
        $user->display_name = $full_name;
    }
    if (!empty($current_user->user_email)) {
        $_POST['account_email'] = $current_user->user_email;
        $user->user_email = $current_user->user_email;
    } else {
        $fallback_phone = !empty($phone) ? $phone : $current_user->ID;
        $generated_email = $fallback_phone . '@nasimstyle.local';
        $_POST['account_email'] = $generated_email;
        $user->user_email = $generated_email;
    }
}

add_action('woocommerce_save_account_details', 'ns_acc_save_mobile_field', 10, 1);
function ns_acc_save_mobile_field($user_id)
{
    if (!empty($_POST['account_billing_phone'])) {
        $phone = ns_acc_convert_persian_numbers(wp_unslash($_POST['account_billing_phone']));
        update_user_meta($user_id, 'billing_phone', $phone);
    }
}

add_filter('woocommerce_billing_fields', 'ns_acc_remove_billing_email_field', 999);
function ns_acc_remove_billing_email_field($fields)
{
    if (isset($fields['billing_email'])) {
        unset($fields['billing_email']);
    }
    if (isset($fields['billing_phone'])) {
        $fields['billing_phone']['label'] = 'شماره موبایل تحویل‌گیرنده';
        $fields['billing_phone']['required'] = true;
        $fields['billing_phone']['clear'] = true;
    }
    return $fields;
}

add_filter('woocommerce_default_address_fields', 'ns_acc_customize_iran_address_fields', 999);
function ns_acc_customize_iran_address_fields($fields)
{
    unset($fields['company']);
    unset($fields['address_2']);
    $fields['first_name']['label'] = 'نام تحویل‌گیرنده';
    $fields['last_name']['label'] = 'نام خانوادگی تحویل‌گیرنده';
    $fields['state']['label'] = 'استان';
    $fields['city']['label'] = 'شهر';
    $fields['address_1']['label'] = 'نشانی دقیق پستی (خیابان، کوچه، پلاک، واحد)';
    $fields['address_1']['placeholder'] = 'مثال: خیابان شریعتی، کوچه یاس، پلاک ۱۲، واحد ۴';
    $fields['postcode']['label'] = 'کد پستی ۱۰ رقمی';
    return $fields;
}

add_filter('woocommerce_account_menu_items', 'ns_acc_customize_menu_items', 999, 1);
function ns_acc_customize_menu_items($items)
{
    $new_items = array('dashboard' => 'پیشخوان', 'orders' => 'سفارش‌ها', 'edit-address' => 'آدرس‌ها', 'edit-account' => 'پروفایل من');
    if (defined('YITH_WCWL') || class_exists('TInvWL_Public_AddToWishlist') || isset($items['wishlist'])) {
        $new_items['wishlist'] = 'علاقه‌مندی‌ها';
    }
    $new_items['customer-logout'] = 'خروج';
    return $new_items;
}

function ns_acc_get_svg_icon($name)
{
    $icons = array(
        'jasmine' => '<svg class="ns-acc-jasmine-svg" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M32 6C26 16 26 24 32 30C38 24 38 16 32 6Z" fill="currentColor" fill-opacity="0.25"/><path d="M56 32C46 26 38 26 32 32C38 38 46 38 56 32Z" fill="currentColor" fill-opacity="0.25"/><path d="M32 58C38 48 38 40 32 34C26 40 26 48 32 58Z" fill="currentColor" fill-opacity="0.25"/><path d="M8 32C18 38 26 38 32 32C26 26 18 26 8 32Z" fill="currentColor" fill-opacity="0.25"/><circle cx="32" cy="32" r="4" fill="currentColor" fill-opacity="0.5"/></svg>',
        'dashboard' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9" rx="2"/><rect x="14" y="3" width="7" height="5" rx="2"/><rect x="14" y="12" width="7" height="9" rx="2"/><rect x="3" y="16" width="7" height="5" rx="2"/></svg>',
        'orders' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>',
        'edit-address' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>',
        'edit-account' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>',
        'wishlist' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>',
        'customer-logout' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>',
        'edit' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>',
        'calendar' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>',
        'phone' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>',
        'chevron-left' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>',
    );
    return isset($icons[$name]) ? $icons[$name] : $icons['dashboard'];
}

add_action('wp_footer', 'ns_acc_mobile_nav_auto_center', 99);
function ns_acc_mobile_nav_auto_center()
{
    if (!function_exists('is_account_page') || !is_account_page())
        return;
    ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var activeTab = document.querySelector('.ns-acc-nav__item--active');
            var navList = document.querySelector('.ns-acc-nav__list');
            if (activeTab && navList && window.innerWidth <= 991) {
                var scrollPos = activeTab.offsetLeft - (navList.clientWidth / 2) + (activeTab.clientWidth / 2);
                navList.scrollTo({ left: scrollPos, behavior: 'smooth' });
            }
        });
    </script>
    <?php
}


/* =========================================================
   08. CART — اسکریپت دکمه‌های +/-
   ========================================================= */

add_action('wp_footer', 'ns_cart_plus_minus_script', 100);
function ns_cart_plus_minus_script()
{
    if (!function_exists('is_cart') || !is_cart())
        return;
    ?>
    <script>
        (function ($) {
            if (typeof jQuery === 'undefined') return;
            $(document).ready(function () {
                $(document).off('click.nsQty', '.ns-qty-btn.ns-plus');
                $(document).off('click.nsQty', '.ns-qty-btn.ns-minus');
                $(document).on('click.nsQty', '.ns-qty-btn.ns-plus', function (e) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    var $btn = $(this);
                    var $input = $btn.closest('.ns-qty-box').find('input.qty');
                    if (!$input.length) return;
                    var val = parseInt($input.val(), 10) || 1;
                    var max = parseInt($input.attr('max'), 10);
                    var step = parseInt($input.attr('step'), 10) || 1;
                    if (!isNaN(max) && max > 0 && val >= max) return;
                    var newVal = val + step;
                    if (!isNaN(max) && max > 0 && newVal > max) newVal = max;
                    $input.val(newVal);
                    nsTriggerUpdateCart();
                    nsRefreshQtyButtons();
                });
                $(document).on('click.nsQty', '.ns-qty-btn.ns-minus', function (e) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    var $btn = $(this);
                    var $input = $btn.closest('.ns-qty-box').find('input.qty');
                    if (!$input.length) return;
                    var val = parseInt($input.val(), 10) || 1;
                    var min = parseInt($input.attr('min'), 10) || 1;
                    var step = parseInt($input.attr('step'), 10) || 1;
                    if (val <= min) return;
                    var newVal = val - step;
                    if (newVal < min) newVal = min;
                    $input.val(newVal);
                    nsTriggerUpdateCart();
                    nsRefreshQtyButtons();
                });
                var nsUpdateTimer = null;
                function nsTriggerUpdateCart() {
                    if (nsUpdateTimer) clearTimeout(nsUpdateTimer);
                    nsUpdateTimer = setTimeout(function () {
                        $('[name="update_cart"]').prop('disabled', false).trigger('click');
                    }, 500);
                }
                function nsRefreshQtyButtons() {
                    $('.ns-qty-box').each(function () {
                        var $box = $(this);
                        var $input = $box.find('input.qty');
                        if (!$input.length) return;
                        var val = parseInt($input.val(), 10) || 1;
                        var min = parseInt($input.attr('min'), 10) || 1;
                        var max = parseInt($input.attr('max'), 10);
                        $box.find('.ns-minus').prop('disabled', val <= min);
                        if (!isNaN(max) && max > 0) {
                            $box.find('.ns-plus').prop('disabled', val >= max);
                        } else {
                            $box.find('.ns-plus').prop('disabled', false);
                        }
                    });
                }
                nsRefreshQtyButtons();
                $(document.body).on('updated_cart_totals updated_wc_div', function () {
                    nsRefreshQtyButtons();
                });
                $(document).on('change', '.ns-qty-box input.qty', nsRefreshQtyButtons);
            });
        })(jQuery);
    </script>
    <?php
}


/* =========================================================
   10. SEARCH — جستجوی محصولات (دسکتاپ و موبایل)
   ========================================================= */

add_filter('pre_get_posts', 'ns_include_products_in_search');
function ns_include_products_in_search($query)
{
    if ($query->is_search && !is_admin() && $query->is_main_query() && !$query->get('post_type')) {
        $query->set('post_type', array('post', 'product'));
    }
    return $query;
}

add_action('wp_footer', 'ns_ajax_search_script', 100);
function ns_ajax_search_script()
{
    if (is_admin())
        return;
    ?>
    <script>
        (function ($) {
            if (typeof jQuery === 'undefined') return;
            $(document).ready(function () {
                function esc(value) {
                    return $('<div>').text(value == null ? '' : value).html().replace(/"/g, '&quot;');
                }
                function doSearch($target, query) {
                    if (!query || query.length < 2) { $target.hide().empty(); return; }
                    $target.html('<div class="ns-search-loading">در حال جستجو...</div>').show();
                    $.ajax({
                        url: '<?php echo esc_url(admin_url("admin-ajax.php")); ?>',
                        type: 'POST',
                        data: { action: 'ns_custom_product_search', keyword: query },
                        dataType: 'json',
                        success: function (response) {
                            if (!response || !response.success || !response.data || response.data.length === 0) {
                                $target.html('<div class="ns-no-result">محصولی یافت نشد</div>').show();
                                return;
                            }
                            var html = '';
                            $.each(response.data, function (index, product) {
                                html += '<a href="' + esc(product.url) + '" class="ns-search-item">';
                                if (product.image) { html += '<img src="' + esc(product.image) + '" alt="' + esc(product.title) + '">'; }
                                html += '<div class="ns-search-info"><h4>' + esc(product.title) + '</h4>';
                                if (product.price) { html += '<div class="ns-search-price">' + product.price + '</div>'; }
                                html += '</div></a>';
                            });
                            var allUrl = '<?php echo esc_js(home_url('/')); ?>?s=' + encodeURIComponent(query) + '&post_type=product';
                            html += '<a href="' + allUrl + '" class="ns-search-all-btn">مشاهده همه نتایج</a>';
                            $target.html(html).show();
                        },
                        error: function () {
                            $target.html('<div class="ns-no-result">خطا در جستجو</div>').show();
                        }
                    });
                }
                var desktopTimer = null;
                $('.desktop-search .ns-search-input').on('input', function () {
                    var $input = $(this);
                    var query = $input.val().trim();
                    var $target = $input.closest('.desktop-search').find('.ns-search-results');
                    clearTimeout(desktopTimer);
                    desktopTimer = setTimeout(function () { doSearch($target, query); }, 400);
                });
                var mobileTimer = null;
                $('.msf-input').on('input', function () {
                    var $input = $(this);
                    var query = $input.val().trim();
                    var $target = $('.msf-results');
                    clearTimeout(mobileTimer);
                    mobileTimer = setTimeout(function () { doSearch($target, query); }, 400);
                });
                $(document).on('click', function (e) {
                    if (!$(e.target).closest('.desktop-search').length) {
                        $('.desktop-search .ns-search-results').hide();
                    }
                });
                $(document).on('keydown', function (e) {
                    if (e.key === 'Escape') {
                        $('.desktop-search .ns-search-results').hide();
                    }
                });
            });
        })(jQuery);
    </script>
    <?php
}

add_action('wp_ajax_ns_custom_product_search', 'ns_custom_product_search_handler');
add_action('wp_ajax_nopriv_ns_custom_product_search', 'ns_custom_product_search_handler');
function ns_custom_product_search_handler()
{
    $keyword = isset($_POST['keyword']) ? sanitize_text_field(wp_unslash($_POST['keyword'])) : '';
    if (empty($keyword) || mb_strlen($keyword) < 2) {
        wp_send_json_error('عبارت جستجو خیلی کوتاه است.');
    }
    $args = array('post_type' => 'product', 'post_status' => 'publish', 's' => $keyword, 'posts_per_page' => 6, 'no_found_rows' => true);
    $query = new WP_Query($args);
    $results = array();
    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            global $product;
            $results[] = array(
                'title' => get_the_title(),
                'url'   => get_permalink(),
                'image' => get_the_post_thumbnail_url(get_the_ID(), 'thumbnail'),
                'price' => $product ? $product->get_price_html() : ''
            );
        }
        wp_reset_postdata();
    }
    wp_send_json_success($results);
}

add_action('wp_footer', 'ns_mobile_search_overlay_script', 99);
function ns_mobile_search_overlay_script()
{
    ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const trigger = document.querySelector('.mobile-search-trigger');
            const overlay = document.querySelector('.mobile-search-overlay');
            const closeBtn = document.querySelector('.msf-close');
            const input = document.querySelector('.msf-input');
            if (!trigger || !overlay) return;
            trigger.addEventListener('click', function () {
                overlay.classList.add('active');
                document.body.style.overflow = 'hidden';
                setTimeout(function () { if (input) input.focus(); }, 300);
            });
            function closeOverlay() {
                overlay.classList.remove('active');
                document.body.style.overflow = '';
            }
            if (closeBtn) {
                closeBtn.addEventListener('click', closeOverlay);
            }
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && overlay.classList.contains('active')) {
                    closeOverlay();
                }
            });
        });
    </script>
    <?php
}

/* =========================================================
   11. AJAX Add to Cart + Branded Toast
   ========================================================= */

add_filter('woocommerce_enable_ajax_add_to_cart', '__return_true');

function ns_cart_badge($class)
{
    $count = (function_exists('WC') && WC()->cart) ? WC()->cart->get_cart_contents_count() : 0;
    return sprintf(
        '<span class="%s"%s>%s</span>',
        esc_attr($class),
        $count > 0 ? '' : ' style="display:none"',
        esc_html($count)
    );
}

add_filter('woocommerce_add_to_cart_fragments', 'ns_cart_badge_fragments');
function ns_cart_badge_fragments($fragments)
{
    $fragments['span.luxury-badge'] = ns_cart_badge('luxury-badge');
    $fragments['span.art-mobile-badge'] = ns_cart_badge('art-mobile-badge');
    return $fragments;
}

add_filter('woocommerce_loop_add_to_cart_args', 'ns_enable_loop_ajax_add_to_cart', 10, 2);
function ns_enable_loop_ajax_add_to_cart($args, $product)
{
    if (!$product instanceof WC_Product) {
        return $args;
    }
    if ($product->is_type('simple') && $product->is_purchasable() && $product->is_in_stock()) {
        $classes = isset($args['class']) ? preg_split('/\s+/', (string) $args['class']) : array();
        $classes[] = 'add_to_cart_button';
        $classes[] = 'ajax_add_to_cart';
        $args['class'] = implode(' ', array_unique(array_filter($classes)));
    }
    return $args;
}

add_action('wp_enqueue_scripts', 'ns_enqueue_ajax_cart_assets', 30);
function ns_enqueue_ajax_cart_assets()
{
    if (!class_exists('WooCommerce')) {
        return;
    }
    wp_enqueue_script('jquery');
    wp_enqueue_script('wc-add-to-cart');
    wp_enqueue_script('wc-cart-fragments');
    if (function_exists('is_product') && is_product()) {
        wp_enqueue_script('wc-add-to-cart-variation');
    }
}

add_action('wp_footer', 'ns_ajax_cart_and_toast_ui', 100);
function ns_ajax_cart_and_toast_ui()
{
    if (is_admin()) {
        return;
    }
    $cart_url = function_exists('wc_get_cart_url') ? wc_get_cart_url() : home_url('/');
    ?>
    <style>
        #ns-cart-toast {
            position: fixed;
            z-index: 999999;
            top: 24px;
            right: 24px;
            width: min(calc(100vw - 32px), 390px);
            padding: 15px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            direction: rtl;
            color: #49364d;
            background: #fffaff;
            border: 1px solid #eaddec;
            border-radius: 16px;
            box-shadow: 0 14px 45px rgba(62, 35, 68, .16);
            opacity: 0;
            visibility: hidden;
            transform: translate3d(0, -12px, 0);
            transition: opacity .25s ease, transform .25s ease, visibility .25s ease;
            font-family: inherit;
            line-height: 1.7;
        }
        #ns-cart-toast.ns-toast-visible {
            opacity: 1;
            visibility: visible;
            transform: translate3d(0, 0, 0);
        }
        #ns-cart-toast .ns-toast-icon {
            flex: 0 0 42px;
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            color: #fff;
            background: #80618a;
            border-radius: 13px;
        }
        #ns-cart-toast.ns-toast-error .ns-toast-icon {
            background: #b64d62;
        }
        #ns-cart-toast .ns-toast-content {
            min-width: 0;
            flex: 1;
        }
        #ns-cart-toast .ns-toast-title {
            display: block;
            margin: 0 0 2px;
            color: #49364d;
            font-size: 14px;
            font-weight: 800;
        }
        #ns-cart-toast .ns-toast-message {
            display: block;
            color: #756879;
            white-space: pre-line;
            font-size: 12px;
            overflow-wrap: anywhere;
        }
        #ns-cart-toast .ns-toast-cart-link {
            flex: 0 0 auto;
            padding: 8px 11px;
            color: #fff;
            background: #80618a;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            transition: background .2s ease;
        }
        #ns-cart-toast .ns-toast-cart-link:hover {
            background: #65496e;
            color: #fff;
        }
        #ns-cart-toast .ns-toast-close {
            position: absolute;
            top: 5px;
            left: 7px;
            padding: 0 5px;
            border: 0;
            background: transparent;
            color: #9a879d;
            font-size: 19px;
            line-height: 1;
            cursor: pointer;
        }
        #ns-cart-toast .ns-toast-progress {
            position: absolute;
            right: 0;
            bottom: 0;
            height: 3px;
            width: 100%;
            background: #b99bc1;
            transform-origin: right center;
            border-radius: 0 0 16px 16px;
        }
        #ns-cart-toast.ns-toast-visible .ns-toast-progress {
            animation: nsToastProgress 4s linear forwards;
        }
        @keyframes nsToastProgress {
            from { transform: scaleX(1); }
            to { transform: scaleX(0); }
        }
        .ns-ajax-loading {
            opacity: .65;
            pointer-events: none;
        }
        .ns-ajax-loading::after {
            content: '';
            display: inline-block;
            width: 13px;
            height: 13px;
            margin-right: 8px;
            vertical-align: -2px;
            border: 2px solid currentColor;
            border-left-color: transparent;
            border-radius: 50%;
            animation: nsCartSpin .65s linear infinite;
        }
        @keyframes nsCartSpin {
            to { transform: rotate(360deg); }
        }
        @media (max-width: 480px) {
            #ns-cart-toast {
                top: 12px;
                right: 12px;
                width: calc(100vw - 24px);
                padding: 13px;
            }
            #ns-cart-toast .ns-toast-cart-link {
                padding: 7px 9px;
            }
        }
        @media (prefers-reduced-motion: reduce) {
            #ns-cart-toast,
            #ns-cart-toast * {
                transition: none !important;
                animation-duration: .01ms !important;
            }
        }
    </style>

    <div id="ns-cart-toast" role="status" aria-live="polite" aria-atomic="true">
        <span class="ns-toast-icon" aria-hidden="true">
            <svg class="ns-toast-check" width="22" height="22" viewBox="0 0 24 24" fill="none">
                <path d="m5 12.5 4.2 4.2L19 7" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </span>
        <span class="ns-toast-content">
            <strong class="ns-toast-title">به سبد خرید اضافه شد</strong>
            <span class="ns-toast-message"></span>
        </span>
        <a class="ns-toast-cart-link" href="<?php echo esc_url($cart_url); ?>">مشاهده سبد</a>
        <button type="button" class="ns-toast-close" aria-label="بستن اعلان">×</button>
        <span class="ns-toast-progress" aria-hidden="true"></span>
    </div>

    <script>
        jQuery(function ($) {
            var $toast = $('#ns-cart-toast');
            var toastTimer = null;
            var toastDuration = 4000;

            var toastQueue = [];

            function hideNsToast() {
                clearTimeout(toastTimer);
                $toast.removeClass('ns-toast-visible');
                var next = toastQueue.shift();
                if (next) setTimeout(function () { showNsToast.apply(null, next); }, 280);
            }

            function showNsToast(message, isError, title, link) {
                if (!$toast.length) return;
                clearTimeout(toastTimer);
                $toast.removeClass('ns-toast-error ns-toast-visible');
                $toast.find('.ns-toast-title').text(title || (isError ? 'افزودن به سبد خرید انجام نشد' : 'به سبد خرید اضافه شد'));
                $toast.find('.ns-toast-message').text(message || (isError ? 'لطفاً دوباره تلاش کنید.' : 'محصول با موفقیت به سبد خرید اضافه شد.'));
                $toast.find('.ns-toast-icon').html(isError
                    ? '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 8v5m0 3h.01M10.3 3.9 2.8 17.1A2 2 0 0 0 4.5 20h15a2 2 0 0 0 1.7-2.9L13.7 3.9a2 2 0 0 0-3.4 0Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>'
                    : '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m5 12.5 4.2 4.2L19 7" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>');
                $toast.toggleClass('ns-toast-error', !!isError);
                var $link = $toast.find('.ns-toast-cart-link');
                if (link) $link.attr('href', link.href).text(link.text).show();
                else $link.attr('href', <?php echo wp_json_encode($cart_url); ?>).text('مشاهده سبد').toggle(!isError && !title);
                $toast.find('.ns-toast-progress').css('animation', 'none');
                $toast[0].offsetHeight;
                $toast.find('.ns-toast-progress').css('animation', '');
                $toast.addClass('ns-toast-visible');
                // خطاها تا وقتی مشتری ببندد می‌مانند
                $toast.find('.ns-toast-progress').toggle(!isError);
                if (!isError) toastTimer = setTimeout(hideNsToast, toastDuration);
            }

            $toast.on('click', '.ns-toast-close', hideNsToast);

            document.addEventListener('click', function (event) {
                if (!document.body.classList.contains('home') && !document.body.classList.contains('front-page')) return;
                var target = event.target && event.target.nodeType === 1 ? event.target : event.target.parentElement;
                if (!target || !target.closest) return;
                var button = target.closest('a, button, input[type="submit"]');
                if (!button) return;
                var href = button.getAttribute('href') || '';
                var isAddButton = button.matches('.add_to_cart_button, .ajax_add_to_cart, .add-to-cart, [data-product_id], [data-product-id], button[name="add-to-cart"], input[name="add-to-cart"]')
                    || /(?:\?|&)add-to-cart=\d+/i.test(href);
                if (!isAddButton) return;
                var card = button.closest('.product, li.product, [data-product_id], [data-product-id]');
                if (card && (card.classList.contains('product-type-variable') || card.classList.contains('product-type-grouped') || card.classList.contains('product-type-external'))) return;
                var productId = parseInt(
                    button.getAttribute('data-product_id') || button.getAttribute('data-product-id') ||
                    (card && (card.getAttribute('data-product_id') || card.getAttribute('data-product-id'))) ||
                    (href.match(/(?:\?|&)add-to-cart=(\d+)/i) || [])[1] ||
                    (button.name === 'add-to-cart' ? button.value : ''), 10
                );
                if (!productId) return;
                event.preventDefault();
                event.stopPropagation();
                if (event.stopImmediatePropagation) event.stopImmediatePropagation();
                if (button.classList.contains('ns-ajax-loading')) return;
                var qtyInput = card ? card.querySelector('input.qty, input[name="quantity"]') : null;
                var quantity = qtyInput ? (parseFloat(qtyInput.value) || 1) : 1;
                button.classList.add('ns-ajax-loading');
                button.setAttribute('aria-disabled', 'true');
                var ajaxUrl = (window.wc_add_to_cart_params && wc_add_to_cart_params.wc_ajax_url)
                    ? wc_add_to_cart_params.wc_ajax_url.toString().replace('%%endpoint%%', 'add_to_cart')
                    : window.location.origin + '/?wc-ajax=add_to_cart';
                $.ajax({
                    type: 'POST',
                    url: ajaxUrl,
                    data: { product_id: productId, quantity: quantity },
                    dataType: 'json'
                }).done(function (response) {
                    if (!response || response.error) {
                        showNsToast('این محصول در حال حاضر قابل افزودن نیست. لطفاً صفحه محصول را بررسی کنید.', true);
                        return;
                    }
                    if (response.fragments) {
                        $.each(response.fragments, function (selector, html) {
                            var current = document.querySelectorAll(selector);
                            current.forEach(function (node) {
                                var wrapper = document.createElement('div');
                                wrapper.innerHTML = html;
                                var replacement = wrapper.firstElementChild;
                                if (replacement) node.replaceWith(replacement);
                            });
                        });
                    }
                    var $button = $(button);
                    $(document.body).trigger('added_to_cart', [response.fragments, response.cart_hash, $button]);
                    $(document.body).trigger('wc_cart_button_updated', [$button]);
                }).fail(function () {
                    showNsToast('ارتباط با فروشگاه برقرار نشد. لطفاً دوباره تلاش کنید.', true);
                }).always(function () {
                    button.classList.remove('ns-ajax-loading');
                    button.removeAttribute('aria-disabled');
                });
            }, true);

            // همه اعلان‌های ووکامرس (موفق، خطا، اطلاع) به اعلان اختصاصی تبدیل می‌شوند
            var noticeSelectors = '.woocommerce-message, .woocommerce-error, .woocommerce-info, .wc-block-components-notice-banner';

            function nsCaptureWooNotices(root) {
                var $root = $(root);
                $root.find(noticeSelectors).add($root.filter(noticeSelectors)).each(function () {
                    var $notice = $(this);
                    // پیام‌های داخل روش پرداخت، صفحه تشکر و فرم ورود دست‌نخورده می‌مانند
                    if ($notice.data('nsToastProcessed') || $notice.closest('#payment').length || $notice.hasClass('woocommerce-notice') || $notice.find('form, .showlogin, .showcoupon').length) return;
                    var isError = $notice.is('.woocommerce-error, .is-error');
                    var isInfo = !isError && $notice.is('.woocommerce-info, .is-info');
                    // متن‌های «خالی است» بخشی از صفحه‌اند، نه اعلان
                    if (isInfo && !$notice.closest('.woocommerce-notices-wrapper, .woocommerce-NoticeGroup').length) return;
                    $notice.data('nsToastProcessed', true);

                    var $link = $notice.find('a.restore-item, a.button, a').first();
                    var link = $link.length ? { href: $link.attr('href'), text: $.trim($link.text()) } : null;
                    var $copy = $notice.clone();
                    $copy.find('a, button, script, style, svg').remove();
                    var $items = $copy.is('ul') ? $copy.children('li') : $copy.find('li');
                    var message = ($items.length ? $items.toArray() : $copy.toArray()).map(function (el) {
                        return $.trim($(el).text().replace(/\s+/g, ' '));
                    }).filter(Boolean).join('\n');
                    $notice.remove();
                    if (!message) return;

                    var args = [message, isError, isError ? 'لطفاً بررسی کنید' : (isInfo ? 'توجه' : 'انجام شد'), link];
                    if ($toast.hasClass('ns-toast-visible')) toastQueue.push(args);
                    else showNsToast.apply(null, args);
                });
            }

            $(document.body).on('added_to_cart', function (event, fragments, cartHash, $button) {
                var productName = '';
                if ($button && $button.length) {
                    productName = $.trim($button.closest('.ns-product-card, .product').find('.ns-prod-title, .woocommerce-loop-product__title, .product_title').first().text());
                }
                showNsToast(productName ? '«' + productName + '» به سبد خرید اضافه شد.' : 'محصول با موفقیت به سبد خرید اضافه شد.', false);
            });

            nsCaptureWooNotices(document);
            

            if (window.MutationObserver) {
                var nsNoticeObserver = new MutationObserver(function (mutations) {
                    mutations.forEach(function (mutation) {
                        $(mutation.addedNodes).each(function () {
                            if (this.nodeType === 1) nsCaptureWooNotices(this);
                        });
                    });
                });
                nsNoticeObserver.observe(document.body, { childList: true, subtree: true });
            }

            $(document).on('submit', 'body.single-product form.cart', function (e) {
                var $form = $(this);
                if ($form.hasClass('grouped_form') || $form.closest('.product-type-grouped, .product-type-external').length) {
                    return;
                }
                var isVariation = $form.hasClass('variations_form') || $form.find('input[name="variation_id"]').length > 0;
                if (isVariation) {
                    var variationId = parseInt($form.find('input[name="variation_id"]').val(), 10);
                    var hasUnselected = false;
                    $form.find('select[name^="attribute_"]').each(function () {
                        if (!$(this).val()) hasUnselected = true;
                    });
                    if (!variationId || hasUnselected) {
                        e.preventDefault();
                        showNsToast('لطفاً ابتدا رنگ/سایز یا نوع محصول را کامل انتخاب کنید.', true);
                        return;
                    }
                }
                var productId = parseInt(
                    $form.find('input[name="add-to-cart"]').val() ||
                    $form.find('button[name="add-to-cart"]').val() ||
                    $form.find('input[name="product_id"]').val(), 10
                );
                if (!productId) return;
                e.preventDefault();
                var $button = $form.find('.single_add_to_cart_button').first();
                if ($button.hasClass('loading') || $button.hasClass('ns-ajax-loading')) return;
                var data = $form.serializeArray();
                // WooCommerce (WC_Form_Handler) adds the item using the add-to-cart field
                data = data.filter(function (item) { return item.name !== 'add-to-cart'; });
                data.push({ name: 'add-to-cart', value: productId });
                var quantity = parseFloat($form.find('input.qty').val()) || 1;
                data = data.filter(function (item) { return item.name !== 'quantity'; });
                data.push({ name: 'quantity', value: quantity });
                var ajaxUrl = (window.wc_add_to_cart_params && wc_add_to_cart_params.wc_ajax_url)
                    ? wc_add_to_cart_params.wc_ajax_url.toString().replace('%%endpoint%%', 'ns_add_to_cart')
                    : window.location.origin + '/?wc-ajax=ns_add_to_cart';
                $button.addClass('loading ns-ajax-loading').prop('disabled', true);
                $.ajax({
                    type: 'POST',
                    url: ajaxUrl,
                    data: $.param(data),
                    dataType: 'json'
                }).done(function (response) {
                    if (!response || !response.fragments) {
                        var errorMessage = (response && response.data && response.data.message) || 'افزودن محصول انجام نشد. لطفاً دوباره تلاش کنید.';
                        showNsToast($('<div>').html(errorMessage).text(), true);
                        return;
                    }
                    $.each(response.fragments, function (selector, html) {
                        $(selector).replaceWith(html);
                    });
                    $(document.body).trigger('added_to_cart', [response.fragments, response.cart_hash, $button]);
                    $button.addClass('added');
                    $(document.body).trigger('wc_cart_button_updated', [$button]);
                }).fail(function (xhr) {
                    var message = 'ارتباط با فروشگاه برقرار نشد. اتصال اینترنت را بررسی و دوباره تلاش کنید.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        message = $('<div>').html(xhr.responseJSON.message).text();
                    }
                    showNsToast(message, true);
                }).always(function () {
                    $button.removeClass('loading ns-ajax-loading').prop('disabled', false);
                });
            });
        });
    </script>
    <?php
}


/* AJAX endpoint for the single product form.
   The item itself is added by WC_Form_Handler::add_to_cart_action on wp_loaded,
   so variations, custom attributes and plugin validation behave like a normal submit. */
function ns_is_add_to_cart_request()
{
    return isset($_GET['wc-ajax']) && 'ns_add_to_cart' === $_GET['wc-ajax'];
}

add_filter('pre_option_woocommerce_cart_redirect_after_add', 'ns_no_redirect_on_ajax_add');
function ns_no_redirect_on_ajax_add($value)
{
    return ns_is_add_to_cart_request() ? 'no' : $value;
}

add_filter('woocommerce_add_to_cart_redirect', 'ns_no_redirect_url_on_ajax_add', 999);
function ns_no_redirect_url_on_ajax_add($url)
{
    return ns_is_add_to_cart_request() ? false : $url;
}

add_action('wc_ajax_ns_add_to_cart', 'ns_ajax_add_to_cart_response');
function ns_ajax_add_to_cart_response()
{
    $errors = wc_get_notices('error');
    wc_clear_notices();
    if (!empty($errors)) {
        $first = reset($errors);
        $message = is_array($first) ? $first['notice'] : $first;
        wp_send_json_error(array('message' => wp_strip_all_tags($message)));
    }
    WC_AJAX::get_refreshed_fragments();
}


/* =========================================================
   12. Empty Cart / Empty Shop
   ========================================================= */

add_action('init', function () {
    remove_action('woocommerce_cart_is_empty', 'wc_empty_cart_message', 10);
});

add_action('init', function () {
    remove_action('woocommerce_no_products_found', 'wc_no_products_found', 10);
});

add_action('woocommerce_no_products_found', 'nasim_custom_empty_shop');
function nasim_custom_empty_shop()
{
    ?>
    <div class="nasim-empty-shop">
        <div class="nasim-empty-shop__visual">
            <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/icons/empty-ghost.svg'); ?>"
                alt="فروشگاه خالی" class="nasim-empty-shop__svg" width="220" height="220">
            <span class="nasim-empty-shop__ring nasim-empty-shop__ring--1"></span>
            <span class="nasim-empty-shop__ring nasim-empty-shop__ring--2"></span>
        </div>
        <h2 class="nasim-empty-shop__title">متأسفانه محصولی یافت نشد</h2>
        <p class="nasim-empty-shop__text">
            در حال حاضر محصولی برای نمایش وجود ندارد. می‌توانید از صفحه اصلی یا سایر دسته‌بندی‌ها دیدن کنید.
        </p>
        <?php if (!empty($_GET['min_price']) || !empty($_GET['max_price']) || !empty($_GET['product_cat']) || !empty($_GET['on_sale'])) : ?>
            <button type="button" class="ns-filter-btn">تغییر فیلترها</button>
        <?php endif; ?>
        <a href="<?php echo esc_url(home_url('/')); ?>" class="nasim-empty-shop__btn">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                <polyline points="9 22 9 12 15 12 15 22"></polyline>
            </svg>
            بازگشت به صفحه اصلی
        </a>
    </div>
    <?php
}


/* =========================================================
   13. Guest Checkout Redirect
   ========================================================= */

add_action('template_redirect', 'ns_redirect_guest_checkout_to_login');
function ns_redirect_guest_checkout_to_login()
{
    if (is_checkout() && !is_wc_endpoint_url() && !is_user_logged_in()) {
        ns_set_checkout_cookie('1', time() + 3600);
        wp_safe_redirect(wc_get_page_permalink('myaccount'));
        exit;
    }
}

function ns_set_checkout_cookie($value, $expires)
{
    setcookie('ns_checkout_redirect', $value, $expires, COOKIEPATH ? COOKIEPATH : '/', COOKIE_DOMAIN, is_ssl(), true);
}

add_filter('login_redirect', 'ns_force_redirect_to_checkout_after_login', 999, 3);
function ns_force_redirect_to_checkout_after_login($redirect_to, $requested_redirect_to, $user)
{
    if ($user instanceof WP_User && !empty($_COOKIE['ns_checkout_redirect'])) {
        ns_set_checkout_cookie('', time() - 3600);
        return wc_get_checkout_url();
    }
    return $redirect_to;
}

// OTP (Digits) logs in by AJAX and returns to the account page: send the customer on before any output
add_action('template_redirect', 'ns_resume_checkout_after_login', 20);
function ns_resume_checkout_after_login()
{
    if (!is_user_logged_in() || !is_account_page() || is_wc_endpoint_url() || empty($_COOKIE['ns_checkout_redirect'])) {
        return;
    }
    ns_set_checkout_cookie('', time() - 3600);
    if (WC()->cart && !WC()->cart->is_empty()) {
        wp_safe_redirect(wc_get_checkout_url());
        exit;
    }
}


/* =========================================================
   14. Price Format
   ========================================================= */

add_filter('wc_get_price_thousand_separator', 'ns_price_thousand_separator');
function ns_price_thousand_separator($separator)
{
    return (!is_admin() || wp_doing_ajax()) && '.' === $separator ? '٬' : $separator;
}


/* =========================================================
   15. Single Product — خرید
   (تعداد +/−، نوار خرید موبایل، اقساط، تخفیف)
   اسکریپت قدیمی «کلیک روی نیمهٔ راست/چپ» حذف شد؛
   دکمه‌های + و − حالا واقعی‌اند و در single-product.js ساخته می‌شوند.
   ========================================================= */

require_once get_template_directory() . '/inc/product-buy.php';
require_once get_template_directory() . '/inc/ns-join.php';

require_once get_template_directory() . '/inc/product-page.php';


// غیرفعال کردن مسیر راهنمای ووکامرس
add_action('init', function () {
    remove_action(
        'woocommerce_before_main_content',
        'woocommerce_breadcrumb',
        20
    );
});
/* =========================================================
   بدون کد تخفیف در تسویه‌حساب + استایل‌های تکمیلی + صفحات جدید
   ========================================================= */
add_action('init', function () {
    remove_action('woocommerce_before_checkout_form', 'woocommerce_checkout_coupon_form', 10);
});

add_action('wp_enqueue_scripts', function () {
    ns_enqueue_style_file('ns-fixes', '/assets/css/nasim-fixes.css', array('nasim-style'));
}, 20);

if (file_exists(get_template_directory() . '/inc/ns-fun.php')) require_once get_template_directory() . '/inc/ns-fun.php';
if (file_exists(get_template_directory() . '/inc/ns-extra.php')) require_once get_template_directory() . '/inc/ns-extra.php';
add_action('wp_enqueue_scripts', function () {
    ns_enqueue_style_file('ns-extra', '/assets/css/ns-extra.css', array('nasim-style'));
}, 21);




















add_action('admin_menu', function () {
    add_submenu_page(
        'woocommerce',
        'ارزش موجودی انبار',
        'ارزش موجودی انبار',
        'manage_woocommerce',
        'nasim-inventory-value',
        'nasim_inventory_value_page'
    );
});

function nasim_inventory_value_page() {

    if (!current_user_can('manage_woocommerce')) {
        return;
    }

    $products = wc_get_products([
        'status' => 'publish',
        'limit'  => -1,
        'return' => 'objects',
    ]);

    $total_value = 0;
    $total_units = 0;
    $total_items = 0;
    $unknown_stock = 0;
    $rows = [];

    foreach ($products as $product) {

        $items = [];

        // محصولات متغیر: بررسی تک تک رنگ‌ها و سایزها
        if ($product->is_type('variable')) {

            foreach ($product->get_children() as $variation_id) {
                $variation = wc_get_product($variation_id);

                if ($variation) {
                    $items[] = $variation;
                }
            }

        } elseif ($product->is_type('simple')) {

            $items[] = $product;
        }

        foreach ($items as $item) {

            if (!$item->is_in_stock()) {
                continue;
            }

            $price = (float) $item->get_price();

            // تشخیص محصولی که موجودی آن مدیریت می‌شود
            $stock_owner_id = $item->get_stock_managed_by_id();
            $stock_owner = wc_get_product($stock_owner_id);

            $managed = $stock_owner && $stock_owner->managing_stock();

            if (!$managed) {
                $unknown_stock++;
                continue;
            }

            $quantity = (int) $stock_owner->get_stock_quantity();

            if ($quantity <= 0) {
                continue;
            }

            $value = $quantity * $price;

            $total_value += $value;
            $total_units += $quantity;
            $total_items++;

            $attributes = [];

            if ($item->is_type('variation')) {
                foreach ($item->get_variation_attributes() as $key => $val) {
                    $attributes[] = wc_attribute_label(
                        str_replace('attribute_', '', $key)
                    ) . ': ' . $val;
                }
            }

            $rows[] = [
                'name'     => $product->get_name(),
                'variation'=> implode(' | ', $attributes),
                'quantity' => $quantity,
                'price'    => $price,
                'value'    => $value,
            ];
        }
    }

    ?>

    <div class="wrap">
        <h1>گزارش ارزش موجودی انبار نسیم استایل</h1>

        <div style="display:flex;gap:15px;flex-wrap:wrap;margin:25px 0">

            <div style="background:#fff;padding:25px;border:1px solid #ddd;border-radius:10px;min-width:200px">
                <h3>ارزش کل موجودی</h3>
                <h2 style="color:#7E52A0">
                    <?php echo wp_kses_post(wc_price($total_value)); ?>
                </h2>
            </div>

            <div style="background:#fff;padding:25px;border:1px solid #ddd;border-radius:10px;min-width:200px">
                <h3>تعداد کل واحدهای موجود</h3>
                <h2><?php echo esc_html(number_format_i18n($total_units)); ?></h2>
            </div>

            <div style="background:#fff;padding:25px;border:1px solid #ddd;border-radius:10px;min-width:200px">
                <h3>تعداد انواع محصول و متغیر</h3>
                <h2><?php echo esc_html(number_format_i18n($total_items)); ?></h2>
            </div>

        </div>

        <?php if ($unknown_stock > 0): ?>
            <div class="notice notice-warning">
                <p>
                    <?php echo esc_html($unknown_stock); ?>
                    مورد موجودی نامشخص دارند و در محاسبه ارزش انبار لحاظ نشده‌اند.
                </p>
            </div>
        <?php endif; ?>

        <h2>جزئیات موجودی محصولات</h2>

        <table class="widefat striped">
            <thead>
                <tr>
                    <th>نام محصول</th>
                    <th>رنگ / سایز / متغیر</th>
                    <th>تعداد موجودی</th>
                    <th>قیمت فروش واحد</th>
                    <th>ارزش کل</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?php echo esc_html($row['name']); ?></td>
                        <td><?php echo esc_html($row['variation'] ?: 'محصول ساده'); ?></td>
                        <td><?php echo esc_html($row['quantity']); ?></td>
                        <td><?php echo wp_kses_post(wc_price($row['price'])); ?></td>
                        <td>
                            <strong>
                                <?php echo wp_kses_post(wc_price($row['value'])); ?>
                            </strong>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>

            <tfoot>
                <tr>
                    <th colspan="4">جمع کل ارزش موجودی</th>
                    <th><?php echo wp_kses_post(wc_price($total_value)); ?></th>
                </tr>
            </tfoot>
        </table>

    </div>

    <?php
}