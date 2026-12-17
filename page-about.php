<?php
/*
Template Name: درباره ما | نسیم استایل
*/
get_header();

$page_url = get_permalink();
$logo_url = get_stylesheet_directory_uri() . '/assets/icons/logo.jpg';
$shop_url = wc_get_page_permalink( 'shop' );

// دسته‌بندی‌ها
$product_categories = array();
if ( taxonomy_exists( 'product_cat' ) ) {
    $terms = get_terms( array(
        'taxonomy'   => 'product_cat',
        'hide_empty' => true,
        'parent'     => 0,
        'orderby'    => 'count',
        'order'      => 'DESC',
        'number'     => 8,
        'exclude'    => array( get_option( 'default_product_cat' ) ),
    ) );
    if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
        $product_categories = $terms;
    }
}

$stats = array(
    array( 'num' => '۸+',  'label' => 'سال تجربه' ),
    array( 'num' => '۱۲K+', 'label' => 'مشتری راضی' ),
    array( 'num' => '۳۱',   'label' => 'استان تحت پوشش' ),
    array( 'num' => '۹۸٪',  'label' => 'رضایت خرید' ),
);

$features = array(
    array( '۸+ سال تجربه',    'از فروشگاه فیزیکی تا آنلاین' ),
    array( 'قیمت اقتصادی',    'خرید مقرون‌به‌صرفه' ),
    array( 'ضمانت اصالت',     'سلامت و کیفیت کالا' ),
    array( '۱۴ روز تعویض',    'کالای معیوب بازگردانده می‌شود' ),
    array( 'پشتیبانی واقعی',  'قبل و بعد از خرید' ),
    array( 'پرداخت امن',      'درگاه بانکی معتبر' ),
);
?>

<?php if ( ! defined('WPSEO_VERSION') && ! class_exists('RankMath') ) : ?>
<meta name="description" content="درباره نسیم استایل | ۸+ سال تجربه در عرضه پوشاک زنانه، مردانه و بچگانه با قیمت اقتصادی، ضمانت اصالت و ارسال به سراسر ایران. داستان ما را بخوانید.">
<meta property="og:type" content="website">
<meta property="og:title" content="درباره نسیم استایل | فروشگاه پوشاک زنانه و مردانه">
<meta property="og:description" content="۸+ سال تجربه، ضمانت اصالت، ارسال به سراسر ایران.">
<meta property="og:image" content="<?php echo esc_url( $logo_url ); ?>">
<meta property="og:locale" content="fa_IR">
<?php endif; ?>

<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@graph": [
        <?php if ( ! class_exists('RankMath') ) : ?>
        {
            "@type": "Organization",
            "@id": "<?php echo esc_url( home_url('/') ); ?>#organization",
            "name": "نسیم استایل",
            "url": "<?php echo esc_url( home_url('/') ); ?>",
            "logo": "<?php echo esc_url( $logo_url ); ?>",
            "description": "فروشگاه آنلاین پوشاک زنانه، مردانه و بچگانه با ۸ سال تجربه",
            "areaServed": "IR",
            "contactPoint": { "@type": "ContactPoint", "contactType": "customer service", "availableLanguage": "Persian" }
        },
        <?php endif; ?>
        {
            "@type": "AboutPage",
            "@id": "<?php echo esc_url( $page_url ); ?>#aboutpage",
            "url": "<?php echo esc_url( $page_url ); ?>",
            "name": "درباره نسیم استایل",
            "inLanguage": "fa-IR",
            "isPartOf": { "@id": "<?php echo esc_url( home_url('/') ); ?>#organization" }
        },
        <?php if ( ! class_exists('RankMath') ) : ?>
        {
            "@type": "BreadcrumbList",
            "itemListElement": [
                { "@type": "ListItem", "position": 1, "name": "خانه", "item": "<?php echo esc_url( home_url('/') ); ?>" },
                { "@type": "ListItem", "position": 2, "name": "درباره ما", "item": "<?php echo esc_url( $page_url ); ?>" }
            ]
        },
        <?php endif; ?>
        {
            "@type": "FAQPage",
            "mainEntity": [
                { "@type": "Question", "name": "نسیم استایل چه محصولاتی دارد؟", "acceptedAnswer": { "@type": "Answer", "text": "پوشاک زنانه، مردانه و بچگانه شامل مانتو، شومیز، شلوار، لباس زیر، لباس راحتی و اکسسوری." } },
                { "@type": "Question", "name": "آیا امکان تعویض کالا وجود دارد؟", "acceptedAnswer": { "@type": "Answer", "text": "بله، تا ۱۴ روز پس از خرید در صورت وجود ایراد، کالا تعویض یا بازگردانده می‌شود." } },
                { "@type": "Question", "name": "ارسال به کجاها انجام می‌شود؟", "acceptedAnswer": { "@type": "Answer", "text": "با پست پیشتاز به سراسر ایران ارسال داریم و بسته‌ها معمولاً ۲ تا ۴ روز کاری می‌رسند." } }
            ]
        }
    ]
}
</script>

