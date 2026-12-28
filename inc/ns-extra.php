<?php
/** ارسال رایگان، اپ (PWA)، بازی سکه، صفحه پارتنر، تم برفی */
if (!defined('ABSPATH')) exit;

/* تنظیمات: نمایش > سفارشی‌سازی > امکانات نسیم */
add_action('customize_register', function ($c) {
    $c->add_section('ns_extra', array('title' => 'امکانات نسیم'));
    $c->add_setting('ns_free_ship', array('default' => 0, 'sanitize_callback' => 'absint'));
    $c->add_control('ns_free_ship', array('section' => 'ns_extra', 'type' => 'number', 'label' => 'حداقل خرید برای ارسال رایگان (۰ = خاموش)'));
    $c->add_setting('ns_snow', array('default' => 1, 'sanitize_callback' => 'absint'));
    $c->add_control('ns_snow', array('section' => 'ns_extra', 'type' => 'checkbox', 'label' => 'تم برفی صفحه اصلی'));
});

function ns_ship_left($subtotal) { return (int) get_theme_mod('ns_free_ship', 0) - $subtotal; }

function ns_ship_bar() {
    $min = (int) get_theme_mod('ns_free_ship', 0);
    if (!$min || !WC()->cart) return '';
    $sum = (float) WC()->cart->get_displayed_subtotal(); $left = max(0, $min - $sum);
    $pct = min(100, round($sum / $min * 100));
    $text = !$left ? '<b>ارسال سفارش شما رایگان شد</b>' : ($sum ? 'فقط <b>' . wc_price($left) . '</b> تا ارسال رایگان' : 'ارسال رایگان برای خرید بالای <b>' . wc_price($min) . '</b>');
    return '<div class="ns-ship' . ($left ? '' : ' is-done') . '"><i><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 6h-11v10h2m4 0h5V6M14 9h4l3 4v3h-2M7 18a2 2 0 100-4 2 2 0 000 4zm10 0a2 2 0 100-4 2 2 0 000 4z"/></svg></i><div><p>' . $text . '</p><span role="progressbar" aria-label="پیشرفت تا ارسال رایگان" aria-valuenow="' . $pct . '"><em style="width:' . $pct . '%"></em></span></div></div>';
}
add_action('woocommerce_before_cart_totals', function () { echo ns_ship_bar(); });
add_filter('woocommerce_add_to_cart_fragments', function ($f) { if ($h = ns_ship_bar()) $f['div.ns-ship'] = $h; return $f; });

/* وعده نوار را واقعی می‌کند: هزینه همه روش‌های ارسال صفر می‌شود */
add_filter('woocommerce_package_rates', function ($rates) {
    if (get_theme_mod('ns_free_ship', 0) && ns_ship_left(WC()->cart->get_displayed_subtotal()) <= 0) {
        foreach ($rates as $r) { $r->set_cost(0); $r->set_taxes(array()); }
    }
    return $rates;
}, 100);
/* کلید کش نرخ ارسال با تغییر مبلغ تنظیم‌شده عوض می‌شود */
add_filter('woocommerce_cart_shipping_packages', function ($packages) {
    foreach ($packages as &$p) $p['ns_free'] = get_theme_mod('ns_free_ship', 0);
    return $packages;
});

/* PWA: بدون کش، تا سبد و قیمت‌ها کهنه نشوند */
add_action('template_redirect', function () {
    if (isset($_GET['ns_manifest'])) {
        $icons = array();
        foreach (array(192, 512) as $s) if ($u = get_site_icon_url($s)) $icons[] = array('src' => $u, 'sizes' => $s . 'x' . $s);
        header('Content-Type: application/manifest+json');
        echo wp_json_encode(array('name' => 'نسیم استایل', 'short_name' => 'نسیم استایل', 'start_url' => home_url('/'), 'display' => 'standalone', 'dir' => 'rtl', 'lang' => 'fa', 'theme_color' => '#80618a', 'background_color' => '#fffaff', 'icons' => $icons));
        exit;
    }
    if (isset($_GET['ns_sw'])) {
        header('Content-Type: application/javascript');
        echo "self.addEventListener('fetch',function(){});";
        exit;
    }
}, 0);
add_action('wp_head', function () {
    echo '<link rel="manifest" href="' . esc_url(home_url('/?ns_manifest=1')) . '"><meta name="theme-color" content="#80618a">';
});
add_action('wp_footer', function () { ?>
<script>
if ('serviceWorker' in navigator) navigator.serviceWorker.register(<?php echo wp_json_encode(home_url('/?ns_sw=1')); ?>);
addEventListener('beforeinstallprompt', function (e) {
    e.preventDefault();
    var f = document.querySelector('footer'); if (!f || document.querySelector('.ns-install')) return;
    var b = document.createElement('button'); b.className = 'ns-btn ns-install'; b.textContent = 'نصب اپ نسیم استایل';
    b.onclick = function () { e.prompt(); b.remove() }; f.prepend(b);
});
</script>
<?php if (is_front_page() && get_theme_mod('ns_snow', 1)) : ?>
<canvas class="ns-snow" aria-hidden="true"></canvas>
<script>
(function () {
    if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    var c = document.querySelector('.ns-snow'), g = c.getContext('2d'), W, H, last = 0;
    var d = document.createElement('canvas'), x = d.getContext('2d'); d.width = d.height = 16;
    var grd = x.createRadialGradient(8, 8, 0, 8, 8, 8); grd.addColorStop(0, '#fff'); grd.addColorStop(.45, 'rgba(205,215,235,.9)'); grd.addColorStop(1, 'rgba(180,195,225,0)'); x.fillStyle = grd; x.fillRect(0, 0, 16, 16);
    function size() { W = c.width = innerWidth; H = c.height = innerHeight } size(); addEventListener('resize', size);
    var f = []; for (var i = 0, n = W < 700 ? 45 : 90; i < n; i++) f.push({ x: Math.random() * W, y: Math.random() * H, z: Math.pow(Math.random(), 2), p: Math.random() * 6.28 });
    (function draw(t) {
        var dt = Math.min(.05, (t - last) / 1000 || 0); last = t; g.clearRect(0, 0, W, H);
        var wind = Math.sin(t / 7000) * 14;
        f.forEach(function (s) {
            s.y += (18 + s.z * 45) * dt; s.x += (wind * (.4 + s.z) + Math.sin(t / 1300 + s.p) * 9) * dt;
            if (s.y > H + 10) { s.y = -10; s.x = Math.random() * W } s.x = (s.x + W) % W;
            var r = 2.5 + s.z * 7; g.globalAlpha = .45 + s.z * .4; g.drawImage(d, s.x, s.y, r, r);
        });
        requestAnimationFrame(draw);
    })(0);
})();
</script>
<?php endif; });
