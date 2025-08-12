<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @package Bhartiya_Krishi_Foundation
 */

get_header();
?>

<main id="primary" class="site-main">
    <div class="container">
        <div class="content-area">
            <div class="blog-section">
                <div class="section-title">
                    <h2><?php esc_html_e('Latest News & Updates', 'bhartiya-krishi'); ?></h2>
                </div>

                <div class="blog-grid">
                    <?php
                    if (have_posts()) :

                        /* Start the Loop */
                        while (have_posts()) :
                            the_post();

                            /*
                             * Include the Post-Type-specific template for the content.
                             * If you want to override this in a child theme, then include a file
                             * called content-___.php (where ___ is the Post Type name) and that will be used instead.
                             */
                            get_template_part('template-parts/content', get_post_type());

                        endwhile;

                        bhartiya_krishi_pagination();

                    else :

                        get_template_part('template-parts/content', 'none');

                    endif;
                    ?>
                </div><!-- .blog-grid -->
            </div><!-- .blog-section -->
        </div><!-- .content-area -->

        <?php get_sidebar(); ?>
    </div><!-- .container -->
</main><!-- #main -->

<?php
get_footer();