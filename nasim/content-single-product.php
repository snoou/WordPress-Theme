<?php
/** صفحه محصول سبک دیجی‌کالا */
defined('ABSPATH') || exit;
global $product;
do_action('woocommerce_before_single_product'); // اعلان‌های ووکامرس
if (post_password_required()) { echo get_the_password_form(); return; }

$attrs = array_filter($product->get_attributes(), function ($a) { return $a->get_visible() && !$a->get_variation(); });
// ووکامرس خودش این بخش‌ها را چاپ نمی‌کند، چون قالب جای آن‌ها را دستی تعیین کرده؛ هوک برای افزونه‌ها (اقساط، علاقه‌مندی و ...) باقی می‌ماند
foreach (array('title' => 5, 'rating' => 10, 'price' => 10, 'excerpt' => 20, 'add_to_cart' => 30, 'meta' => 40, 'sharing' => 50) as $part => $priority) {
    remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_' . $part, $priority);
}

$pid          = $product->get_id();
$purchasable  = $product->is_purchasable() && $product->is_in_stock();
$discount     = function_exists('ns_product_discount_percent') ? ns_product_discount_percent($product) : 0;
$reviews_on   = comments_open();
$review_count = (int) $product->get_review_count();
$has_specs    = $product->has_attributes() || $product->has_weight() || $product->has_dimensions();

// برچسب‌ها: فقط چند تای اول دیده می‌شود، بقیه پشت دکمه «نمایش همه»
$tags      = get_the_terms($pid, 'product_tag');
$tags      = (is_array($tags) && !is_wp_error($tags)) ? array_values($tags) : array();
$tag_limit = 6;

// کمبود موجودی فقط وقتی واقعاً کم باشد (فقط محصول ساده با مدیریت موجودی)
$low_stock = 0;
if ($product->is_type('simple') && $product->managing_stock()) {
    $stock_qty = $product->get_stock_quantity();
    if (null !== $stock_qty && $stock_qty > 0 && $stock_qty <= (int) apply_filters('ns_low_stock_threshold', 3)) {
        $low_stock = (int) $stock_qty;
    }
}

