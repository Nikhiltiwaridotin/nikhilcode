<?php
/**
 * Functions which enhance the theme by hooking into WordPress
 *
 * @package Bhartiya_Krishi_Foundation
 */

/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 * @return array
 */
function bhartiya_krishi_body_classes( $classes ) {
    // Adds a class of hfeed to non-singular pages.
    if ( ! is_singular() ) {
        $classes[] = 'hfeed';
    }

    // Adds a class of no-sidebar when there is no sidebar present.
    if ( ! is_active_sidebar( 'sidebar-1' ) ) {
        $classes[] = 'no-sidebar';
    }

    // Add class if sticky header is enabled
    if ( get_theme_mod( 'sticky_header', true ) ) {
        $classes[] = 'has-sticky-header';
    }

    return $classes;
}
add_filter( 'body_class', 'bhartiya_krishi_body_classes' );

/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */
function bhartiya_krishi_pingback_header() {
    if ( is_singular() && pings_open() ) {
        printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
    }
}
add_action( 'wp_head', 'bhartiya_krishi_pingback_header' );

/**
 * Register meta boxes for page options
 */
function bhartiya_krishi_register_meta_boxes() {
    add_meta_box(
        'bhartiya-krishi-page-options',
        __( 'Page Options', 'bhartiya-krishi' ),
        'bhartiya_krishi_page_options_callback',
        'page',
        'side',
        'default'
    );
}
add_action( 'add_meta_boxes', 'bhartiya_krishi_register_meta_boxes' );

/**
 * Meta box display callback.
 *
 * @param WP_Post $post Current post object.
 */
function bhartiya_krishi_page_options_callback( $post ) {
    // Add nonce for security and authentication.
    wp_nonce_field( 'bhartiya_krishi_page_options_nonce_action', 'bhartiya_krishi_page_options_nonce' );

    // Retrieve an existing value from the database.
    $hide_title = get_post_meta( $post->ID, '_bhartiya_krishi_hide_title', true );
    $hide_breadcrumbs = get_post_meta( $post->ID, '_bhartiya_krishi_hide_breadcrumbs', true );

    // Set default values.
    if ( empty( $hide_title ) ) $hide_title = '';
    if ( empty( $hide_breadcrumbs ) ) $hide_breadcrumbs = '';

    // Form fields.
    echo '<div class="components-panel__row">';
    echo '<div class="components-base-control">';
    echo '<div class="components-base-control__field">';
    echo '<span class="components-checkbox-control__input-container">';
    echo '<input type="checkbox" id="bhartiya_krishi_hide_title" name="bhartiya_krishi_hide_title" value="1" class="components-checkbox-control__input" ' . checked( $hide_title, '1', false ) . ' />';
    echo '</span>';
    echo '<label for="bhartiya_krishi_hide_title">' . esc_html__( 'Hide Page Title', 'bhartiya-krishi' ) . '</label>';
    echo '</div>';
    echo '</div>';
    echo '</div>';

    echo '<div class="components-panel__row">';
    echo '<div class="components-base-control">';
    echo '<div class="components-base-control__field">';
    echo '<span class="components-checkbox-control__input-container">';
    echo '<input type="checkbox" id="bhartiya_krishi_hide_breadcrumbs" name="bhartiya_krishi_hide_breadcrumbs" value="1" class="components-checkbox-control__input" ' . checked( $hide_breadcrumbs, '1', false ) . ' />';
    echo '</span>';
    echo '<label for="bhartiya_krishi_hide_breadcrumbs">' . esc_html__( 'Hide Breadcrumbs', 'bhartiya-krishi' ) . '</label>';
    echo '</div>';
    echo '</div>';
    echo '</div>';
}

/**
 * Save meta box content.
 *
 * @param int $post_id Post ID
 */
