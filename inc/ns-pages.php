<?php
/** ساخت یک‌باره صفحات جدید؛ بعد از ساخت، از «برگه‌ها» در پیشخوان قابل ویرایش‌اند. */
if (!defined('ABSPATH')) {
    exit;
}

add_action('admin_init', function () {
    if (get_option('ns_pages_created') || !current_user_can('manage_options')) {
        return;
    }
    $q = function ($question, $answer) {
        return '<details class="ns-faq"><summary>' . $question . '</summary><p>' . $answer . '</p></details>';
    };
    $pages = array(
        'faq' => array('سوالات متداول', 'publish',
            $q('امکان خرید اقساطی هست؟', 'بله، از طریق ترب‌پی، دیجی‌پی و سلام‌پی. شرایط هر کدام را درگاه مربوط تعیین می‌کند.')
            . $q('سایز مناسبم را چطور انتخاب کنم؟', 'اندازه‌های خود را طبق <a href="' . esc_url(home_url('/size-guide/')) . '">راهنمای سایز</a> بگیرید و با مشخصات محصول مقایسه کنید.')
            . $q('سفارشم را کجا ببینم؟', 'از بخش سفارش‌ها در <a href="' . esc_url(wc_get_page_permalink('myaccount')) . '">حساب کاربری</a>.')
            . $q('چطور با پشتیبانی تماس بگیرم؟', 'با شماره <a href="tel:+989367786351">۰۹۳۶۷۷۸۶۳۵۱</a>.')
        ),
        'size-guide' => array('راهنمای سایز', 'publish',
            '<p>با متر خیاطی و روی لباس نازک اندازه بگیرید؛ متر صاف باشد و سفت نشود.</p>'
            . '<h2>دور سینه</h2><p>دور برجسته‌ترین قسمت سینه.</p>'
            . '<h2>دور کمر</h2><p>دور باریک‌ترین قسمت کمر.</p>'
            . '<h2>دور باسن</h2><p>دور پهن‌ترین قسمت باسن.</p>'
            . '<h2>قد لباس</h2><p>از بالای شانه تا جایی که می‌خواهید لباس تمام شود.</p>'
            . '<p>اگر بین دو سایز مردد هستید، قبل از سفارش با پشتیبانی تماس بگیرید.</p>'
        ),
        // پیش‌نویس: شرایط واقعی فروشگاه باید توسط مدیر تکمیل شود
        'shipping-returns' => array('ارسال و بازگشت کالا', 'draft',
            '<h2>ارسال</h2><p>[روش ارسال، هزینه و زمان تحویل]</p>'
            . '<h2>تعویض و مرجوعی</h2><p>[مهلت، شرایط کالا، هزینه ارسال برگشت و زمان بازگشت وجه]</p>'
        ),
    );
    foreach ($pages as $slug => $page) {
        if (!get_page_by_path($slug)) {
            wp_insert_post(array(
                'post_type' => 'page', 'post_name' => $slug, 'post_title' => $page[0],
                'post_status' => $page[1], 'post_content' => $page[2],
            ));
        }
    }
    update_option('ns_pages_created', 1);
});
