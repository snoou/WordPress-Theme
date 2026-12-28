<?php
/** پاپ‌آپ عضویت + استایل‌های جدید. کد تخفیف: سفارشی‌سازی > امکانات نسیم */
defined('ABSPATH') || exit;

add_action('customize_register', function ($c) {
    $c->add_setting('ns_join_code', array('default' => '', 'sanitize_callback' => 'sanitize_text_field'));
    $c->add_control('ns_join_code', array('section' => 'ns_extra', 'label' => 'کد تخفیف عضویت (اول در ووکامرس بسازید)'));
}, 20);
add_action('wp_enqueue_scripts', function () {
    ns_enqueue_style_file('ns-plus', '/assets/css/ns-plus.css', array('nasim-style'));
}, 40);

add_action('wp_footer', function () {
    if (!function_exists('WC') || is_cart() || is_checkout()) return;
    $code = get_theme_mod('ns_join_code', '');
    if (is_user_logged_in()) {
        if (!$code) return; ?>
        <div class="nsj-toast" hidden>کد تخفیف عضویت شما <button type="button"><?php echo esc_html($code); ?></button><small>برای کپی لمس کنید</small></div>
        <script>try { if (localStorage.getItem('nsJoin') === 'go') { var t = document.querySelector('.nsj-toast'); t.hidden = false; t.querySelector('button').onclick = function () { var b = this; navigator.clipboard.writeText(b.textContent).then(function () { localStorage.removeItem('nsJoin'); t.querySelector('small').textContent = 'کپی شد'; setTimeout(function () { t.hidden = true }, 1500) }) } } } catch (e) {}</script>
        <?php return;
    }
    if (is_account_page()) return; ?>
    <dialog class="nsj" aria-labelledby="nsj-h">
        <header>
            <button type="button" class="nsj-x" aria-label="بستن">×</button>
            <p><?php bloginfo('name'); ?></p>
            <h2 id="nsj-h"><?php echo $code ? 'عضو شو، کد تخفیف بگیر' : 'به خانواده نسیم بپیوند'; ?></h2>
        </header>
        <ul>
            <?php if ($code) : ?><li><i>٪</i>کد تخفیف عضویت</li><?php endif; ?>
            <li><i>★</i>خبر زودتر از حراج‌ها</li>
            <li><i>✓</i>پیگیری آسان سفارش</li>
        </ul>
        <form>
            <label for="nsj-p">شماره موبایل</label>
            <input id="nsj-p" type="tel" inputmode="numeric" autocomplete="tel" dir="ltr" placeholder="09123456789" maxlength="11" required>
            <button><?php echo $code ? 'دریافت کد تخفیف' : 'عضویت'; ?></button>
        </form>
    </dialog>
    <script>
    (function () {
        var d = document.querySelector('.nsj'), k = 'nsJoinSeen';
        if (!d.showModal) return;
        try { if (Date.now() - localStorage.getItem(k) < 2592e5) return } catch (e) {}
        setTimeout(function () {
            if (document.querySelector('dialog[open]')) return;
            d.showModal(); try { localStorage.setItem(k, Date.now()) } catch (e) {}
        }, 4000);
        d.querySelector('.nsj-x').onclick = function () { d.close() };
        d.onclick = function (e) { if (e.target === d) d.close() };
        d.querySelector('form').onsubmit = function (e) {
            e.preventDefault();
            var p = this.querySelector('input').value.replace(/[۰-۹]/g, function (c) { return '۰۱۲۳۴۵۶۷۸۹'.indexOf(c) });
            try { sessionStorage.setItem('nsPhone', p); localStorage.setItem('nsJoin', 'go') } catch (x) {}
            location.href = <?php echo wp_json_encode(wc_get_page_permalink('myaccount')); ?>;
        };
    })();
    </script>
    <?php
}, 31);
