<?php
/**
 * Template part for displaying single posts
 *
 * @package Bhartiya_Krishi_Foundation
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class('single-post'); ?>>
    <header class="post-header">
        <?php the_title('<h1 class="entry-title">', '</h1>'); ?>

        <div class="post-meta">
            <span><i class="far fa-calendar-alt"></i> <?php echo get_the_date(); ?></span>
            <span><i class="far fa-user"></i> <?php the_author(); ?></span>
            <?php if (has_category()) : ?>
            <span><i class="far fa-folder-open"></i> <?php the_category(', '); ?></span>
            <?php endif; ?>
        </div>
    </header><!-- .post-header -->

    <?php if (has_post_thumbnail()) : ?>
    <div class="post-thumbnail">
        <?php the_post_thumbnail('large'); ?>
    </div>
    <?php endif; ?>

    <div class="post-content">
        <?php
        the_content(
            sprintf(
                wp_kses(
                    /* translators: %s: Name of current post. Only visible to screen readers */
                    __('Continue reading<span class="screen-reader-text"> "%s"</span>', 'bhartiya-krishi'),
                    array(
                        'span' => array(
                            'class' => array(),
                        ),
                    )
                ),
                wp_kses_post(get_the_title())
            )
        );

        wp_link_pages(
            array(
                'before' => '<div class="page-links">' . esc_html__('Pages:', 'bhartiya-krishi'),
                'after'  => '</div>',
            )
        );
        ?>
    </div><!-- .post-content -->

    <footer class="post-footer">
        <?php if (has_tag()) : ?>
        <div class="post-tags">
            <?php the_tags('<span>' . esc_html__('Tags:', 'bhartiya-krishi') . '</span> ', ', '); ?>
        </div>
        <?php endif; ?>
    </footer><!-- .post-footer -->
</article><!-- #post-<?php the_ID(); ?> -->