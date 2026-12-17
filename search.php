<?php
/** نتایج جست‌وجوی سایت (جست‌وجوی محصول از قالب ووکامرس استفاده می‌کند) */
defined('ABSPATH') || exit;
get_header();
?>
<main class="ns-content ns-content--wide">
    <h1>نتایج جست‌وجو برای «<?php echo esc_html(get_search_query(false)); ?>»</h1>
    <?php if (have_posts()) : ?>
        <div class="blog-grid">
            <?php while (have_posts()) : the_post(); ?>
                <article <?php post_class('blog-card'); ?>>
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="blog-card-image"><a href="<?php the_permalink(); ?>"><?php the_post_thumbnail('medium_large'); ?></a></div>
                    <?php endif; ?>
                    <div class="blog-card-content">
                        <h2 class="blog-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                        <div class="blog-excerpt"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 14)); ?></div>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>
        <?php the_posts_pagination(); ?>
    <?php else : ?>
        <p>نتیجه‌ای پیدا نشد. عبارت کوتاه‌تری را امتحان کنید یا محصولات فروشگاه را ببینید.</p>
        <a class="ns-content__btn" href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/')); ?>">مشاهده فروشگاه</a>
    <?php endif; ?>
</main>
<?php get_footer(); ?>
