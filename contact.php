<?php
/**
 * Template Name: Contact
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
                <?php echo esc_html(get_theme_mod('contact_header_text', 'We\'re here to help. Reach out to us with any questions, feedback, or inquiries.')); ?>
            </p>
        </div>
    </section>

    <!-- Contact Information -->
    <section class="contact-info" style="padding: 80px 0;">
        <div class="container">
            <div class="contact-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 50px;">
                <!-- Contact Details -->
                <div class="contact-details">
                    <h2><?php esc_html_e('Get in Touch', 'bhartiya-krishi'); ?></h2>
                    <p><?php echo esc_html(get_theme_mod('contact_intro_text', 'We welcome your questions, feedback, and inquiries. Our team is dedicated to supporting farmers and agricultural communities across India.')); ?></p>
                    
                    <div class="contact-methods" style="margin-top: 40px;">
                        <!-- Head Office -->
                        <div class="contact-method" style="margin-bottom: 30px;">
                            <h3 style="color: #4a7c59; margin-bottom: 15px;"><?php esc_html_e('Head Office', 'bhartiya-krishi'); ?></h3>
                            <div class="method-details" style="display: flex; align-items: flex-start;">
                                <div class="method-icon" style="margin-right: 15px; color: #4a7c59;">
                                    <i class="fas fa-map-marker-alt" style="font-size: 1.5rem;"></i>
                                </div>
                                <div class="method-content">
                                    <p style="margin: 0;"><?php echo esc_html(get_theme_mod('contact_address', 'Bhartiya Krishi Foundation, 123 Agricultural Complex, Sector 15, New Delhi - 110001, India')); ?></p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Phone -->
                        <div class="contact-method" style="margin-bottom: 30px;">
                            <h3 style="color: #4a7c59; margin-bottom: 15px;"><?php esc_html_e('Phone', 'bhartiya-krishi'); ?></h3>
                            <div class="method-details" style="display: flex; align-items: flex-start;">
                                <div class="method-icon" style="margin-right: 15px; color: #4a7c59;">
                                    <i class="fas fa-phone-alt" style="font-size: 1.5rem;"></i>
                                </div>
                                <div class="method-content">
                                    <p style="margin: 0;"><?php esc_html_e('Toll-Free Helpline:', 'bhartiya-krishi'); ?> <?php echo esc_html(get_theme_mod('contact_phone_tollfree', '1800-XXX-XXXX')); ?></p>
                                    <p style="margin: 5px 0 0;"><?php esc_html_e('Office:', 'bhartiya-krishi'); ?> <?php echo esc_html(get_theme_mod('contact_phone_office', '+91-XX-XXXX-XXXX')); ?></p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Email -->
                        <div class="contact-method" style="margin-bottom: 30px;">
                            <h3 style="color: #4a7c59; margin-bottom: 15px;"><?php esc_html_e('Email', 'bhartiya-krishi'); ?></h3>
                            <div class="method-details" style="display: flex; align-items: flex-start;">
                                <div class="method-icon" style="margin-right: 15px; color: #4a7c59;">
                                    <i class="fas fa-envelope" style="font-size: 1.5rem;"></i>
                                </div>
                                <div class="method-content">
                                    <p style="margin: 0;"><?php esc_html_e('General Inquiries:', 'bhartiya-krishi'); ?> <?php echo esc_html(get_theme_mod('contact_email_general', 'info@bhartiyakrishi.org')); ?></p>
                                    <p style="margin: 5px 0 0;"><?php esc_html_e('Support:', 'bhartiya-krishi'); ?> <?php echo esc_html(get_theme_mod('contact_email_support', 'support@bhartiyakrishi.org')); ?></p>
                                    <p style="margin: 5px 0 0;"><?php esc_html_e('Partnerships:', 'bhartiya-krishi'); ?> <?php echo esc_html(get_theme_mod('contact_email_partnerships', 'partnerships@bhartiyakrishi.org')); ?></p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Hours -->
                        <div class="contact-method">
                            <h3 style="color: #4a7c59; margin-bottom: 15px;"><?php esc_html_e('Hours of Operation', 'bhartiya-krishi'); ?></h3>
                            <div class="method-details" style="display: flex; align-items: flex-start;">
                                <div class="method-icon" style="margin-right: 15px; color: #4a7c59;">
                                    <i class="fas fa-clock" style="font-size: 1.5rem;"></i>
                                </div>
                                <div class="method-content">
                                    <p style="margin: 0;"><?php esc_html_e('Office Hours:', 'bhartiya-krishi'); ?> <?php echo esc_html(get_theme_mod('contact_hours_office', 'Monday to Friday: 9:00 AM - 5:00 PM')); ?></p>
                                    <p style="margin: 5px 0 0;"><?php esc_html_e('Helpline Hours:', 'bhartiya-krishi'); ?> <?php echo esc_html(get_theme_mod('contact_hours_helpline', 'Monday to Saturday: 8:00 AM - 8:00 PM')); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Social Media -->
                    <div class="social-media" style="margin-top: 40px;">
                        <h3 style="color: #4a7c59; margin-bottom: 15px;"><?php esc_html_e('Connect With Us', 'bhartiya-krishi'); ?></h3>
                        <div class="social-icons" style="display: flex; gap: 15px;">
                            <a href="<?php echo esc_url(get_theme_mod('social_facebook', '#')); ?>" style="display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; background-color: #4a7c59; color: #fff; border-radius: 50%; text-decoration: none;" aria-label="<?php esc_attr_e('Facebook', 'bhartiya-krishi'); ?>">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="<?php echo esc_url(get_theme_mod('social_twitter', '#')); ?>" style="display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; background-color: #4a7c59; color: #fff; border-radius: 50%; text-decoration: none;" aria-label="<?php esc_attr_e('Twitter', 'bhartiya-krishi'); ?>">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="<?php echo esc_url(get_theme_mod('social_instagram', '#')); ?>" style="display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; background-color: #4a7c59; color: #fff; border-radius: 50%; text-decoration: none;" aria-label="<?php esc_attr_e('Instagram', 'bhartiya-krishi'); ?>">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="<?php echo esc_url(get_theme_mod('social_youtube', '#')); ?>" style="display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; background-color: #4a7c59; color: #fff; border-radius: 50%; text-decoration: none;" aria-label="<?php esc_attr_e('YouTube', 'bhartiya-krishi'); ?>">
                                <i class="fab fa-youtube"></i>
                            </a>
                            <a href="<?php echo esc_url(get_theme_mod('social_whatsapp', '#')); ?>" style="display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; background-color: #4a7c59; color: #fff; border-radius: 50%; text-decoration: none;" aria-label="<?php esc_attr_e('WhatsApp', 'bhartiya-krishi'); ?>">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Contact Form -->
                <div class="contact-form" style="background-color: #f5f5f5; padding: 30px; border-radius: 8px;">
                    <h2><?php esc_html_e('Send Us a Message', 'bhartiya-krishi'); ?></h2>
                    <p><?php esc_html_e('Fill out the form below, and we\'ll get back to you as soon as possible.', 'bhartiya-krishi'); ?></p>
                    
                    <form id="contact-form" style="margin-top: 30px;">
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label for="name" style="display: block; margin-bottom: 8px; font-weight: 500;"><?php esc_html_e('Your Name', 'bhartiya-krishi'); ?> <span style="color: #d9534f;">*</span></label>
                            <input type="text" id="name" name="name" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                        </div>
                        
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label for="email" style="display: block; margin-bottom: 8px; font-weight: 500;"><?php esc_html_e('Email Address', 'bhartiya-krishi'); ?> <span style="color: #d9534f;">*</span></label>
                            <input type="email" id="email" name="email" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                        </div>
                        
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label for="phone" style="display: block; margin-bottom: 8px; font-weight: 500;"><?php esc_html_e('Phone Number', 'bhartiya-krishi'); ?></label>
                            <input type="tel" id="phone" name="phone" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                        </div>
                        
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label for="subject" style="display: block; margin-bottom: 8px; font-weight: 500;"><?php esc_html_e('Subject', 'bhartiya-krishi'); ?> <span style="color: #d9534f;">*</span></label>
                            <select id="subject" name="subject" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                                <option value=""><?php esc_html_e('Select a subject', 'bhartiya-krishi'); ?></option>
                                <option value="General Inquiry"><?php esc_html_e('General Inquiry', 'bhartiya-krishi'); ?></option>
                                <option value="Government Schemes"><?php esc_html_e('Government Schemes', 'bhartiya-krishi'); ?></option>
                                <option value="Technical Support"><?php esc_html_e('Technical Support', 'bhartiya-krishi'); ?></option>
                                <option value="Partnership Opportunity"><?php esc_html_e('Partnership Opportunity', 'bhartiya-krishi'); ?></option>
                                <option value="Feedback"><?php esc_html_e('Feedback', 'bhartiya-krishi'); ?></option>
                                <option value="Other"><?php esc_html_e('Other', 'bhartiya-krishi'); ?></option>
                            </select>
                        </div>
                        
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label for="message" style="display: block; margin-bottom: 8px; font-weight: 500;"><?php esc_html_e('Your Message', 'bhartiya-krishi'); ?> <span style="color: #d9534f;">*</span></label>
                            <textarea id="message" name="message" rows="6" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;"></textarea>
                        </div>
                        
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label class="checkbox-container" style="display: flex; align-items: flex-start;">
                                <input type="checkbox" id="consent" name="consent" required style="margin-right: 10px; margin-top: 3px;">
                                <span><?php esc_html_e('I consent to having this website store my submitted information so they can respond to my inquiry.', 'bhartiya-krishi'); ?> <span style="color: #d9534f;">*</span></span>
                            </label>
                        </div>
                        
                        <button type="submit" style="display: inline-block; padding: 12px 25px; background-color: #4a7c59; color: #fff; border: none; border-radius: 4px; font-weight: bold; cursor: pointer;"><?php esc_html_e('Send Message', 'bhartiya-krishi'); ?></button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Field Offices Map -->
    <section class="field-offices" style="padding: 80px 0; background-color: #f5f5f5;">
        <div class="container">
            <div class="section-title" style="text-align: center; margin-bottom: 50px;">
                <h2><?php esc_html_e('Our Field Offices', 'bhartiya-krishi'); ?></h2>
                <p><?php esc_html_e('Find the Bhartiya Krishi Foundation office nearest to you', 'bhartiya-krishi'); ?></p>
            </div>
            
            <div class="map-container" style="height: 500px; background-color: #e9e9e9; border-radius: 8px; overflow: hidden; margin-bottom: 40px;">
                <!-- Map will be embedded here using WordPress customizer settings -->
                <?php echo get_theme_mod('contact_map_embed', '<div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background-color: #e9e9e9;"><p>Map will be displayed here</p></div>'); ?>
            </div>
            
            <div class="office-locations" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 30px;">
                <!-- North Region Office -->
                <div class="office-card" style="background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                    <div class="office-header" style="background-color: #4a7c59; color: #fff; padding: 15px;">
                        <h3 style="margin: 0;"><?php esc_html_e('North Region Office', 'bhartiya-krishi'); ?></h3>
                    </div>
                    <div class="office-details" style="padding: 20px;">
                        <p style="margin: 0 0 10px;"><?php echo esc_html(get_theme_mod('office_north_address', '45 Agricultural Zone, Sector 8, New Delhi - 110001')); ?></p>
                        <p style="margin: 0 0 10px;"><?php esc_html_e('Phone:', 'bhartiya-krishi'); ?> <?php echo esc_html(get_theme_mod('office_north_phone', '+91-XX-XXXX-XXXX')); ?></p>
                        <p style="margin: 0 0 10px;"><?php esc_html_e('Email:', 'bhartiya-krishi'); ?> <?php echo esc_html(get_theme_mod('office_north_email', 'north@bhartiyakrishi.org')); ?></p>
                        <p style="margin: 0;"><?php esc_html_e('Hours:', 'bhartiya-krishi'); ?> <?php echo esc_html(get_theme_mod('office_north_hours', 'Monday to Friday: 9:00 AM - 5:00 PM')); ?></p>
                    </div>
                </div>
                
                <!-- South Region Office -->
                <div class="office-card" style="background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                    <div class="office-header" style="background-color: #4a7c59; color: #fff; padding: 15px;">
                        <h3 style="margin: 0;"><?php esc_html_e('South Region Office', 'bhartiya-krishi'); ?></h3>
                    </div>
                    <div class="office-details" style="padding: 20px;">
                        <p style="margin: 0 0 10px;"><?php echo esc_html(get_theme_mod('office_south_address', '78 Rural Development Center, Bangalore - 560001')); ?></p>
                        <p style="margin: 0 0 10px;"><?php esc_html_e('Phone:', 'bhartiya-krishi'); ?> <?php echo esc_html(get_theme_mod('office_south_phone', '+91-XX-XXXX-XXXX')); ?></p>
                        <p style="margin: 0 0 10px;"><?php esc_html_e('Email:', 'bhartiya-krishi'); ?> <?php echo esc_html(get_theme_mod('office_south_email', 'south@bhartiyakrishi.org')); ?></p>
                        <p style="margin: 0;"><?php esc_html_e('Hours:', 'bhartiya-krishi'); ?> <?php echo esc_html(get_theme_mod('office_south_hours', 'Monday to Friday: 9:00 AM - 5:00 PM')); ?></p>
                    </div>
                </div>
                
                <!-- East Region Office -->
                <div class="office-card" style="background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                    <div class="office-header" style="background-color: #4a7c59; color: #fff; padding: 15px;">
                        <h3 style="margin: 0;"><?php esc_html_e('East Region Office', 'bhartiya-krishi'); ?></h3>
                    </div>
                    <div class="office-details" style="padding: 20px;">
                        <p style="margin: 0 0 10px;"><?php echo esc_html(get_theme_mod('office_east_address', '23 Farmer Support Complex, Kolkata - 700001')); ?></p>
                        <p style="margin: 0 0 10px;"><?php esc_html_e('Phone:', 'bhartiya-krishi'); ?> <?php echo esc_html(get_theme_mod('office_east_phone', '+91-XX-XXXX-XXXX')); ?></p>
                        <p style="margin: 0 0 10px;"><?php esc_html_e('Email:', 'bhartiya-krishi'); ?> <?php echo esc_html(get_theme_mod('office_east_email', 'east@bhartiyakrishi.org')); ?></p>
                        <p style="margin: 0;"><?php esc_html_e('Hours:', 'bhartiya-krishi'); ?> <?php echo esc_html(get_theme_mod('office_east_hours', 'Monday to Friday: 9:00 AM - 5:00 PM')); ?></p>
                    </div>
                </div>
                
                <!-- West Region Office -->
                <div class="office-card" style="background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                    <div class="office-header" style="background-color: #4a7c59; color: #fff; padding: 15px;">
                        <h3 style="margin: 0;"><?php esc_html_e('West Region Office', 'bhartiya-krishi'); ?></h3>
                    </div>
                    <div class="office-details" style="padding: 20px;">
                        <p style="margin: 0 0 10px;"><?php echo esc_html(get_theme_mod('office_west_address', '56 Agricultural Extension Center, Mumbai - 400001')); ?></p>
                        <p style="margin: 0 0 10px;"><?php esc_html_e('Phone:', 'bhartiya-krishi'); ?> <?php echo esc_html(get_theme_mod('office_west_phone', '+91-XX-XXXX-XXXX')); ?></p>
                        <p style="margin: 0 0 10px;"><?php esc_html_e('Email:', 'bhartiya-krishi'); ?> <?php echo esc_html(get_theme_mod('office_west_email', 'west@bhartiyakrishi.org')); ?></p>
                        <p style="margin: 0;"><?php esc_html_e('Hours:', 'bhartiya-krishi'); ?> <?php echo esc_html(get_theme_mod('office_west_hours', 'Monday to Friday: 9:00 AM - 5:00 PM')); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="contact-faq" style="padding: 80px 0;">
        <div class="container">
            <div class="section-title" style="text-align: center; margin-bottom: 50px;">
                <h2><?php esc_html_e('Frequently Asked Questions', 'bhartiya-krishi'); ?></h2>
                <p><?php esc_html_e('Find answers to common questions about contacting us', 'bhartiya-krishi'); ?></p>
            </div>
            
            <div class="faq-container" style="max-width: 800px; margin: 0 auto;">
                <!-- FAQ Item 1 -->
                <div class="faq-item" style="margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 20px;">
                    <h3 style="margin-bottom: 10px; color: #4a7c59;"><?php esc_html_e('How quickly will I receive a response to my inquiry?', 'bhartiya-krishi'); ?></h3>
                    <p><?php esc_html_e('We strive to respond to all inquiries within 24-48 hours during business days. For urgent matters, we recommend calling our toll-free helpline for immediate assistance.', 'bhartiya-krishi'); ?></p>
                </div>
                
                <!-- FAQ Item 2 -->
                <div class="faq-item" style="margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 20px;">
                    <h3 style="margin-bottom: 10px; color: #4a7c59;"><?php esc_html_e('Can I visit your office without an appointment?', 'bhartiya-krishi'); ?></h3>
                    <p><?php esc_html_e('Yes, our offices are open to visitors during regular business hours. However, for specialized assistance or to meet with specific team members, we recommend scheduling an appointment in advance to ensure availability.', 'bhartiya-krishi'); ?></p>
                </div>
                
                <!-- FAQ Item 3 -->
                <div class="faq-item" style="margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 20px;">
                    <h3 style="margin-bottom: 10px; color: #4a7c59;"><?php esc_html_e('How can I provide feedback about your services?', 'bhartiya-krishi'); ?></h3>
                    <p><?php esc_html_e('We welcome feedback through our contact form, by email, or by phone. Your insights help us improve our services and better support the farming community.', 'bhartiya-krishi'); ?></p>
                </div>
                
                <!-- FAQ Item 4 -->
                <div class="faq-item">
                    <h3 style="margin-bottom: 10px; color: #4a7c59;"><?php esc_html_e('Do you offer assistance in regional languages?', 'bhartiya-krishi'); ?></h3>
                    <p><?php esc_html_e('Yes, our helpline and field offices provide support in multiple regional languages to ensure effective communication with farmers across different states.', 'bhartiya-krishi'); ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter Signup -->
    <section class="newsletter" style="padding: 60px 0; background-color: #4a7c59; color: #fff; text-align: center;">
        <div class="container">
            <h2><?php esc_html_e('Stay Updated', 'bhartiya-krishi'); ?></h2>
            <p style="max-width: 600px; margin: 20px auto;"><?php esc_html_e('Subscribe to our newsletter to receive updates on new government schemes, agricultural best practices, and upcoming events.', 'bhartiya-krishi'); ?></p>
            
            <form class="newsletter-form" style="max-width: 500px; margin: 30px auto 0; display: flex;">
                <input type="email" placeholder="<?php esc_attr_e('Your email address', 'bhartiya-krishi'); ?>" required style="flex: 1; padding: 12px; border: none; border-radius: 4px 0 0 4px;">
                <button type="submit" style="padding: 12px 20px; background-color: #8b5a2b; color: #fff; border: none; border-radius: 0 4px 4px 0; font-weight: bold; cursor: pointer;"><?php esc_html_e('Subscribe', 'bhartiya-krishi'); ?></button>
            </form>
        </div>
    </section>
</main><!-- #main -->

<?php
get_footer();