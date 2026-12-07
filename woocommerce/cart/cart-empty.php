<?php
/**
 * Empty cart page
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/cart/cart-empty.php.
 *
 * @package WooCommerce\Templates
 * @version 7.0.1
 */

defined( 'ABSPATH' ) || exit;

/*
 * @hooked wc_empty_cart_message - 10
 */
do_action( 'woocommerce_cart_is_empty' );

if ( wc_get_page_id( 'shop' ) > 0 ) : ?>

    <div class="nasim-empty-cart">

        <div class="nasim-empty-cart__visual">
            <img
                src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/icons/empty.svg' ); ?>"
                alt="سبد خرید خالی"
                class="nasim-empty-cart__svg"
                width="260"
                height="260"
            >
            <span class="nasim-empty-cart__ring nasim-empty-cart__ring--1"></span>
            <span class="nasim-empty-cart__ring nasim-empty-cart__ring--2"></span>
            <span class="nasim-empty-cart__ring nasim-empty-cart__ring--3"></span>
        </div>

        <h2 class="nasim-empty-cart__title">سبد خرید شما خالی است</h2>

        <p class="nasim-empty-cart__text">
            هنوز محصولی به سبد اضافه نکرده‌اید. از میان محصولات ما انتخاب کنید و خرید خود را شروع کنید.
        </p>

        <a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="nasim-empty-cart__btn">
          
            مشاهده فروشگاه  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5"></path>
                <path d="M12 19l-7-7 7-7"></path>
            </svg>
        </a>

    </div>

<?php endif; ?>