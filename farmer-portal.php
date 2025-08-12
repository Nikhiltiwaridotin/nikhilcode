<?php
/**
 * Template Name: Farmer Portal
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
            <p class="lead" style="font-size: 1.25rem; max-width: 800px; margin: 20px auto 0;">
                <?php echo esc_html(get_theme_mod('farmer_portal_header_text', 'Access government schemes, agricultural resources, and support services all in one place.')); ?>
            </p>
        </div>
    </section>

    <!-- Portal Introduction -->
    <section class="portal-intro" style="padding: 80px 0;">
        <div class="container">
            <div class="intro-content" style="display: grid; grid-template-columns: 1fr 1fr; gap: 50px; align-items: center;">
                <div class="intro-image">
                    <img src="<?php echo esc_url(get_theme_mod('farmer_portal_intro_image', get_template_directory_uri() . '/assets/images/farmer-portal-intro.jpg')); ?>" alt="<?php esc_attr_e('Farmer Portal', 'bhartiya-krishi'); ?>" style="width: 100%; height: auto; border-radius: 8px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                </div>
                <div class="intro-text">
                    <h2><?php esc_html_e('Welcome to the Farmer Portal', 'bhartiya-krishi'); ?></h2>
                    <p><?php echo esc_html(get_theme_mod('farmer_portal_intro_text', 'The Bhartiya Krishi Foundation Farmer Portal is designed to simplify access to government schemes, agricultural resources, and support services for farmers across India. Our goal is to bridge the information gap and empower farmers with the knowledge and tools they need to thrive.')); ?></p>
                    <p><?php echo esc_html(get_theme_mod('farmer_portal_intro_text_additional', 'Through this portal, farmers can learn about available government schemes, apply for benefits, access educational resources on modern farming techniques, connect with agricultural experts, and stay updated on market trends and opportunities.')); ?></p>
                    <div class="portal-cta" style="margin-top: 30px;">
                        <a href="#register" class="btn" style="display: inline-block; padding: 12px 25px; background-color: #4a7c59; color: #fff; border-radius: 4px; text-decoration: none; font-weight: bold; margin-right: 15px;"><?php esc_html_e('Register Now', 'bhartiya-krishi'); ?></a>
                        <a href="#login" class="btn btn-outline" style="display: inline-block; padding: 12px 25px; background-color: transparent; color: #4a7c59; border: 2px solid #4a7c59; border-radius: 4px; text-decoration: none; font-weight: bold;"><?php esc_html_e('Login', 'bhartiya-krishi'); ?></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Portal Features -->
    <section class="portal-features" style="padding: 80px 0; background-color: #f5f5f5;">
        <div class="container">
            <div class="section-title" style="text-align: center; margin-bottom: 50px;">
                <h2><?php esc_html_e('Portal Features', 'bhartiya-krishi'); ?></h2>
                <p><?php esc_html_e('Discover the tools and resources available to support your farming journey', 'bhartiya-krishi'); ?></p>
            </div>

            <div class="features-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
                <!-- Feature 1 -->
                <div class="feature-item" style="background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                    <div class="feature-icon" style="background-color: #4a7c59; padding: 30px; text-align: center;">
                        <i class="fas fa-file-alt" style="font-size: 3rem; color: #fff;"></i>
                    </div>
                    <div class="feature-content" style="padding: 25px;">
                        <h3><?php esc_html_e('Government Scheme Access', 'bhartiya-krishi'); ?></h3>
                        <p><?php esc_html_e('Browse and apply for various government agricultural schemes directly through the portal. Get assistance with documentation and application processes.', 'bhartiya-krishi'); ?></p>
                        <ul style="margin-top: 15px; padding-left: 20px;">
                            <li><?php esc_html_e('Scheme eligibility checker', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Application tracking', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Document upload assistance', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Status notifications', 'bhartiya-krishi'); ?></li>
                        </ul>
                    </div>
                </div>

                <!-- Feature 2 -->
                <div class="feature-item" style="background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                    <div class="feature-icon" style="background-color: #4a7c59; padding: 30px; text-align: center;">
                        <i class="fas fa-graduation-cap" style="font-size: 3rem; color: #fff;"></i>
                    </div>
                    <div class="feature-content" style="padding: 25px;">
                        <h3><?php esc_html_e('Knowledge Center', 'bhartiya-krishi'); ?></h3>
                        <p><?php esc_html_e('Access educational resources on modern farming techniques, crop management, pest control, and sustainable agriculture practices.', 'bhartiya-krishi'); ?></p>
                        <ul style="margin-top: 15px; padding-left: 20px;">
                            <li><?php esc_html_e('Video tutorials', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Downloadable guides', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Seasonal farming calendars', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Best practice documents', 'bhartiya-krishi'); ?></li>
                        </ul>
                    </div>
                </div>

                <!-- Feature 3 -->
                <div class="feature-item" style="background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                    <div class="feature-icon" style="background-color: #4a7c59; padding: 30px; text-align: center;">
                        <i class="fas fa-comments" style="font-size: 3rem; color: #fff;"></i>
                    </div>
                    <div class="feature-content" style="padding: 25px;">
                        <h3><?php esc_html_e('Expert Connect', 'bhartiya-krishi'); ?></h3>
                        <p><?php esc_html_e('Connect with agricultural experts, extension workers, and fellow farmers to get advice, share experiences, and solve problems.', 'bhartiya-krishi'); ?></p>
                        <ul style="margin-top: 15px; padding-left: 20px;">
                            <li><?php esc_html_e('Ask an expert feature', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Community forums', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Virtual consultation booking', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Success story sharing', 'bhartiya-krishi'); ?></li>
                        </ul>
                    </div>
                </div>

                <!-- Feature 4 -->
                <div class="feature-item" style="background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                    <div class="feature-icon" style="background-color: #4a7c59; padding: 30px; text-align: center;">
                        <i class="fas fa-chart-line" style="font-size: 3rem; color: #fff;"></i>
                    </div>
                    <div class="feature-content" style="padding: 25px;">
                        <h3><?php esc_html_e('Market Intelligence', 'bhartiya-krishi'); ?></h3>
                        <p><?php esc_html_e('Stay updated on market trends, crop prices, demand forecasts, and selling opportunities to maximize your profits.', 'bhartiya-krishi'); ?></p>
                        <ul style="margin-top: 15px; padding-left: 20px;">
                            <li><?php esc_html_e('Price alerts', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Market trend reports', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Buyer-seller connections', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Export opportunity updates', 'bhartiya-krishi'); ?></li>
                        </ul>
                    </div>
                </div>

                <!-- Feature 5 -->
                <div class="feature-item" style="background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                    <div class="feature-icon" style="background-color: #4a7c59; padding: 30px; text-align: center;">
                        <i class="fas fa-mobile-alt" style="font-size: 3rem; color: #fff;"></i>
                    </div>
                    <div class="feature-content" style="padding: 25px;">
                        <h3><?php esc_html_e('Weather & Alerts', 'bhartiya-krishi'); ?></h3>
                        <p><?php esc_html_e('Receive localized weather forecasts, seasonal advisories, and emergency alerts to help you plan your farming activities.', 'bhartiya-krishi'); ?></p>
                        <ul style="margin-top: 15px; padding-left: 20px;">
                            <li><?php esc_html_e('7-day weather forecasts', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Extreme weather alerts', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Seasonal planting advisories', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Pest outbreak warnings', 'bhartiya-krishi'); ?></li>
                        </ul>
                    </div>
                </div>

                <!-- Feature 6 -->
                <div class="feature-item" style="background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                    <div class="feature-icon" style="background-color: #4a7c59; padding: 30px; text-align: center;">
                        <i class="fas fa-rupee-sign" style="font-size: 3rem; color: #fff;"></i>
                    </div>
                    <div class="feature-content" style="padding: 25px;">
                        <h3><?php esc_html_e('Financial Services', 'bhartiya-krishi'); ?></h3>
                        <p><?php esc_html_e('Access information on agricultural loans, insurance options, subsidies, and financial planning tools for farmers.', 'bhartiya-krishi'); ?></p>
                        <ul style="margin-top: 15px; padding-left: 20px;">
                            <li><?php esc_html_e('Loan scheme comparisons', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Insurance policy information', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Subsidy eligibility calculator', 'bhartiya-krishi'); ?></li>
                            <li><?php esc_html_e('Financial planning tools', 'bhartiya-krishi'); ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="how-it-works" style="padding: 80px 0;">
        <div class="container">
            <div class="section-title" style="text-align: center; margin-bottom: 50px;">
                <h2><?php esc_html_e('How It Works', 'bhartiya-krishi'); ?></h2>
                <p><?php esc_html_e('Getting started with the Farmer Portal is simple', 'bhartiya-krishi'); ?></p>
            </div>

            <div class="steps" style="max-width: 800px; margin: 0 auto;">
                <!-- Step 1 -->
                <div class="step" style="display: flex; margin-bottom: 40px;">
                    <div class="step-number" style="flex-shrink: 0; width: 50px; height: 50px; background-color: #4a7c59; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin-right: 20px;">
                        1
                    </div>
                    <div class="step-content">
                        <h3><?php esc_html_e('Register for an Account', 'bhartiya-krishi'); ?></h3>
                        <p><?php esc_html_e('Complete a simple registration form with your basic information. You can register online or visit one of our field offices for assistance.', 'bhartiya-krishi'); ?></p>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="step" style="display: flex; margin-bottom: 40px;">
                    <div class="step-number" style="flex-shrink: 0; width: 50px; height: 50px; background-color: #4a7c59; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin-right: 20px;">
                        2
                    </div>
                    <div class="step-content">
                        <h3><?php esc_html_e('Complete Your Profile', 'bhartiya-krishi'); ?></h3>
                        <p><?php esc_html_e('Add details about your farm, crops, and specific interests to receive personalized recommendations and support.', 'bhartiya-krishi'); ?></p>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="step" style="display: flex; margin-bottom: 40px;">
                    <div class="step-number" style="flex-shrink: 0; width: 50px; height: 50px; background-color: #4a7c59; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin-right: 20px;">
                        3
                    </div>
                    <div class="step-content">
                        <h3><?php esc_html_e('Explore Available Services', 'bhartiya-krishi'); ?></h3>
                        <p><?php esc_html_e('Browse through the various features and resources available on the portal, from government schemes to educational content.', 'bhartiya-krishi'); ?></p>
                    </div>
                </div>

                <!-- Step 4 -->
                <div class="step" style="display: flex;">
                    <div class="step-number" style="flex-shrink: 0; width: 50px; height: 50px; background-color: #4a7c59; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin-right: 20px;">
                        4
                    </div>
                    <div class="step-content">
                        <h3><?php esc_html_e('Get Support When Needed', 'bhartiya-krishi'); ?></h3>
                        <p><?php esc_html_e('Our team is available to assist you with any questions or challenges you may face while using the portal. Contact us through the portal, by phone, or visit our field offices.', 'bhartiya-krishi'); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Registration & Login -->
    <section id="register" class="registration-login" style="padding: 80px 0; background-color: #f5f5f5;">
        <div class="container">
            <div class="section-title" style="text-align: center; margin-bottom: 50px;">
                <h2><?php esc_html_e('Join the Farmer Portal', 'bhartiya-krishi'); ?></h2>
                <p><?php esc_html_e('Register for an account to access all features or log in if you already have an account', 'bhartiya-krishi'); ?></p>
            </div>

            <div class="auth-container" style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; max-width: 1000px; margin: 0 auto;">
                <!-- Registration Form -->
                <div class="register-form" style="background-color: #fff; border-radius: 8px; padding: 30px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                    <h3 style="margin-bottom: 20px; color: #4a7c59;"><?php esc_html_e('Register', 'bhartiya-krishi'); ?></h3>
                    <form>
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label for="full-name" style="display: block; margin-bottom: 8px;"><?php esc_html_e('Full Name', 'bhartiya-krishi'); ?></label>
                            <input type="text" id="full-name" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                        </div>
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label for="mobile" style="display: block; margin-bottom: 8px;"><?php esc_html_e('Mobile Number', 'bhartiya-krishi'); ?></label>
                            <input type="tel" id="mobile" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                        </div>
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label for="email" style="display: block; margin-bottom: 8px;"><?php esc_html_e('Email Address (Optional)', 'bhartiya-krishi'); ?></label>
                            <input type="email" id="email" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                        </div>
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label for="village" style="display: block; margin-bottom: 8px;"><?php esc_html_e('Village/Town', 'bhartiya-krishi'); ?></label>
                            <input type="text" id="village" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                        </div>
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label for="district" style="display: block; margin-bottom: 8px;"><?php esc_html_e('District', 'bhartiya-krishi'); ?></label>
                            <input type="text" id="district" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                        </div>
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label for="state" style="display: block; margin-bottom: 8px;"><?php esc_html_e('State', 'bhartiya-krishi'); ?></label>
                            <select id="state" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                                <option value=""><?php esc_html_e('Select State', 'bhartiya-krishi'); ?></option>
                                <option value="Andhra Pradesh"><?php esc_html_e('Andhra Pradesh', 'bhartiya-krishi'); ?></option>
                                <option value="Bihar"><?php esc_html_e('Bihar', 'bhartiya-krishi'); ?></option>
                                <option value="Gujarat"><?php esc_html_e('Gujarat', 'bhartiya-krishi'); ?></option>
                                <option value="Haryana"><?php esc_html_e('Haryana', 'bhartiya-krishi'); ?></option>
                                <option value="Karnataka"><?php esc_html_e('Karnataka', 'bhartiya-krishi'); ?></option>
                                <option value="Maharashtra"><?php esc_html_e('Maharashtra', 'bhartiya-krishi'); ?></option>
                                <option value="Punjab"><?php esc_html_e('Punjab', 'bhartiya-krishi'); ?></option>
                                <option value="Rajasthan"><?php esc_html_e('Rajasthan', 'bhartiya-krishi'); ?></option>
                                <option value="Tamil Nadu"><?php esc_html_e('Tamil Nadu', 'bhartiya-krishi'); ?></option>
                                <option value="Uttar Pradesh"><?php esc_html_e('Uttar Pradesh', 'bhartiya-krishi'); ?></option>
                                <!-- Add more states as needed -->
                            </select>
                        </div>
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label for="password" style="display: block; margin-bottom: 8px;"><?php esc_html_e('Create Password', 'bhartiya-krishi'); ?></label>
                            <input type="password" id="password" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                        </div>
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label for="confirm-password" style="display: block; margin-bottom: 8px;"><?php esc_html_e('Confirm Password', 'bhartiya-krishi'); ?></label>
                            <input type="password" id="confirm-password" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                        </div>
                        <button type="submit" style="width: 100%; padding: 12px; background-color: #4a7c59; color: #fff; border: none; border-radius: 4px; font-weight: bold; cursor: pointer;"><?php esc_html_e('Register', 'bhartiya-krishi'); ?></button>
                    </form>
                </div>

                <!-- Login Form -->
                <div id="login" class="login-form" style="background-color: #fff; border-radius: 8px; padding: 30px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                    <h3 style="margin-bottom: 20px; color: #4a7c59;"><?php esc_html_e('Login', 'bhartiya-krishi'); ?></h3>
                    <form>
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label for="login-mobile" style="display: block; margin-bottom: 8px;"><?php esc_html_e('Mobile Number', 'bhartiya-krishi'); ?></label>
                            <input type="tel" id="login-mobile" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                        </div>
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label for="login-password" style="display: block; margin-bottom: 8px;"><?php esc_html_e('Password', 'bhartiya-krishi'); ?></label>
                            <input type="password" id="login-password" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                        </div>
                        <div class="form-options" style="display: flex; justify-content: space-between; margin-bottom: 20px;">
                            <div class="remember-me">
                                <input type="checkbox" id="remember" style="margin-right: 5px;">
                                <label for="remember"><?php esc_html_e('Remember me', 'bhartiya-krishi'); ?></label>
                            </div>
                            <a href="#" style="color: #4a7c59;"><?php esc_html_e('Forgot Password?', 'bhartiya-krishi'); ?></a>
                        </div>
                        <button type="submit" style="width: 100%; padding: 12px; background-color: #4a7c59; color: #fff; border: none; border-radius: 4px; font-weight: bold; cursor: pointer;"><?php esc_html_e('Login', 'bhartiya-krishi'); ?></button>
                    </form>

                    <div class="alternative-login" style="margin-top: 30px;">
                        <p style="text-align: center; margin-bottom: 15px;"><?php esc_html_e('Or login with OTP', 'bhartiya-krishi'); ?></p>
                        <button type="button" style="width: 100%; padding: 12px; background-color: transparent; color: #4a7c59; border: 2px solid #4a7c59; border-radius: 4px; font-weight: bold; cursor: pointer;"><?php esc_html_e('Login with OTP', 'bhartiya-krishi'); ?></button>
                    </div>

                    <div class="offline-assistance" style="margin-top: 40px; padding-top: 20px; border-top: 1px solid #eee;">
                        <h4 style="margin-bottom: 15px;"><?php esc_html_e('Need Help?', 'bhartiya-krishi'); ?></h4>
                        <p><?php esc_html_e('Visit our nearest field office for in-person registration and login assistance.', 'bhartiya-krishi'); ?></p>
                        <a href="<?php echo esc_url(get_permalink(get_page_by_path('contact'))); ?>" style="color: #4a7c59; font-weight: bold;"><?php esc_html_e('Find Nearest Office', 'bhartiya-krishi'); ?></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Success Stories -->
    <section class="success-stories" style="padding: 80px 0;">
        <div class="container">
            <div class="section-title" style="text-align: center; margin-bottom: 50px;">
                <h2><?php esc_html_e('Success Stories', 'bhartiya-krishi'); ?></h2>
                <p><?php esc_html_e('Hear from farmers who have benefited from our portal', 'bhartiya-krishi'); ?></p>
            </div>

            <div class="stories-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
                <!-- Story 1 -->
                <div class="story-item" style="background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                    <div class="story-image" style="height: 200px; overflow: hidden;">
                        <img src="<?php echo esc_url(get_theme_mod('success_story_1_image', get_template_directory_uri() . '/assets/images/success-1.jpg')); ?>" alt="<?php esc_attr_e('Success Story', 'bhartiya-krishi'); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div class="story-content" style="padding: 25px;">
                        <h3><?php echo esc_html(get_theme_mod('success_story_1_name', 'Rajesh Patel')); ?></h3>
                        <p class="story-location" style="color: #4a7c59; margin-bottom: 15px;"><?php echo esc_html(get_theme_mod('success_story_1_location', 'Ahmedabad, Gujarat')); ?></p>
                        <p><?php echo esc_html(get_theme_mod('success_story_1_content', '"Through the Farmer Portal, I learned about the PM-KISAN scheme and successfully applied for it. The step-by-step guidance made the process simple, and now I receive regular financial support that has helped me invest in better seeds and equipment."')); ?></p>
                    </div>
                </div>

                <!-- Story 2 -->
                <div class="story-item" style="background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                    <div class="story-image" style="height: 200px; overflow: hidden;">
                        <img src="<?php echo esc_url(get_theme_mod('success_story_2_image', get_template_directory_uri() . '/assets/images/success-2.jpg')); ?>" alt="<?php esc_attr_e('Success Story', 'bhartiya-krishi'); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div class="story-content" style="padding: 25px;">
                        <h3><?php echo esc_html(get_theme_mod('success_story_2_name', 'Sunita Devi')); ?></h3>
                        <p class="story-location" style="color: #4a7c59; margin-bottom: 15px;"><?php echo esc_html(get_theme_mod('success_story_2_location', 'Patna, Bihar')); ?></p>
                        <p><?php echo esc_html(get_theme_mod('success_story_2_content', '"The Knowledge Center on the portal has transformed my farming practices. I learned about organic pest control methods that have reduced my costs and improved the quality of my crops. The video tutorials were especially helpful as they showed practical demonstrations."')); ?></p>
                    </div>
                </div>

                <!-- Story 3 -->
                <div class="story-item" style="background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                    <div class="story-image" style="height: 200px; overflow: hidden;">
                        <img src="<?php echo esc_url(get_theme_mod('success_story_3_image', get_template_directory_uri() . '/assets/images/success-3.jpg')); ?>" alt="<?php esc_attr_e('Success Story', 'bhartiya-krishi'); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div class="story-content" style="padding: 25px;">
                        <h3><?php echo esc_html(get_theme_mod('success_story_3_name', 'Mohan Singh')); ?></h3>
                        <p class="story-location" style="color: #4a7c59; margin-bottom: 15px;"><?php echo esc_html(get_theme_mod('success_story_3_location', 'Jaipur, Rajasthan')); ?></p>
                        <p><?php echo esc_html(get_theme_mod('success_story_3_content', '"The Market Intelligence feature helped me time my crop sales perfectly. By monitoring price trends through the portal, I was able to sell my wheat at a much better price than I would have otherwise. This has significantly increased my income this season."')); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="portal-faq" style="padding: 80px 0; background-color: #f5f5f5;">
        <div class="container">
            <div class="section-title" style="text-align: center; margin-bottom: 50px;">
                <h2><?php esc_html_e('Frequently Asked Questions', 'bhartiya-krishi'); ?></h2>
                <p><?php esc_html_e('Find answers to common questions about the Farmer Portal', 'bhartiya-krishi'); ?></p>
            </div>

            <div class="faq-container" style="max-width: 800px; margin: 0 auto;">
                <!-- FAQ Item 1 -->
                <div class="faq-item" style="margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 20px;">
                    <h3 style="margin-bottom: 10px; color: #4a7c59;"><?php esc_html_e('Is the Farmer Portal free to use?', 'bhartiya-krishi'); ?></h3>
                    <p><?php esc_html_e('Yes, the Farmer Portal is completely free for all farmers. There are no registration fees or subscription charges to access any of the features or resources on the portal.', 'bhartiya-krishi'); ?></p>
                </div>

                <!-- FAQ Item 2 -->
                <div class="faq-item" style="margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 20px;">
                    <h3 style="margin-bottom: 10px; color: #4a7c59;"><?php esc_html_e('Do I need a smartphone to use the portal?', 'bhartiya-krishi'); ?></h3>
                    <p><?php esc_html_e('While the portal is optimized for smartphones, you can also access it from any computer with internet access. For farmers without internet access, our field offices provide assistance with portal services.', 'bhartiya-krishi'); ?></p>
                </div>

                <!-- FAQ Item 3 -->
                <div class="faq-item" style="margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 20px;">
                    <h3 style="margin-bottom: 10px; color: #4a7c59;"><?php esc_html_e('How do I apply for government schemes through the portal?', 'bhartiya-krishi'); ?></h3>
                    <p><?php esc_html_e('After logging in, navigate to the Government Scheme Access section, browse available schemes, check your eligibility, and follow the guided application process. Our team is available to assist with documentation and submission if needed.', 'bhartiya-krishi'); ?></p>
                </div>

                <!-- FAQ Item 4 -->
                <div class="faq-item" style="margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 20px;">
                    <h3 style="margin-bottom: 10px; color: #4a7c59;"><?php esc_html_e('Is my personal information secure on the portal?', 'bhartiya-krishi'); ?></h3>
                    <p><?php esc_html_e('Yes, we implement robust security measures to protect your personal information. Your data is encrypted and stored securely, and we never share your information with third parties without your consent.', 'bhartiya-krishi'); ?></p>
                </div>

                <!-- FAQ Item 5 -->
                <div class="faq-item">
                    <h3 style="margin-bottom: 10px; color: #4a7c59;"><?php esc_html_e('How can I get help if I face issues with the portal?', 'bhartiya-krishi'); ?></h3>
                    <p><?php esc_html_e('You can contact our support team through the Help section on the portal, call our toll-free helpline at 1800-XXX-XXXX, or visit any of our field offices for in-person assistance.', 'bhartiya-krishi'); ?></p>
                </div>
            </div>

            <div class="more-questions" style="text-align: center; margin-top: 40px;">
                <p><?php esc_html_e('Have more questions about the Farmer Portal?', 'bhartiya-krishi'); ?></p>
                <a href="<?php echo esc_url(get_permalink(get_page_by_path('contact'))); ?>" class="btn" style="display: inline-block; padding: 10px 25px; background-color: #4a7c59; color: #fff; border-radius: 4px; margin-top: 10px; text-decoration: none;"><?php esc_html_e('Contact Us', 'bhartiya-krishi'); ?></a>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="portal-cta" style="padding: 60px 0; background-color: #4a7c59; color: #fff; text-align: center;">
        <div class="container">
            <h2><?php esc_html_e('Join Thousands of Farmers Benefiting from the Portal', 'bhartiya-krishi'); ?></h2>
            <p style="max-width: 800px; margin: 20px auto;"><?php esc_html_e('Register today to access government schemes, agricultural knowledge, expert advice, market intelligence, and more - all in one place.', 'bhartiya-krishi'); ?></p>
            <a href="#register" class="btn" style="display: inline-block; margin-top: 20px; padding: 12px 30px; background-color: #fff; color: #4a7c59; border-radius: 4px; text-decoration: none; font-weight: bold;"><?php esc_html_e('Register Now', 'bhartiya-krishi'); ?></a>
        </div>
    </section>
</main><!-- #main -->

<?php
get_footer();