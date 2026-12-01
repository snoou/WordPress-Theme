<?php
if (!defined('ABSPATH')) exit;

function nasim_style_scripts() {
    wp_enqueue_style('nasim-main-style', get_template_directory_uri() . '/assets/css/main.css', array(), time());
    wp_enqueue_style('swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css');
    wp_enqueue_script('swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js', array(), null, true);
}
add_action('wp_enqueue_scripts', 'nasim_style_scripts');

function nasim_style_setup() {
    add_theme_support('post-thumbnails');
    add_theme_support('woocommerce');
    
    remove_theme_support('wc-product-gallery-zoom');
    remove_theme_support('wc-product-gallery-lightbox');
    remove_theme_support('wc-product-gallery-slider');

    register_nav_menus(array(
        'primary_menu'  => 'منوی صفحات اصلی (راست)',
        'category_menu' => 'منوی دسته‌بندی‌ها (چپ)'
    ));
}
add_action('after_setup_theme', 'nasim_style_setup');

/* =====================================================
   حذف سایدبارهای مزاحم وردپرس
===================================================== */
add_action('wp', 'ns_remove_all_sidebars');
function ns_remove_all_sidebars() {
    if (is_woocommerce() || is_shop() || is_product_category() || is_product()) {
        remove_action('woocommerce_sidebar', 'woocommerce_get_sidebar', 10);
    }
}

/* =====================================================
   نمایش فیلترهای فعال (بالای محصولات)
===================================================== */
add_action('woocommerce_before_shop_loop', 'ns_show_active_filters_top', 15);
function ns_show_active_filters_top() {
    if (!is_shop() && !is_product_category()) return;
    
    $has_filters = false;
    $html = '<ul class="ns-active-filters-top">';
    
    if (!empty($_GET['min_price'])) {
        $html .= '<li>حداقل: ' . esc_html($_GET['min_price']) . ' تومان</li>';
        $has_filters = true;
    }
    if (!empty($_GET['max_price'])) {
        $html .= '<li>حداکثر: ' . esc_html($_GET['max_price']) . ' تومان</li>';
        $has_filters = true;
    }
    if (!empty($_GET['product_cat'])) {
        $cat = get_term_by('slug', $_GET['product_cat'], 'product_cat');
        if ($cat) {
            $html .= '<li>دسته: ' . esc_html($cat->name) . '</li>';
            $has_filters = true;
        }
    }
    
    if ($has_filters) {
        $shop_url = wc_get_page_permalink('shop');
        $html .= '<li><a href="'.esc_url($shop_url).'" class="ns-clear-all-btn">حذف همه فیلترها</a></li>';
        $html .= '</ul>';
        echo $html;
    }
}

/* =====================================================
   گالری Swiper صفحه محصول
===================================================== */
remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_images', 20 );
add_action( 'woocommerce_before_single_product_summary', 'ns_custom_swiper_gallery', 20 );

function ns_custom_swiper_gallery() {
    global $product;
    $main_image_id = $product->get_image_id();
    $gallery_image_ids = $product->get_gallery_image_ids();
    
    $all_ids = array();
    if ( $main_image_id ) $all_ids[] = $main_image_id;
    if ( !empty($gallery_image_ids) ) $all_ids = array_merge($all_ids, $gallery_image_ids);
    
    if ( empty($all_ids) ) {
        echo '<div class="ns-custom-gallery"><img src="' . wc_placeholder_img_src() . '" alt="Placeholder"/></div>';
        return;
    }
    
    echo '<div class="ns-custom-gallery-wrapper">';
    echo '<div class="swiper ns-main-swiper"><div class="swiper-wrapper">';
    foreach ( $all_ids as $id ) {
        $full_img = wp_get_attachment_image_url($id, 'full');
        echo '<div class="swiper-slide"><img src="' . esc_url($full_img) . '" alt=""/></div>';
    }
    echo '</div><div class="swiper-pagination"></div></div>';
    
    if ( count($all_ids) > 1 ) {
        echo '<div class="swiper ns-thumb-swiper"><div class="swiper-wrapper">';
        foreach ( $all_ids as $id ) {
            $thumb_img = wp_get_attachment_image_url($id, 'woocommerce_thumbnail');
            echo '<div class="swiper-slide"><img src="' . esc_url($thumb_img) . '" alt=""/></div>';
        }
        echo '</div></div>';
    }
    echo '</div>';
    
    ?>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof Swiper !== 'undefined') {
            var thumbSwiper = new Swiper('.ns-thumb-swiper', {
                spaceBetween: 12, slidesPerView: 4, freeMode: true, watchSlidesProgress: true,
                breakpoints: { 320: { slidesPerView: 4, spaceBetween: 8 }, 768: { slidesPerView: 4, spaceBetween: 12 } }
            });
            var mainSwiper = new Swiper('.ns-main-swiper', {
                spaceBetween: 10, effect: 'slide',
                pagination: { el: '.swiper-pagination', clickable: true },
                thumbs: { swiper: thumbSwiper }
            });
            jQuery(document).on('found_variation', 'form.variations_form', function(event, variation) {
                if(variation && variation.image && variation.image.full_src) {
                    jQuery('.ns-main-swiper .swiper-slide:first-child img').attr('src', variation.image.full_src);
                    mainSwiper.slideTo(0);
                }
            });
        }
    });
    </script>
    <?php
}

