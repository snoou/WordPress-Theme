<?php
/** نظرات مقاله */
defined('ABSPATH') || exit;
if (post_password_required()) return;
?>
<section id="comments" class="ns-comments">
    <?php if (have_comments()) : ?>
        <h2>نظرات (<?php echo esc_html(number_format_i18n(get_comments_number())); ?>)</h2>
        <ol><?php wp_list_comments(array('style' => 'ol', 'avatar_size' => 40, 'short_ping' => true)); ?></ol>
        <?php the_comments_pagination(); ?>
    <?php endif; ?>
    <?php comment_form(array('title_reply' => 'نظر شما', 'label_submit' => 'ثبت نظر', 'class_submit' => 'ns-btn')); ?>
</section>
