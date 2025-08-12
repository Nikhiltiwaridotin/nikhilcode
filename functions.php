<?php
/**
 * Bhartiya Krishi Foundation functions and definitions
 *
 * @package Bhartiya_Krishi_Foundation
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

// Define theme constants
define('BHARTIYA_KRISHI_VERSION', '1.0.0');
define('BHARTIYA_KRISHI_DIR', get_template_directory());
define('BHARTIYA_KRISHI_URI', get_template_directory_uri());

/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
function bhartiya_krishi_setup() {
    // Add default posts and comments RSS feed links to head
    add_theme_support('automatic-feed-links');

    // Let WordPress manage the document title
    add_theme_support('title-tag');

    // Enable support for Post Thumbnails on posts and pages
    add_theme_support('post-thumbnails');

    // Set post thumbnail size
    set_post_thumbnail_size(1200, 630, true);

    // Add custom image sizes
    add_image_size('bhartiya-krishi-featured', 800, 600, true);
    add_image_size('bhartiya-krishi-hero', 1920, 1080, true);

    // Register navigation menus
    register_nav_menus(array(
        'primary' => esc_html__('Primary Menu', 'bhartiya-krishi'),
        'footer'  => esc_html__('Footer Menu', 'bhartiya-krishi'),
    ));

    // Switch default core markup to output valid HTML5
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));

    // Set up the WordPress core custom background feature
    add_theme_support('custom-background', array(
        'default-color' => 'f9f9f9',
    ));

    // Add theme support for selective refresh for widgets
    add_theme_support('customize-selective-refresh-widgets');

    // Add support for custom logo
    add_theme_support('custom-logo', array(
        'height'      => 250,
        'width'       => 250,
        'flex-width'  => true,
        'flex-height' => true,
    ));

    // Add support for full and wide align images
    add_theme_support('align-wide');

    // Add support for responsive embeds
    add_theme_support('responsive-embeds');

    // Add support for custom color palette
    add_theme_support('editor-color-palette', array(
        array(
            'name'  => esc_html__('Primary', 'bhartiya-krishi'),
            'slug'  => 'primary',
            'color' => '#4a7c59',
        ),
        array(
            'name'  => esc_html__('Secondary', 'bhartiya-krishi'),
            'slug'  => 'secondary',
            'color' => '#2e5a3a',
        ),
        array(
            'name'  => esc_html__('Brown', 'bhartiya-krishi'),
            'slug'  => 'brown',
            'color' => '#8b5a2b',
        ),
        array(
            'name'  => esc_html__('Light Brown', 'bhartiya-krishi'),
            'slug'  => 'light-brown',
            'color' => '#a67c52',
        ),
        array(
            'name'  => esc_html__('Light', 'bhartiya-krishi'),
            'slug'  => 'light',
            'color' => '#f9f9f9',
        ),
        array(
            'name'  => esc_html__('Dark', 'bhartiya-krishi'),
            'slug'  => 'dark',
            'color' => '#333333',
        ),
    ));
}
add_action('after_setup_theme', 'bhartiya_krishi_setup');

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 */
function bhartiya_krishi_content_width() {
    $GLOBALS['content_width'] = apply_filters('bhartiya_krishi_content_width', 1200);
}
add_action('after_setup_theme', 'bhartiya_krishi_content_width', 0);

/**
 * Register widget areas.
 */