/* =====================================================
   اسکریپت نوار ابزار فروشگاه، فرم فیلتر اختصاصی و منوی موبایل
===================================================== */
add_action('wp_footer', 'ns_shop_toolbar_and_mobile_menu_script', 99);
function ns_shop_toolbar_and_mobile_menu_script() {
    // -----------------------------------------------------
    // مقادیر فیلتر (فقط در صفحات فروشگاه محاسبه شوند)
    // -----------------------------------------------------
    $min_price = isset($_GET['min_price']) ? esc_attr($_GET['min_price']) : '';
    $max_price = isset($_GET['max_price']) ? esc_attr($_GET['max_price']) : '';
    $current_cat = isset($_GET['product_cat']) ? wc_clean($_GET['product_cat']) : '';
    $shop_url = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');
    ?>
    
    <script>
    jQuery(document).ready(function($) {
        // ==========================================
        // ۱. اسکریپت منوی همبرگری موبایل (Global - در همه صفحات)
        // ==========================================
        $('body').on('click', '.hamburger-btn', function(e) {
            e.preventDefault();
            $('.mobile-sidebar, .mobile-sidebar-overlay').addClass('active');
            $('body').css('overflow', 'hidden'); 
        });

        $('body').on('click', '.close-sidebar-btn, .mobile-sidebar-overlay', function(e) {
            e.preventDefault();
            $('.mobile-sidebar, .mobile-sidebar-overlay').removeClass('active');
            $('body').css('overflow', 'auto');
        });

        // ==========================================
        // آپدیت خودکار سبد خرید هنگام تغییر تعداد
        // ==========================================
        let timeout;
        $('body').on('change', 'input.qty', function() {
            if ( timeout !== undefined ) clearTimeout( timeout );
            timeout = setTimeout(function() {
                $('[name="update_cart"]').prop('disabled', false).trigger('click');
            }, 500); // نیم ثانیه صبر می‌کند تا کاربر تایپ یا کلیکش تمام شود
        });

        // ==========================================
        // ۲. اسکریپت‌های مربوط به فروشگاه (فقط اگر عناصر فروشگاه وجود داشتند)
        // ==========================================
        if ($('.woocommerce-result-count').length || $('.woocommerce-ordering').length || $('.ns-filter-btn').length) {
            
            // ساخت نوار ابزار و دکمه فیلتر
            if (!$('.ns-shop-toolbar').length && $('.woocommerce-ordering').length) {
                $('<div class="ns-shop-toolbar"></div>').insertBefore('.woocommerce-result-count');
                var filterBtn = $('<button class="ns-filter-btn"><svg class="ns-filter-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg> فیلتر محصولات</button>');
                var leftGroup = $('<div class="ns-toolbar-left"></div>').append(filterBtn);
                var rightGroup = $('<div class="ns-toolbar-right"></div>').append($('.woocommerce-result-count')).append($('.woocommerce-ordering'));
                $('.ns-shop-toolbar').append(leftGroup).append(rightGroup);
            }

            // باز و بسته شدن کشوی فیلتر محصولات
            $('body').on('click', '.ns-filter-btn', function(e) {
                e.preventDefault();
                $('.ns-offcanvas-filter, .ns-filter-overlay').addClass('active');
                $('body').css('overflow', 'hidden'); 
            });

            $('body').on('click', '.ns-filter-close, .ns-filter-overlay', function(e) {
                // اگر روی اورلی منوی موبایل کلیک شد، این رویداد رو نگیره
                if($(this).hasClass('mobile-sidebar-overlay')) return;
                
                e.preventDefault();
                $('.ns-offcanvas-filter, .ns-filter-overlay').removeClass('active');
                $('body').css('overflow', 'auto');
            });
        }
    });
    </script>

    <?php 
    // ==========================================
    // ساختار HTML پنل کشویی فیلتر (فقط در فروشگاه چاپ شود)
    // ==========================================
    if (is_woocommerce() || is_shop() || is_product_category()) : ?>
    <div class="ns-filter-overlay"></div>
    <div class="ns-offcanvas-filter">
        <div class="ns-filter-header">
            <h3 class="ns-filter-title">فیلتر محصولات</h3>
            <button class="ns-filter-close">×</button>
        </div>
        <div class="ns-filter-content">
            
            <form action="<?php echo esc_url($shop_url); ?>" method="GET" class="ns-custom-filter-form">
                
                <!-- بخش دسته‌بندی‌ها -->
                <div class="ns-filter-group">
                    <label>دسته‌بندی محصولات</label>
                    <?php
                    wp_dropdown_categories(array(
                        'taxonomy'          => 'product_cat',
                        'name'              => 'product_cat',
                        'show_option_none'  => 'همه دسته‌بندی‌ها',
                        'option_none_value' => '',
                        'value_field'       => 'slug',
                        'selected'          => $current_cat,
                        'class'             => 'ns-custom-select',
                        'hierarchical'      => true,
                        'hide_empty'        => true,
                    ));
                    ?>
                </div>

                <!-- بخش محدوده قیمت -->
                <div class="ns-filter-group">
                    <label>محدوده قیمت (تومان)</label>
                    <div class="ns-price-inputs">
                        <input type="number" name="min_price" placeholder="از مبلغ" value="<?php echo $min_price; ?>">
                        <span>تا</span>
                        <input type="number" name="max_price" placeholder="تا مبلغ" value="<?php echo $max_price; ?>">
                    </div>
                </div>

                <!-- دکمه‌ها -->
                <div class="ns-filter-actions">
                    <button type="submit" class="ns-filter-submit">اعمال فیلتر</button>
                    <a href="<?php echo esc_url($shop_url); ?>" class="ns-filter-reset">پاک کردن فیلترها</a>
                </div>

            </form>

        </div>
    </div>
    <?php endif; ?>
    
    <?php
}

