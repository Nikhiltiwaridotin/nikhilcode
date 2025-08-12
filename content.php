<?php
/**
 * Template part for displaying posts
 *
 * @package Bhartiya_Krishi_Foundation
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class('blog-post'); ?>>
    <?php if (has_post_thumbnail()) : ?>
    <div class="blog-image">
        <a href="<?php the_permalink(); ?>">
            <?php the_post_thumbnail('medium_large'); ?>
        </a>
    </div>
    <?php endif; ?>

    <div class="blog-content">
        <div class="blog-meta">
            <span><i class="far fa-calendar-alt"></i> <?php echo get_the_date(); ?></span>
            <span><i class="far fa-user"></i> <?php the_author(); ?></span>
            <?php if (has_category()) : ?>
            <span><i class="far fa-folder-open"></i> <?php the_category(', '); ?></span>
            <?php endif; ?>
        </div>

        <header class="entry-header">
            <?php
            the_title('<h3 class="entry-title"><a href="' . esc_url(get_permalink()) . '" rel="bookmark">', '</a></h3>');
            ?>
        </header><!-- .entry-header -->

        <div class="blog-excerpt">
            <?php the_excerpt(); ?>
        </div>

        <a href="<?php the_permalink(); ?>" class="btn"><?php esc_html_e('Read More', 'bhartiya-krishi'); ?></a>
    </div>
</article><!-- #post-<?php the_ID(); ?> -->