$icon_x = '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg>';
?>
<div id="product-<?php the_ID(); ?>" <?php wc_product_class('nsp', $product); ?> data-product-id="<?php echo esc_attr($pid); ?>" data-product-type="<?php echo esc_attr($product->get_type()); ?>">
  <?php
  // مسیر راهنما: یک خط، اسکرول افقی (در موبایل طولانی نمی‌شود و ظاهر را به‌هم نمی‌زند)
  woocommerce_breadcrumb(array(
      'delimiter'   => '',
      'wrap_before' => '<nav class="nsp-crumbs" aria-label="مسیر صفحه"><div class="nsp-crumbs__in">',
      'wrap_after'  => '</div></nav>',
      'before'      => '<span class="nsp-crumb">',
      'after'       => '</span>',
  ));
  ?>
  <div class="nsp-top">
    <div class="nsp-media">
      <?php if ($discount > 0 || ($product->is_on_sale() && !$discount)) : ?>
        <div class="nsp-badges"><span class="nsp-badge"><?php echo $discount > 0 ? esc_html(($product->is_type('variable') ? 'تا ' : '') . $discount . '٪ تخفیف') : 'فروش ویژه'; ?></span></div>
      <?php endif; ?>
      <div class="nsp-tools">
        <button type="button" class="nsp-icon-btn nsp-share" aria-label="کپی لینک محصول" title="اشتراک‌گذاری">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <circle cx="18" cy="5" r="2.6" stroke="currentColor" stroke-width="1.8"/>
            <circle cx="6" cy="12" r="2.6" stroke="currentColor" stroke-width="1.8"/>
            <circle cx="18" cy="19" r="2.6" stroke="currentColor" stroke-width="1.8"/>
            <path d="M8.3 10.8l7.4-4.3M8.3 13.2l7.4 4.3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
          </svg>
        </button>
        <span class="nsp-copied" role="status" aria-live="polite"></span>
      </div>
      <?php ns_custom_swiper_gallery(); ?>
    </div>

    <div class="nsp-info">
      <div class="nsp-cats"><?php echo wc_get_product_category_list($pid, '، '); ?></div>
      <h1><?php the_title(); ?></h1>
      <div class="nsp-meta-row">
        <?php if ($product->get_rating_count()) : ?>
          <a class="nsp-rating" href="#nsp-reviews"><span class="nsp-rating__star" aria-hidden="true">★</span> <?php echo esc_html(number_format_i18n($product->get_average_rating(), 1)); ?>
            <small><?php echo esc_html(number_format_i18n($review_count)); ?> دیدگاه</small></a>
        <?php endif; ?>
        <?php woocommerce_template_single_meta(); // کد محصول ?>
      </div>
      <div class="nsp-swatches"></div>
      <?php if ($attrs) : ?>
        <h2>ویژگی‌ها</h2>
        <ul class="nsp-features">
          <?php foreach (array_slice($attrs, 0, 6) as $a) :
              $val = $a->is_taxonomy() ? wc_get_product_terms($pid, $a->get_name(), array('fields' => 'names')) : $a->get_options(); ?>
            <li><span><?php echo esc_html(wc_attribute_label($a->get_name())); ?></span><b><?php echo esc_html(implode('، ', $val)); ?></b></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
      <div class="nsp-excerpt"><?php woocommerce_template_single_excerpt(); ?></div>
    </div>

    <aside class="nsp-buy" id="nsp-buy">
      <ul class="nsp-trust">
        <li>ضمانت اصالت و سلامت کالا</li>
      </ul>
      <div class="nsp-price">
        <div class="nsp-price__row">
          <span class="nsp-off" <?php echo $discount > 0 ? '' : 'hidden'; ?>><?php echo $discount > 0 ? esc_html($discount . '٪') : ''; ?></span>
          <div class="nsp-price__amount"><?php woocommerce_template_single_price(); ?></div>
        </div>
      </div>
      <?php if ($low_stock) : ?>
        <p class="nsp-low">فقط <?php echo esc_html(number_format_i18n($low_stock)); ?> عدد در انبار باقی مانده</p>
      <?php endif; ?>
      <?php woocommerce_template_single_add_to_cart(); ?>
      <div class="nsp-incart" hidden>
        <span><b>در سبد خرید شماست</b> <span class="nsp-incart__n"></span></span>
        <a href="<?php echo esc_url(wc_get_cart_url()); ?>">مشاهده سبد خرید</a>
      </div>
      <?php if ($purchasable && function_exists('ns_render_installments')) { ns_render_installments($product); } ?>
      <?php do_action('woocommerce_single_product_summary'); // افزونه‌ها و Schema محصول ?>
      <ul class="nsp-trust">
        <li>ارسال با پست پیشتاز به سراسر ایران، معمولاً ۲ تا ۴ روز کاری</li>
        <li>تعویض یا بازگشت کالای دارای ایراد تا ۱۴ روز</li>
      </ul>
    </aside>
  </div>

  <?php /* ====== بخش‌ها زیر هم (مثل دیجی‌کالا) با نوار ناوبری چسبان ====== */ ?>
  <nav class="nsp-nav" aria-label="بخش‌های صفحه محصول">
    <div class="nsp-nav__in">
      <a href="#nsp-desc" class="is-active">معرفی</a>
      <?php if ($has_specs) : ?><a href="#nsp-specs">مشخصات</a><?php endif; ?>
      <?php if ($reviews_on) : ?><a href="#nsp-reviews">دیدگاه‌ها<?php echo $review_count ? ' <small>(' . esc_html(number_format_i18n($review_count)) . ')</small>' : ''; ?></a><?php endif; ?>
    </div>
  </nav>

  <section class="nsp-sec" id="nsp-desc">
    <h2>معرفی محصول</h2>
    <div class="nsp-clamp" data-limit="360"><?php the_content(); ?></div>
    <?php if ($tags) : ?>
      <div class="nsp-tags">
        <span class="nsp-tags__label">برچسب‌ها:</span>
        <ul class="nsp-tags__list">
          <?php foreach ($tags as $i => $t) : ?>
            <li class="nsp-tag<?php echo $i >= $tag_limit ? ' nsp-tag--extra' : ''; ?>"><a href="<?php echo esc_url(get_term_link($t)); ?>" rel="tag"><?php echo esc_html($t->name); ?></a></li>
          <?php endforeach; ?>
        </ul>
        <?php if (count($tags) > $tag_limit) : ?>
          <button type="button" class="nsp-tags__more" aria-expanded="false" data-more="نمایش همه (<?php echo esc_attr(number_format_i18n(count($tags))); ?>)" data-less="نمایش کمتر">نمایش همه (<?php echo esc_html(number_format_i18n(count($tags))); ?>)</button>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </section>

  <?php if ($has_specs) : ?>
    <section class="nsp-sec" id="nsp-specs">
      <h2>مشخصات</h2>
      <?php wc_display_product_attributes($product); ?>
    </section>
  <?php endif; ?>

  <?php if ($reviews_on) :
      $avg      = (float) $product->get_average_rating();
      $counts   = $product->get_rating_counts();
      $total    = array_sum($counts);
      $star_pct = $total ? max(0, min(100, round($avg / 5 * 100))) : 0;
  ?>
    <section class="nsp-sec nsp-reviews" id="nsp-reviews">
      <h2>دیدگاه کاربران</h2>
      <div class="nsp-rv">
        <aside class="nsp-rv__sum">
          <?php if ($total) : ?>
            <div class="nsp-rv__avg"><b><?php echo esc_html(number_format_i18n($avg, 1)); ?></b><small>از ۵</small></div>
            <span class="nsp-stars" style="--p:<?php echo (int) $star_pct; ?>%" aria-hidden="true">★★★★★</span>
            <p class="nsp-rv__count"><?php echo esc_html(number_format_i18n($total)); ?> امتیاز</p>
            <ul class="nsp-rv__bars">
              <?php for ($s = 5; $s >= 1; $s--) :
                  $c = isset($counts[$s]) ? (int) $counts[$s] : 0;
                  $w = $total ? round($c / $total * 100) : 0; ?>
                <li><span><?php echo esc_html(number_format_i18n($s)); ?> ★</span><i style="--w:<?php echo (int) $w; ?>%"></i><b><?php echo esc_html(number_format_i18n($c)); ?></b></li>
              <?php endfor; ?>
            </ul>
          <?php else : ?>
            <p class="nsp-rv__empty">هنوز دیدگاهی ثبت نشده است. اولین نفر باشید و تجربهٔ خود را بنویسید.</p>
          <?php endif; ?>
          <button type="button" class="nsp-btn nsp-btn--ghost nsp-rv__write" aria-controls="review_form_wrapper">ثبت دیدگاه شما</button>
        </aside>
        <div class="nsp-rv__list"><?php comments_template(); ?></div>
      </div>
    </section>
  <?php endif; ?>

  <?php woocommerce_upsell_display(8, 8);
  woocommerce_related_products(array('posts_per_page' => 8, 'columns' => 8)); ?>

  <?php if ($purchasable && $product->is_type(array('simple', 'variable'))) : ?>
    <?php // نوار خرید موبایل: افزودن ← تغییر به شمارنده (مثل دیجی‌کالا) ?>
    <div class="nsp-bar" id="nsp-bar">
      <div class="nsp-bar__act">
        <button type="button" class="nsp-btn nsp-btn--primary nsp-bar__add">افزودن به سبد خرید</button>
        <div class="nsp-bar__qty" hidden>
          <div class="nsp-stepper" role="group" aria-label="تعداد در سبد خرید">
            <button type="button" class="nsp-bar__plus" aria-label="افزایش تعداد">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg>
            </button>
            <output class="nsp-bar__val" aria-live="polite">1</output>
            <button type="button" class="nsp-bar__minus" aria-label="کاهش تعداد">
              <svg class="nsp-ico-minus" width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg>
              <svg class="nsp-ico-trash" width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 002 2h6a2 2 0 002-2l1-12M9 7V4h6v3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
          </div>
          <a class="nsp-bar__cart" href="<?php echo esc_url(wc_get_cart_url()); ?>"><b>در سبد خرید شماست</b><small>مشاهده سبد خرید</small></a>
        </div>
      </div>
      <div class="nsp-bar__price"><div class="nsp-bar__amount"><?php echo $product->get_price_html(); ?></div></div>
    </div>
  <?php endif; ?>

  <?php // نمای بزرگ تصویر: دکمهٔ ضربدر واضح، ورق‌زدن و بستن با کلیک روی پس‌زمینه ?>
  <dialog class="nsp-lb" aria-label="نمایش بزرگ تصویر">
    <button type="button" class="nsp-lb__close" aria-label="بستن"><?php echo $icon_x; ?></button>
    <span class="nsp-lb__count" aria-live="polite"></span>
    <button type="button" class="nsp-lb__nav nsp-lb__prev" aria-label="تصویر قبلی"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M9 5l7 7-7 7" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
    <div class="nsp-lb__stage"><img alt=""></div>
    <button type="button" class="nsp-lb__nav nsp-lb__next" aria-label="تصویر بعدی"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M15 5l-7 7 7 7" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
  </dialog>
</div>
<?php do_action('woocommerce_after_single_product'); ?>