function bhartiya_krishi_widgets_init() {
    register_sidebar(array(
        'name'          => esc_html__('Sidebar', 'bhartiya-krishi'),
        'id'            => 'sidebar-1',
        'description'   => esc_html__('Add widgets here to appear in your sidebar.', 'bhartiya-krishi'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ));

    register_sidebar(array(
        'name'          => esc_html__('Footer 1', 'bhartiya-krishi'),
        'id'            => 'footer-1',
        'description'   => esc_html__('Add widgets here to appear in footer column 1.', 'bhartiya-krishi'),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ));

    register_sidebar(array(
        'name'          => esc_html__('Footer 2', 'bhartiya-krishi'),
        'id'            => 'footer-2',
        'description'   => esc_html__('Add widgets here to appear in footer column 2.', 'bhartiya-krishi'),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ));

    register_sidebar(array(
        'name'          => esc_html__('Footer 3', 'bhartiya-krishi'),
        'id'            => 'footer-3',
        'description'   => esc_html__('Add widgets here to appear in footer column 3.', 'bhartiya-krishi'),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ));

    register_sidebar(array(
        'name'          => esc_html__('Footer 4', 'bhartiya-krishi'),
        'id'            => 'footer-4',
        'description'   => esc_html__('Add widgets here to appear in footer column 4.', 'bhartiya-krishi'),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ));
}
add_action('widgets_init', 'bhartiya_krishi_widgets_init');

/**
 * Enqueue scripts and styles.
 */
function bhartiya_krishi_scripts() {
    // Enqueue Google Fonts
    wp_enqueue_style('bhartiya-krishi-fonts', 'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Open+Sans:wght@400;600&display=swap', array(), null);

    // Enqueue Font Awesome
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css', array(), '5.15.3');

    // Enqueue main stylesheet
    wp_enqueue_style('bhartiya-krishi-style', get_stylesheet_uri(), array(), BHARTIYA_KRISHI_VERSION);

    // Enqueue custom scripts
    wp_enqueue_script('bhartiya-krishi-navigation', BHARTIYA_KRISHI_URI . '/js/navigation.js', array('jquery'), BHARTIYA_KRISHI_VERSION, true);
    wp_enqueue_script('bhartiya-krishi-main', BHARTIYA_KRISHI_URI . '/js/main.js', array('jquery'), BHARTIYA_KRISHI_VERSION, true);

    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'bhartiya_krishi_scripts');

/**
 * Custom template tags for this theme.
 */
require BHARTIYA_KRISHI_DIR . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require BHARTIYA_KRISHI_DIR . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require BHARTIYA_KRISHI_DIR . '/inc/customizer.php';

/**
 * Custom post types and taxonomies.
 */
require BHARTIYA_KRISHI_DIR . '/inc/custom-post-types.php';

/**
 * Load Jetpack compatibility file.
 */
if (defined('JETPACK__VERSION')) {
    require BHARTIYA_KRISHI_DIR . '/inc/jetpack.php';
}

/**
 * Implement custom shortcodes.
 */
require BHARTIYA_KRISHI_DIR . '/inc/shortcodes.php';

/**
 * Custom Widgets.
 */
require BHARTIYA_KRISHI_DIR . '/inc/widgets.php';

/**
 * Custom Breadcrumbs.
 */
function bhartiya_krishi_breadcrumbs() {
    // Settings
    $separator          = '&gt;';
    $breadcrumbs_id     = 'breadcrumbs';
    $breadcrumbs_class  = 'breadcrumbs';
    $home_title         = esc_html__('Home', 'bhartiya-krishi');

    // Get the query & post information
    global $post, $wp_query;

    // Do not display on the homepage
    if (!is_front_page()) {
        echo '<div id="' . $breadcrumbs_id . '" class="' . $breadcrumbs_class . '">';
        echo '<div class="container">';

        // Home page
        echo '<a href="' . esc_url(home_url('/')) . '" title="' . $home_title . '">' . $home_title . '</a>';
        echo '<span class="separator">' . $separator . '</span>';

        if (is_home()) {
            // Blog page
            echo esc_html__('Blog', 'bhartiya-krishi');
        } elseif (is_category()) {
            // Category page
            echo esc_html__('Category: ', 'bhartiya-krishi') . single_cat_title('', false);
        } elseif (is_tax()) {
            // Taxonomy page
            $term = get_term_by('slug', get_query_var('term'), get_query_var('taxonomy'));
            echo esc_html__('Archive: ', 'bhartiya-krishi') . $term->name;
        } elseif (is_search()) {
            // Search page
            echo esc_html__('Search results for: ', 'bhartiya-krishi') . get_search_query();
        } elseif (is_day()) {
            // Day archive
            echo '<a href="' . esc_url(get_year_link(get_the_time('Y'))) . '">' . get_the_time('Y') . '</a>';
            echo '<span class="separator">' . $separator . '</span>';
            echo '<a href="' . esc_url(get_month_link(get_the_time('Y'), get_the_time('m'))) . '">' . get_the_time('F') . '</a>';
            echo '<span class="separator">' . $separator . '</span>';
            echo get_the_time('d');
        } elseif (is_month()) {
            // Month archive
            echo '<a href="' . esc_url(get_year_link(get_the_time('Y'))) . '">' . get_the_time('Y') . '</a>';
            echo '<span class="separator">' . $separator . '</span>';
            echo get_the_time('F');
        } elseif (is_year()) {
            // Year archive
            echo get_the_time('Y');
        } elseif (is_single() && !is_attachment()) {
            // Single post
            if (get_post_type() != 'post') {
                // Custom post type
                $post_type = get_post_type_object(get_post_type());
                echo '<a href="' . esc_url(get_post_type_archive_link(get_post_type())) . '">' . $post_type->labels->name . '</a>';
                echo '<span class="separator">' . $separator . '</span>';
                echo get_the_title();
            } else {
                // Standard post
                $category = get_the_category();
                if ($category) {
                    $category_display = '';
                    $category_link = '';
                    if (class_exists('WPSEO_Primary_Term')) {
                        $wpseo_primary_term = new WPSEO_Primary_Term('category', get_the_id());
                        $wpseo_primary_term = $wpseo_primary_term->get_primary_term();
                        if ($wpseo_primary_term) {
                            $category_display = get_term($wpseo_primary_term, 'category')->name;
                            $category_link = get_category_link($wpseo_primary_term);
                        } else {
                            $category_display = $category[0]->name;
                            $category_link = get_category_link($category[0]->term_id);
                        }
                    } else {
                        $category_display = $category[0]->name;
                        $category_link = get_category_link($category[0]->term_id);
                    }
                    echo '<a href="' . esc_url($category_link) . '">' . $category_display . '</a>';
                    echo '<span class="separator">' . $separator . '</span>';
                }
                echo get_the_title();
            }
        } elseif (is_attachment()) {
            // Attachment page
            $parent = get_post($post->post_parent);
            $cat = get_the_category($parent->ID);
            if ($cat) {
                $cat = $cat[0];
                echo get_category_parents($cat, true, ' ' . $separator . ' ');
                echo '<a href="' . esc_url(get_permalink($parent)) . '">' . $parent->post_title . '</a>';
                echo '<span class="separator">' . $separator . '</span>';
            }
            echo get_the_title();
        } elseif (is_page() && !$post->post_parent) {
            // Standard page (no parent)
            echo get_the_title();
        } elseif (is_page() && $post->post_parent) {
            // Child page
            $parent_id  = $post->post_parent;
            $breadcrumbs = array();
            while ($parent_id) {
                $page = get_post($parent_id);
                $breadcrumbs[] = '<a href="' . esc_url(get_permalink($page->ID)) . '">' . get_the_title($page->ID) . '</a>';
                $parent_id = $page->post_parent;
            }
            $breadcrumbs = array_reverse($breadcrumbs);
            foreach ($breadcrumbs as $crumb) {
                echo $crumb;
                echo '<span class="separator">' . $separator . '</span>';
            }
            echo get_the_title();
        } elseif (is_tag()) {
            // Tag page
            echo esc_html__('Tag: ', 'bhartiya-krishi') . single_tag_title('', false);
        } elseif (is_author()) {
            // Author page
            global $author;
            $userdata = get_userdata($author);
            echo esc_html__('Author: ', 'bhartiya-krishi') . $userdata->display_name;
        } elseif (is_404()) {
            // 404 page
            echo esc_html__('Error 404', 'bhartiya-krishi');
        } elseif (is_archive()) {
            // Archive page
            echo esc_html__('Archive', 'bhartiya-krishi');
        }

        echo '</div>';
        echo '</div>';
    }
}

/**
 * Pagination for archive, taxonomy, category, tag and search results pages
 */
function bhartiya_krishi_pagination() {
    global $wp_query;
    $big = 999999999; // Need an unlikely integer
    
    echo '<div class="pagination">';
    echo paginate_links(array(
        'base'      => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
        'format'    => '?paged=%#%',
        'current'   => max(1, get_query_var('paged')),
        'total'     => $wp_query->max_num_pages,
        'prev_text' => '<i class="fas fa-angle-left"></i>',
        'next_text' => '<i class="fas fa-angle-right"></i>',
    ));
    echo '</div>';
}

/**
 * Custom excerpt length
 */
function bhartiya_krishi_excerpt_length($length) {
    return 25;
}
add_filter('excerpt_length', 'bhartiya_krishi_excerpt_length');

/**
 * Custom excerpt more
 */
function bhartiya_krishi_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'bhartiya_krishi_excerpt_more');