<article class="ns-about">

    <!-- ═══ HERO ═══ -->
    <section class="ns-about-hero">
        <div class="ns-about-hero-inner">
            <span class="ns-about-hero-badge">درباره نسیم استایل</span>
            <h1>۸ سال همراهی،<br><em>یک اعتماد ماندگار</em></h1>
            <p class="ns-about-hero-sub">
                پوشاک زنانه، مردانه و بچگانه با قیمت اقتصادی
                و ضمانت اصالت — به سراسر ایران
            </p>
            <a href="#ns-about-categories" class="ns-about-hero-cta">
                <span>مشاهده محصولات</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
            </a>
        </div>
    </section>

    <div class="ns-about-wrap">

        <!-- ═══ STATS ═══ -->
        <section class="ns-about-stats reveal" aria-label="آمار نسیم استایل">
            <?php foreach ( $stats as $s ) : ?>
                <div class="ns-about-stat">
                    <strong><?php echo esc_html( $s['num'] ); ?></strong>
                    <span><?php echo esc_html( $s['label'] ); ?></span>
                </div>
            <?php endforeach; ?>
        </section>

        <!-- ═══ STORY — تایم‌لاین ═══ -->
        <section class="ns-about-story reveal">
            <header class="ns-about-head">
                <h2>داستان ما</h2>
                <span class="ns-about-head-deco" aria-hidden="true">❋</span>
            </header>
            <ol class="ns-about-timeline">
                <li>
                    <span class="ns-about-tl-year">۱۳۹۵</span>
                    <div class="ns-about-tl-body">
                        <h3>شروع از پاکدشت</h3>
                        <p>فعالیت با یک فروشگاه فیزیکی کوچک آغاز شد؛ جایی که پایه اعتماد با مشتری‌ها شکل گرفت.</p>
                    </div>
                </li>
                <li>
                    <span class="ns-about-tl-year">۱۳۹۹</span>
                    <div class="ns-about-tl-body">
                        <h3>گام به دنیای آنلاین</h3>
                        <p>با گسترش خریدهای اینترنتی، فروشگاه آنلاین راه‌اندازی شد تا محدودیت جغرافیایی مانع خرید نباشد.</p>
                    </div>
                </li>
                <li>
                    <span class="ns-about-tl-year">امروز</span>
                    <div class="ns-about-tl-body">
                        <h3>همراه در سراسر ایران</h3>
                        <p>همان تجربه حضوری، با امکانات آنلاین؛ ارسال به ۳۱ استان و پشتیبانی واقعی قبل و بعد از خرید.</p>
                    </div>
                </li>
            </ol>
        </section>

        <!-- ═══ CATEGORIES — بدون آیکون، عدد واترمارک ═══ -->
        <?php if ( ! empty( $product_categories ) ) : ?>
        <section class="ns-about-cats" id="ns-about-categories">
            <header class="ns-about-head reveal">
                <h2>دسته‌بندی محصولات</h2>
                <a href="<?php echo esc_url( $shop_url ); ?>" class="ns-about-see-all">
                    همه
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                </a>
            </header>
            <div class="ns-about-cats-scroll">
                <?php foreach ( $product_categories as $cat ) :
                    $link = get_term_link( $cat );
                ?>
                <a href="<?php echo esc_url( $link ); ?>" class="ns-about-cat reveal">
                    <span class="ns-about-cat-watermark" aria-hidden="true"><?php echo number_format_i18n( $cat->count ); ?></span>
                    <h3><?php echo esc_html( $cat->name ); ?></h3>
                    <span class="ns-about-cat-count"><?php echo number_format_i18n( $cat->count ); ?> محصول</span>
                    <span class="ns-about-cat-arrow" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                    </span>
                </a>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

        <!-- ═══ FEATURES ═══ -->
        <section class="ns-about-features">
            <header class="ns-about-head reveal">
                <h2>چرا نسیم استایل؟</h2>
            </header>
            <div class="ns-about-features-grid">
                <?php foreach ( $features as $f ) : ?>
                <div class="ns-about-feature reveal">
                    <span class="ns-about-feature-index" aria-hidden="true"></span>
                    <h3><?php echo esc_html( $f[0] ); ?></h3>
                    <p><?php echo esc_html( $f[1] ); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- ═══ FAQ ═══ -->
        <section class="ns-about-faq reveal">
            <header class="ns-about-head">
                <h2>سوالات پرتکرار</h2>
            </header>
            <details class="ns-about-faq-item">
                <summary>نسیم استایل چه محصولاتی دارد؟<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg></summary>
                <p>پوشاک زنانه، مردانه و بچگانه شامل مانتو، شومیز، شلوار، لباس زیر، لباس راحتی و اکسسوری.</p>
            </details>
            <details class="ns-about-faq-item">
                <summary>آیا امکان تعویض کالا وجود دارد؟<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg></summary>
                <p>بله، تا ۱۴ روز پس از خرید در صورت وجود ایراد، کالا تعویض یا بازگردانده می‌شود.</p>
            </details>
            <details class="ns-about-faq-item">
                <summary>ارسال به کجاها انجام می‌شود؟<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg></summary>
                <p>با پست پیشتاز به سراسر ایران ارسال داریم و بسته‌ها معمولاً ۲ تا ۴ روز کاری می‌رسند.</p>
            </details>
        </section>

        <!-- ═══ CLOSING CTA ═══ -->
        <section class="ns-about-closing reveal">
            <p>نسیم استایل؛ انتخاب اقتصادی، خرید آسان، اعتماد ماندگار</p>
            <a href="<?php echo esc_url( $shop_url ); ?>" class="ns-about-hero-cta">
                <span>شروع خرید</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
            </a>
        </section>

    </div>
</article>

<script>
(function () {
    var items = document.querySelectorAll('.ns-about .reveal');
    if (!('IntersectionObserver' in window)) {
        items.forEach(function (el) { el.classList.add('is-visible'); });
        return;
    }
    var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (e) {
            if (e.isIntersecting) { e.target.classList.add('is-visible'); io.unobserve(e.target); }
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    items.forEach(function (el) { io.observe(el); });
})();
</script>

<?php get_footer(); ?>