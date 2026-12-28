<?php
/** شب زمستانی نسیم: بازی جفت‌یابی + گردونه روزانه [ns_play] */
if (!defined('ABSPATH')) exit;

/* درصد و شانس هر خانه؛ 0 یعنی پوچ */
function ns_wheel_slices() {
    return apply_filters('ns_wheel_slices', array(array(5, 25), array(0, 20), array(3, 30), array(10, 5), array(2, 20), array(7, 10), array(0, 10), array(4, 15)));
}
function ns_prize($uid) {
    $p = $uid ? get_user_meta($uid, 'ns_prize', true) : null;
    return ($p && !$p['used'] && $p['until'] > time()) ? $p : null;
}

/* یک‌بار: صفحه‌های حذف‌شده به زباله‌دان می‌روند و عنوان صفحه بازی اصلاح می‌شود */
add_action('admin_init', function () {
    if (get_option('ns_play_v2') || !current_user_can('manage_options')) return;
    foreach (array('deals' => '[ns_deals]', 'partner' => '[ns_partner]', 'coin-game' => '[ns_coins]') as $slug => $code) {
        $pg = get_page_by_path($slug);
        if ($pg && trim($pg->post_content) === $code) wp_trash_post($pg->ID);
    }
    $pg = get_page_by_path('play');
    if ($pg) wp_update_post(array('ID' => $pg->ID, 'post_title' => 'شب زمستانی نسیم'));
    else wp_insert_post(array('post_type' => 'page', 'post_status' => 'publish', 'post_name' => 'play', 'post_title' => 'شب زمستانی نسیم', 'post_content' => '[ns_play]'));
    update_option('ns_play_v2', 1);
});

add_action('wp_enqueue_scripts', function () {
    if (is_page('play')) ns_enqueue_style_file('ns-play', '/assets/css/ns-play.css', array('nasim-style'));
}, 25);

