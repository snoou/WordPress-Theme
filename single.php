<?php
/** نمایش تکی مقاله */
defined('ABSPATH') || exit;
get_header();
?>
<main class="ns-content">
    <?php while (have_posts()) : the_post(); ?>
        <article <?php post_class(); ?>>
            <h1><?php the_title(); ?></h1>
            <p class="ns-content__meta"><time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date()); ?></time></p>
            <?php if (has_post_thumbnail()) the_post_thumbnail('large'); ?>
            <?php the_content(); ?>
            <?php wp_link_pages(); ?>
        </article>
        <?php if (comments_open() || get_comments_number()) comments_template(); ?>
    <?php endwhile; ?>
</main>
<?php get_footer(); ?>
