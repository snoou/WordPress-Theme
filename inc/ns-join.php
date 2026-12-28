<?php
/** پاپ‌آپ عضویت + استایل‌های جدید */
defined('ABSPATH') || exit;

add_action('wp_enqueue_scripts', function () {
    ns_enqueue_style_file('ns-plus', '/assets/css/ns-plus.css', array('nasim-style'));
}, 40);

add_action('wp_footer', function () {
    if (!function_exists('WC') || is_cart() || is_checkout() || is_account_page() || is_page('play')) return;
    $page = get_page_by_path('play');
    if (!$page || 'publish' !== $page->post_status) return;
    $uid = get_current_user_id();
    if ($uid && get_user_meta($uid, 'ns_spin_' . wp_date('Y-m-d'), true)) return;
    $end = (new DateTime('tomorrow', wp_timezone()))->getTimestamp(); ?>
    <dialog class="nsj" aria-labelledby="nsj-h">
        <button type="button" class="nsj-x" aria-label="بستن">×</button>
        <h2 id="nsj-h">کد تخفیف امروزت را بگیر</h2>
        <p>بازی کن، گردونه را بچرخان و تخفیف ببر.</p>
        <div class="nsj-time" data-end="<?php echo (int) $end; ?>"><span>فرصت امروز</span><b dir="ltr"></b></div>
        <a class="nsj-go" href="<?php echo esc_url(get_permalink($page)); ?>">دریافت کد تخفیف</a>
        <?php if (!$uid) : ?><a class="nsj-login" href="<?php echo esc_url(wc_get_page_permalink('myaccount')); ?>">ورود یا ثبت‌نام</a><small>برای چرخاندن گردونه باید وارد شوی.</small><?php endif; ?>
    </dialog>
    <script>
    (function () {
        var d = document.querySelector('.nsj'), k = 'nsAdSeen', t = d.querySelector('.nsj-time'), out = t.querySelector('b');
        if (!d.showModal) return;
        try { if (sessionStorage.getItem(k)) return } catch (e) {}
        function fa(n) { return n.toLocaleString('fa-IR', { minimumIntegerDigits: 2 }) }
        function tick() {
            var s = Math.floor(t.dataset.end - Date.now() / 1000); s = ((s % 86400) + 86400) % 86400;
            out.textContent = fa(s / 3600 | 0) + ':' + fa(s % 3600 / 60 | 0) + ':' + fa(s % 60);
        }
        setTimeout(function () {
            if (document.querySelector('dialog[open]')) return;
            tick(); setInterval(tick, 1000); d.showModal();
            try { sessionStorage.setItem(k, 1) } catch (e) {}
        }, 2500);
        d.querySelector('.nsj-x').onclick = function () { d.close() };
        d.onclick = function (e) { if (e.target === d) d.close() };
    })();
    </script>
    <?php
}, 31);