/* =====================================================
   بهینه‌سازی و تمیزکاری صفحه تسویه حساب (Checkout)
   ترتیب فیلدها: نام، نام خانوادگی، (کشور)، استان، شهر، خیابان، کد پستی، تلفن
===================================================== */
add_filter( 'woocommerce_checkout_fields' , 'ns_custom_override_checkout_fields', 9999 );
function ns_custom_override_checkout_fields( $fields ) {
    // حذف فیلدهای اضافی
    unset($fields['billing']['billing_company']);   // نام شرکت
    unset($fields['billing']['billing_address_2']); // آدرس دوم
    unset($fields['billing']['billing_email']);     // ایمیل

    // نام و نام خانوادگی
    $fields['billing']['billing_first_name']['class']    = array('form-row-first');
    $fields['billing']['billing_first_name']['priority'] = 10;
    $fields['billing']['billing_last_name']['class']     = array('form-row-last');
    $fields['billing']['billing_last_name']['priority']  = 20;

    // کشور (اگر فقط یک کشور فعال باشد ووکامرس خودش مخفی‌اش می‌کند)
    if ( isset($fields['billing']['billing_country']) ) {
        $fields['billing']['billing_country']['priority'] = 30;
    }

    // ۱. استان
    $fields['billing']['billing_state']['label']    = 'استان';
    $fields['billing']['billing_state']['required'] = true;
    $fields['billing']['billing_state']['class']    = array('form-row-first');
    $fields['billing']['billing_state']['priority'] = 40;

    // ۲. شهر
    $fields['billing']['billing_city']['label']    = 'شهر';
    $fields['billing']['billing_city']['required'] = true;
    $fields['billing']['billing_city']['class']    = array('form-row-last');
    $fields['billing']['billing_city']['priority'] = 50;

    // ۳. خیابان (آدرس)
    $fields['billing']['billing_address_1']['label']       = 'خیابان و آدرس دقیق';
    $fields['billing']['billing_address_1']['placeholder'] = 'خیابان، کوچه، پلاک، واحد';
    $fields['billing']['billing_address_1']['required']    = true;
    $fields['billing']['billing_address_1']['class']       = array('form-row-wide');
    $fields['billing']['billing_address_1']['priority']    = 60;

    // ۴. کد پستی
    $fields['billing']['billing_postcode']['label']    = 'کد پستی';
    $fields['billing']['billing_postcode']['required'] = true;
    $fields['billing']['billing_postcode']['class']    = array('form-row-first');
    $fields['billing']['billing_postcode']['priority'] = 70;

    // ۵. شماره تلفن (اجباری)
    $fields['billing']['billing_phone']['label']    = 'شماره تلفن';
    $fields['billing']['billing_phone']['required'] = true;
    $fields['billing']['billing_phone']['class']    = array('form-row-last');
    $fields['billing']['billing_phone']['priority'] = 80;

    // توضیحات سفارش
    $fields['order']['order_comments']['placeholder'] = 'اگر یادداشتی برای تحویل کالا دارید اینجا بنویسید...';
    
    return $fields;
}

// فیلدهای آدرس پیش‌فرض ووکامرس (برای اطمینان از ترتیب و اجباری بودن)
add_filter( 'woocommerce_default_address_fields', 'ns_custom_default_address_fields' );
function ns_custom_default_address_fields( $fields ) {
    $fields['state']['priority']     = 40;
    $fields['city']['priority']      = 50;
    $fields['address_1']['priority'] = 60;
    $fields['postcode']['priority']  = 70;
    return $fields;
}

// حذف عبارت «اختیاری» از فیلد تلفن و نمایش ستاره اجباری
add_filter( 'woocommerce_form_field', 'ns_fix_phone_field_label', 9999, 4 );
function ns_fix_phone_field_label( $field, $key, $args, $value ) {
    if ( $key === 'billing_phone' ) {
        // حذف متن اختیاری (فارسی یا انگلیسی)
        $field = preg_replace( '/<span class="optional">.*?<\/span>/su', '', $field );
        // اضافه کردن ستاره اجباری اگر وجود نداشت
        if ( strpos( $field, 'class="required"' ) === false ) {
            $field = preg_replace(
                '/(<label[^>]*>.*?)(<\/label>)/su',
                '$1 <abbr class="required" title="ضروری">*</abbr>$2',
                $field,
                1
            );
        }
    }
    return $field;
}

// اعتبارسنجی سمت سرور: شماره تلفن حتماً باید پر شود
add_action( 'woocommerce_checkout_process', 'ns_validate_required_phone' );
function ns_validate_required_phone() {
    if ( empty( trim( $_POST['billing_phone'] ?? '' ) ) ) {
        wc_add_notice( 'وارد کردن شماره تلفن الزامی است.', 'error' );
    }
}

// تغییر متن دکمه ثبت سفارش
add_filter( 'woocommerce_order_button_text', 'ns_custom_button_text' );
function ns_custom_button_text() {
    return 'تکمیل و پرداخت نهایی'; 
}







/**
 * Nasim Style - Mobile-First App Architecture & Phone-Only Account System
 * Prefix: ns_acc_
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * ۱. بارگذاری استایل‌ها و حذف استایل‌های مزاحم پیش‌فرض در صفحه حساب کاربری
 */
add_action( 'wp_enqueue_scripts', 'ns_acc_enqueue_assets', 999 );
function ns_acc_enqueue_assets() {
    if ( function_exists( 'is_account_page' ) && is_account_page() ) {
        wp_enqueue_style(
            'ns-vazirmatn-font',
            'https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css',
            array(),
            '33.003'
        );

        wp_enqueue_style(
            'nasim-myaccount-style',
            get_stylesheet_directory_uri() . '/assets/css/nasim-myaccount.css',
            array( 'ns-vazirmatn-font' ),
            '2.0.0'
        );
    }
}

/**
 * ۲. تابع کمکی تبدیل اعداد فارسی و عربی به انگلیسی (رفع باگ کیبورد فارسی موبایل)
 */
function ns_acc_convert_persian_numbers( $string ) {
    $persian = array( '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹' );
    $arabic  = array( '٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩' );
    $english = array( '0', '1', '2', '3', '4', '5', '6', '7', '8', '9' );

    $string = str_replace( $persian, $english, $string );
    $string = str_replace( $arabic, $english, $string );
    return preg_replace( '/[^0-9]/', '', $string );
}

/**
 * ۳. دریافت شماره موبایل کاربر (سازگار با متاهای ووکامرس، دیجیتس و شاهکار)
 */
