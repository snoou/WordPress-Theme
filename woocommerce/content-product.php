<?php
/**
 * Single Product Content (Card) — Nasim Style / Digikala-like
 */

global $product;
if ( empty( $product ) || ! $product->is_visible() ) {
    return;
}

$prices           = ns_card_prices( $product );
$discount_percent = $prices['percent'];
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

        <?php if ( $discount_percent > 0 ) : ?>
            <div class="ns-price-box">
                <del class="ns-price-regular"><?php echo wp_kses_post( wc_price( $prices['regular'] ) ); ?></del>
                <span class="ns-price-sale">
                    <i class="ns-price-brush"></i>
                    <b><?php if ( $prices['from'] ) echo '<small>از </small>'; echo wp_kses_post( wc_price( $prices['sale'] ) ); ?></b>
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
        woocommerce_template_loop_add_to_cart( array(
            'class' => 'ns-add-to-cart button add_to_cart_button',
        ) );
        ?>
    </div>

</article>