/**
 * Add custom classes to body
 */
function bhartiya_krishi_body_classes($classes) {
    // Add a class if there is a custom header
    if (has_header_image()) {
        $classes[] = 'has-header-image';
    }

    // Add a class if sidebar is used
    if (is_active_sidebar('sidebar-1') && !is_page_template('page-templates/full-width.php')) {
        $classes[] = 'has-sidebar';
    } else {
        $classes[] = 'no-sidebar';
    }

    return $classes;
}
add_filter('body_class', 'bhartiya_krishi_body_classes');

/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */
function bhartiya_krishi_pingback_header() {
    if (is_singular() && pings_open()) {
        printf('<link rel="pingback" href="%s">', esc_url(get_bloginfo('pingback_url')));
    }
}
add_action('wp_head', 'bhartiya_krishi_pingback_header');

/**
 * Register Custom Navigation Walker
 */
function register_navwalker() {
    require_once BHARTIYA_KRISHI_DIR . '/inc/class-wp-bootstrap-navwalker.php';
}
add_action('after_setup_theme', 'register_navwalker');

/**
 * Add custom meta boxes
 */
function bhartiya_krishi_add_meta_boxes() {
    add_meta_box(
        'bhartiya_krishi_page_options',
        esc_html__('Page Options', 'bhartiya-krishi'),
        'bhartiya_krishi_page_options_callback',
        'page',
        'side',
        'default'
    );
}
add_action('add_meta_boxes', 'bhartiya_krishi_add_meta_boxes');

