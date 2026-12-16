<?php
/**
 * Single Product Content (Card) — Nasim Style
 * دکمه افزودن استاندارد ووکامرس + سازگار با AJAX
 */

global $product;
if ( empty($product) || !$product->is_visible() ) {
    return;
}

$discount_percent = 0;
if ( $product->is_on_sale() ) {
    $regular_price = (float) $product->get_regular_price();
    $sale_price    = (float) $product->get_sale_price();
    if ( $regular_price > 0 && $sale_price > 0 && $regular_price > $sale_price ) {
        $discount_percent = round( ( ( $regular_price - $sale_price ) / $regular_price ) * 100 );
    }
}
?>

<article class="ns-product-card">

    <div class="ns-img-box">
        <a href="<?php echo esc_url( $product->get_permalink() ); ?>" class="ns-img-link" aria-label="<?php echo esc_attr( $product->get_name() ); ?>">
            <?php
            echo $product->get_image( 'woocommerce_thumbnail', array(
                'class'    => 'ns-img',
                'loading'  => 'lazy',
                'decoding' => 'async',
            ) );
            ?>
        </a>

        <?php if ( $discount_percent > 0 ) : ?>
            <div class="ns-discount-badge">
                <strong><?php echo esc_html( $discount_percent ); ?>٪</strong>
                <span>تخفیف</span>
            </div>
        <?php endif; ?>
    </div>

    <div class="ns-prod-meta">
        <h3 class="ns-prod-title">
            <a href="<?php echo esc_url( $product->get_permalink() ); ?>"><?php echo esc_html( $product->get_name() ); ?></a>
        </h3>

        <?php if ( $product->is_on_sale() ) : ?>
            <div class="ns-price-box">
                <span class="ns-price-regular"><?php echo wp_kses_post( wc_price( $product->get_regular_price() ) ); ?></span>
                <span class="ns-price-sale">
                    <i class="ns-price-brush"></i>
                    <b><?php echo wp_kses_post( wc_price( $product->get_sale_price() ) ); ?></b>
                </span>
            </div>
        <?php else : ?>
            <div class="ns-price-box ns-normal-price">
                <span class="ns-price-sale">
                    <i class="ns-price-brush"></i>
                    <b><?php echo wp_kses_post( $product->get_price_html() ); ?></b>
                </span>
            </div>
        <?php endif; ?>

        <?php
        /**
         * دکمه استاندارد ووکامرس:
         * - محصول ساده: add_to_cart_button + ajax_add_to_cart
         * - محصول متغیر: لینک به صفحه محصول
         */
        woocommerce_template_loop_add_to_cart( array(
            'class' => 'ns-add-to-cart button add_to_cart_button',
        ) );
        ?>
    </div>

</article>