add_shortcode('ns_play', function () {
    $uid = get_current_user_id();
    $done = $uid && get_user_meta($uid, 'ns_spin_' . wp_date('Y-m-d'), true);
    $prize = ns_prize($uid);
    $next = (new DateTime('tomorrow', wp_timezone()))->getTimestamp() - time();
    $slices = ns_wheel_slices(); $n = count($slices); $step = 360 / $n;
    $svg = '';
    foreach ($slices as $i => $s) {
        $a = deg2rad($i * $step - 90); $b = deg2rad(($i + 1) * $step - 90);
        $fill = array('#80618a', '#f4ecf6', '#b64d62', '#f4ecf6')[$i % 4];
        $svg .= sprintf('<path d="M150 150L%.1F %.1FA140 140 0 0 1 %.1F %.1FZ" fill="%s" stroke="#fff" stroke-width="2"/>', 150 + 140 * cos($a), 150 + 140 * sin($a), 150 + 140 * cos($b), 150 + 140 * sin($b), $fill);
        $svg .= sprintf('<text transform="rotate(%.1F 150 150)" x="150" y="48" text-anchor="middle" font-size="19" font-weight="700" fill="%s">%s</text>', ($i + .5) * $step, $i % 2 ? '#49364d' : '#fff', $s[0] ? number_format_i18n($s[0]) . '٪' : 'پوچ');
    }
    ob_start(); ?>
<div class="ns-yalda">
    <svg width="0" height="0" aria-hidden="true">
        <symbol id="i-anar" viewBox="0 0 48 48"><circle cx="24" cy="28" r="16" fill="#a8243d"/><path d="M18 14l-1-8 4 4 3-6 3 6 4-4-1 8z" fill="#8c1c32"/><path d="M14 25q2-7 8-8" stroke="#e8798a" stroke-width="3" fill="none" stroke-linecap="round"/></symbol>
        <symbol id="i-hendoone" viewBox="0 0 48 48"><path d="M4 18h40a20 20 0 0 1-40 0z" fill="#2f7d4f"/><path d="M8 18h32a16 16 0 0 1-32 0z" fill="#d9404f"/><path d="M17 23v3M24 27v3M31 23v3" stroke="#2b1a1a" stroke-width="2.5" stroke-linecap="round"/></symbol>
        <symbol id="i-chai" viewBox="0 0 48 48"><path d="M14 16h20c0 8-5 9-4 14 1 4 2 8-2 10h-8c-4-2-3-6-2-10 1-5-4-6-4-14z" fill="#c4621f" stroke="#c9a45c" stroke-width="2"/><ellipse cx="24" cy="42" rx="17" ry="3" fill="#1f4e6b"/><path d="M20 11q-4-4 0-8M28 11q-4-4 0-8" stroke="#9aa6b5" stroke-width="2" fill="none" stroke-linecap="round"/></symbol>
        <symbol id="i-kolah" viewBox="0 0 48 48"><circle cx="24" cy="9" r="6" fill="#f6ead7"/><path d="M8 34c0-28 32-28 32 0z" fill="#80618a"/><rect x="6" y="32" width="36" height="10" rx="4" fill="#65496e"/><path d="M13 34v6M19 34v6M25 34v6M31 34v6M37 34v6" stroke="#b99bc1" stroke-width="2"/></symbol>
        <symbol id="i-dastkesh" viewBox="0 0 48 48"><path d="M14 36V16c0-14 20-14 20 0v5c8-5 12 3 6 8l-6 7z" fill="#1f4e6b"/><rect x="12" y="35" width="24" height="9" rx="3" fill="#f6ead7"/><path d="M18 20l6 5 6-5" stroke="#f6ead7" stroke-width="2.5" fill="none"/></symbol>
        <symbol id="i-fanoos" viewBox="0 0 48 48"><path d="M18 8h12M24 3v5" stroke="#8a6a2f" stroke-width="3"/><path d="M15 14h18l5 14-7 12H17l-7-12z" fill="#f4b84a" stroke="#8a6a2f" stroke-width="2.5"/><path d="M24 14v26" stroke="#8a6a2f" stroke-width="2"/><rect x="15" y="40" width="18" height="4" fill="#8a6a2f"/></symbol>
    </svg>

    <div class="ns-top">
        <div><small>زمان بازی</small><b class="ns-time">۶۰</b></div>
        <div><small>چرخش بعدی</small><b class="ns-next" data-s="<?php echo $done ? (int) $next : 0; ?>">آماده</b></div>
        <i class="ns-line"></i>
    </div>
    <div class="ns-tabs"><button type="button" class="on" data-t="0">۱. سفره ترمه</button><button type="button" data-t="1">۲. گردونه</button></div>
    <div class="ns-cols">
        <section class="ns-panel on">
            <p class="ns-say" role="status">روی هر کارت بزن تا بازی شروع شود؛ ۶ جفت را پیدا کن.</p>
            <div class="ns-memory"></div>
        </section>
        <section class="ns-panel">
            <div class="ns-wheelbox">
                <svg class="ns-wheel" viewBox="0 0 300 300" direction="ltr"><?php echo $svg; ?><circle cx="150" cy="150" r="144" fill="none" stroke="#80618a" stroke-width="9"/><circle cx="150" cy="150" r="144" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-dasharray="0 18.85"/></svg>
                <svg class="ns-hub" viewBox="0 0 48 48"><circle cx="24" cy="24" r="23" fill="#fff" stroke="#80618a" stroke-width="2"/><use href="#i-anar" x="8" y="7" width="32" height="32"/></svg>
                <i class="ns-pin"></i>
            </div>
            <p class="ns-result" role="status"><?php echo $prize ? 'تخفیف فعال تو: ' . number_format_i18n($prize['p']) . '٪' : 'روزی یک چرخش؛ تخفیف ۱۲ ساعت اعتبار دارد.'; ?></p>
            <?php if (!$uid) : ?><a class="ns-go" href="<?php echo esc_url(wc_get_page_permalink('myaccount')); ?>">برای چرخاندن وارد شو</a>
            <?php elseif (!$done) : ?><button type="button" class="ns-go" id="ns-spin" disabled>اول سفره ترمه را ببر</button><?php endif; ?>
        </section>
    </div>
</div>
<script>
(function () {
    var root = document.querySelector('.ns-yalda'), q = function (s) { return root.querySelector(s) }, all = function (s) { return root.querySelectorAll(s) };
    var box = q('.ns-memory'), say = q('.ns-say'), clock = q('.ns-time'), line = q('.ns-line'), spin = q('#ns-spin'), out = q('.ns-result');
    var names = { anar: 'انار', hendoone: 'هندوانه', chai: 'چای', kolah: 'کلاه', dastkesh: 'دستکش', fanoos: 'فانوس' }, open, found, left, timer, state;
    function fa(n, d) { return n.toLocaleString('fa-IR', { minimumIntegerDigits: d || 1 }) }
    function buzz(p) { if (navigator.vibrate) navigator.vibrate(p) }
    function tab(i) { [].forEach.call(all('.ns-tabs button'), function (b, n) { b.classList.toggle('on', n === i) }); [].forEach.call(all('.ns-panel'), function (p, n) { p.classList.toggle('on', n === i) }) }
    [].forEach.call(all('.ns-tabs button'), function (b) { b.onclick = function () { tab(+b.dataset.t) } });
    function deal() {
        clearInterval(timer); box.innerHTML = ''; open = []; found = 0; left = 60; state = 'idle'; clock.textContent = fa(60); line.style.width = '100%';
        var k = Object.keys(names); k = k.concat(k);
        for (var i = k.length - 1; i > 0; i--) { var j = Math.floor(Math.random() * (i + 1)), t = k[i]; k[i] = k[j]; k[j] = t }
        k.forEach(function (id) {
            var c = document.createElement('button'); c.type = 'button'; c.className = 'ns-card'; c.dataset.id = id; c.setAttribute('aria-label', 'کارت بسته');
            c.innerHTML = '<span><i></i><i><svg viewBox="0 0 48 48"><use href="#i-' + id + '"/></svg></i></span>';
            c.onclick = function () { flip(c) };
            box.appendChild(c);
        });
    }
    function flip(c) {
        if (state === 'over' || state === 'won' || open.length > 1 || c.classList.contains('up')) return;
        if (state === 'idle') {
            state = 'on';
            timer = setInterval(function () {
                clock.textContent = fa(--left); line.style.width = (left / 60 * 100) + '%';
                if (left) return;
                clearInterval(timer); state = 'over'; say.innerHTML = 'وقت تمام شد. <button type="button">دوباره</button>'; say.querySelector('button').onclick = function () { deal(); say.textContent = 'یک کارت را لمس کن.' };
            }, 1000);
        }
        c.classList.add('up'); c.setAttribute('aria-label', names[c.dataset.id]); open.push(c); buzz(10);
        if (open.length < 2) return;
        var pair = open;
        if (pair[0].dataset.id === pair[1].dataset.id) {
            open = []; found++; pair.forEach(function (x) { x.classList.add('ok') });
            say.textContent = 'آفرین! ' + names[c.dataset.id] + ' پیدا شد؛ ' + (found < 6 ? fa(6 - found) + ' جفت مانده.' : 'سفره کامل شد.'); buzz([20, 40, 20]);
            if (found === 6) { clearInterval(timer); state = 'won'; if (spin) { spin.disabled = false; spin.textContent = 'بچرخان' } setTimeout(function () { tab(1); q('.ns-wheelbox').scrollIntoView({ behavior: 'smooth', block: 'center' }) }, 900) }
        } else {
            pair.forEach(function (x) { x.classList.add('no') });
            setTimeout(function () { pair.forEach(function (x) { x.classList.remove('up', 'no'); x.setAttribute('aria-label', 'کارت بسته') }); if (open === pair) open = [] }, 750);
        }
    }
    deal();
    var next = q('.ns-next'), end = Date.now() + next.dataset.s * 1000;
    function count() { var s = Math.max(0, Math.round((end - Date.now()) / 1000)); next.textContent = s ? fa(s / 3600 | 0, 2) + ':' + fa(s % 3600 / 60 | 0, 2) + ':' + fa(s % 60, 2) : 'آماده' }
    count(); setInterval(count, 1000);
    if (spin) spin.onclick = function () {
        spin.disabled = true;
        fetch(<?php echo wp_json_encode(admin_url('admin-ajax.php')); ?>, { method: 'POST', credentials: 'same-origin', body: new URLSearchParams({ action: 'ns_spin', nonce: <?php echo wp_json_encode(wp_create_nonce('ns_spin')); ?> }) })
        .then(function (r) { return r.json() }).then(function (r) {
            if (!r.success) { out.textContent = r.data; return }
            out.textContent = 'می‌چرخد…';
            q('.ns-wheel').style.transform = 'rotate(' + (2160 - (r.data.i + .5) * <?php echo (float) $step; ?>) + 'deg)';
            setTimeout(function () {
                out.textContent = r.data.msg; spin.hidden = true; buzz([30, 50, 60]); end = Date.now() + <?php echo (int) $next; ?> * 1000; count();
                if (r.data.p && window.nsTag) window.nsTag(r.data.p, r.data.left);
            }, 5100);
        }).catch(function () { out.textContent = 'ارتباط برقرار نشد؛ دوباره بزن.'; spin.disabled = false });
    };
})();
</script>
<?php return ob_get_clean();
});

