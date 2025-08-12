<?php
/**
 * Bhartiya Krishi Foundation Theme Customizer
 *
 * @package Bhartiya_Krishi_Foundation
 */

/**
 * Add postMessage support for site title and description for the Theme Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function bhartiya_krishi_customize_register( $wp_customize ) {
    $wp_customize->get_setting( 'blogname' )->transport         = 'postMessage';
    $wp_customize->get_setting( 'blogdescription' )->transport  = 'postMessage';
    $wp_customize->get_setting( 'header_textcolor' )->transport = 'postMessage';

    if ( isset( $wp_customize->selective_refresh ) ) {
        $wp_customize->selective_refresh->add_partial( 'blogname', array(
            'selector'        => '.site-title a',
            'render_callback' => 'bhartiya_krishi_customize_partial_blogname',
        ) );
        $wp_customize->selective_refresh->add_partial( 'blogdescription', array(
            'selector'        => '.site-description',
            'render_callback' => 'bhartiya_krishi_customize_partial_blogdescription',
        ) );
    }

    // Theme Colors
    $wp_customize->add_setting( 'primary_color', array(
        'default'           => '#4a7c59',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ) );

    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'primary_color', array(
        'label'    => __( 'Primary Color', 'bhartiya-krishi' ),
        'section'  => 'colors',
        'settings' => 'primary_color',
    ) ) );

    $wp_customize->add_setting( 'secondary_color', array(
        'default'           => '#8b5a2b',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ) );

    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'secondary_color', array(
        'label'    => __( 'Secondary Color', 'bhartiya-krishi' ),
        'section'  => 'colors',
        'settings' => 'secondary_color',
    ) ) );

    // Header Options
    $wp_customize->add_section( 'header_options', array(
        'title'    => __( 'Header Options', 'bhartiya-krishi' ),
        'priority' => 30,
    ) );

    $wp_customize->add_setting( 'sticky_header', array(
        'default'           => true,
        'sanitize_callback' => 'bhartiya_krishi_sanitize_checkbox',
    ) );

    $wp_customize->add_control( 'sticky_header', array(
        'label'    => __( 'Enable Sticky Header', 'bhartiya-krishi' ),
        'section'  => 'header_options',
        'type'     => 'checkbox',
    ) );

    // Footer Options
    $wp_customize->add_section( 'footer_options', array(
        'title'    => __( 'Footer Options', 'bhartiya-krishi' ),
        'priority' => 90,
    ) );

    $wp_customize->add_setting( 'footer_copyright', array(
        'default'           => '© ' . date('Y') . ' Bhartiya Krishi Foundation. All Rights Reserved.',
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'footer_copyright', array(
        'label'    => __( 'Copyright Text', 'bhartiya-krishi' ),
        'section'  => 'footer_options',
        'type'     => 'text',
    ) );

    // Social Media Links
    $wp_customize->add_section( 'social_media', array(
        'title'    => __( 'Social Media', 'bhartiya-krishi' ),
        'priority' => 40,
    ) );

    $social_platforms = array(
        'facebook'  => __( 'Facebook URL', 'bhartiya-krishi' ),
        'twitter'   => __( 'Twitter URL', 'bhartiya-krishi' ),
        'instagram' => __( 'Instagram URL', 'bhartiya-krishi' ),
        'youtube'   => __( 'YouTube URL', 'bhartiya-krishi' ),
        'linkedin'  => __( 'LinkedIn URL', 'bhartiya-krishi' ),
        'whatsapp'  => __( 'WhatsApp URL', 'bhartiya-krishi' ),
    );

    foreach ( $social_platforms as $platform => $label ) {
        $wp_customize->add_setting( 'social_' . $platform, array(
            'default'           => '#',
            'sanitize_callback' => 'esc_url_raw',
        ) );

        $wp_customize->add_control( 'social_' . $platform, array(
            'label'    => $label,
            'section'  => 'social_media',
            'type'     => 'url',
        ) );
    }

    // Homepage Sections
    $wp_customize->add_panel( 'homepage_sections', array(
        'title'    => __( 'Homepage Sections', 'bhartiya-krishi' ),
        'priority' => 50,
    ) );

    // Hero Section
    $wp_customize->add_section( 'hero_section', array(
        'title'    => __( 'Hero Section', 'bhartiya-krishi' ),
        'panel'    => 'homepage_sections',
        'priority' => 10,
    ) );

    $wp_customize->add_setting( 'hero_image', array(
        'default'           => get_template_directory_uri() . '/assets/images/hero-image.jpg',
        'sanitize_callback' => 'esc_url_raw',
    ) );

    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'hero_image', array(
        'label'    => __( 'Hero Background Image', 'bhartiya-krishi' ),
        'section'  => 'hero_section',
        'settings' => 'hero_image',
    ) ) );

    $wp_customize->add_setting( 'hero_title', array(
        'default'           => __( 'Supporting Indian Farmers', 'bhartiya-krishi' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'hero_title', array(
        'label'    => __( 'Hero Title', 'bhartiya-krishi' ),
        'section'  => 'hero_section',
        'type'     => 'text',
    ) );

    $wp_customize->add_setting( 'hero_subtitle', array(
        'default'           => __( 'Delivering government schemes directly to farmers', 'bhartiya-krishi' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'hero_subtitle', array(
        'label'    => __( 'Hero Subtitle', 'bhartiya-krishi' ),
        'section'  => 'hero_section',
        'type'     => 'text',
    ) );

    $wp_customize->add_setting( 'hero_button_text', array(
        'default'           => __( 'Learn More', 'bhartiya-krishi' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'hero_button_text', array(
        'label'    => __( 'Hero Button Text', 'bhartiya-krishi' ),
        'section'  => 'hero_section',
        'type'     => 'text',
    ) );

    $wp_customize->add_setting( 'hero_button_url', array(
        'default'           => '#about',
        'sanitize_callback' => 'esc_url_raw',
    ) );

    $wp_customize->add_control( 'hero_button_url', array(
        'label'    => __( 'Hero Button URL', 'bhartiya-krishi' ),
        'section'  => 'hero_section',
        'type'     => 'url',
    ) );

    // About Section
    $wp_customize->add_section( 'about_section', array(
        'title'    => __( 'About Section', 'bhartiya-krishi' ),
        'panel'    => 'homepage_sections',
        'priority' => 20,
    ) );

    $wp_customize->add_setting( 'about_title', array(
        'default'           => __( 'About Bhartiya Krishi Foundation', 'bhartiya-krishi' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'about_title', array(
        'label'    => __( 'About Section Title', 'bhartiya-krishi' ),
        'section'  => 'about_section',
        'type'     => 'text',
    ) );

    $wp_customize->add_setting( 'about_content', array(
        'default'           => __( 'Bhartiya Krishi Foundation is dedicated to supporting farmers across India by facilitating direct access to government schemes, providing education on modern farming techniques, and creating sustainable agricultural communities.', 'bhartiya-krishi' ),
        'sanitize_callback' => 'wp_kses_post',
    ) );

    $wp_customize->add_control( 'about_content', array(
        'label'    => __( 'About Section Content', 'bhartiya-krishi' ),
        'section'  => 'about_section',
        'type'     => 'textarea',
    ) );

    $wp_customize->add_setting( 'about_image', array(
        'default'           => get_template_directory_uri() . '/assets/images/about-image.jpg',
        'sanitize_callback' => 'esc_url_raw',
    ) );

    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'about_image', array(
        'label'    => __( 'About Section Image', 'bhartiya-krishi' ),
        'section'  => 'about_section',
        'settings' => 'about_image',
    ) ) );

    // Initiatives Section
    $wp_customize->add_section( 'initiatives_section', array(
        'title'    => __( 'Initiatives Section', 'bhartiya-krishi' ),
        'panel'    => 'homepage_sections',
        'priority' => 30,
    ) );

    $wp_customize->add_setting( 'initiatives_title', array(
        'default'           => __( 'Our Initiatives', 'bhartiya-krishi' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'initiatives_title', array(
        'label'    => __( 'Initiatives Section Title', 'bhartiya-krishi' ),
        'section'  => 'initiatives_section',
        'type'     => 'text',
    ) );

    $wp_customize->add_setting( 'initiatives_subtitle', array(
        'default'           => __( 'Discover how we support farmers across India', 'bhartiya-krishi' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'initiatives_subtitle', array(
        'label'    => __( 'Initiatives Section Subtitle', 'bhartiya-krishi' ),
        'section'  => 'initiatives_section',
        'type'     => 'text',
    ) );

    // Add settings for each initiative (6 initiatives)
    for ( $i = 1; $i <= 6; $i++ ) {
        $wp_customize->add_setting( 'initiative_' . $i . '_title', array(
            'sanitize_callback' => 'sanitize_text_field',
        ) );

        $wp_customize->add_control( 'initiative_' . $i . '_title', array(
            'label'    => sprintf( __( 'Initiative %d Title', 'bhartiya-krishi' ), $i ),
            'section'  => 'initiatives_section',
            'type'     => 'text',
        ) );

        $wp_customize->add_setting( 'initiative_' . $i . '_description', array(
            'sanitize_callback' => 'sanitize_textarea_field',
        ) );

        $wp_customize->add_control( 'initiative_' . $i . '_description', array(
            'label'    => sprintf( __( 'Initiative %d Description', 'bhartiya-krishi' ), $i ),
            'section'  => 'initiatives_section',
            'type'     => 'textarea',
        ) );

        $wp_customize->add_setting( 'initiative_' . $i . '_icon', array(
            'default'           => 'fa-seedling',
            'sanitize_callback' => 'sanitize_text_field',
        ) );

        $wp_customize->add_control( 'initiative_' . $i . '_icon', array(
            'label'    => sprintf( __( 'Initiative %d Icon (Font Awesome class)', 'bhartiya-krishi' ), $i ),
            'section'  => 'initiatives_section',
            'type'     => 'text',
            'description' => __( 'Enter Font Awesome icon class (e.g., fa-seedling, fa-tractor)', 'bhartiya-krishi' ),
        ) );
    }

    // Disaster Relief Section
    $wp_customize->add_section( 'disaster_relief_section', array(
        'title'    => __( 'Disaster Relief Section', 'bhartiya-krishi' ),
        'panel'    => 'homepage_sections',
        'priority' => 40,
    ) );

    $wp_customize->add_setting( 'disaster_relief_title', array(
        'default'           => __( 'Disaster Relief', 'bhartiya-krishi' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'disaster_relief_title', array(
        'label'    => __( 'Disaster Relief Section Title', 'bhartiya-krishi' ),
        'section'  => 'disaster_relief_section',
        'type'     => 'text',
    ) );

    $wp_customize->add_setting( 'disaster_relief_content', array(
        'default'           => __( 'We provide immediate assistance to farmers affected by natural disasters, helping them recover and rebuild their livelihoods.', 'bhartiya-krishi' ),
        'sanitize_callback' => 'wp_kses_post',
    ) );

    $wp_customize->add_control( 'disaster_relief_content', array(
        'label'    => __( 'Disaster Relief Section Content', 'bhartiya-krishi' ),
        'section'  => 'disaster_relief_section',
        'type'     => 'textarea',
    ) );

    $wp_customize->add_setting( 'disaster_relief_image', array(
        'default'           => get_template_directory_uri() . '/assets/images/disaster-relief.jpg',
        'sanitize_callback' => 'esc_url_raw',
    ) );

    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'disaster_relief_image', array(
        'label'    => __( 'Disaster Relief Section Image', 'bhartiya-krishi' ),
        'section'  => 'disaster_relief_section',
        'settings' => 'disaster_relief_image',
    ) ) );

    $wp_customize->add_setting( 'disaster_relief_button_text', array(
        'default'           => __( 'Learn More', 'bhartiya-krishi' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'disaster_relief_button_text', array(
        'label'    => __( 'Disaster Relief Button Text', 'bhartiya-krishi' ),
        'section'  => 'disaster_relief_section',
        'type'     => 'text',
    ) );

    $wp_customize->add_setting( 'disaster_relief_button_url', array(
        'default'           => '#',
        'sanitize_callback' => 'esc_url_raw',
    ) );

    $wp_customize->add_control( 'disaster_relief_button_url', array(
        'label'    => __( 'Disaster Relief Button URL', 'bhartiya-krishi' ),
        'section'  => 'disaster_relief_section',
        'type'     => 'url',
    ) );

    // Transparency Section
    $wp_customize->add_section( 'transparency_section', array(
        'title'    => __( 'Transparency Section', 'bhartiya-krishi' ),
        'panel'    => 'homepage_sections',
        'priority' => 50,
    ) );

    $wp_customize->add_setting( 'transparency_title', array(
        'default'           => __( 'Transparency', 'bhartiya-krishi' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'transparency_title', array(
        'label'    => __( 'Transparency Section Title', 'bhartiya-krishi' ),
        'section'  => 'transparency_section',
        'type'     => 'text',
    ) );

    $wp_customize->add_setting( 'transparency_content', array(
        'default'           => __( 'We are committed to transparency in all our operations. View our financial reports, impact assessments, and governance information.', 'bhartiya-krishi' ),
        'sanitize_callback' => 'wp_kses_post',
    ) );

    $wp_customize->add_control( 'transparency_content', array(
        'label'    => __( 'Transparency Section Content', 'bhartiya-krishi' ),
        'section'  => 'transparency_section',
        'type'     => 'textarea',
    ) );

    $wp_customize->add_setting( 'transparency_button_text', array(
        'default'           => __( 'View Reports', 'bhartiya-krishi' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'transparency_button_text', array(
        'label'    => __( 'Transparency Button Text', 'bhartiya-krishi' ),
        'section'  => 'transparency_section',
        'type'     => 'text',
    ) );

    $wp_customize->add_setting( 'transparency_button_url', array(
        'default'           => '#',
        'sanitize_callback' => 'esc_url_raw',
    ) );

    $wp_customize->add_control( 'transparency_button_url', array(
        'label'    => __( 'Transparency Button URL', 'bhartiya-krishi' ),
        'section'  => 'transparency_section',
        'type'     => 'url',
    ) );

    // Farmer Portal Section
    $wp_customize->add_section( 'farmer_portal_section', array(
        'title'    => __( 'Farmer Portal Section', 'bhartiya-krishi' ),
        'panel'    => 'homepage_sections',
        'priority' => 60,
    ) );

    $wp_customize->add_setting( 'farmer_portal_title', array(
        'default'           => __( 'Farmer Portal', 'bhartiya-krishi' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'farmer_portal_title', array(
        'label'    => __( 'Farmer Portal Section Title', 'bhartiya-krishi' ),
        'section'  => 'farmer_portal_section',
        'type'     => 'text',
    ) );

    $wp_customize->add_setting( 'farmer_portal_content', array(
        'default'           => __( 'Access government schemes, agricultural resources, and support services through our dedicated Farmer Portal.', 'bhartiya-krishi' ),
        'sanitize_callback' => 'wp_kses_post',
    ) );

    $wp_customize->add_control( 'farmer_portal_content', array(
        'label'    => __( 'Farmer Portal Section Content', 'bhartiya-krishi' ),
        'section'  => 'farmer_portal_section',
        'type'     => 'textarea',
    ) );

    $wp_customize->add_setting( 'farmer_portal_image', array(
        'default'           => get_template_directory_uri() . '/assets/images/farmer-portal.jpg',
        'sanitize_callback' => 'esc_url_raw',
    ) );

    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'farmer_portal_image', array(
        'label'    => __( 'Farmer Portal Section Image', 'bhartiya-krishi' ),
        'section'  => 'farmer_portal_section',
        'settings' => 'farmer_portal_image',
    ) ) );

    $wp_customize->add_setting( 'farmer_portal_button_text', array(
        'default'           => __( 'Access Portal', 'bhartiya-krishi' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'farmer_portal_button_text', array(
        'label'    => __( 'Farmer Portal Button Text', 'bhartiya-krishi' ),
        'section'  => 'farmer_portal_section',
        'type'     => 'text',
    ) );

    $wp_customize->add_setting( 'farmer_portal_button_url', array(
        'default'           => '#',
        'sanitize_callback' => 'esc_url_raw',
    ) );

    $wp_customize->add_control( 'farmer_portal_button_url', array(
        'label'    => __( 'Farmer Portal Button URL', 'bhartiya-krishi' ),
        'section'  => 'farmer_portal_section',
        'type'     => 'url',
    ) );

    // Call to Action Section
    $wp_customize->add_section( 'cta_section', array(
        'title'    => __( 'Call to Action Section', 'bhartiya-krishi' ),
        'panel'    => 'homepage_sections',
        'priority' => 70,
    ) );

    $wp_customize->add_setting( 'cta_title', array(
        'default'           => __( 'Support Our Mission', 'bhartiya-krishi' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'cta_title', array(
        'label'    => __( 'CTA Section Title', 'bhartiya-krishi' ),
        'section'  => 'cta_section',
        'type'     => 'text',
    ) );

    $wp_customize->add_setting( 'cta_content', array(
        'default'           => __( 'Your contribution can make a significant difference in the lives of farmers across India.', 'bhartiya-krishi' ),
        'sanitize_callback' => 'wp_kses_post',
    ) );

    $wp_customize->add_control( 'cta_content', array(
        'label'    => __( 'CTA Section Content', 'bhartiya-krishi' ),
        'section'  => 'cta_section',
        'type'     => 'textarea',
    ) );

    $wp_customize->add_setting( 'cta_button_text', array(
        'default'           => __( 'Donate Now', 'bhartiya-krishi' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'cta_button_text', array(
        'label'    => __( 'CTA Button Text', 'bhartiya-krishi' ),
        'section'  => 'cta_section',
        'type'     => 'text',
    ) );

    $wp_customize->add_setting( 'cta_button_url', array(
        'default'           => '#',
        'sanitize_callback' => 'esc_url_raw',
    ) );

    $wp_customize->add_control( 'cta_button_url', array(
        'label'    => __( 'CTA Button URL', 'bhartiya-krishi' ),
        'section'  => 'cta_section',
        'type'     => 'url',
    ) );

    $wp_customize->add_setting( 'cta_background_color', array(
        'default'           => '#4a7c59',
        'sanitize_callback' => 'sanitize_hex_color',
    ) );

    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'cta_background_color', array(
        'label'    => __( 'CTA Background Color', 'bhartiya-krishi' ),
        'section'  => 'cta_section',
        'settings' => 'cta_background_color',
    ) ) );

    // Contact Page Options
    $wp_customize->add_section( 'contact_options', array(
        'title'    => __( 'Contact Page Options', 'bhartiya-krishi' ),
        'priority' => 100,
    ) );

    $wp_customize->add_setting( 'contact_address', array(
        'default'           => __( 'Bhartiya Krishi Foundation, 123 Agricultural Complex, Sector 15, New Delhi - 110001, India', 'bhartiya-krishi' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'contact_address', array(
        'label'    => __( 'Office Address', 'bhartiya-krishi' ),
        'section'  => 'contact_options',
        'type'     => 'text',
    ) );

    $wp_customize->add_setting( 'contact_phone_tollfree', array(
        'default'           => __( '1800-XXX-XXXX', 'bhartiya-krishi' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'contact_phone_tollfree', array(
        'label'    => __( 'Toll-Free Number', 'bhartiya-krishi' ),
        'section'  => 'contact_options',
        'type'     => 'text',
    ) );

    $wp_customize->add_setting( 'contact_phone_office', array(
        'default'           => __( '+91-XX-XXXX-XXXX', 'bhartiya-krishi' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'contact_phone_office', array(
        'label'    => __( 'Office Phone', 'bhartiya-krishi' ),
        'section'  => 'contact_options',
        'type'     => 'text',
    ) );

    $wp_customize->add_setting( 'contact_email_general', array(
        'default'           => __( 'info@bhartiyakrishi.org', 'bhartiya-krishi' ),
        'sanitize_callback' => 'sanitize_email',
    ) );

    $wp_customize->add_control( 'contact_email_general', array(
        'label'    => __( 'General Email', 'bhartiya-krishi' ),
        'section'  => 'contact_options',
        'type'     => 'email',
    ) );

    $wp_customize->add_setting( 'contact_map_embed', array(
        'default'           => '<div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background-color: #e9e9e9;"><p>Map will be displayed here</p></div>',
        'sanitize_callback' => 'wp_kses_post',
    ) );

    $wp_customize->add_control( 'contact_map_embed', array(
        'label'       => __( 'Google Maps Embed Code', 'bhartiya-krishi' ),
        'description' => __( 'Paste your Google Maps embed code here', 'bhartiya-krishi' ),
        'section'     => 'contact_options',
        'type'        => 'textarea',
    ) );
}
add_action( 'customize_register', 'bhartiya_krishi_customize_register' );

/**
 * Render the site title for the selective refresh partial.
 *
 * @return void
 */