function ns_acc_get_user_phone( $user_id ) {
    $meta_keys = array( 'billing_phone', 'digits_phone_no', 'digits_phone', 'mobile' );
    foreach ( $meta_keys as $key ) {
        $phone = get_user_meta( $user_id, $key, true );
        if ( ! empty( $phone ) ) {
            return $phone;
        }
    }
    // اگر نام کاربری خودش شماره موبایل بود
    $user = get_userdata( $user_id );
    if ( $user && preg_match( '/^09[0-9]{9}$/', $user->user_login ) ) {
        return $user->user_login;
    }
    return '';
}

/**
 * ۴. حذف کامل الزام ایمیل در فرم ویرایش حساب کاربری و جایگزینی با شماره موبایل
 */
add_action( 'woocommerce_save_account_details_errors', 'ns_acc_handle_phone_only_account', 5, 2 );
function ns_acc_handle_phone_only_account( &$errors, &$user ) {
    $current_user = wp_get_current_user();

    // دریافت و نرمال‌سازی شماره موبایل ارسال‌شده
    $raw_phone = isset( $_POST['account_billing_phone'] ) ? wp_unslash( $_POST['account_billing_phone'] ) : '';
    $phone     = ns_acc_convert_persian_numbers( $raw_phone );

    if ( empty( $phone ) || ! preg_match( '/^09[0-9]{9}$/', $phone ) ) {
        $errors->add( 'billing_phone_error', 'لطفاً یک شماره موبایل معتبر ۱۱ رقمی (مثال: 09123456789) وارد نمایید.' );
    } else {
        // بررسی عدم تکراری بودن شماره موبایل برای کاربر دیگر
        $existing_users = get_users( array(
            'meta_key'   => 'billing_phone',
            'meta_value' => $phone,
            'exclude'    => array( $current_user->ID ),
            'number'     => 1,
            'fields'     => 'ID',
        ) );

        if ( ! empty( $existing_users ) ) {
            $errors->add( 'billing_phone_exists', 'این شماره موبایل پیش‌تر برای حساب کاربری دیگری ثبت شده است.' );
        } else {
            $_POST['account_billing_phone'] = $phone;
        }
    }

    // تنظیم خودکار نام نمایشی بر اساس نام و نام خانوادگی
    $first_name = isset( $_POST['account_first_name'] ) ? sanitize_text_field( wp_unslash( $_POST['account_first_name'] ) ) : '';
    $last_name  = isset( $_POST['account_last_name'] ) ? sanitize_text_field( wp_unslash( $_POST['account_last_name'] ) ) : '';
    if ( ! empty( $first_name ) || ! empty( $last_name ) ) {
        $full_name = trim( $first_name . ' ' . $last_name );
        $_POST['account_display_name'] = $full_name;
        $user->display_name            = $full_name;
    }

    // دور زدن الزام ایمیل در هسته ووکامرس بدون خطا
    if ( ! empty( $current_user->user_email ) ) {
        $_POST['account_email'] = $current_user->user_email;
        $user->user_email       = $current_user->user_email;
    } else {
        $fallback_phone         = ! empty( $phone ) ? $phone : $current_user->ID;
        $generated_email        = $fallback_phone . '@nasimstyle.local';
        $_POST['account_email'] = $generated_email;
        $user->user_email       = $generated_email;
    }
}

// ذخیره شماره موبایل در متای کاربر پس از تایید فرم
add_action( 'woocommerce_save_account_details', 'ns_acc_save_mobile_field', 10, 1 );
function ns_acc_save_mobile_field( $user_id ) {
    if ( ! empty( $_POST['account_billing_phone'] ) ) {
        $phone = ns_acc_convert_persian_numbers( wp_unslash( $_POST['account_billing_phone'] ) );
        update_user_meta( $user_id, 'billing_phone', $phone );
    }
}

/**
 * ۵. حذف فیلد ایمیل از فرم آدرس‌های ووکامرس و بهینه‌سازی فیلدهای ایران
 */
add_filter( 'woocommerce_billing_fields', 'ns_acc_remove_billing_email_field', 999 );
function ns_acc_remove_billing_email_field( $fields ) {
    if ( isset( $fields['billing_email'] ) ) {
        unset( $fields['billing_email'] );
    }
    if ( isset( $fields['billing_phone'] ) ) {
        $fields['billing_phone']['label']    = 'شماره موبایل تحویل‌گیرنده';
        $fields['billing_phone']['required'] = true;
        $fields['billing_phone']['clear']    = true;
    }
    return $fields;
}

add_filter( 'woocommerce_default_address_fields', 'ns_acc_customize_iran_address_fields', 999 );
function ns_acc_customize_iran_address_fields( $fields ) {
    unset( $fields['company'] );
    unset( $fields['address_2'] );

    $fields['first_name']['label']       = 'نام تحویل‌گیرنده';
    $fields['last_name']['label']        = 'نام خانوادگی تحویل‌گیرنده';
    $fields['state']['label']            = 'استان';
    $fields['city']['label']             = 'شهر';
    $fields['address_1']['label']        = 'نشانی دقیق پستی (خیابان، کوچه، پلاک، واحد)';
    $fields['address_1']['placeholder']  = 'مثال: خیابان شریعتی، کوچه یاس، پلاک ۱۲، واحد ۴';
    $fields['postcode']['label']         = 'کد پستی ۱۰ رقمی';

    return $fields;
}

/**
 * ۶. شخصی‌سازی منوی حساب کاربری
 */
add_filter( 'woocommerce_account_menu_items', 'ns_acc_customize_menu_items', 999, 1 );
function ns_acc_customize_menu_items( $items ) {
    $new_items = array(
        'dashboard'    => 'پیشخوان',
        'orders'       => 'سفارش‌ها',
        'edit-address' => 'آدرس‌ها',
        'edit-account' => 'پروفایل من',
    );

    if ( defined( 'YITH_WCWL' ) || class_exists( 'TInvWL_Public_AddToWishlist' ) || isset( $items['wishlist'] ) ) {
        $new_items['wishlist'] = 'علاقه‌مندی‌ها';
    }

    $new_items['customer-logout'] = 'خروج';

    return $new_items;
}