add_action('wp_ajax_ns_spin', function () {
    check_ajax_referer('ns_spin', 'nonce');
    $uid = get_current_user_id();
    if (!add_user_meta($uid, 'ns_spin_' . wp_date('Y-m-d'), 1, true)) wp_send_json_error('امروز چرخانده‌اید.');
    $slices = ns_wheel_slices(); $r = wp_rand(1, array_sum(array_column($slices, 1)));
    foreach ($slices as $i => $s) { $r -= $s[1]; if ($r <= 0) break; }
    $old = ns_prize($uid);
    if ($s[0] && (!$old || $s[0] > $old['p'])) update_user_meta($uid, 'ns_prize', array('p' => $s[0], 'until' => time() + 12 * HOUR_IN_SECONDS, 'used' => false));
    $now = ns_prize($uid);
    wp_send_json_success(array('p' => $now ? $now['p'] : 0, 'left' => $now ? $now['until'] - time() : 0, 'i' => $i, 'msg' => $s[0] ? number_format_i18n($s[0]) . '٪ تخفیف بردید! تا ۱۲ ساعت روی کالاهای بدون تخفیف خودکار اعمال می‌شود.' : 'این بار پوچ شد؛ فردا دوباره امتحان کنید.'));
});

/* اعمال خودکار، بدون کد تخفیف؛ فقط روی کالاهای بدون تخفیف */
add_action('woocommerce_cart_calculate_fees', function ($cart) {
    $p = ns_prize(get_current_user_id());
    if (!$p) return;
    $sum = 0;
    foreach ($cart->get_cart() as $item) {
        if (!$item['data']->is_on_sale()) $sum += $item['line_subtotal'];
    }
    if ($sum > 0) $cart->add_fee('جایزه بازی', -round($sum * $p['p'] / 100), false);
});