function bhartiya_krishi_customize_partial_blogname() {
    bloginfo( 'name' );
}

/**
 * Render the site tagline for the selective refresh partial.
 *
 * @return void
 */
function bhartiya_krishi_customize_partial_blogdescription() {
    bloginfo( 'description' );
}

/**
 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously.
 */
function bhartiya_krishi_customize_preview_js() {
    wp_enqueue_script( 'bhartiya-krishi-customizer', get_template_directory_uri() . '/assets/js/customizer.js', array( 'customize-preview' ), '20151215', true );
    wp_enqueue_script( 'bhartiya-krishi-customizer-preview', get_template_directory_uri() . '/assets/js/customizer-preview.js', array( 'customize-preview', 'jquery' ), '20151215', true );
}
add_action( 'customize_preview_init', 'bhartiya_krishi_customize_preview_js' );

/**
 * Enqueue scripts for the customizer controls.
 */
function bhartiya_krishi_customize_controls_js() {
    wp_enqueue_script( 'bhartiya-krishi-customizer-controls', get_template_directory_uri() . '/assets/js/customizer-controls.js', array( 'jquery', 'customize-controls' ), '20151215', true );
}
add_action( 'customize_controls_enqueue_scripts', 'bhartiya_krishi_customize_controls_js' );

