<?php
/** صفحه پیدا نشد */
defined('ABSPATH') || exit;
get_header();
?>
<main class="ns-content">
    <h1>این صفحه پیدا نشد</h1>
    <p>ممکن است نشانی تغییر کرده باشد. از جست‌وجوی بالای صفحه استفاده کنید یا به فروشگاه بروید.</p>
    <a class="ns-content__btn" href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/')); ?>">مشاهده فروشگاه</a>
</main>
<?php get_footer(); ?>