/**
 * Meta box callback function
 */
function bhartiya_krishi_page_options_callback($post) {
    // Add nonce for security
    wp_nonce_field('bhartiya_krishi_page_options_nonce', 'bhartiya_krishi_page_options_nonce');

    // Get the saved value
    $hide_title = get_post_meta($post->ID, '_bhartiya_krishi_hide_title', true);
    $hide_breadcrumbs = get_post_meta($post->ID, '_bhartiya_krishi_hide_breadcrumbs', true);

    // Output the field
    echo '<p>';
    echo '<label for="bhartiya_krishi_hide_title">';
    echo '<input type="checkbox" id="bhartiya_krishi_hide_title" name="bhartiya_krishi_hide_title" value="1" ' . checked($hide_title, 1, false) . ' />';
    echo esc_html__('Hide page title', 'bhartiya-krishi');
    echo '</label>';
    echo '</p>';

    echo '<p>';
    echo '<label for="bhartiya_krishi_hide_breadcrumbs">';
    echo '<input type="checkbox" id="bhartiya_krishi_hide_breadcrumbs" name="bhartiya_krishi_hide_breadcrumbs" value="1" ' . checked($hide_breadcrumbs, 1, false) . ' />';
    echo esc_html__('Hide breadcrumbs', 'bhartiya-krishi');
    echo '</label>';
    echo '</p>';
}

/**
 * Save meta box data
 */
function bhartiya_krishi_save_meta_box_data($post_id) {
    // Check if nonce is set
    if (!isset($_POST['bhartiya_krishi_page_options_nonce'])) {
        return;
    }

    // Verify that the nonce is valid
    if (!wp_verify_nonce($_POST['bhartiya_krishi_page_options_nonce'], 'bhartiya_krishi_page_options_nonce')) {
        return;
    }

    // If this is an autosave, our form has not been submitted, so we don't want to do anything
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    // Check the user's permissions
    if (isset($_POST['post_type']) && 'page' == $_POST['post_type']) {
        if (!current_user_can('edit_page', $post_id)) {
            return;
        }
    } else {
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }
    }

    // Save the hide title option
    if (isset($_POST['bhartiya_krishi_hide_title'])) {
        update_post_meta($post_id, '_bhartiya_krishi_hide_title', 1);
    } else {
        delete_post_meta($post_id, '_bhartiya_krishi_hide_title');
    }

    // Save the hide breadcrumbs option
    if (isset($_POST['bhartiya_krishi_hide_breadcrumbs'])) {
        update_post_meta($post_id, '_bhartiya_krishi_hide_breadcrumbs', 1);
    } else {
        delete_post_meta($post_id, '_bhartiya_krishi_hide_breadcrumbs');
    }
}
add_action('save_post', 'bhartiya_krishi_save_meta_box_data');

/**
 * Get page title visibility
 */
function bhartiya_krishi_is_title_hidden() {
    global $post;
    if (is_page() && isset($post->ID)) {
        return get_post_meta($post->ID, '_bhartiya_krishi_hide_title', true);
    }
    return false;
}

/**
 * Get breadcrumbs visibility
 */
function bhartiya_krishi_is_breadcrumbs_hidden() {
    global $post;
    if (is_page() && isset($post->ID)) {
        return get_post_meta($post->ID, '_bhartiya_krishi_hide_breadcrumbs', true);
    }
    return false;
}

/**
 * Add custom classes to the array of post classes.
 */
function bhartiya_krishi_post_classes($classes) {
    // Add a class if we're in the loop and it's a post
    if (is_singular() && in_the_loop() && is_main_query()) {
        $classes[] = 'entry';
    }

    return $classes;
}
add_filter('post_class', 'bhartiya_krishi_post_classes');

/**
 * Include additional theme files
 */

// Include theme setup functions
require get_template_directory() . '/inc/theme-setup.php';

// Include template tags
require get_template_directory() . '/inc/template-tags.php';

// Include template functions
require get_template_directory() . '/inc/template-functions.php';

// Include customizer options
require get_template_directory() . '/inc/customizer.php';

// Include custom widgets
require get_template_directory() . '/inc/widgets.php';