<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @package Bhartiya_Krishi_Foundation
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
    <a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e('Skip to content', 'bhartiya-krishi'); ?></a>

    <header id="masthead" class="site-header">
        <div class="container">
            <div class="header-inner">
                <div class="site-branding">
                    <?php
                    if (has_custom_logo()) :
                        the_custom_logo();
                    else :
                    ?>
                        <h1 class="site-title"><a href="<?php echo esc_url(home_url('/')); ?>" rel="home"><?php bloginfo('name'); ?></a></h1>
                        <?php
                        $bhartiya_krishi_description = get_bloginfo('description', 'display');
                        if ($bhartiya_krishi_description || is_customize_preview()) :
                        ?>
                            <p class="site-description"><?php echo $bhartiya_krishi_description; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
                        <?php endif; ?>
                    <?php endif; ?>
                </div><!-- .site-branding -->

                <nav id="site-navigation" class="main-navigation">
                    <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
                        <i class="fas fa-bars"></i>
                    </button>
                    <?php
                    wp_nav_menu(
                        array(
                            'theme_location' => 'primary',
                            'menu_id'        => 'primary-menu',
                            'menu_class'     => 'main-menu',
                            'container'      => false,
                            'fallback_cb'    => 'wp_page_menu',
                        )
                    );
                    ?>
                </nav><!-- #site-navigation -->
            </div><!-- .header-inner -->
        </div><!-- .container -->
    </header><!-- #masthead -->

    <?php if (!is_front_page() && !bhartiya_krishi_is_breadcrumbs_hidden()) : ?>
        <?php bhartiya_krishi_breadcrumbs(); ?>
    <?php endif; ?>

    <div id="content" class="site-content">