function bhartiya_krishi_save_meta_box( $post_id ) {
    // Check if our nonce is set.
    if ( ! isset( $_POST['bhartiya_krishi_page_options_nonce'] ) ) {
        return $post_id;
    }

    $nonce = $_POST['bhartiya_krishi_page_options_nonce'];

    // Verify that the nonce is valid.
    if ( ! wp_verify_nonce( $nonce, 'bhartiya_krishi_page_options_nonce_action' ) ) {
        return $post_id;
    }

    // If this is an autosave, our form has not been submitted, so we don't want to do anything.
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return $post_id;
    }

    // Check the user's permissions.
    if ( 'page' == $_POST['post_type'] ) {
        if ( ! current_user_can( 'edit_page', $post_id ) ) {
            return $post_id;
        }
    } else {
        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return $post_id;
        }
    }

    // Sanitize user input.
    $hide_title = isset( $_POST['bhartiya_krishi_hide_title'] ) ? '1' : '';
    $hide_breadcrumbs = isset( $_POST['bhartiya_krishi_hide_breadcrumbs'] ) ? '1' : '';

    // Update the meta field in the database.
    update_post_meta( $post_id, '_bhartiya_krishi_hide_title', $hide_title );
    update_post_meta( $post_id, '_bhartiya_krishi_hide_breadcrumbs', $hide_breadcrumbs );
}
add_action( 'save_post', 'bhartiya_krishi_save_meta_box' );

/**
 * Add custom post classes
 */
function bhartiya_krishi_post_classes( $classes ) {
    if ( is_single() ) {
        $classes[] = 'single-post-content';
    } elseif ( is_page() ) {
        $classes[] = 'page-content';
    } else {
        $classes[] = 'post-item';
    }

    return $classes;
}
add_filter( 'post_class', 'bhartiya_krishi_post_classes' );

/**
 * Get social media links from customizer
 */
function bhartiya_krishi_get_social_links() {
    $social_links = array();
    $social_platforms = array(
        'facebook'  => array('icon' => 'fab fa-facebook-f', 'label' => __('Facebook', 'bhartiya-krishi')),
        'twitter'   => array('icon' => 'fab fa-twitter', 'label' => __('Twitter', 'bhartiya-krishi')),
        'instagram' => array('icon' => 'fab fa-instagram', 'label' => __('Instagram', 'bhartiya-krishi')),
        'youtube'   => array('icon' => 'fab fa-youtube', 'label' => __('YouTube', 'bhartiya-krishi')),
        'linkedin'  => array('icon' => 'fab fa-linkedin-in', 'label' => __('LinkedIn', 'bhartiya-krishi')),
        'whatsapp'  => array('icon' => 'fab fa-whatsapp', 'label' => __('WhatsApp', 'bhartiya-krishi')),
    );

    foreach ( $social_platforms as $platform => $data ) {
        $url = get_theme_mod( 'social_' . $platform, '#' );
        if ( $url && $url !== '#' ) {
            $social_links[$platform] = array(
                'url'   => $url,
                'icon'  => $data['icon'],
                'label' => $data['label'],
            );
        }
    }

    return $social_links;
}

/**
 * Display social media links
 */
function bhartiya_krishi_social_links() {
    $social_links = bhartiya_krishi_get_social_links();
    
    if ( empty( $social_links ) ) {
        return;
    }
    
    echo '<div class="social-links">';
    foreach ( $social_links as $platform => $data ) {
        echo '<a href="' . esc_url( $data['url'] ) . '" target="_blank" rel="noopener noreferrer" class="social-link ' . esc_attr( $platform ) . '" aria-label="' . esc_attr( $data['label'] ) . '">';
        echo '<i class="' . esc_attr( $data['icon'] ) . '" aria-hidden="true"></i>';
        echo '</a>';
    }
    echo '</div>';
}

/**
 * Check if page title should be displayed
 */
function bhartiya_krishi_show_page_title() {
    if ( is_page() ) {
        $hide_title = get_post_meta( get_the_ID(), '_bhartiya_krishi_hide_title', true );
        if ( $hide_title ) {
            return false;
        }
    }
    return true;
}