/**
 * Sanitize checkbox for customizer
 */
function bhartiya_krishi_sanitize_checkbox( $checked ) {
    return ( ( isset( $checked ) && true == $checked ) ? true : false );
}

/**
 * Add Donation Page Options to the Customizer
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function bhartiya_krishi_donation_customizer( $wp_customize ) {
    // Donation Page Section
    $wp_customize->add_section( 'bhartiya_krishi_donation_section', array(
        'title'       => __( 'Donation Page Options', 'bhartiya-krishi' ),
        'description' => __( 'Customize the donation page template.', 'bhartiya-krishi' ),
        'priority'    => 160,
    ) );
    
    // Donation Impact Section
    $wp_customize->add_setting( 'donation_impact_title', array(
        'default'           => __( 'Your Donation Makes a Difference', 'bhartiya-krishi' ),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ) );
    
    $wp_customize->add_control( 'donation_impact_title', array(
        'label'    => __( 'Impact Section Title', 'bhartiya-krishi' ),
        'section'  => 'bhartiya_krishi_donation_section',
        'type'     => 'text',
    ) );
    
    // Impact Item 1
    $wp_customize->add_setting( 'donation_impact_1_title', array(
        'default'           => __( 'Sustainable Farming', 'bhartiya-krishi' ),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ) );
    
    $wp_customize->add_control( 'donation_impact_1_title', array(
        'label'    => __( 'Impact Item 1 Title', 'bhartiya-krishi' ),
        'section'  => 'bhartiya_krishi_donation_section',
        'type'     => 'text',
    ) );
    
    $wp_customize->add_setting( 'donation_impact_1_desc', array(
        'default'           => __( 'Your donation helps farmers adopt sustainable agricultural practices.', 'bhartiya-krishi' ),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ) );
    
    $wp_customize->add_control( 'donation_impact_1_desc', array(
        'label'    => __( 'Impact Item 1 Description', 'bhartiya-krishi' ),
        'section'  => 'bhartiya_krishi_donation_section',
        'type'     => 'textarea',
    ) );
    
    // Impact Item 2
    $wp_customize->add_setting( 'donation_impact_2_title', array(
        'default'           => __( 'Farmer Support', 'bhartiya-krishi' ),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ) );
    
    $wp_customize->add_control( 'donation_impact_2_title', array(
        'label'    => __( 'Impact Item 2 Title', 'bhartiya-krishi' ),
        'section'  => 'bhartiya_krishi_donation_section',
        'type'     => 'text',
    ) );
    
    $wp_customize->add_setting( 'donation_impact_2_desc', array(
        'default'           => __( 'Provides direct support to farming families in need.', 'bhartiya-krishi' ),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ) );
    
    $wp_customize->add_control( 'donation_impact_2_desc', array(
        'label'    => __( 'Impact Item 2 Description', 'bhartiya-krishi' ),
        'section'  => 'bhartiya_krishi_donation_section',
        'type'     => 'textarea',
    ) );
    
    // Impact Item 3
    $wp_customize->add_setting( 'donation_impact_3_title', array(
        'default'           => __( 'Modern Equipment', 'bhartiya-krishi' ),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ) );
    
    $wp_customize->add_control( 'donation_impact_3_title', array(
        'label'    => __( 'Impact Item 3 Title', 'bhartiya-krishi' ),
        'section'  => 'bhartiya_krishi_donation_section',
        'type'     => 'text',
    ) );
    
    $wp_customize->add_setting( 'donation_impact_3_desc', array(
        'default'           => __( 'Helps provide modern farming equipment to rural communities.', 'bhartiya-krishi' ),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ) );
    
    $wp_customize->add_control( 'donation_impact_3_desc', array(
        'label'    => __( 'Impact Item 3 Description', 'bhartiya-krishi' ),
        'section'  => 'bhartiya_krishi_donation_section',
        'type'     => 'textarea',
    ) );
    
    // Impact Item 4
    $wp_customize->add_setting( 'donation_impact_4_title', array(
        'default'           => __( 'Agricultural Education', 'bhartiya-krishi' ),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ) );
    
    $wp_customize->add_control( 'donation_impact_4_title', array(
        'label'    => __( 'Impact Item 4 Title', 'bhartiya-krishi' ),
        'section'  => 'bhartiya_krishi_donation_section',
        'type'     => 'text',
    ) );
    
    $wp_customize->add_setting( 'donation_impact_4_desc', array(
        'default'           => __( 'Supports educational programs for next-generation farmers.', 'bhartiya-krishi' ),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ) );
    
    $wp_customize->add_control( 'donation_impact_4_desc', array(
        'label'    => __( 'Impact Item 4 Description', 'bhartiya-krishi' ),
        'section'  => 'bhartiya_krishi_donation_section',
        'type'     => 'textarea',
    ) );
    
    // Testimonials Section
    $wp_customize->add_setting( 'donation_testimonials_title', array(
        'default'           => __( 'Donor Stories', 'bhartiya-krishi' ),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ) );
    
    $wp_customize->add_control( 'donation_testimonials_title', array(
        'label'    => __( 'Testimonials Section Title', 'bhartiya-krishi' ),
        'section'  => 'bhartiya_krishi_donation_section',
        'type'     => 'text',
    ) );
    
    // Testimonial 1
    $wp_customize->add_setting( 'donation_testimonial_1_quote', array(
        'default'           => __( 'Supporting Bhartiya Krishi Foundation has been one of the most rewarding experiences. Seeing the direct impact on farming communities gives me immense satisfaction.', 'bhartiya-krishi' ),
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport'         => 'postMessage',
    ) );
    
    $wp_customize->add_control( 'donation_testimonial_1_quote', array(
        'label'    => __( 'Testimonial 1 Quote', 'bhartiya-krishi' ),
        'section'  => 'bhartiya_krishi_donation_section',
        'type'     => 'textarea',
    ) );
    
    $wp_customize->add_setting( 'donation_testimonial_1_name', array(
        'default'           => __( 'Rajesh Sharma', 'bhartiya-krishi' ),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ) );
    
    $wp_customize->add_control( 'donation_testimonial_1_name', array(
        'label'    => __( 'Testimonial 1 Name', 'bhartiya-krishi' ),
        'section'  => 'bhartiya_krishi_donation_section',
        'type'     => 'text',
    ) );
    
    $wp_customize->add_setting( 'donation_testimonial_1_title', array(
        'default'           => __( 'Monthly Donor', 'bhartiya-krishi' ),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ) );
    
    $wp_customize->add_control( 'donation_testimonial_1_title', array(
        'label'    => __( 'Testimonial 1 Title', 'bhartiya-krishi' ),
        'section'  => 'bhartiya_krishi_donation_section',
        'type'     => 'text',
    ) );
    
    // Testimonial 2
    $wp_customize->add_setting( 'donation_testimonial_2_quote', array(
        'default'           => __( 'As a corporate partner, we\'ve seen firsthand how our contributions have transformed agricultural practices in rural India. The foundation\'s work is truly impactful.', 'bhartiya-krishi' ),
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport'         => 'postMessage',
    ) );
    
    $wp_customize->add_control( 'donation_testimonial_2_quote', array(
        'label'    => __( 'Testimonial 2 Quote', 'bhartiya-krishi' ),
        'section'  => 'bhartiya_krishi_donation_section',
        'type'     => 'textarea',
    ) );
    
    $wp_customize->add_setting( 'donation_testimonial_2_name', array(
        'default'           => __( 'Priya Patel', 'bhartiya-krishi' ),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ) );
    
    $wp_customize->add_control( 'donation_testimonial_2_name', array(
        'label'    => __( 'Testimonial 2 Name', 'bhartiya-krishi' ),
        'section'  => 'bhartiya_krishi_donation_section',
        'type'     => 'text',
    ) );
    
    $wp_customize->add_setting( 'donation_testimonial_2_title', array(
        'default'           => __( 'Corporate Donor', 'bhartiya-krishi' ),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ) );
    
    $wp_customize->add_control( 'donation_testimonial_2_title', array(
        'label'    => __( 'Testimonial 2 Title', 'bhartiya-krishi' ),
        'section'  => 'bhartiya_krishi_donation_section',
        'type'     => 'text',
    ) );
    
    // Testimonial 3
    $wp_customize->add_setting( 'donation_testimonial_3_quote', array(
        'default'           => __( 'I started with a small monthly donation, but after visiting one of their project sites, I was inspired to do more. The transparency and dedication of this organization is commendable.', 'bhartiya-krishi' ),
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport'         => 'postMessage',
    ) );
    
    $wp_customize->add_control( 'donation_testimonial_3_quote', array(
        'label'    => __( 'Testimonial 3 Quote', 'bhartiya-krishi' ),
        'section'  => 'bhartiya_krishi_donation_section',
        'type'     => 'textarea',
    ) );
    
    $wp_customize->add_setting( 'donation_testimonial_3_name', array(
        'default'           => __( 'Amit Singh', 'bhartiya-krishi' ),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ) );
    
    $wp_customize->add_control( 'donation_testimonial_3_name', array(
        'label'    => __( 'Testimonial 3 Name', 'bhartiya-krishi' ),
        'section'  => 'bhartiya_krishi_donation_section',
        'type'     => 'text',
    ) );
    
    $wp_customize->add_setting( 'donation_testimonial_3_title', array(
        'default'           => __( 'Individual Supporter', 'bhartiya-krishi' ),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ) );
    
    $wp_customize->add_control( 'donation_testimonial_3_title', array(
        'label'    => __( 'Testimonial 3 Title', 'bhartiya-krishi' ),
        'section'  => 'bhartiya_krishi_donation_section',
        'type'     => 'text',
    ) );
    
    // Donation Form
    $wp_customize->add_setting( 'donation_form_title', array(
        'default'           => __( 'Make a Donation', 'bhartiya-krishi' ),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ) );
    
    $wp_customize->add_control( 'donation_form_title', array(
        'label'    => __( 'Donation Form Title', 'bhartiya-krishi' ),
        'section'  => 'bhartiya_krishi_donation_section',
        'type'     => 'text',
    ) );
    
    $wp_customize->add_setting( 'donation_form_intro', array(
        'default'           => __( 'Your contribution helps us support farmers across India. Choose your donation amount below.', 'bhartiya-krishi' ),
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport'         => 'postMessage',
    ) );
    
    $wp_customize->add_control( 'donation_form_intro', array(
        'label'    => __( 'Donation Form Introduction', 'bhartiya-krishi' ),
        'section'  => 'bhartiya_krishi_donation_section',
        'type'     => 'textarea',
    ) );
    
    // Other Ways to Support
    $wp_customize->add_setting( 'donation_other_ways_title', array(
        'default'           => __( 'Other Ways to Support', 'bhartiya-krishi' ),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ) );
    
    $wp_customize->add_control( 'donation_other_ways_title', array(
        'label'    => __( 'Other Ways to Support Title', 'bhartiya-krishi' ),
        'section'  => 'bhartiya_krishi_donation_section',
        'type'     => 'text',
    ) );
    
    $wp_customize->add_setting( 'donation_contact_link', array(
        'default'           => '#',
        'sanitize_callback' => 'esc_url_raw',
    ) );
    
    $wp_customize->add_control( 'donation_contact_link', array(
        'label'    => __( 'Contact Page Link', 'bhartiya-krishi' ),
        'description' => __( 'URL to the contact page for more information', 'bhartiya-krishi' ),
        'section'  => 'bhartiya_krishi_donation_section',
        'type'     => 'url',
    ) );
}
add_action( 'customize_register', 'bhartiya_krishi_donation_customizer' );