/**
 * ۷. آیکون‌های SVG اختصاصی
 */
function ns_acc_get_svg_icon( $name ) {
    $icons = array(
        'jasmine'         => '<svg class="ns-acc-jasmine-svg" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M32 6C26 16 26 24 32 30C38 24 38 16 32 6Z" fill="currentColor" fill-opacity="0.25"/><path d="M56 32C46 26 38 26 32 32C38 38 46 38 56 32Z" fill="currentColor" fill-opacity="0.25"/><path d="M32 58C38 48 38 40 32 34C26 40 26 48 32 58Z" fill="currentColor" fill-opacity="0.25"/><path d="M8 32C18 38 26 38 32 32C26 26 18 26 8 32Z" fill="currentColor" fill-opacity="0.25"/><path d="M49 15C39 18 34 24 34 30C40 30 46 25 49 15Z" fill="currentColor" fill-opacity="0.15"/><path d="M49 49C46 39 40 34 34 34C34 40 39 46 49 49Z" fill="currentColor" fill-opacity="0.15"/><path d="M15 49C25 46 30 40 30 34C24 34 18 39 15 49Z" fill="currentColor" fill-opacity="0.15"/><path d="M15 15C18 25 24 30 30 30C30 24 25 18 15 15Z" fill="currentColor" fill-opacity="0.15"/><circle cx="32" cy="32" r="4" fill="currentColor" fill-opacity="0.5"/></svg>',
        'dashboard'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9" rx="2"/><rect x="14" y="3" width="7" height="5" rx="2"/><rect x="14" y="12" width="7" height="9" rx="2"/><rect x="3" y="16" width="7" height="5" rx="2"/></svg>',
        'orders'          => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>',
        'edit-address'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>',
        'edit-account'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>',
        'wishlist'        => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>',
        'customer-logout' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>',
        'edit'            => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>',
        'calendar'        => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>',
        'phone'           => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>',
        'chevron-left'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>',
    );
    return isset( $icons[ $name ] ) ? $icons[ $name ] : $icons['dashboard'];
}



/**
 * ۸. اسکرول خودکار نوار منوی موبایل روی تب فعال برای تجربه کاربری نرم‌تر
 */
add_action( 'wp_footer', 'ns_acc_mobile_nav_auto_center', 99 );
function ns_acc_mobile_nav_auto_center() {
    if ( function_exists( 'is_account_page' ) && is_account_page() ) : ?>
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            var activeTab = document.querySelector('.ns-acc-nav__item--active');
            var navList = document.querySelector('.ns-acc-nav__list');
            if (activeTab && navList && window.innerWidth <= 991) {
                var scrollPos = activeTab.offsetLeft - (navList.clientWidth / 2) + (activeTab.clientWidth / 2);
                navList.scrollTo({ left: scrollPos, behavior: 'smooth' });
            }
        });
        </script>
    <?php endif;
}






































/**
 * ۲. اسکریپت دکمه‌های +/- (فقط در صفحه سبد خرید) — نسخه اصلاح‌شده
 * این نسخه از trigger('change') روی input استفاده نمی‌کنه تا از دوبار اعمال شدن جلوگیری بشه.
 */
