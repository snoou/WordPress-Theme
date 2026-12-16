<?php
/** صفحه محصول سبک دیجی‌کالا */
defined('ABSPATH') || exit;
global $product;
do_action('woocommerce_before_single_product'); // اعلان‌های ووکامرس
if (post_password_required()) { echo get_the_password_form(); return; }
$attrs = array_filter($product->get_attributes(), function ($a) { return $a->get_visible() && !$a->get_variation(); });
WC()->structured_data->generate_product_data($product); // سئو
?>
<div id="product-<?php the_ID(); ?>" <?php wc_product_class('nsp', $product); ?>>
  <?php woocommerce_breadcrumb(); ?>
  <div class="nsp-top">
    <div class="nsp-media">
      <?php if ($product->is_on_sale()) echo '<div class="nsp-sale">فروش ویژه</div>'; ?>
      <?php ns_custom_swiper_gallery(); ?>
      <button type="button" class="nsp-share">اشتراک‌گذاری</button>
    </div>

    <div class="nsp-info">
      <div class="nsp-cats"><?php echo wc_get_product_category_list($product->get_id(), '، '); ?></div>
      <h1><?php the_title(); ?></h1>
      <?php if ($product->get_rating_count()) : ?>
        <a class="nsp-rating" href="#nsp-reviews">★ <?php echo esc_html(number_format_i18n($product->get_average_rating(), 1)); ?>
          <small><?php echo esc_html(number_format_i18n($product->get_review_count())); ?> دیدگاه</small></a>
      <?php endif; ?>
      <div class="nsp-swatches"></div>
      <?php if ($attrs) : ?>
        <h2>ویژگی‌ها</h2>
        <ul class="nsp-features">
          <?php foreach (array_slice($attrs, 0, 6) as $a) :
              $val = $a->is_taxonomy() ? wc_get_product_terms($product->get_id(), $a->get_name(), array('fields' => 'names')) : $a->get_options(); ?>
            <li><span><?php echo esc_html(wc_attribute_label($a->get_name())); ?></span><b><?php echo esc_html(implode('، ', $val)); ?></b></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
      <div class="nsp-excerpt"><?php woocommerce_template_single_excerpt(); ?></div>
    </div>

    <aside class="nsp-buy" id="nsp-buy">
      <ul class="nsp-trust">
        <li>ضمانت اصالت و سلامت کالا</li>
        <li><?php echo $product->is_in_stock() ? 'موجود در انبار' : 'ناموجود'; ?></li>
      </ul>
      <div class="nsp-price"><?php woocommerce_template_single_price(); ?></div>
      <?php woocommerce_template_single_add_to_cart(); ?>
      <?php woocommerce_template_single_meta(); ?>
    </aside>
  </div>

  <nav class="nsp-tabs" role="tablist">
    <button role="tab" data-tab="nsp-desc" aria-selected="true">توضیحات</button>
    <button role="tab" data-tab="nsp-specs" aria-selected="false">مشخصات</button>
    <?php if (comments_open()) : ?><button role="tab" data-tab="nsp-reviews" aria-selected="false">دیدگاه‌ها</button><?php endif; ?>
  </nav>
  <section class="nsp-panel" id="nsp-desc" role="tabpanel"><?php the_content(); ?></section>
  <section class="nsp-panel" id="nsp-specs" role="tabpanel" hidden><?php wc_display_product_attributes($product); ?></section>
  <?php if (comments_open()) : ?><section class="nsp-panel" id="nsp-reviews" role="tabpanel" hidden><?php comments_template(); ?></section><?php endif; ?>

  <?php woocommerce_upsell_display(8, 8);
  woocommerce_related_products(array('posts_per_page' => 8, 'columns' => 8)); ?>

  <?php if ($product->is_purchasable() && $product->is_in_stock()) : ?>
    <div class="nsp-bar"><button type="button">افزودن به سبد</button><div><?php echo $product->get_price_html(); ?></div></div>
  <?php endif; ?>
  <dialog class="nsp-zoom"><button type="button">بستن</button><img alt=""></dialog>
</div>
<?php do_action('woocommerce_after_single_product'); ?>
