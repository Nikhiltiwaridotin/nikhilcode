<?php
/**
 * Template Name: Our Initiatives
 *
 * @package Bhartiya_Krishi_Foundation
 */

get_header();
?>

<main id="primary" class="site-main">
    <!-- Page Header -->
    <section class="page-header" style="background-color: #4a7c59; padding: 60px 0; color: #fff; text-align: center;">
        <div class="container">
            <h1><?php the_title(); ?></h1>
        </div>
    </section>

    <!-- Initiatives Overview -->
    <section class="initiatives-overview" style="padding: 80px 0;">
        <div class="container">
            <div class="section-intro" style="text-align: center; max-width: 800px; margin: 0 auto 50px;">
                <p><?php echo esc_html(get_theme_mod('initiatives_intro', 'Bhartiya Krishi Foundation implements various initiatives to support farmers across India. Our programs focus on sustainable agriculture, government scheme delivery, and building resilient farming communities.')); ?></p>
            </div>

            <div class="initiatives-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
                <!-- Initiative 1 -->
                <div class="initiative-item" style="background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                    <div class="initiative-image" style="height: 200px; overflow: hidden;">
                        <img src="<?php echo esc_url(get_theme_mod('initiative_1_image', get_template_directory_uri() . '/assets/images/initiative-1.jpg')); ?>" alt="<?php esc_attr_e('Sustainable Farming', 'bhartiya-krishi'); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div class="initiative-content" style="padding: 25px;">
                        <div class="initiative-icon" style="font-size: 3rem; color: #4a7c59; margin-bottom: 20px;">
                            <i class="fas fa-seedling"></i>
                        </div>
                        <h3><?php esc_html_e('Sustainable Farming', 'bhartiya-krishi'); ?></h3>
                        <p><?php esc_html_e('Promoting sustainable agricultural practices that improve productivity while preserving natural resources for future generations.', 'bhartiya-krishi'); ?></p>
                        <ul style="margin-top: 15px; padding-left: 20px;">
                            <li><?php esc_html_e('Organic farming techniques', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Water conservation methods', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Soil health management', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Biodiversity preservation', 'bhartiya-krishi'); ?></li>
                        </ul>
                    </div>
                </div>

                <!-- Initiative 2 -->
                <div class="initiative-item" style="background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                    <div class="initiative-image" style="height: 200px; overflow: hidden;">
                        <img src="<?php echo esc_url(get_theme_mod('initiative_2_image', get_template_directory_uri() . '/assets/images/initiative-2.jpg')); ?>" alt="<?php esc_attr_e('Government Scheme Delivery', 'bhartiya-krishi'); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div class="initiative-content" style="padding: 25px;">
                        <div class="initiative-icon" style="font-size: 3rem; color: #4a7c59; margin-bottom: 20px;">
                            <i class="fas fa-hands-helping"></i>
                        </div>
                        <h3><?php esc_html_e('Government Scheme Delivery', 'bhartiya-krishi'); ?></h3>
                        <p><?php esc_html_e('Ensuring farmers receive benefits directly from government schemes through transparent and efficient delivery systems.', 'bhartiya-krishi'); ?></p>
                        <ul style="margin-top: 15px; padding-left: 20px;">
                            <li><?php esc_html_e('Scheme awareness campaigns', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Application assistance', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Direct benefit transfer support', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Grievance resolution', 'bhartiya-krishi'); ?></li>
                        </ul>
                    </div>
                </div>

                <!-- Initiative 3 -->
                <div class="initiative-item" style="background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                    <div class="initiative-image" style="height: 200px; overflow: hidden;">
                        <img src="<?php echo esc_url(get_theme_mod('initiative_3_image', get_template_directory_uri() . '/assets/images/initiative-3.jpg')); ?>" alt="<?php esc_attr_e('Modern Farming Techniques', 'bhartiya-krishi'); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div class="initiative-content" style="padding: 25px;">
                        <div class="initiative-icon" style="font-size: 3rem; color: #4a7c59; margin-bottom: 20px;">
                            <i class="fas fa-tractor"></i>
                        </div>
                        <h3><?php esc_html_e('Modern Farming Techniques', 'bhartiya-krishi'); ?></h3>
                        <p><?php esc_html_e('Training farmers in modern agricultural techniques to increase yield and improve crop quality.', 'bhartiya-krishi'); ?></p>
                        <ul style="margin-top: 15px; padding-left: 20px;">
                            <li><?php esc_html_e('Precision farming methods', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Crop rotation strategies', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Integrated pest management', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Post-harvest technology', 'bhartiya-krishi'); ?></li>
                        </ul>
                    </div>
                </div>

                <!-- Initiative 4 -->
                <div class="initiative-item" style="background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                    <div class="initiative-image" style="height: 200px; overflow: hidden;">
                        <img src="<?php echo esc_url(get_theme_mod('initiative_4_image', get_template_directory_uri() . '/assets/images/initiative-4.jpg')); ?>" alt="<?php esc_attr_e('Farmer Education', 'bhartiya-krishi'); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div class="initiative-content" style="padding: 25px;">
                        <div class="initiative-icon" style="font-size: 3rem; color: #4a7c59; margin-bottom: 20px;">
                            <i class="fas fa-book-reader"></i>
                        </div>
                        <h3><?php esc_html_e('Farmer Education', 'bhartiya-krishi'); ?></h3>
                        <p><?php esc_html_e('Providing educational resources and training to empower farmers with knowledge and skills.', 'bhartiya-krishi'); ?></p>
                        <ul style="margin-top: 15px; padding-left: 20px;">
                            <li><?php esc_html_e('Workshops and training sessions', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Demonstration farms', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Digital literacy programs', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Agricultural best practices', 'bhartiya-krishi'); ?></li>
                        </ul>
                    </div>
                </div>

                <!-- Initiative 5 -->
                <div class="initiative-item" style="background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                    <div class="initiative-image" style="height: 200px; overflow: hidden;">
                        <img src="<?php echo esc_url(get_theme_mod('initiative_5_image', get_template_directory_uri() . '/assets/images/initiative-5.jpg')); ?>" alt="<?php esc_attr_e('Market Linkages', 'bhartiya-krishi'); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div class="initiative-content" style="padding: 25px;">
                        <div class="initiative-icon" style="font-size: 3rem; color: #4a7c59; margin-bottom: 20px;">
                            <i class="fas fa-store"></i>
                        </div>
                        <h3><?php esc_html_e('Market Linkages', 'bhartiya-krishi'); ?></h3>
                        <p><?php esc_html_e('Connecting farmers directly to markets to ensure fair prices and eliminate middlemen.', 'bhartiya-krishi'); ?></p>
                        <ul style="margin-top: 15px; padding-left: 20px;">
                            <li><?php esc_html_e('Farmer producer organizations', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Direct market access', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('E-commerce platforms', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Value chain development', 'bhartiya-krishi'); ?></li>
                        </ul>
                    </div>
                </div>

                <!-- Initiative 6 -->
                <div class="initiative-item" style="background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                    <div class="initiative-image" style="height: 200px; overflow: hidden;">
                        <img src="<?php echo esc_url(get_theme_mod('initiative_6_image', get_template_directory_uri() . '/assets/images/initiative-6.jpg')); ?>" alt="<?php esc_attr_e('Financial Inclusion', 'bhartiya-krishi'); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div class="initiative-content" style="padding: 25px;">
                        <div class="initiative-icon" style="font-size: 3rem; color: #4a7c59; margin-bottom: 20px;">
                            <i class="fas fa-rupee-sign"></i>
                        </div>
                        <h3><?php esc_html_e('Financial Inclusion', 'bhartiya-krishi'); ?></h3>
                        <p><?php esc_html_e('Facilitating access to financial services and credit for farmers to invest in their agricultural operations.', 'bhartiya-krishi'); ?></p>
                        <ul style="margin-top: 15px; padding-left: 20px;">
                            <li><?php esc_html_e('Microfinance programs', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Banking assistance', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Insurance facilitation', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Financial literacy training', 'bhartiya-krishi'); ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Success Stories -->
    <section class="success-stories" style="padding: 80px 0; background-color: #f5f5f5;">
        <div class="container">
            <div class="section-title" style="text-align: center; margin-bottom: 50px;">
                <h2><?php esc_html_e('Success Stories', 'bhartiya-krishi'); ?></h2>
            </div>

            <div class="stories-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
                <!-- Story 1 -->
                <div class="story-item" style="background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                    <div class="story-image" style="height: 200px; overflow: hidden;">
                        <img src="<?php echo esc_url(get_theme_mod('story_1_image', get_template_directory_uri() . '/assets/images/story-1.jpg')); ?>" alt="<?php esc_attr_e('Success Story', 'bhartiya-krishi'); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div class="story-content" style="padding: 25px;">
                        <h3><?php echo esc_html(get_theme_mod('story_1_title', 'From Subsistence to Prosperity')); ?></h3>
                        <p class="story-location" style="color: #4a7c59; margin-bottom: 15px;"><?php echo esc_html(get_theme_mod('story_1_location', 'Rajasthan')); ?></p>
                        <p><?php echo esc_html(get_theme_mod('story_1_content', 'Ramesh, a small farmer from Rajasthan, doubled his income after adopting sustainable farming practices and accessing government subsidies through our program.')); ?></p>
                    </div>
                </div>

                <!-- Story 2 -->
                <div class="story-item" style="background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                    <div class="story-image" style="height: 200px; overflow: hidden;">
                        <img src="<?php echo esc_url(get_theme_mod('story_2_image', get_template_directory_uri() . '/assets/images/story-2.jpg')); ?>" alt="<?php esc_attr_e('Success Story', 'bhartiya-krishi'); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div class="story-content" style="padding: 25px;">
                        <h3><?php echo esc_html(get_theme_mod('story_2_title', 'Community Transformation')); ?></h3>
                        <p class="story-location" style="color: #4a7c59; margin-bottom: 15px;"><?php echo esc_html(get_theme_mod('story_2_location', 'Maharashtra')); ?></p>
                        <p><?php echo esc_html(get_theme_mod('story_2_content', 'A village in Maharashtra transformed its agricultural practices, leading to 40% higher yields and improved water conservation across 500 acres of farmland.')); ?></p>
                    </div>
                </div>

                <!-- Story 3 -->
                <div class="story-item" style="background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                    <div class="story-image" style="height: 200px; overflow: hidden;">
                        <img src="<?php echo esc_url(get_theme_mod('story_3_image', get_template_directory_uri() . '/assets/images/story-3.jpg')); ?>" alt="<?php esc_attr_e('Success Story', 'bhartiya-krishi'); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div class="story-content" style="padding: 25px;">
                        <h3><?php echo esc_html(get_theme_mod('story_3_title', 'Women Farmers Leading Change')); ?></h3>
                        <p class="story-location" style="color: #4a7c59; margin-bottom: 15px;"><?php echo esc_html(get_theme_mod('story_3_location', 'Punjab')); ?></p>
                        <p><?php echo esc_html(get_theme_mod('story_3_content', 'A women\'s farming collective in Punjab successfully implemented organic farming methods and established direct market linkages, increasing their income by 60%.')); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Get Involved -->
    <section class="get-involved" style="padding: 80px 0;">
        <div class="container">
            <div class="section-title" style="text-align: center; margin-bottom: 50px;">
                <h2><?php esc_html_e('Get Involved', 'bhartiya-krishi'); ?></h2>
            </div>

            <div class="involvement-options" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
                <!-- Option 1 -->
                <div class="involvement-item" style="background-color: #fff; border-radius: 8px; padding: 30px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); text-align: center;">
                    <div class="involvement-icon" style="font-size: 3rem; color: #4a7c59; margin-bottom: 20px;">
                        <i class="fas fa-hand-holding-heart"></i>
                    </div>
                    <h3><?php esc_html_e('Donate', 'bhartiya-krishi'); ?></h3>
                    <p><?php esc_html_e('Support our initiatives with a one-time or recurring donation to help us reach more farming communities.', 'bhartiya-krishi'); ?></p>
                    <a href="<?php echo esc_url(get_permalink(get_page_by_path('donate'))); ?>" class="btn" style="display: inline-block; padding: 10px 20px; background-color: #4a7c59; color: #fff; border-radius: 4px; margin-top: 15px;"><?php esc_html_e('Donate Now', 'bhartiya-krishi'); ?></a>
                </div>

                <!-- Option 2 -->
                <div class="involvement-item" style="background-color: #fff; border-radius: 8px; padding: 30px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); text-align: center;">
                    <div class="involvement-icon" style="font-size: 3rem; color: #4a7c59; margin-bottom: 20px;">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3><?php esc_html_e('Volunteer', 'bhartiya-krishi'); ?></h3>
                    <p><?php esc_html_e('Join our team of volunteers and contribute your skills and time to make a difference in rural communities.', 'bhartiya-krishi'); ?></p>
                    <a href="<?php echo esc_url(get_permalink(get_page_by_path('contact'))); ?>" class="btn" style="display: inline-block; padding: 10px 20px; background-color: #4a7c59; color: #fff; border-radius: 4px; margin-top: 15px;"><?php esc_html_e('Join Us', 'bhartiya-krishi'); ?></a>
                </div>

                <!-- Option 3 -->
                <div class="involvement-item" style="background-color: #fff; border-radius: 8px; padding: 30px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); text-align: center;">
                    <div class="involvement-icon" style="font-size: 3rem; color: #4a7c59; margin-bottom: 20px;">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3><?php esc_html_e('Partner With Us', 'bhartiya-krishi'); ?></h3>
                    <p><?php esc_html_e('Collaborate with Bhartiya Krishi Foundation to create sustainable impact through corporate partnerships.', 'bhartiya-krishi'); ?></p>
                    <a href="<?php echo esc_url(get_permalink(get_page_by_path('contact'))); ?>" class="btn" style="display: inline-block; padding: 10px 20px; background-color: #4a7c59; color: #fff; border-radius: 4px; margin-top: 15px;"><?php esc_html_e('Partner With Us', 'bhartiya-krishi'); ?></a>
                </div>
            </div>
        </div>
    </section>
</main><!-- #main -->

<?php
get_footer();