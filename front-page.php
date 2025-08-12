<?php
/**
 * The template for displaying the front page
 *
 * @package Bhartiya_Krishi_Foundation
 */

get_header();
?>

<main id="primary" class="site-main">
    <!-- Hero Section -->
    <section class="hero-section" style="background-image: url('<?php echo esc_url(get_theme_mod('hero_image', get_template_directory_uri() . '/assets/images/hero-bg.jpg')); ?>')">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title"><?php echo esc_html(get_theme_mod('hero_title', 'Supporting Farmers, Empowering Communities')); ?></h1>
                <p class="hero-description"><?php echo esc_html(get_theme_mod('hero_description', 'Bhartiya Krishi Foundation delivers government schemes directly to farmers, ensuring sustainable agriculture and rural development.')); ?></p>
                <div class="hero-buttons">
                    <a href="<?php echo esc_url(get_permalink(get_page_by_path('our-initiatives'))); ?>" class="btn"><?php esc_html_e('Our Initiatives', 'bhartiya-krishi'); ?></a>
                    <a href="<?php echo esc_url(get_permalink(get_page_by_path('donate'))); ?>" class="btn btn-secondary"><?php esc_html_e('Donate Now', 'bhartiya-krishi'); ?></a>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about-section">
        <div class="container">
            <div class="about-content">
                <div class="about-text">
                    <div class="section-title">
                        <h2><?php esc_html_e('About Us', 'bhartiya-krishi'); ?></h2>
                    </div>
                    <p><?php echo esc_html(get_theme_mod('about_text', 'Bhartiya Krishi Foundation is dedicated to supporting farmers across India by ensuring they receive the benefits of government schemes directly. We work to bridge the gap between policy and implementation, making sure that agricultural support reaches those who need it most.')); ?></p>
                    <p><?php echo esc_html(get_theme_mod('about_text_additional', 'Our team works closely with farming communities to understand their needs, provide technical assistance, and create sustainable solutions for agricultural challenges.')); ?></p>
                    <a href="<?php echo esc_url(get_permalink(get_page_by_path('about-us'))); ?>" class="btn"><?php esc_html_e('Learn More', 'bhartiya-krishi'); ?></a>
                </div>
                <div class="about-image">
                    <img src="<?php echo esc_url(get_theme_mod('about_image', get_template_directory_uri() . '/assets/images/about-img.jpg')); ?>" alt="<?php esc_attr_e('About Bhartiya Krishi Foundation', 'bhartiya-krishi'); ?>">
                </div>
            </div>
        </div>
    </section>

    <!-- Initiatives Section -->
    <section class="initiatives-section">
        <div class="container">
            <div class="section-title">
                <h2><?php esc_html_e('Our Initiatives', 'bhartiya-krishi'); ?></h2>
            </div>
            <div class="initiatives-grid">
                <!-- Initiative 1 -->
                <div class="initiative-item">
                    <div class="initiative-content">
                        <div class="initiative-icon">
                            <i class="fas fa-seedling"></i>
                        </div>
                        <h3><?php esc_html_e('Sustainable Farming', 'bhartiya-krishi'); ?></h3>
                        <p><?php esc_html_e('Promoting sustainable agricultural practices that improve productivity while preserving natural resources for future generations.', 'bhartiya-krishi'); ?></p>
                    </div>
                </div>

                <!-- Initiative 2 -->
                <div class="initiative-item">
                    <div class="initiative-content">
                        <div class="initiative-icon">
                            <i class="fas fa-hands-helping"></i>
                        </div>
                        <h3><?php esc_html_e('Government Scheme Delivery', 'bhartiya-krishi'); ?></h3>
                        <p><?php esc_html_e('Ensuring farmers receive benefits directly from government schemes through transparent and efficient delivery systems.', 'bhartiya-krishi'); ?></p>
                    </div>
                </div>

                <!-- Initiative 3 -->
                <div class="initiative-item">
                    <div class="initiative-content">
                        <div class="initiative-icon">
                            <i class="fas fa-tractor"></i>
                        </div>
                        <h3><?php esc_html_e('Modern Farming Techniques', 'bhartiya-krishi'); ?></h3>
                        <p><?php esc_html_e('Training farmers in modern agricultural techniques to increase yield and improve crop quality.', 'bhartiya-krishi'); ?></p>
                    </div>
                </div>
            </div>
            <div class="text-center" style="margin-top: 40px;">
                <a href="<?php echo esc_url(get_permalink(get_page_by_path('our-initiatives'))); ?>" class="btn"><?php esc_html_e('View All Initiatives', 'bhartiya-krishi'); ?></a>
            </div>
        </div>
    </section>

    <!-- Disaster Relief Section -->
    <section class="disaster-relief-section">
        <div class="container">
            <div class="disaster-relief-content">
                <div class="disaster-relief-image">
                    <img src="<?php echo esc_url(get_theme_mod('disaster_relief_image', get_template_directory_uri() . '/assets/images/disaster-relief.jpg')); ?>" alt="<?php esc_attr_e('Disaster Relief Efforts', 'bhartiya-krishi'); ?>">
                </div>
                <div class="disaster-relief-text">
                    <div class="section-title">
                        <h2><?php esc_html_e('Disaster Relief', 'bhartiya-krishi'); ?></h2>
                    </div>
                    <p><?php echo esc_html(get_theme_mod('disaster_relief_text', 'When natural disasters strike, farming communities are often the hardest hit. Bhartiya Krishi Foundation provides immediate relief and long-term recovery support to affected farmers.')); ?></p>
                    <p><?php echo esc_html(get_theme_mod('disaster_relief_text_additional', 'Our disaster relief initiatives include emergency supplies, crop insurance assistance, and rebuilding agricultural infrastructure to help farmers get back on their feet.')); ?></p>
                    <a href="<?php echo esc_url(get_permalink(get_page_by_path('disaster-relief'))); ?>" class="btn"><?php esc_html_e('Learn More', 'bhartiya-krishi'); ?></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Transparency Section -->
    <section class="transparency-section">
        <div class="container">
            <div class="section-title">
                <h2><?php esc_html_e('Our Commitment to Transparency', 'bhartiya-krishi'); ?></h2>
            </div>
            <div class="transparency-items">
                <!-- Transparency Item 1 -->
                <div class="transparency-item">
                    <div class="transparency-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <h3><?php esc_html_e('Financial Reports', 'bhartiya-krishi'); ?></h3>
                    <p><?php esc_html_e('We publish detailed financial reports quarterly, ensuring complete transparency in how funds are utilized.', 'bhartiya-krishi'); ?></p>
                </div>

                <!-- Transparency Item 2 -->
                <div class="transparency-item">
                    <div class="transparency-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3><?php esc_html_e('Impact Assessment', 'bhartiya-krishi'); ?></h3>
                    <p><?php esc_html_e('Regular impact assessments measure the effectiveness of our programs and guide future improvements.', 'bhartiya-krishi'); ?></p>
                </div>

                <!-- Transparency Item 3 -->
                <div class="transparency-item">
                    <div class="transparency-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3><?php esc_html_e('Community Feedback', 'bhartiya-krishi'); ?></h3>
                    <p><?php esc_html_e('We actively seek and incorporate feedback from farming communities to ensure our work meets their needs.', 'bhartiya-krishi'); ?></p>
                </div>
            </div>
            <div class="text-center" style="margin-top: 40px;">
                <a href="<?php echo esc_url(get_permalink(get_page_by_path('transparency'))); ?>" class="btn"><?php esc_html_e('View Reports', 'bhartiya-krishi'); ?></a>
            </div>
        </div>
    </section>

    <!-- Farmer Portal Section -->
    <section class="farmer-portal-section">
        <div class="container">
            <div class="section-title">
                <h2><?php esc_html_e('Farmer Portal', 'bhartiya-krishi'); ?></h2>
            </div>
            <div class="portal-features">
                <!-- Portal Feature 1 -->
                <div class="portal-feature">
                    <div class="portal-icon">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <h3><?php esc_html_e('Scheme Eligibility', 'bhartiya-krishi'); ?></h3>
                    <p><?php esc_html_e('Check eligibility for various government agricultural schemes and apply directly through our portal.', 'bhartiya-krishi'); ?></p>
                </div>

                <!-- Portal Feature 2 -->
                <div class="portal-feature">
                    <div class="portal-icon">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <h3><?php esc_html_e('Knowledge Resources', 'bhartiya-krishi'); ?></h3>
                    <p><?php esc_html_e('Access educational resources on modern farming techniques, crop management, and sustainable practices.', 'bhartiya-krishi'); ?></p>
                </div>

                <!-- Portal Feature 3 -->
                <div class="portal-feature">
                    <div class="portal-icon">
                        <i class="fas fa-comments"></i>
                    </div>
                    <h3><?php esc_html_e('Expert Connect', 'bhartiya-krishi'); ?></h3>
                    <p><?php esc_html_e('Connect with agricultural experts for personalized advice on farming challenges and opportunities.', 'bhartiya-krishi'); ?></p>
                </div>
            </div>
            <div class="text-center" style="margin-top: 40px;">
                <a href="<?php echo esc_url(get_permalink(get_page_by_path('farmer-portal'))); ?>" class="btn"><?php esc_html_e('Access Portal', 'bhartiya-krishi'); ?></a>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section" style="background-color: #4a7c59; padding: 80px 0; text-align: center; color: #fff;">
        <div class="container">
            <h2><?php esc_html_e('Join Us in Supporting Indian Farmers', 'bhartiya-krishi'); ?></h2>
            <p><?php esc_html_e('Your contribution can make a significant difference in the lives of farming communities across India.', 'bhartiya-krishi'); ?></p>
            <div style="margin-top: 30px;">
                <a href="<?php echo esc_url(get_permalink(get_page_by_path('donate'))); ?>" class="btn btn-secondary"><?php esc_html_e('Donate Now', 'bhartiya-krishi'); ?></a>
                <a href="<?php echo esc_url(get_permalink(get_page_by_path('contact'))); ?>" class="btn" style="background-color: transparent; border: 2px solid #fff; margin-left: 15px;"><?php esc_html_e('Contact Us', 'bhartiya-krishi'); ?></a>
            </div>
        </div>
    </section>
</main><!-- #main -->

<?php
get_footer();