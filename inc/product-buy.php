<?php
/**
 * Nasim Style — صفحه محصول: خرید
 * مسیر: inc/product-buy.php (از functions.php بخش ۱۵ لود می‌شود)
 *
 *  1. درصد تخفیف
 *  2. درگاه‌های اقساطی (ترب‌پی / دیجی‌پی / سلام‌پی) + رندر باکس
 *  3. AJAX سبد خرید برای نوار خرید موبایل (وضعیت فعلی + تغییر تعداد)
 */

if (!defined('ABSPATH')) {
    exit;
}

/* =========================================================
   1. درصد تخفیف
   ========================================================= */

function ns_product_discount_percent($product)
{
    if (!$product instanceof WC_Product || !$product->is_on_sale()) {
        return 0;
    }
    $max = 0;
    if ($product->is_type('variable')) {
        $prices = $product->get_variation_prices(true);
        if (!empty($prices['regular_price']) && !empty($prices['price'])) {
            foreach ($prices['regular_price'] as $vid => $regular) {
                $final = isset($prices['price'][$vid]) ? (float) $prices['price'][$vid] : 0;
                $regular = (float) $regular;
                if ($regular > 0 && $final > 0 && $final < $regular) {
                    $max = max($max, (int) round((1 - $final / $regular) * 100));
                }
            }
        }
        return $max;
    }
    $regular = (float) $product->get_regular_price();
    $sale = (float) $product->get_sale_price();
    if ($regular > 0 && $sale > 0 && $sale < $regular) {
        $max = (int) round((($regular - $sale) / $regular) * 100);
    }
    return $max;
}


/**
 * قیمت‌های کارت محصول. برای محصول متغیر، ارزان‌ترین تنوعِ تخفیف‌دار نمایش داده می‌شود
 * و درصد تخفیف از همان تنوع حساب می‌شود.
 */
function ns_card_prices($product)
{
    $out = array('regular' => 0.0, 'sale' => 0.0, 'percent' => 0, 'from' => false);
    if (!$product instanceof WC_Product || !$product->is_on_sale()) {
        return $out;
    }
    $pairs = array();
    if ($product->is_type('variable')) {
        $prices = $product->get_variation_prices(true);
        foreach ($prices['regular_price'] as $vid => $regular) {
            $pairs[] = array((float) $regular, isset($prices['price'][$vid]) ? (float) $prices['price'][$vid] : 0.0);
        }
        $finals = array_unique(array_map('floatval', $prices['price']));
        $out['from'] = count($finals) > 1;
    } elseif ('' !== $product->get_regular_price()) {
        $pairs[] = array(
            (float) wc_get_price_to_display($product, array('price' => $product->get_regular_price())),
            (float) wc_get_price_to_display($product),
        );
    }
    foreach ($pairs as $pair) {
        list($regular, $sale) = $pair;
        if ($sale > 0 && $sale < $regular && (!$out['sale'] || $sale < $out['sale'])) {
            $out['regular'] = $regular;
            $out['sale']    = $sale;
            $out['percent'] = max(1, (int) round((1 - $sale / $regular) * 100));
        }
    }
    return $out;
}


/* =========================================================
   2. درگاه‌های اقساطی
   ========================================================= */

/**
 * برای افزودن/حذف درگاه یا گذاشتن لوگو:
 * add_filter('ns_installment_gateways', function ($list, $product) { ... return $list; }, 10, 2);
 * هر آیتم: slug, name, logo (آدرس تصویر؛ خالی = فقط نام), url (لینک راهنما؛ اختیاری), min_price (حداقل قیمت برای نمایش)
 */
function ns_get_installment_gateways($product)
{
    $gateways = array(
        array('slug' => 'torobpay', 'name' => 'ترب‌پی', 'logo' => '', 'url' => '', 'min_price' => 0),
        array('slug' => 'digipay', 'name' => 'دیجی‌پی', 'logo' => '', 'url' => '', 'min_price' => 0),
        array('slug' => 'salampay', 'name' => 'سلام‌پی', 'logo' => '', 'url' => '', 'min_price' => 0),
    );
    $gateways = apply_filters('ns_installment_gateways', $gateways, $product);
    if (!is_array($gateways) || !$product instanceof WC_Product) {
        return array();
    }
    $price = (float) wc_get_price_to_display($product);
    $out = array();
    foreach ($gateways as $g) {
        if (empty($g['name'])) {
            continue;
        }
        $min = isset($g['min_price']) ? (float) $g['min_price'] : 0;
        if ($price > 0 && $price >= $min) {
            $out[] = $g;
        }
    }
    return $out;
}

