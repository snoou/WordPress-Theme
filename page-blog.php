<?php
/*
Template Name: صفحه وبلاگ اختصاصی
*/
get_header(); 
?>

<main id="primary" class="site-main blog-page-wrapper">
    <div class="blog-container">
        
        <!-- هدر صفحه وبلاگ -->
        <header class="blog-page-header">
            <h1 class="blog-page-title">مجله <?php bloginfo('name'); ?></h1>
            <p class="blog-page-subtitle">جدیدترین مقالات، اخبار و مطالب خواندنی</p>
        </header>

        <?php
        $paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
        $args = array(
            'post_type'      => 'post',
            'posts_per_page' => 9,
            'paged'          => $paged
        );
        $blog_query = new WP_Query( $args );

        if ( $blog_query->have_posts() ) : ?>
            
            <div class="blog-grid">
                <?php while ( $blog_query->have_posts() ) : $blog_query->the_post(); ?>
                    
                    <article id="post-<?php the_ID(); ?>" <?php post_class('blog-card'); ?>>
                        
                        <!-- بخش تصویر -->
                        <div class="blog-card-image">
                            <a href="<?php the_permalink(); ?>">
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <?php the_post_thumbnail('medium_large'); ?>
                                <?php else: ?>
                                    <!-- تصویر پیش‌فرض در صورت نداشتن عکس -->
                                    <div class="no-image-placeholder"></div>
                                <?php endif; ?>
                            </a>
                            <!-- دسته‌بندی روی تصویر -->
                            <div class="blog-badge">
                                <?php the_category(', '); ?>
                            </div>
                        </div>

                        <!-- بخش محتوا -->
                        <div class="blog-card-content">
                            <div class="blog-meta">
                                <span class="meta-date">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                                    <?php echo get_the_date(); ?>
                                </span>
                                <span class="meta-author">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                    <?php the_author(); ?>
                                </span>
                            </div>

                            <h2 class="blog-title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h2>

                            <div class="blog-excerpt">
                                <?php echo wp_trim_words( get_the_excerpt(), 12, '...' ); ?>
                            </div>
                            
                            <a href="<?php the_permalink(); ?>" class="blog-read-more">
                                ادامه مطلب
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                            </a>
                        </div>
                    </article>

                <?php endwhile; ?>
            </div>

            <!-- صفحه بندی -->
            <div class="blog-pagination">
                <?php 
                echo paginate_links( array(
                    'total' => $blog_query->max_num_pages,
                    'current' => $paged,
                    'prev_text' => '<span class="nav-arrow">&laquo;</span> قبلی',
                    'next_text' => 'بعدی <span class="nav-arrow">&raquo;</span>',
                    'type' => 'list'
                ) ); 
                ?>
            </div>

        <?php else : ?>
            <div class="no-posts-found">
                <p>متأسفانه هنوز هیچ نوشته‌ای منتشر نشده است.</p>
            </div>
        <?php endif; 
        wp_reset_postdata(); 
        ?>
    </div>
</main>

<?php get_footer(); ?>