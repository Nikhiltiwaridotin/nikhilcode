<?php
/**
 * Theme setup functions
 *
 * @package Bhartiya_Krishi_Foundation
 */

/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
function bhartiya_krishi_setup() {
    /*
     * Make theme available for translation.
     * Translations can be filed in the /languages/ directory.
     */
    load_theme_textdomain( 'bhartiya-krishi', get_template_directory() . '/languages' );

    // Add default posts and comments RSS feed links to head.
    add_theme_support( 'automatic-feed-links' );

    /*
     * Let WordPress manage the document title.
     * By adding theme support, we declare that this theme does not use a
     * hard-coded <title> tag in the document head, and expect WordPress to
     * provide it for us.
     */
    add_theme_support( 'title-tag' );

    /*
     * Enable support for Post Thumbnails on posts and pages.
     *
     * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
     */
    add_theme_support( 'post-thumbnails' );

    // Custom image sizes
    add_image_size( 'bhartiya-krishi-featured', 1200, 600, true );
    add_image_size( 'bhartiya-krishi-thumbnail', 350, 250, true );
    add_image_size( 'bhartiya-krishi-initiative', 400, 300, true );

    // This theme uses wp_nav_menu() in two locations.
    register_nav_menus( array(
        'primary' => esc_html__( 'Primary Menu', 'bhartiya-krishi' ),
        'footer'  => esc_html__( 'Footer Menu', 'bhartiya-krishi' ),
    ) );

    /*
     * Switch default core markup for search form, comment form, and comments
     * to output valid HTML5.
     */
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ) );

    // Set up the WordPress core custom background feature.
    add_theme_support( 'custom-background', apply_filters( 'bhartiya_krishi_custom_background_args', array(
        'default-color' => 'f9f9f9',
        'default-image' => '',
    ) ) );

    // Add theme support for selective refresh for widgets.
    add_theme_support( 'customize-selective-refresh-widgets' );

    /**
     * Add support for core custom logo.
     *
     * @link https://codex.wordpress.org/Theme_Logo
     */
    add_theme_support( 'custom-logo', array(
        'height'      => 250,
        'width'       => 250,
        'flex-width'  => true,
        'flex-height' => true,
    ) );

    // Add support for editor styles
    add_theme_support( 'editor-styles' );

    // Add support for Block Styles
    add_theme_support( 'wp-block-styles' );

    // Add support for full and wide align images
    add_theme_support( 'align-wide' );

    // Add support for responsive embeds
    add_theme_support( 'responsive-embeds' );

    // Add support for custom color palette
    add_theme_support( 'editor-color-palette', array(
        array(
            'name'  => esc_html__( 'Primary Green', 'bhartiya-krishi' ),
            'slug'  => 'primary-green',
            'color' => '#4a7c59',
        ),
        array(
            'name'  => esc_html__( 'Secondary Brown', 'bhartiya-krishi' ),
            'slug'  => 'secondary-brown',
            'color' => '#8b5a2b',
        ),
        array(
            'name'  => esc_html__( 'Light Green', 'bhartiya-krishi' ),
            'slug'  => 'light-green',
            'color' => '#7fb98b',
        ),
        array(
            'name'  => esc_html__( 'Light Brown', 'bhartiya-krishi' ),
            'slug'  => 'light-brown',
            'color' => '#c49a6c',
        ),
        array(
            'name'  => esc_html__( 'White', 'bhartiya-krishi' ),
            'slug'  => 'white',
            'color' => '#ffffff',
        ),
        array(
            'name'  => esc_html__( 'Black', 'bhartiya-krishi' ),
            'slug'  => 'black',
            'color' => '#333333',
        ),
    ) );
}
add_action( 'after_setup_theme', 'bhartiya_krishi_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function bhartiya_krishi_content_width() {
    $GLOBALS['content_width'] = apply_filters( 'bhartiya_krishi_content_width', 1140 );
}
add_action( 'after_setup_theme', 'bhartiya_krishi_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function bhartiya_krishi_widgets_init() {
    register_sidebar( array(
        'name'          => esc_html__( 'Sidebar', 'bhartiya-krishi' ),
        'id'            => 'sidebar-1',
        'description'   => esc_html__( 'Add widgets here.', 'bhartiya-krishi' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ) );

    // Register donation sidebar
    register_sidebar( array(
        'name'          => esc_html__( 'Donation Sidebar', 'bhartiya-krishi' ),
        'id'            => 'sidebar-donation',
        'description'   => esc_html__( 'Add widgets for donation page sidebar here.', 'bhartiya-krishi' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ) );
    
    // Footer widget areas
    for ( $i = 1; $i <= 4; $i++ ) {
        register_sidebar( array(
            'name'          => sprintf( esc_html__( 'Footer %d', 'bhartiya-krishi' ), $i ),
            'id'            => 'footer-' . $i,
            'description'   => esc_html__( 'Add footer widgets here.', 'bhartiya-krishi' ),
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h3 class="widget-title">',
            'after_title'   => '</h3>',
        ) );
    }
}
add_action( 'widgets_init', 'bhartiya_krishi_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function bhartiya_krishi_scripts() {
    // Enqueue Google Fonts
    wp_enqueue_style( 'bhartiya-krishi-fonts', 'https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&family=Montserrat:wght@400;500;600;700&display=swap', array(), null );

    // Enqueue Font Awesome
    wp_enqueue_style( 'font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css', array(), '5.15.3' );

    // Main stylesheet
    wp_enqueue_style( 'bhartiya-krishi-style', get_stylesheet_uri(), array(), '1.0.0' );

    // Main JavaScript
    wp_enqueue_script( 'bhartiya-krishi-navigation', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), '1.0.0', true );
    
    // Enqueue donation script only on donation template
    if ( is_page_template( 'template-donation.php' ) ) {
        // Enqueue Slick Carousel for testimonials
        wp_enqueue_style( 'slick-carousel-css', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css', array(), '1.8.1' );
        wp_enqueue_style( 'slick-carousel-theme', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css', array(), '1.8.1' );
        wp_enqueue_script( 'slick-carousel-js', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js', array('jquery'), '1.8.1', true );
        
        // Enqueue donation script
        wp_enqueue_script( 'bhartiya-krishi-donation', get_template_directory_uri() . '/assets/js/donation.js', array('jquery', 'slick-carousel-js'), '1.0.0', true );
    }

    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'bhartiya_krishi_scripts' );

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';