function ns_render_installments($product)
{
    $items = ns_get_installment_gateways($product);
    if (empty($items)) {
        return;
    }
    $note = apply_filters('ns_installment_note', 'گزینهٔ پرداخت اقساطی را در مرحلهٔ پرداخت انتخاب کنید.', $product);
    ?>
    <div class="nsp-inst" aria-label="خرید اقساطی">
        <div class="nsp-inst__head">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <rect x="3" y="5" width="18" height="14" rx="3" stroke="currentColor" stroke-width="1.8"/>
                <path d="M3 10h18M7 15h4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
            </svg>
            <span>امکان خرید اقساطی</span>
        </div>
        <ul class="nsp-inst__list">
            <?php foreach ($items as $g) : ?>
                <li class="nsp-inst__chip nsp-inst__chip--<?php echo esc_attr(isset($g['slug']) ? $g['slug'] : 'x'); ?>">
                    <?php
                    $inner = !empty($g['logo'])
                        ? '<img src="' . esc_url($g['logo']) . '" alt="' . esc_attr($g['name']) . '" loading="lazy" decoding="async">'
                        : '<span>' . esc_html($g['name']) . '</span>';
                    if (!empty($g['url'])) {
                        echo '<a href="' . esc_url($g['url']) . '" target="_blank" rel="noopener nofollow">' . $inner . '</a>';
                    } else {
                        echo $inner; // phpcs:ignore WordPress.Security.EscapeOutput — بالا escape شده
                    }
                    ?>
                </li>
            <?php endforeach; ?>
        </ul>
        <?php if ($note) : ?>
            <p class="nsp-inst__note"><?php echo esc_html($note); ?></p>
        <?php endif; ?>
    </div>
    <?php
}


/* =========================================================
   3. AJAX سبد خرید (نوار خرید موبایل)
   ========================================================= */

function ns_cart_items_for_product($product_id)
{
    $items = array();
    if (!$product_id || !function_exists('WC') || !WC()->cart) {
        return $items;
    }
    foreach (WC()->cart->get_cart() as $item) {
        if ((int) $item['product_id'] !== (int) $product_id) {
            continue;
        }
        $vid = isset($item['variation_id']) ? (int) $item['variation_id'] : 0;
        $items[$vid] = (isset($items[$vid]) ? $items[$vid] : 0) + (float) $item['quantity'];
    }
    return $items;
}

// وضعیت: چه تعداد از این محصول (به تفکیک تنوع) در سبد کاربر است
add_action('wc_ajax_ns_cart_state', 'ns_ajax_cart_state');
function ns_ajax_cart_state()
{
    $product_id = isset($_GET['product_id']) ? absint(wp_unslash($_GET['product_id'])) : 0;
    wp_send_json(array('items' => (object) ns_cart_items_for_product($product_id)));
}

// تعیین تعداد مطلق؛ 0 یعنی حذف از سبد
add_action('wc_ajax_ns_cart_qty', 'ns_ajax_cart_qty');
function ns_ajax_cart_qty()
{
    $cart = (function_exists('WC') && WC()->cart) ? WC()->cart : null;
    $product_id = isset($_POST['product_id']) ? absint(wp_unslash($_POST['product_id'])) : 0;
    $variation_id = isset($_POST['variation_id']) ? absint(wp_unslash($_POST['variation_id'])) : 0;
    $quantity = isset($_POST['quantity']) ? wc_stock_amount(wp_unslash($_POST['quantity'])) : 0;
    $quantity = max(0, $quantity);

    if (!$cart || !$product_id) {
        wp_send_json_error(array('message' => 'درخواست نامعتبر است.'));
    }

    // اگر تنوع «هر مقدار» دارد، مقدار انتخاب‌شده هم برای تشخیص ردیف درست مقایسه می‌شود
    $posted_attrs = array();
    foreach ($_POST as $k => $v) {
        if (0 === strpos((string) $k, 'attribute_')) {
            $posted_attrs[sanitize_title(wp_unslash($k))] = wc_clean(wp_unslash($v));
        }
    }

    $key = '';
    $item = null;
    foreach ($cart->get_cart() as $k => $it) {
        if ((int) $it['product_id'] !== $product_id) {
            continue;
        }
        if ((int) (isset($it['variation_id']) ? $it['variation_id'] : 0) !== $variation_id) {
            continue;
        }
        $same = true;
        if (!empty($it['variation']) && is_array($it['variation'])) {
            foreach ($posted_attrs as $ak => $av) {
                if (isset($it['variation'][$ak]) && '' !== $it['variation'][$ak] && $it['variation'][$ak] !== $av) {
                    $same = false;
                    break;
                }
            }
        }
        if ($same) {
            $key = $k;
            $item = $it;
            break;
        }
    }

    if (!$key) {
        wp_send_json_error(array('message' => 'این محصول در سبد خرید شما پیدا نشد.', 'qty' => 0));
    }

    $message = '';
    if ($quantity > 0 && isset($item['data']) && $item['data'] instanceof WC_Product) {
        $max = $item['data']->get_max_purchase_quantity(); // -1 یعنی نامحدود
        if ($max > 0 && $quantity > $max) {
            $quantity = (int) $max;
            $message = 'حداکثر موجودی این کالا ' . number_format_i18n($max) . ' عدد است.';
        }
    }

    $cart->set_quantity($key, $quantity, true);
    wc_clear_notices();

    ob_start();
    woocommerce_mini_cart();
    $mini = ob_get_clean();

    $fragments = apply_filters('woocommerce_add_to_cart_fragments', array(
        'div.widget_shopping_cart_content' => '<div class="widget_shopping_cart_content">' . $mini . '</div>',
    ));

    wp_send_json_success(array(
        'qty' => $quantity,
        'message' => $message,
        'fragments' => $fragments,
        'cart_hash' => $cart->get_cart_hash(),
    ));
}