add_action( 'wp_footer', 'ns_cart_plus_minus_script', 100 );
function ns_cart_plus_minus_script() {
    if ( ! function_exists( 'is_cart' ) || ! is_cart() ) {
        return;
    }
    ?>
    <script>
    (function($) {
        if (typeof jQuery === 'undefined') return;

        $(document).ready(function() {

            // جلوگیری از هر اسکریپت دیگه‌ای که بخواد روی qty تغییر بده
            $(document).off('click.nsQty', '.ns-qty-btn.ns-plus');
            $(document).off('click.nsQty', '.ns-qty-btn.ns-minus');

            // دکمه افزایش
            $(document).on('click.nsQty', '.ns-qty-btn.ns-plus', function(e) {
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

                // مقدار جدید رو مستقیم ست می‌کنیم، بدون change تا آپدیت خودکار دوبار اجرا نشه
                $input.val(newVal);
                nsTriggerUpdateCart();
                nsRefreshQtyButtons();
            });

            // دکمه کاهش
            $(document).on('click.nsQty', '.ns-qty-btn.ns-minus', function(e) {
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

            // آپدیت سبد رو با debounce صدا می‌زنیم تا همون اسکریپت اصلی شما کار کنه
            var nsUpdateTimer = null;
            function nsTriggerUpdateCart() {
                if (nsUpdateTimer) clearTimeout(nsUpdateTimer);
                nsUpdateTimer = setTimeout(function() {
                    $('[name="update_cart"]').prop('disabled', false).trigger('click');
                }, 500);
            }

            // فعال/غیرفعال کردن دکمه‌ها
            function nsRefreshQtyButtons() {
                $('.ns-qty-box').each(function() {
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
            $(document.body).on('updated_cart_totals updated_wc_div', function() {
                nsRefreshQtyButtons();
            });
            $(document).on('change', '.ns-qty-box input.qty', nsRefreshQtyButtons);
        });

    })(jQuery);
    </script>
    <?php
}















































































































/* =====================================================
   ورود / ثبت‌نام با پیامک (OTP) — طراحی یاس بنفش
   فروشگاه لباس زنانه | رنگ اصلی: #7e52a0
===================================================== */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * ۱. بارگذاری CSS اختصاصی OTP فقط در صفحه حساب کاربری (وقتی لاگین نیست)
 */
add_action( 'wp_enqueue_scripts', 'ns_otp_enqueue_assets', 1000 );
function ns_otp_enqueue_assets() {
    if ( ! function_exists( 'is_account_page' ) || ! is_account_page() ) return;
    if ( is_user_logged_in() ) return;

    wp_enqueue_style(
        'ns-vazirmatn-font',
        'https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css',
        array(),
        '33.003'
    );

    $css = "
        /* ====== پایه ====== */
        .ns-otp-wrap {
            --ns-primary: #7e52a0;
            --ns-primary-dark: #654080;
            --ns-primary-light: #f3edf8;
            --ns-primary-soft: #faf6fd;
            --ns-accent: #c9a7e0;
            --ns-text: #2d2238;
            --ns-text-muted: #8b7fa0;
            --ns-border: #e8dff0;
            --ns-error: #c74a6b;
            --ns-error-bg: #fdf0f3;
            --ns-success: #5a8a6b;
            --ns-success-bg: #eff7f1;
            --ns-radius: 20px;

            max-width: 440px;
            margin: 40px auto;
            padding: 40px 32px 32px;
            background: #fff;
            border-radius: 28px;
            box-shadow: 0 20px 60px rgba(126, 82, 160, .12), 0 4px 16px rgba(126, 82, 160, .06);
            font-family: 'Vazirmatn', Tahoma, sans-serif;
            direction: rtl;
            text-align: right;
            position: relative;
            overflow: hidden;
        }

        /* المان تزئینی گل یاس در پس‌زمینه */
        .ns-otp-wrap::before {
            content: '';
            position: absolute;
            top: -60px;
            left: -60px;
            width: 180px;
            height: 180px;
            background: radial-gradient(circle, var(--ns-primary-light) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }
        .ns-otp-wrap::after {
            content: '';
            position: absolute;
            bottom: -80px;
            right: -80px;
            width: 220px;
            height: 220px;
            background: radial-gradient(circle, rgba(201, 167, 224, .25) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }
        .ns-otp-wrap > * { position: relative; z-index: 1; }
        .ns-otp-wrap * { box-sizing: border-box; }

        /* ====== لوگو / گل یاس ====== */
        .ns-otp-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 76px;
            height: 76px;
            margin: 0 auto 22px;
            background: linear-gradient(135deg, var(--ns-primary) 0%, var(--ns-accent) 100%);
            border-radius: 50%;
            box-shadow: 0 8px 24px rgba(126, 82, 160, .25);
            color: #fff;
            position: relative;
        }
        .ns-otp-logo::before {
            content: '';
            position: absolute;
            inset: -6px;
            border-radius: 50%;
            border: 1.5px dashed var(--ns-accent);
            opacity: .6;
            animation: ns-otp-spin 24s linear infinite;
        }
        @keyframes ns-otp-spin {
            to { transform: rotate(360deg); }
        }
        .ns-otp-logo svg { width: 34px; height: 34px; }

        /* ====== عنوان ====== */
        .ns-otp-title {
            font-size: 22px;
            font-weight: 800;
            margin: 0 0 8px;
            color: var(--ns-text);
            text-align: center;
            letter-spacing: -.3px;
        }
        .ns-otp-sub {
            font-size: 13px;
            color: var(--ns-text-muted);
            margin: 0 0 28px;
            text-align: center;
            line-height: 1.9;
        }

        /* ====== خط تزئینی با گل ====== */
        .ns-otp-divider {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin: 0 0 24px;
            color: var(--ns-accent);
        }
        .ns-otp-divider::before,
        .ns-otp-divider::after {
            content: '';
            height: 1px;
            width: 40px;
            background: linear-gradient(to right, transparent, var(--ns-border), transparent);
        }
        .ns-otp-divider svg { width: 18px; height: 18px; }

        /* ====== فیلدها ====== */
        .ns-otp-field { margin-bottom: 18px; }
        .ns-otp-field label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: var(--ns-text);
            margin-bottom: 9px;
            padding-right: 4px;
        }
        .ns-otp-input {
            width: 100%;
            height: 54px;
            border: 1.5px solid var(--ns-border);
            border-radius: var(--ns-radius);
            padding: 0 18px;
            font-size: 16px;
            font-family: inherit;
            font-weight: 500;
            color: var(--ns-text);
            background: var(--ns-primary-soft);
            transition: border-color .2s, background .2s, box-shadow .2s;
            direction: ltr;
            text-align: center;
            letter-spacing: 2px;
        }
        .ns-otp-input::placeholder {
            color: #c9bfd6;
            letter-spacing: 1px;
        }
        .ns-otp-input:focus {
            outline: none;
            border-color: var(--ns-primary);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(126, 82, 160, .1);
        }
        .ns-otp-input.is-error {
            border-color: var(--ns-error);
            background: var(--ns-error-bg);
            box-shadow: 0 0 0 4px rgba(199, 74, 107, .08);
        }
        .ns-otp-input.is-code {
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 10px;
            padding-right: 22px;
        }

        /* ====== دکمه اصلی ====== */
        .ns-otp-btn {
            width: 100%;
            height: 54px;
            border: none;
            border-radius: var(--ns-radius);
            background: linear-gradient(135deg, var(--ns-primary) 0%, var(--ns-primary-dark) 100%);
            color: #fff;
            font-size: 15px;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            transition: transform .15s, box-shadow .2s, opacity .15s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 6px 20px rgba(126, 82, 160, .28);
            position: relative;
            overflow: hidden;
        }
        .ns-otp-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,.2), transparent);
            transition: left .6s;
        }
        .ns-otp-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 26px rgba(126, 82, 160, .35);
        }
        .ns-otp-btn:hover::before { left: 100%; }
        .ns-otp-btn:active { transform: translateY(0); }
        .ns-otp-btn:disabled {
            opacity: .6;
            cursor: not-allowed;
            transform: none;
        }

        /* ====== پیام ====== */
        .ns-otp-msg {
            display: none;
            padding: 12px 16px;
            border-radius: 14px;
            font-size: 13px;
            margin-bottom: 18px;
            line-height: 1.8;
            font-weight: 500;
            border: 1px solid transparent;
        }
        .ns-otp-msg.is-visible {
            display: block;
            animation: ns-otp-fadein .3s ease;
        }
        @keyframes ns-otp-fadein {
            from { opacity: 0; transform: translateY(-4px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .ns-otp-msg.is-error {
            background: var(--ns-error-bg);
            color: var(--ns-error);
            border-color: rgba(199, 74, 107, .2);
        }
        .ns-otp-msg.is-success {
            background: var(--ns-success-bg);
            color: var(--ns-success);
            border-color: rgba(90, 138, 107, .2);
        }

        /* ====== مراحل ====== */
        .ns-otp-step { display: none; }
        .ns-otp-step.is-active {
            display: block;
            animation: ns-otp-fadein .35s ease;
        }

        /* ====== نمایش شماره ====== */
        .ns-otp-phone-display {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-size: 15px;
            font-weight: 700;
            color: var(--ns-primary);
            margin-bottom: 22px;
            padding: 14px 18px;
            background: var(--ns-primary-light);
            border-radius: var(--ns-radius);
            direction: ltr;
            letter-spacing: 1px;
        }
        .ns-otp-phone-display button {
            background: #fff;
            border: 1px solid var(--ns-border);
            color: var(--ns-primary);
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            padding: 5px 12px;
            border-radius: 10px;
            transition: background .15s;
        }
        .ns-otp-phone-display button:hover {
            background: var(--ns-primary);
            color: #fff;
            border-color: var(--ns-primary);
        }

        /* ====== دکمه بازگشت ====== */
        .ns-otp-back {
            background: none;
            border: none;
            color: var(--ns-text-muted);
            font-size: 13px;
            font-family: inherit;
            cursor: pointer;
            padding: 8px 0;
            margin-top: 12px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            transition: color .15s;
            width: 100%;
            justify-content: center;
        }
        .ns-otp-back:hover { color: var(--ns-primary); }
        .ns-otp-back svg { width: 14px; height: 14px; }

        /* ====== ارسال مجدد ====== */
        .ns-otp-resend {
            text-align: center;
            margin-top: 14px;
            font-size: 13px;
            color: var(--ns-text-muted);
        }
        .ns-otp-resend button {
            background: none;
            border: none;
            color: var(--ns-primary);
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            padding: 0 4px;
            transition: opacity .15s;
        }
        .ns-otp-resend button:hover:not(:disabled) { text-decoration: underline; }
        .ns-otp-resend button:disabled {
            color: #c9bfd6;
            cursor: not-allowed;
        }

        /* ====== لودر ====== */
        .ns-otp-loader {
            width: 18px;
            height: 18px;
            border: 2px solid rgba(255,255,255,.4);
            border-top-color: #fff;
            border-radius: 50%;
            animation: ns-otp-spin .8s linear infinite;
            display: none;
        }
        .ns-otp-btn.is-loading .ns-otp-loader { display: inline-block; }
        .ns-otp-btn.is-loading .ns-otp-btn-text { opacity: .7; }

        /* ====== ریسپانسیو ====== */
        @media (max-width: 768px) {
            .ns-otp-wrap {
                margin: 20px 16px;
                padding: 32px 24px 26px;
                border-radius: 24px;
            }
            .ns-otp-title { font-size: 20px; }
            .ns-otp-input { height: 50px; font-size: 15px; }
            .ns-otp-input.is-code { font-size: 20px; letter-spacing: 8px; }
            .ns-otp-btn { height: 50px; font-size: 14px; }
            .ns-otp-logo { width: 68px; height: 68px; }
            .ns-otp-logo svg { width: 30px; height: 30px; }
        }

        @media (max-width: 400px) {
            .ns-otp-wrap { padding: 26px 18px 22px; }
            .ns-otp-sub { font-size: 12px; }
            .ns-otp-input.is-code { letter-spacing: 6px; font-size: 18px; }
        }



/* ====== هدر فانتزی تمام‌عرض ====== */
.ns-otp-wrap {
    padding: 0 0 32px !important;
    overflow: hidden;
}

.ns-otp-hero {
    position: relative;
    width: 100%;
    min-height: 220px;
    border-radius: 28px 28px 0 0;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    isolation: isolate;
}

/* پس‌زمینه SVG */
.ns-hero-bg {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    z-index: 0;
}

/* محتوای روی هدر */
.ns-hero-content {
    position: relative;
    z-index: 2;
    text-align: center;
    padding: 32px 24px 48px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
}

/* گل سه‌بعدی بزرگ */
.ns-hero-flower {
    width: 78px;
    height: 78px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 4px;
    animation: ns-hero-float 6s ease-in-out infinite;
    filter: drop-shadow(0 6px 14px rgba(58, 31, 77, 0.35));
}
.ns-hero-flower svg {
    width: 100%;
    height: 100%;
}
@keyframes ns-hero-float {
    0%, 100% { transform: translateY(0) rotate(-2deg); }
    50%      { transform: translateY(-6px) rotate(2deg); }
}

/* عنوان */
.ns-hero-title {
    font-size: 22px;
    font-weight: 800;
    color: #fff;
    margin: 0;
    letter-spacing: -.3px;
    text-shadow: 0 2px 8px rgba(58, 31, 77, 0.3);
}

/* زیرعنوان */
.ns-hero-sub {
    font-size: 13px;
    color: rgba(255, 255, 255, 0.92);
    margin: 0;
    line-height: 1.9;
    text-shadow: 0 1px 4px rgba(58, 31, 77, 0.25);
}

/* قوس پایین هدر */
.ns-hero-curve {
    position: absolute;
    bottom: -1px;
    left: 0;
    width: 100%;
    height: 32px;
    z-index: 1;
    pointer-events: none;
}

/* بدنه فرم (زیر هدر) */
.ns-otp-wrap > .ns-otp-msg,
.ns-otp-wrap > .ns-otp-step {
    padding-left: 32px;
    padding-right: 32px;
}
.ns-otp-wrap > .ns-otp-msg {
    margin-top: 20px;
}
.ns-otp-wrap > .ns-otp-step:first-of-type {
    margin-top: 8px;
}

/* حذف دایره‌های پس‌زمینه قبلی (چون هدر جایگزین شده) */
.ns-otp-wrap::before,
.ns-otp-wrap::after {
    display: none !important;
}

/* ====== ریسپانسیو ====== */
@media (max-width: 768px) {
    .ns-otp-hero {
        min-height: 200px;
        border-radius: 24px 24px 0 0;
    }
    .ns-hero-content { padding: 28px 20px 44px; gap: 10px; }
    .ns-hero-flower { width: 68px; height: 68px; }
    .ns-hero-title { font-size: 20px; }
    .ns-hero-sub { font-size: 12px; }
    .ns-otp-wrap > .ns-otp-msg,
    .ns-otp-wrap > .ns-otp-step {
        padding-left: 24px;
        padding-right: 24px;
    }
}

@media (max-width: 400px) {
    .ns-otp-hero { min-height: 180px; }
    .ns-hero-content { padding: 24px 16px 40px; }
    .ns-hero-flower { width: 60px; height: 60px; }
    .ns-hero-title { font-size: 18px; }
    .ns-otp-wrap > .ns-otp-msg,
    .ns-otp-wrap > .ns-otp-step {
        padding-left: 20px;
        padding-right: 20px;
    }
}
        
    ";

    wp_register_style( 'ns-otp-inline', false );
    wp_enqueue_style( 'ns-otp-inline' );
    wp_add_inline_style( 'ns-otp-inline', $css );
}

/**
 * ۲. هندلر AJAX: ارسال کد OTP
 */
add_action( 'wp_ajax_nopriv_ns_otp_send', 'ns_otp_ajax_send' );
add_action( 'wp_ajax_ns_otp_send',        'ns_otp_ajax_send' );
function ns_otp_ajax_send() {
    $phone = isset( $_POST['phone'] ) ? preg_replace( '/\D/', '', wp_unslash( $_POST['phone'] ) ) : '';

    if ( ! preg_match( '/^09[0-9]{9}$/', $phone ) ) {
        wp_send_json_error( array( 'message' => 'شماره موبایل معتبر نیست.' ) );
    }

    $lock_key = 'ns_otp_lock_' . md5( $phone );
    if ( get_transient( $lock_key ) ) {
        wp_send_json_error( array( 'message' => 'لطفاً کمی صبر کنید و دوباره تلاش کنید.' ) );
    }
    set_transient( $lock_key, 1, 60 );

    $code = (string) wp_rand( 100000, 999999 );

    set_transient( 'ns_otp_code_' . md5( $phone ), array(
        'code'  => $code,
        'tries' => 0,
        'time'  => time(),
    ), 120 );

    do_action( 'ns_otp_send_sms', $phone, $code );

    wp_send_json_success( array(
        'message'    => 'کد ارسال شد.',
        'debug_code' => $code,
    ) );
}

/**
 * ۳. هندلر AJAX: تأیید کد OTP
 */
add_action( 'wp_ajax_nopriv_ns_otp_verify', 'ns_otp_ajax_verify' );
add_action( 'wp_ajax_ns_otp_verify',        'ns_otp_ajax_verify' );
function ns_otp_ajax_verify() {
    $phone = isset( $_POST['phone'] ) ? preg_replace( '/\D/', '', wp_unslash( $_POST['phone'] ) ) : '';
    $code  = isset( $_POST['code'] )  ? preg_replace( '/\D/', '', wp_unslash( $_POST['code'] ) )  : '';

    if ( ! preg_match( '/^09[0-9]{9}$/', $phone ) || strlen( $code ) !== 6 ) {
        wp_send_json_error( array( 'message' => 'اطلاعات ناقص است.' ) );
    }

    $key  = 'ns_otp_code_' . md5( $phone );
    $data = get_transient( $key );

    if ( ! $data || empty( $data['code'] ) ) {
        wp_send_json_error( array( 'message' => 'کد منقضی شده است. دوباره درخواست دهید.' ) );
    }

    if ( $data['tries'] >= 5 ) {
        delete_transient( $key );
        wp_send_json_error( array( 'message' => 'تعداد تلاش بیش از حد مجاز. کد جدید بگیرید.' ) );
    }

    if ( ! hash_equals( $data['code'], $code ) ) {
        $data['tries']++;
        set_transient( $key, $data, 120 );
        wp_send_json_error( array( 'message' => 'کد وارد شده صحیح نیست.' ) );
    }

    delete_transient( $key );

    $user = ns_otp_find_or_create_user( $phone );
    if ( is_wp_error( $user ) ) {
        wp_send_json_error( array( 'message' => $user->get_error_message() ) );
    }

    wp_set_current_user( $user->ID );
    wp_set_auth_cookie( $user->ID, true );
    do_action( 'wp_login', $user->user_login, $user );

    wp_send_json_success( array(
        'message'  => 'ورود موفق.',
        'redirect' => wc_get_page_permalink( 'myaccount' ),
    ) );
}

/**
 * ۴. پیدا کردن یا ساخت کاربر
 */
function ns_otp_find_or_create_user( $phone ) {
    $users = get_users( array(
        'meta_key'   => 'billing_phone',
        'meta_value' => $phone,
        'number'     => 1,
        'fields'     => 'all',
    ) );
    if ( ! empty( $users ) ) {
        return $users[0];
    }

    $by_login = get_user_by( 'login', $phone );
    if ( $by_login ) {
        return $by_login;
    }

    $username = $phone;
    $email    = $phone . '@nasimstyle.local';
    $password = wp_generate_password( 20, true, true );

    $user_id = wp_create_user( $username, $password, $email );
    if ( is_wp_error( $user_id ) ) {
        return $user_id;
    }

    $user = new WP_User( $user_id );
    $user->set_role( 'customer' );

    update_user_meta( $user_id, 'billing_phone', $phone );
    update_user_meta( $user_id, 'ns_verified_phone', 1 );

    return $user;
}

/**
 * ۵. mock پیامک
 */
add_action( 'ns_otp_send_sms', 'ns_otp_mock_sms_sender', 10, 2 );
function ns_otp_mock_sms_sender( $phone, $code ) {
    if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
        error_log( "[NS OTP MOCK] To: {$phone} | Code: {$code}" );
    }
}