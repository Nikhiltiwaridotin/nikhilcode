<?php
/**
 * Template Name: About Us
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

    <!-- Mission & Vision Section -->
    <section class="mission-vision-section" style="padding: 80px 0;">
        <div class="container">
            <div class="row" style="display: flex; flex-wrap: wrap; margin: 0 -15px;">
                <div class="col" style="flex: 0 0 50%; max-width: 50%; padding: 0 15px;">
                    <div class="mission-box" style="background-color: #fff; border-radius: 8px; padding: 40px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); height: 100%;">
                        <h2 style="color: #4a7c59; margin-bottom: 20px;"><?php esc_html_e('Our Mission', 'bhartiya-krishi'); ?></h2>
                        <p><?php echo esc_html(get_theme_mod('mission_text', 'To empower Indian farmers by ensuring direct access to government schemes, providing technical knowledge, and creating sustainable agricultural solutions that improve livelihoods and strengthen rural communities.')); ?></p>
                    </div>
                </div>
                <div class="col" style="flex: 0 0 50%; max-width: 50%; padding: 0 15px;">
                    <div class="vision-box" style="background-color: #fff; border-radius: 8px; padding: 40px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); height: 100%;">
                        <h2 style="color: #4a7c59; margin-bottom: 20px;"><?php esc_html_e('Our Vision', 'bhartiya-krishi'); ?></h2>
                        <p><?php echo esc_html(get_theme_mod('vision_text', 'A thriving agricultural sector where farmers are economically secure, environmentally sustainable, and equipped with the knowledge and resources to adapt to changing conditions and challenges.')); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Content -->
    <section class="about-content-section" style="padding: 0 0 80px;">
        <div class="container">
            <div class="entry-content">
                <?php
                while (have_posts()) :
                    the_post();
                    the_content();
                endwhile;
                ?>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="team-section" style="padding: 80px 0; background-color: #f5f5f5;">
        <div class="container">
            <div class="section-title" style="text-align: center; margin-bottom: 50px;">
                <h2><?php esc_html_e('Our Team', 'bhartiya-krishi'); ?></h2>
            </div>
            <div class="team-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px;">
                <!-- Team Member 1 -->
                <div class="team-member" style="background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); text-align: center;">
                    <div class="member-image" style="height: 250px; overflow: hidden;">
                        <img src="<?php echo esc_url(get_theme_mod('team_member_1_image', get_template_directory_uri() . '/assets/images/team-1.jpg')); ?>" alt="<?php esc_attr_e('Team Member', 'bhartiya-krishi'); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div class="member-info" style="padding: 25px;">
                        <h3 style="margin-bottom: 5px;"><?php echo esc_html(get_theme_mod('team_member_1_name', 'Rajesh Kumar')); ?></h3>
                        <p class="member-position" style="color: #4a7c59; margin-bottom: 15px;"><?php echo esc_html(get_theme_mod('team_member_1_position', 'Executive Director')); ?></p>
                        <p><?php echo esc_html(get_theme_mod('team_member_1_bio', 'With over 20 years of experience in agricultural development, Rajesh leads our organization with passion and expertise.')); ?></p>
                    </div>
                </div>

                <!-- Team Member 2 -->
                <div class="team-member" style="background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); text-align: center;">
                    <div class="member-image" style="height: 250px; overflow: hidden;">
                        <img src="<?php echo esc_url(get_theme_mod('team_member_2_image', get_template_directory_uri() . '/assets/images/team-2.jpg')); ?>" alt="<?php esc_attr_e('Team Member', 'bhartiya-krishi'); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div class="member-info" style="padding: 25px;">
                        <h3 style="margin-bottom: 5px;"><?php echo esc_html(get_theme_mod('team_member_2_name', 'Priya Singh')); ?></h3>
                        <p class="member-position" style="color: #4a7c59; margin-bottom: 15px;"><?php echo esc_html(get_theme_mod('team_member_2_position', 'Program Director')); ?></p>
                        <p><?php echo esc_html(get_theme_mod('team_member_2_bio', 'Priya oversees our program implementation, ensuring that our initiatives create meaningful impact for farming communities.')); ?></p>
                    </div>
                </div>

                <!-- Team Member 3 -->
                <div class="team-member" style="background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); text-align: center;">
                    <div class="member-image" style="height: 250px; overflow: hidden;">
                        <img src="<?php echo esc_url(get_theme_mod('team_member_3_image', get_template_directory_uri() . '/assets/images/team-3.jpg')); ?>" alt="<?php esc_attr_e('Team Member', 'bhartiya-krishi'); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div class="member-info" style="padding: 25px;">
                        <h3 style="margin-bottom: 5px;"><?php echo esc_html(get_theme_mod('team_member_3_name', 'Amit Patel')); ?></h3>
                        <p class="member-position" style="color: #4a7c59; margin-bottom: 15px;"><?php echo esc_html(get_theme_mod('team_member_3_position', 'Agricultural Expert')); ?></p>
                        <p><?php echo esc_html(get_theme_mod('team_member_3_bio', 'As our lead agricultural expert, Amit provides technical guidance and develops innovative farming solutions.')); ?></p>
                    </div>
                </div>

                <!-- Team Member 4 -->
                <div class="team-member" style="background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); text-align: center;">
                    <div class="member-image" style="height: 250px; overflow: hidden;">
                        <img src="<?php echo esc_url(get_theme_mod('team_member_4_image', get_template_directory_uri() . '/assets/images/team-4.jpg')); ?>" alt="<?php esc_attr_e('Team Member', 'bhartiya-krishi'); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div class="member-info" style="padding: 25px;">
                        <h3 style="margin-bottom: 5px;"><?php echo esc_html(get_theme_mod('team_member_4_name', 'Sunita Sharma')); ?></h3>
                        <p class="member-position" style="color: #4a7c59; margin-bottom: 15px;"><?php echo esc_html(get_theme_mod('team_member_4_position', 'Community Outreach Manager')); ?></p>
                        <p><?php echo esc_html(get_theme_mod('team_member_4_bio', 'Sunita builds strong relationships with farming communities, understanding their needs and ensuring our programs address them effectively.')); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Partners Section -->
    <section class="partners-section" style="padding: 80px 0;">
        <div class="container">
            <div class="section-title" style="text-align: center; margin-bottom: 50px;">
                <h2><?php esc_html_e('Our Partners', 'bhartiya-krishi'); ?></h2>
            </div>
            <div class="partners-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 30px; align-items: center;">
                <!-- Partner logos would be added here -->
                <div class="partner-logo" style="text-align: center;">
                    <img src="<?php echo esc_url(get_theme_mod('partner_1_logo', get_template_directory_uri() . '/assets/images/partner-1.png')); ?>" alt="<?php esc_attr_e('Partner Logo', 'bhartiya-krishi'); ?>" style="max-width: 150px; height: auto;">
                </div>
                <div class="partner-logo" style="text-align: center;">
                    <img src="<?php echo esc_url(get_theme_mod('partner_2_logo', get_template_directory_uri() . '/assets/images/partner-2.png')); ?>" alt="<?php esc_attr_e('Partner Logo', 'bhartiya-krishi'); ?>" style="max-width: 150px; height: auto;">
                </div>
                <div class="partner-logo" style="text-align: center;">
                    <img src="<?php echo esc_url(get_theme_mod('partner_3_logo', get_template_directory_uri() . '/assets/images/partner-3.png')); ?>" alt="<?php esc_attr_e('Partner Logo', 'bhartiya-krishi'); ?>" style="max-width: 150px; height: auto;">
                </div>
                <div class="partner-logo" style="text-align: center;">
                    <img src="<?php echo esc_url(get_theme_mod('partner_4_logo', get_template_directory_uri() . '/assets/images/partner-4.png')); ?>" alt="<?php esc_attr_e('Partner Logo', 'bhartiya-krishi'); ?>" style="max-width: 150px; height: auto;">
                </div>
                <div class="partner-logo" style="text-align: center;">
                    <img src="<?php echo esc_url(get_theme_mod('partner_5_logo', get_template_directory_uri() . '/assets/images/partner-5.png')); ?>" alt="<?php esc_attr_e('Partner Logo', 'bhartiya-krishi'); ?>" style="max-width: 150px; height: auto;">
                </div>
            </div>
        </div>
    </section>
</main><!-- #main -->

<?php
get_footer();