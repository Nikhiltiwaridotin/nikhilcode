<?php
/**
 * Custom template tags for this theme
 *
 * @package Bhartiya_Krishi_Foundation
 */

if ( ! function_exists( 'bhartiya_krishi_posted_on' ) ) :
    /**
     * Prints HTML with meta information for the current post-date/time.
     */
    function bhartiya_krishi_posted_on() {
        $time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';
        if ( get_the_time( 'U' ) !== get_the_modified_time( 'U' ) ) {
            $time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time><time class="updated" datetime="%3$s">%4$s</time>';
        }

        $time_string = sprintf( $time_string,
            esc_attr( get_the_date( DATE_W3C ) ),
            esc_html( get_the_date() ),
            esc_attr( get_the_modified_date( DATE_W3C ) ),
            esc_html( get_the_modified_date() )
        );

        $posted_on = sprintf(
            /* translators: %s: post date. */
            esc_html_x( 'Posted on %s', 'post date', 'bhartiya-krishi' ),
            '<a href="' . esc_url( get_permalink() ) . '" rel="bookmark">' . $time_string . '</a>'
        );

        echo '<span class="posted-on">' . $posted_on . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

    }
endif;

if ( ! function_exists( 'bhartiya_krishi_posted_by' ) ) :
    /**
     * Prints HTML with meta information for the current author.
     */
    function bhartiya_krishi_posted_by() {
        $byline = sprintf(
            /* translators: %s: post author. */
            esc_html_x( 'by %s', 'post author', 'bhartiya-krishi' ),
            '<span class="author vcard"><a class="url fn n" href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a></span>'
        );

        echo '<span class="byline"> ' . $byline . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

    }
endif;

