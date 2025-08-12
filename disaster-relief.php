<?php
/**
 * Template Name: Disaster Relief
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

    <!-- Disaster Relief Overview -->
    <section class="disaster-relief-overview" style="padding: 80px 0;">
        <div class="container">
            <div class="section-intro" style="text-align: center; max-width: 800px; margin: 0 auto 50px;">
                <p><?php echo esc_html(get_theme_mod('disaster_relief_intro', 'When natural disasters strike, farming communities are often the hardest hit. Bhartiya Krishi Foundation provides immediate relief and long-term recovery support to affected farmers, helping them rebuild their livelihoods and strengthen resilience against future disasters.')); ?></p>
            </div>

            <div class="disaster-relief-content" style="display: grid; grid-template-columns: 1fr 1fr; gap: 50px; align-items: center;">
                <div class="disaster-relief-image">
                    <img src="<?php echo esc_url(get_theme_mod('disaster_relief_main_image', get_template_directory_uri() . '/assets/images/disaster-relief-main.jpg')); ?>" alt="<?php esc_attr_e('Disaster Relief Efforts', 'bhartiya-krishi'); ?>" style="width: 100%; height: auto; border-radius: 8px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                </div>
                <div class="disaster-relief-text">
                    <h2><?php esc_html_e('Our Approach', 'bhartiya-krishi'); ?></h2>
                    <p><?php echo esc_html(get_theme_mod('disaster_relief_approach', 'Our disaster relief initiatives follow a comprehensive approach that addresses both immediate needs and long-term recovery. We work closely with local communities, government agencies, and other stakeholders to ensure coordinated and effective response.')); ?></p>
                    <p><?php echo esc_html(get_theme_mod('disaster_relief_approach_additional', 'We believe in building back better, helping farming communities not just recover from disasters but become more resilient to future challenges through improved practices and infrastructure.')); ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Relief Programs -->
    <section class="relief-programs" style="padding: 80px 0; background-color: #f5f5f5;">
        <div class="container">
            <div class="section-title" style="text-align: center; margin-bottom: 50px;">
                <h2><?php esc_html_e('Our Relief Programs', 'bhartiya-krishi'); ?></h2>
            </div>

            <div class="programs-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
                <!-- Program 1 -->
                <div class="program-item" style="background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                    <div class="program-image" style="height: 200px; overflow: hidden;">
                        <img src="<?php echo esc_url(get_theme_mod('relief_program_1_image', get_template_directory_uri() . '/assets/images/relief-1.jpg')); ?>" alt="<?php esc_attr_e('Emergency Response', 'bhartiya-krishi'); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div class="program-content" style="padding: 25px;">
                        <div class="program-icon" style="font-size: 3rem; color: #4a7c59; margin-bottom: 20px;">
                            <i class="fas fa-first-aid"></i>
                        </div>
                        <h3><?php esc_html_e('Emergency Response', 'bhartiya-krishi'); ?></h3>
                        <p><?php esc_html_e('Providing immediate assistance to farming communities affected by natural disasters, including food, water, shelter, and medical aid.', 'bhartiya-krishi'); ?></p>
                        <ul style="margin-top: 15px; padding-left: 20px;">
                            <li><?php esc_html_e('Rapid needs assessment', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Distribution of emergency supplies', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Temporary shelter assistance', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Medical camps and health services', 'bhartiya-krishi'); ?></li>
                        </ul>
                    </div>
                </div>

                <!-- Program 2 -->
                <div class="program-item" style="background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                    <div class="program-image" style="height: 200px; overflow: hidden;">
                        <img src="<?php echo esc_url(get_theme_mod('relief_program_2_image', get_template_directory_uri() . '/assets/images/relief-2.jpg')); ?>" alt="<?php esc_attr_e('Agricultural Recovery', 'bhartiya-krishi'); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div class="program-content" style="padding: 25px;">
                        <div class="program-icon" style="font-size: 3rem; color: #4a7c59; margin-bottom: 20px;">
                            <i class="fas fa-seedling"></i>
                        </div>
                        <h3><?php esc_html_e('Agricultural Recovery', 'bhartiya-krishi'); ?></h3>
                        <p><?php esc_html_e('Supporting farmers in rebuilding their agricultural operations after disasters through various interventions.', 'bhartiya-krishi'); ?></p>
                        <ul style="margin-top: 15px; padding-left: 20px;">
                            <li><?php esc_html_e('Distribution of seeds and tools', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Land rehabilitation', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Irrigation system repair', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Livestock replacement and care', 'bhartiya-krishi'); ?></li>
                        </ul>
                    </div>
                </div>

                <!-- Program 3 -->
                <div class="program-item" style="background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                    <div class="program-image" style="height: 200px; overflow: hidden;">
                        <img src="<?php echo esc_url(get_theme_mod('relief_program_3_image', get_template_directory_uri() . '/assets/images/relief-3.jpg')); ?>" alt="<?php esc_attr_e('Financial Support', 'bhartiya-krishi'); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div class="program-content" style="padding: 25px;">
                        <div class="program-icon" style="font-size: 3rem; color: #4a7c59; margin-bottom: 20px;">
                            <i class="fas fa-rupee-sign"></i>
                        </div>
                        <h3><?php esc_html_e('Financial Support', 'bhartiya-krishi'); ?></h3>
                        <p><?php esc_html_e('Providing financial assistance to help farmers recover from economic losses caused by disasters.', 'bhartiya-krishi'); ?></p>
                        <ul style="margin-top: 15px; padding-left: 20px;">
                            <li><?php esc_html_e('Crop insurance facilitation', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Microloans for recovery', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Government compensation assistance', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Debt relief advocacy', 'bhartiya-krishi'); ?></li>
                        </ul>
                    </div>
                </div>

                <!-- Program 4 -->
                <div class="program-item" style="background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                    <div class="program-image" style="height: 200px; overflow: hidden;">
                        <img src="<?php echo esc_url(get_theme_mod('relief_program_4_image', get_template_directory_uri() . '/assets/images/relief-4.jpg')); ?>" alt="<?php esc_attr_e('Resilience Building', 'bhartiya-krishi'); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div class="program-content" style="padding: 25px;">
                        <div class="program-icon" style="font-size: 3rem; color: #4a7c59; margin-bottom: 20px;">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h3><?php esc_html_e('Resilience Building', 'bhartiya-krishi'); ?></h3>
                        <p><?php esc_html_e('Strengthening farming communities\'s capacity to withstand and recover from future disasters.', 'bhartiya-krishi'); ?></p>
                        <ul style="margin-top: 15px; padding-left: 20px;">
                            <li><?php esc_html_e('Disaster preparedness training', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Climate-resilient farming techniques', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Early warning systems', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Community-based disaster management', 'bhartiya-krishi'); ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Recent Relief Efforts -->
    <section class="recent-relief-efforts" style="padding: 80px 0;">
        <div class="container">
            <div class="section-title" style="text-align: center; margin-bottom: 50px;">
                <h2><?php esc_html_e('Recent Relief Efforts', 'bhartiya-krishi'); ?></h2>
            </div>

            <div class="efforts-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
                <!-- Effort 1 -->
                <div class="effort-item" style="background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                    <div class="effort-image" style="height: 200px; overflow: hidden;">
                        <img src="<?php echo esc_url(get_theme_mod('relief_effort_1_image', get_template_directory_uri() . '/assets/images/effort-1.jpg')); ?>" alt="<?php esc_attr_e('Relief Effort', 'bhartiya-krishi'); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div class="effort-content" style="padding: 25px;">
                        <h3><?php echo esc_html(get_theme_mod('relief_effort_1_title', 'Flood Relief in Bihar')); ?></h3>
                        <p class="effort-date" style="color: #4a7c59; margin-bottom: 15px;"><?php echo esc_html(get_theme_mod('relief_effort_1_date', 'August 2023')); ?></p>
                        <p><?php echo esc_html(get_theme_mod('relief_effort_1_content', 'Provided emergency assistance to 5,000 farming families affected by severe flooding in Bihar, including food supplies, temporary shelter, and agricultural recovery support.')); ?></p>
                    </div>
                </div>

                <!-- Effort 2 -->
                <div class="effort-item" style="background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                    <div class="effort-image" style="height: 200px; overflow: hidden;">
                        <img src="<?php echo esc_url(get_theme_mod('relief_effort_2_image', get_template_directory_uri() . '/assets/images/effort-2.jpg')); ?>" alt="<?php esc_attr_e('Relief Effort', 'bhartiya-krishi'); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div class="effort-content" style="padding: 25px;">
                        <h3><?php echo esc_html(get_theme_mod('relief_effort_2_title', 'Drought Response in Maharashtra')); ?></h3>
                        <p class="effort-date" style="color: #4a7c59; margin-bottom: 15px;"><?php echo esc_html(get_theme_mod('relief_effort_2_date', 'April 2023')); ?></p>
                        <p><?php echo esc_html(get_theme_mod('relief_effort_2_content', 'Implemented water conservation projects and distributed drought-resistant seeds to 3,000 farmers in drought-affected regions of Maharashtra.')); ?></p>
                    </div>
                </div>

                <!-- Effort 3 -->
                <div class="effort-item" style="background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                    <div class="effort-image" style="height: 200px; overflow: hidden;">
                        <img src="<?php echo esc_url(get_theme_mod('relief_effort_3_image', get_template_directory_uri() . '/assets/images/effort-3.jpg')); ?>" alt="<?php esc_attr_e('Relief Effort', 'bhartiya-krishi'); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div class="effort-content" style="padding: 25px;">
                        <h3><?php echo esc_html(get_theme_mod('relief_effort_3_title', 'Cyclone Recovery in Odisha')); ?></h3>
                        <p class="effort-date" style="color: #4a7c59; margin-bottom: 15px;"><?php echo esc_html(get_theme_mod('relief_effort_3_date', 'November 2022')); ?></p>
                        <p><?php echo esc_html(get_theme_mod('relief_effort_3_content', 'Supported 2,500 farming families in coastal Odisha with rebuilding homes, restoring agricultural land, and replanting crops after a devastating cyclone.')); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How You Can Help -->
    <section class="how-you-can-help" style="padding: 80px 0; background-color: #f5f5f5;">
        <div class="container">
            <div class="section-title" style="text-align: center; margin-bottom: 50px;">
                <h2><?php esc_html_e('How You Can Help', 'bhartiya-krishi'); ?></h2>
            </div>

            <div class="help-options" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
                <!-- Option 1 -->
                <div class="help-item" style="background-color: #fff; border-radius: 8px; padding: 30px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); text-align: center;">
                    <div class="help-icon" style="font-size: 3rem; color: #4a7c59; margin-bottom: 20px;">
                        <i class="fas fa-donate"></i>
                    </div>
                    <h3><?php esc_html_e('Donate to Disaster Relief Fund', 'bhartiya-krishi'); ?></h3>
                    <p><?php esc_html_e('Your financial contribution helps us respond quickly and effectively to disasters affecting farming communities.', 'bhartiya-krishi'); ?></p>
                    <a href="<?php echo esc_url(get_permalink(get_page_by_path('donate'))); ?>" class="btn" style="display: inline-block; padding: 10px 20px; background-color: #4a7c59; color: #fff; border-radius: 4px; margin-top: 15px;"><?php esc_html_e('Donate Now', 'bhartiya-krishi'); ?></a>
                </div>

                <!-- Option 2 -->
                <div class="help-item" style="background-color: #fff; border-radius: 8px; padding: 30px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); text-align: center;">
                    <div class="help-icon" style="font-size: 3rem; color: #4a7c59; margin-bottom: 20px;">
                        <i class="fas fa-hands-helping"></i>
                    </div>
                    <h3><?php esc_html_e('Volunteer for Relief Work', 'bhartiya-krishi'); ?></h3>
                    <p><?php esc_html_e('Join our disaster response teams to provide on-ground support during relief and recovery operations.', 'bhartiya-krishi'); ?></p>
                    <a href="<?php echo esc_url(get_permalink(get_page_by_path('contact'))); ?>" class="btn" style="display: inline-block; padding: 10px 20px; background-color: #4a7c59; color: #fff; border-radius: 4px; margin-top: 15px;"><?php esc_html_e('Volunteer', 'bhartiya-krishi'); ?></a>
                </div>

                <!-- Option 3 -->
                <div class="help-item" style="background-color: #fff; border-radius: 8px; padding: 30px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); text-align: center;">
                    <div class="help-icon" style="font-size: 3rem; color: #4a7c59; margin-bottom: 20px;">
                        <i class="fas fa-bullhorn"></i>
                    </div>
                    <h3><?php esc_html_e('Spread Awareness', 'bhartiya-krishi'); ?></h3>
                    <p><?php esc_html_e('Help raise awareness about the challenges faced by farming communities during disasters and the importance of support.', 'bhartiya-krishi'); ?></p>
                    <div class="social-share" style="margin-top: 15px;">
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo esc_url(get_permalink()); ?>" target="_blank" style="display: inline-block; margin: 0 5px; color: #4a7c59; font-size: 1.5rem;"><i class="fab fa-facebook"></i></a>
                        <a href="https://twitter.com/intent/tweet?url=<?php echo esc_url(get_permalink()); ?>&text=<?php echo esc_attr(get_the_title()); ?>" target="_blank" style="display: inline-block; margin: 0 5px; color: #4a7c59; font-size: 1.5rem;"><i class="fab fa-twitter"></i></a>
                        <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo esc_url(get_permalink()); ?>" target="_blank" style="display: inline-block; margin: 0 5px; color: #4a7c59; font-size: 1.5rem;"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Emergency Contact -->
    <section class="emergency-contact" style="padding: 60px 0; background-color: #4a7c59; color: #fff; text-align: center;">
        <div class="container">
            <h2><?php esc_html_e('Emergency Contact', 'bhartiya-krishi'); ?></h2>
            <p><?php esc_html_e('If you are a farmer affected by a disaster or know someone who needs immediate assistance:', 'bhartiya-krishi'); ?></p>
            <div class="contact-info" style="margin-top: 20px;">
                <p><i class="fas fa-phone-alt" style="margin-right: 10px;"></i> <?php echo esc_html(get_theme_mod('emergency_hotline', '+91 1800-XXX-XXXX')); ?> (<?php esc_html_e('Toll-Free Hotline', 'bhartiya-krishi'); ?>)</p>
                <p><i class="fas fa-envelope" style="margin-right: 10px;"></i> <?php echo esc_html(get_theme_mod('emergency_email', 'emergency@bhartiyakrishifoundation.org')); ?></p>
            </div>
        </div>
    </section>
</main><!-- #main -->

<?php
get_footer();