add_action('woocommerce_order_status_changed', function ($id, $from, $to, $order) {
    if (!in_array($to, array('processing', 'completed', 'on-hold'), true) || !($uid = $order->get_user_id())) return;
    foreach ($order->get_fees() as $fee) {
        if ('جایزه بازی' === $fee->get_name() && ($p = ns_prize($uid))) {
            $p['used'] = true;
            update_user_meta($uid, 'ns_prize', $p);
        }
    }
}, 10, 4);

/* آویز تخفیف و پاپ‌آپ دعوت، در همه صفحه‌ها */
add_action('wp_enqueue_scripts', function () {
    ns_enqueue_style_file('ns-promo', '/assets/css/ns-promo.css', array('nasim-style'));
}, 26);

add_action('wp_footer', function () {
    $uid = get_current_user_id(); $prize = ns_prize($uid);
    $page = get_page_by_path('play');
    if (!$page || 'publish' !== $page->post_status) return;
    $popup = false && !is_page('play') && !is_cart() && !is_checkout() && !is_account_page() && !($uid && get_user_meta($uid, 'ns_spin_' . wp_date('Y-m-d'), true));
    ?>
    <?php if ($uid) : ?><a class="ns-hang" hidden href="<?php echo esc_url(wc_get_cart_url()); ?>"><span><b></b> تخفیف<small></small></span></a><?php endif; ?>
    <?php if ($popup) : ?>
    <div class="ns-pop" hidden role="dialog" aria-modal="true" aria-label="گردونه زمستانی نسیم">
        <div>
            <button type="button" aria-label="بستن">×</button>
            <svg viewBox="0 0 48 48" aria-hidden="true"><circle cx="24" cy="9" r="6" fill="#eaddec"/><path d="M8 34c0-28 32-28 32 0z" fill="#80618a"/><rect x="6" y="32" width="36" height="10" rx="4" fill="#b64d62"/><path d="M13 34v6M19 34v6M25 34v6M31 34v6M37 34v6" stroke="#fff" stroke-width="1.5"/></svg>
            <h2>شب‌های زمستان نسیم</h2>
            <p>سفره ترمه را کامل کن و گردونه امروزت را بچرخان.</p>
            <a href="<?php echo esc_url(get_permalink($page)); ?>">بزن بریم</a>
        </div>
    </div>
    <?php endif; ?>
    <script>
    (function () {
        var tag = document.querySelector('.ns-hang'), timer;
        window.nsTag = function (p, left) {
            if (!tag || !p || left <= 0) return;
            var end = Date.now() + left * 1000;
            tag.querySelector('b').textContent = p.toLocaleString('fa-IR') + '٪'; tag.hidden = false;
            function tick() {
                var s = Math.round((end - Date.now()) / 1000);
                if (s <= 0) { tag.hidden = true; clearInterval(timer); return }
                tag.querySelector('small').textContent = (s / 3600 | 0).toLocaleString('fa-IR') + ' ساعت و ' + (s % 3600 / 60 | 0).toLocaleString('fa-IR') + ' دقیقه';
            }
            clearInterval(timer); tick(); timer = setInterval(tick, 30000);
        };
        <?php if ($prize) : ?>window.nsTag(<?php echo (int) $prize['p']; ?>, <?php echo (int) ($prize['until'] - time()); ?>);<?php endif; ?>
        var pop = document.querySelector('.ns-pop'), key = 'nsPop', today = new Date().toDateString();
        if (!pop) return;
        try { if (localStorage.getItem(key) === today) return } catch (e) {}
        function close() { pop.hidden = true }
        setTimeout(function () { pop.hidden = false; pop.querySelector('button').focus(); try { localStorage.setItem(key, today) } catch (e) {} }, 3000);
        pop.querySelector('button').onclick = close;
        pop.onclick = function (e) { if (e.target === pop) close() };
        addEventListener('keydown', function (e) { if (e.key === 'Escape') close() });
    })();
    </script>
    <?php
}, 30);