if ( ! function_exists( 'bhartiya_krishi_entry_footer' ) ) :
    /**
     * Prints HTML with meta information for the categories, tags and comments.
     */
    function bhartiya_krishi_entry_footer() {
        // Hide category and tag text for pages.
        if ( 'post' === get_post_type() ) {
            /* translators: used between list items, there is a space after the comma */
            $categories_list = get_the_category_list( esc_html__( ', ', 'bhartiya-krishi' ) );
            if ( $categories_list ) {
                /* translators: 1: list of categories. */
                printf( '<span class="cat-links">' . esc_html__( 'Posted in %1$s', 'bhartiya-krishi' ) . '</span>', $categories_list ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
            }

            /* translators: used between list items, there is a space after the comma */
            $tags_list = get_the_tag_list( '', esc_html_x( ', ', 'list item separator', 'bhartiya-krishi' ) );
            if ( $tags_list ) {
                /* translators: 1: list of tags. */
                printf( '<span class="tags-links">' . esc_html__( 'Tagged %1$s', 'bhartiya-krishi' ) . '</span>', $tags_list ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
            }
        }

        if ( ! is_single() && ! post_password_required() && ( comments_open() || get_comments_number() ) ) {
            echo '<span class="comments-link">';
            comments_popup_link(
                sprintf(
                    wp_kses(
                        /* translators: %s: post title */
                        __( 'Leave a Comment<span class="screen-reader-text"> on %s</span>', 'bhartiya-krishi' ),
                        array(
                            'span' => array(
                                'class' => array(),
                            ),
                        )
                    ),
                    wp_kses_post( get_the_title() )
                )
            );
            echo '</span>';
        }

        edit_post_link(
            sprintf(
                wp_kses(
                    /* translators: %s: Name of current post. Only visible to screen readers */
                    __( 'Edit <span class="screen-reader-text">%s</span>', 'bhartiya-krishi' ),
                    array(
                        'span' => array(
                            'class' => array(),
                        ),
                    )
                ),
                wp_kses_post( get_the_title() )
            ),
            '<span class="edit-link">',
            '</span>'
        );
    }
endif;

if ( ! function_exists( 'bhartiya_krishi_post_thumbnail' ) ) :
    /**
     * Displays an optional post thumbnail.
     *
     * Wraps the post thumbnail in an anchor element on index views, or a div
     * element when on single views.
     */
    function bhartiya_krishi_post_thumbnail() {
        if ( post_password_required() || is_attachment() || ! has_post_thumbnail() ) {
            return;
        }

        if ( is_singular() ) :
            ?>

            <div class="post-thumbnail">
                <?php the_post_thumbnail('large', array('class' => 'img-fluid')); ?>
            </div><!-- .post-thumbnail -->

        <?php else : ?>

            <a class="post-thumbnail" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
                <?php
                the_post_thumbnail( 'bhartiya-krishi-thumbnail', array(
                    'alt' => the_title_attribute( array(
                        'echo' => false,
                    ) ),
                    'class' => 'img-fluid',
                ) );
                ?>
            </a>

        <?php
        endif; // End is_singular().
    }
endif;

if ( ! function_exists( 'bhartiya_krishi_breadcrumbs' ) ) :
    /**
     * Display breadcrumbs for posts and pages
     */
    function bhartiya_krishi_breadcrumbs() {
        // Check if we should display breadcrumbs
        if ( is_front_page() ) {
            return;
        }

        // Get the post ID
        $post_id = get_queried_object_id();
        
        // Check if breadcrumbs are disabled for this post/page
        $hide_breadcrumbs = get_post_meta( $post_id, '_bhartiya_krishi_hide_breadcrumbs', true );
        if ( $hide_breadcrumbs ) {
            return;
        }
        
        echo '<div class="breadcrumbs">';
        echo '<div class="container">';
        
        echo '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'bhartiya-krishi' ) . '</a>';
        
        if ( is_category() || is_single() ) {
            echo '<span class="separator">&gt;</span>';
            
            if ( is_single() ) {
                $categories = get_the_category();
                if ( ! empty( $categories ) ) {
                    echo '<a href="' . esc_url( get_category_link( $categories[0]->term_id ) ) . '">' . esc_html( $categories[0]->name ) . '</a>';
                    echo '<span class="separator">&gt;</span>';
                }
                echo '<span class="current">' . get_the_title() . '</span>';
            } else {
                echo '<span class="current">' . single_cat_title( '', false ) . '</span>';
            }
        } elseif ( is_page() ) {
            echo '<span class="separator">&gt;</span>';
            
            $parent_id = wp_get_post_parent_id( get_the_ID() );
            if ( $parent_id ) {
                $breadcrumbs = array();
                while ( $parent_id ) {
                    $page = get_post( $parent_id );
                    $breadcrumbs[] = '<a href="' . get_permalink( $page->ID ) . '">' . get_the_title( $page->ID ) . '</a>';
                    $parent_id = wp_get_post_parent_id( $page->ID );
                }
                $breadcrumbs = array_reverse( $breadcrumbs );
                foreach ( $breadcrumbs as $crumb ) {
                    echo $crumb;
                    echo '<span class="separator">&gt;</span>';
                }
            }
            echo '<span class="current">' . get_the_title() . '</span>';
        } elseif ( is_search() ) {
            echo '<span class="separator">&gt;</span>';
            echo '<span class="current">' . esc_html__( 'Search results for', 'bhartiya-krishi' ) . ' "' . get_search_query() . '"</span>';
        } elseif ( is_404() ) {
            echo '<span class="separator">&gt;</span>';
            echo '<span class="current">' . esc_html__( 'Page not found', 'bhartiya-krishi' ) . '</span>';
        } elseif ( is_archive() ) {
            echo '<span class="separator">&gt;</span>';
            echo '<span class="current">' . get_the_archive_title() . '</span>';
        }
        
        echo '</div>';
        echo '</div>';
    }
endif;

if ( ! function_exists( 'bhartiya_krishi_pagination' ) ) :
    /**
     * Display pagination for archive pages
     */
    function bhartiya_krishi_pagination() {
        the_posts_pagination( array(
            'mid_size'  => 2,
            'prev_text' => '<i class="fas fa-angle-left"></i> ' . esc_html__( 'Previous', 'bhartiya-krishi' ),
            'next_text' => esc_html__( 'Next', 'bhartiya-krishi' ) . ' <i class="fas fa-angle-right"></i>',
            'screen_reader_text' => esc_html__( 'Posts navigation', 'bhartiya-krishi' ),
        ) );
    }
endif;

if ( ! function_exists( 'bhartiya_krishi_excerpt_more' ) ) :
    /**
     * Replaces the excerpt "[...]" with a "Read More" link
     */
    function bhartiya_krishi_excerpt_more( $more ) {
        if ( ! is_admin() ) {
            return '&hellip; <a class="read-more" href="' . esc_url( get_permalink( get_the_ID() ) ) . '">' . esc_html__( 'Read More', 'bhartiya-krishi' ) . ' <i class="fas fa-arrow-right"></i></a>';
        }
        return $more;
    }
endif;
add_filter( 'excerpt_more', 'bhartiya_krishi_excerpt_more' );

if ( ! function_exists( 'bhartiya_krishi_custom_excerpt_length' ) ) :
    /**
     * Filter the excerpt length
     */
    function bhartiya_krishi_custom_excerpt_length( $length ) {
        if ( ! is_admin() ) {
            return 25;
        }
        return $length;
    }
endif;
add_filter( 'excerpt_length', 'bhartiya_krishi_custom_excerpt_length', 999 );