<?php
/**
 * Template Name: Donate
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
                <?php echo esc_html(get_theme_mod('donate_header_text', 'Your contribution helps us empower farmers across India. Every donation makes a difference in the lives of farming communities.')); ?>
            </p>
        </div>
    </section>

    <!-- Donation Impact -->
    <section class="donation-impact" style="padding: 80px 0;">
        <div class="container">
            <div class="section-title" style="text-align: center; margin-bottom: 50px;">
                <h2><?php esc_html_e('Your Impact', 'bhartiya-krishi'); ?></h2>
                <p><?php esc_html_e('See how your donation can make a difference in the lives of farmers', 'bhartiya-krishi'); ?></p>
            </div>

            <div class="impact-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
                <!-- Impact 1 -->
                <div class="impact-item" style="background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                    <div class="impact-image" style="height: 200px; overflow: hidden;">
                        <img src="<?php echo esc_url(get_theme_mod('impact_1_image', get_template_directory_uri() . '/assets/images/impact-1.jpg')); ?>" alt="<?php esc_attr_e('Farmer Training', 'bhartiya-krishi'); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div class="impact-content" style="padding: 25px;">
                        <div class="impact-amount" style="font-size: 1.5rem; font-weight: bold; color: #4a7c59; margin-bottom: 10px;">
                            <?php echo esc_html(get_theme_mod('impact_1_amount', '₹1,000')); ?>
                        </div>
                        <h3><?php echo esc_html(get_theme_mod('impact_1_title', 'Farmer Training')); ?></h3>
                        <p><?php echo esc_html(get_theme_mod('impact_1_description', 'Provides training on sustainable farming techniques to one farmer, helping increase crop yield and reduce environmental impact.')); ?></p>
                    </div>
                </div>

                <!-- Impact 2 -->
                <div class="impact-item" style="background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                    <div class="impact-image" style="height: 200px; overflow: hidden;">
                        <img src="<?php echo esc_url(get_theme_mod('impact_2_image', get_template_directory_uri() . '/assets/images/impact-2.jpg')); ?>" alt="<?php esc_attr_e('Seed Distribution', 'bhartiya-krishi'); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div class="impact-content" style="padding: 25px;">
                        <div class="impact-amount" style="font-size: 1.5rem; font-weight: bold; color: #4a7c59; margin-bottom: 10px;">
                            <?php echo esc_html(get_theme_mod('impact_2_amount', '₹5,000')); ?>
                        </div>
                        <h3><?php echo esc_html(get_theme_mod('impact_2_title', 'Seed Distribution')); ?></h3>
                        <p><?php echo esc_html(get_theme_mod('impact_2_description', 'Provides high-quality seeds to five farming families, helping them grow better crops and increase their income.')); ?></p>
                    </div>
                </div>

                <!-- Impact 3 -->
                <div class="impact-item" style="background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                    <div class="impact-image" style="height: 200px; overflow: hidden;">
                        <img src="<?php echo esc_url(get_theme_mod('impact_3_image', get_template_directory_uri() . '/assets/images/impact-3.jpg')); ?>" alt="<?php esc_attr_e('Community Support', 'bhartiya-krishi'); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div class="impact-content" style="padding: 25px;">
                        <div class="impact-amount" style="font-size: 1.5rem; font-weight: bold; color: #4a7c59; margin-bottom: 10px;">
                            <?php echo esc_html(get_theme_mod('impact_3_amount', '₹10,000')); ?>
                        </div>
                        <h3><?php echo esc_html(get_theme_mod('impact_3_title', 'Community Support')); ?></h3>
                        <p><?php echo esc_html(get_theme_mod('impact_3_description', 'Supports a farming community with resources for government scheme access, financial literacy, and market linkages.')); ?></p>
                    </div>
                </div>

                <!-- Impact 4 -->
                <div class="impact-item" style="background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                    <div class="impact-image" style="height: 200px; overflow: hidden;">
                        <img src="<?php echo esc_url(get_theme_mod('impact_4_image', get_template_directory_uri() . '/assets/images/impact-4.jpg')); ?>" alt="<?php esc_attr_e('Disaster Relief', 'bhartiya-krishi'); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div class="impact-content" style="padding: 25px;">
                        <div class="impact-amount" style="font-size: 1.5rem; font-weight: bold; color: #4a7c59; margin-bottom: 10px;">
                            <?php echo esc_html(get_theme_mod('impact_4_amount', '₹25,000')); ?>
                        </div>
                        <h3><?php echo esc_html(get_theme_mod('impact_4_title', 'Disaster Relief')); ?></h3>
                        <p><?php echo esc_html(get_theme_mod('impact_4_description', 'Provides emergency assistance to farming families affected by natural disasters, helping them rebuild their livelihoods.')); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Donation Form -->
    <section class="donation-form" style="padding: 80px 0; background-color: #f5f5f5;">
        <div class="container">
            <div class="section-title" style="text-align: center; margin-bottom: 50px;">
                <h2><?php esc_html_e('Make a Donation', 'bhartiya-krishi'); ?></h2>
                <p><?php esc_html_e('Your support helps us continue our mission to empower farmers across India', 'bhartiya-krishi'); ?></p>
            </div>

            <div class="form-container" style="max-width: 800px; margin: 0 auto; background-color: #fff; border-radius: 8px; padding: 40px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                <div class="donation-tabs" style="display: flex; margin-bottom: 30px; border-bottom: 1px solid #eee;">
                    <div class="tab active" style="flex: 1; text-align: center; padding: 15px; cursor: pointer; font-weight: bold; color: #4a7c59; border-bottom: 3px solid #4a7c59;">
                        <?php esc_html_e('One-Time Donation', 'bhartiya-krishi'); ?>
                    </div>
                    <div class="tab" style="flex: 1; text-align: center; padding: 15px; cursor: pointer; color: #666;">
                        <?php esc_html_e('Monthly Donation', 'bhartiya-krishi'); ?>
                    </div>
                </div>

                <form class="donation-form-fields" style="display: grid; gap: 20px;">
                    <!-- Donation Amount -->
                    <div class="form-group">
                        <label for="donation-amount" style="display: block; margin-bottom: 8px; font-weight: bold;"><?php esc_html_e('Select Amount', 'bhartiya-krishi'); ?></label>
                        <div class="amount-options" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px;">
                            <div class="amount-option" style="padding: 10px; text-align: center; border: 2px solid #4a7c59; border-radius: 4px; cursor: pointer; font-weight: bold; color: #4a7c59;">
                                ₹1,000
                            </div>
                            <div class="amount-option" style="padding: 10px; text-align: center; border: 2px solid #ddd; border-radius: 4px; cursor: pointer;">
                                ₹2,500
                            </div>
                            <div class="amount-option" style="padding: 10px; text-align: center; border: 2px solid #ddd; border-radius: 4px; cursor: pointer;">
                                ₹5,000
                            </div>
                            <div class="amount-option" style="padding: 10px; text-align: center; border: 2px solid #ddd; border-radius: 4px; cursor: pointer;">
                                ₹10,000
                            </div>
                        </div>
                        <div class="custom-amount" style="margin-top: 15px;">
                            <label for="custom-amount" style="display: block; margin-bottom: 8px;"><?php esc_html_e('Or enter custom amount', 'bhartiya-krishi'); ?></label>
                            <input type="text" id="custom-amount" placeholder="₹" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                        </div>
                    </div>

                    <!-- Personal Information -->
                    <div class="form-group">
                        <label style="display: block; margin-bottom: 15px; font-weight: bold;"><?php esc_html_e('Personal Information', 'bhartiya-krishi'); ?></label>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                            <input type="text" placeholder="<?php esc_attr_e('First Name', 'bhartiya-krishi'); ?>" style="padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                            <input type="text" placeholder="<?php esc_attr_e('Last Name', 'bhartiya-krishi'); ?>" style="padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                        </div>
                        <input type="email" placeholder="<?php esc_attr_e('Email Address', 'bhartiya-krishi'); ?>" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; margin-top: 15px;">
                        <input type="tel" placeholder="<?php esc_attr_e('Phone Number', 'bhartiya-krishi'); ?>" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; margin-top: 15px;">
                    </div>

                    <!-- Payment Information -->
                    <div class="form-group">
                        <label style="display: block; margin-bottom: 15px; font-weight: bold;"><?php esc_html_e('Payment Method', 'bhartiya-krishi'); ?></label>
                        <div class="payment-methods" style="display: flex; gap: 15px; margin-bottom: 20px;">
                            <div class="payment-method" style="flex: 1; padding: 15px; border: 2px solid #4a7c59; border-radius: 4px; text-align: center; cursor: pointer;">
                                <i class="fas fa-credit-card" style="font-size: 1.5rem; color: #4a7c59; margin-bottom: 10px;"></i>
                                <div><?php esc_html_e('Credit/Debit Card', 'bhartiya-krishi'); ?></div>
                            </div>
                            <div class="payment-method" style="flex: 1; padding: 15px; border: 2px solid #ddd; border-radius: 4px; text-align: center; cursor: pointer;">
                                <i class="fas fa-university" style="font-size: 1.5rem; color: #666; margin-bottom: 10px;"></i>
                                <div><?php esc_html_e('Net Banking', 'bhartiya-krishi'); ?></div>
                            </div>
                            <div class="payment-method" style="flex: 1; padding: 15px; border: 2px solid #ddd; border-radius: 4px; text-align: center; cursor: pointer;">
                                <i class="fas fa-wallet" style="font-size: 1.5rem; color: #666; margin-bottom: 10px;"></i>
                                <div><?php esc_html_e('UPI', 'bhartiya-krishi'); ?></div>
                            </div>
                        </div>

                        <!-- Credit Card Fields -->
                        <div class="credit-card-fields">
                            <input type="text" placeholder="<?php esc_attr_e('Card Number', 'bhartiya-krishi'); ?>" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; margin-bottom: 15px;">
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                                <input type="text" placeholder="<?php esc_attr_e('Expiry Date (MM/YY)', 'bhartiya-krishi'); ?>" style="padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                                <input type="text" placeholder="<?php esc_attr_e('CVV', 'bhartiya-krishi'); ?>" style="padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                            </div>
                            <input type="text" placeholder="<?php esc_attr_e('Name on Card', 'bhartiya-krishi'); ?>" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; margin-top: 15px;">
                        </div>
                    </div>

                    <!-- Tax Benefits -->
                    <div class="tax-benefits" style="background-color: #f9f9f9; padding: 15px; border-radius: 4px; margin-top: 10px;">
                        <p style="margin: 0;">
                            <i class="fas fa-info-circle" style="color: #4a7c59; margin-right: 8px;"></i>
                            <?php esc_html_e('Donations to Bhartiya Krishi Foundation are eligible for tax benefits under Section 80G of the Income Tax Act.', 'bhartiya-krishi'); ?>
                        </p>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" style="background-color: #4a7c59; color: #fff; border: none; padding: 15px; border-radius: 4px; font-size: 1.1rem; font-weight: bold; cursor: pointer; margin-top: 10px;">
                        <?php esc_html_e('Donate Now', 'bhartiya-krishi'); ?>
                    </button>

                    <p class="form-disclaimer" style="font-size: 0.9rem; color: #666; margin-top: 15px; text-align: center;">
                        <?php esc_html_e('Your donation is secure and encrypted. By donating, you agree to our terms and privacy policy.', 'bhartiya-krishi'); ?>
                    </p>
                </form>
            </div>
        </div>
    </section>

    <!-- Other Ways to Give -->
    <section class="other-ways" style="padding: 80px 0;">
        <div class="container">
            <div class="section-title" style="text-align: center; margin-bottom: 50px;">
                <h2><?php esc_html_e('Other Ways to Support', 'bhartiya-krishi'); ?></h2>
                <p><?php esc_html_e('Beyond financial contributions, there are many ways you can support our mission', 'bhartiya-krishi'); ?></p>
            </div>

            <div class="ways-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
                <!-- Way 1 -->
                <div class="way-item" style="background-color: #fff; border-radius: 8px; padding: 30px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                    <div class="way-icon" style="font-size: 3rem; color: #4a7c59; margin-bottom: 20px;">
                        <i class="fas fa-hands-helping"></i>
                    </div>
                    <h3><?php esc_html_e('Volunteer Your Time', 'bhartiya-krishi'); ?></h3>
                    <p><?php esc_html_e('Join our volunteer program and contribute your skills and time to support our initiatives in the field.', 'bhartiya-krishi'); ?></p>
                    <a href="<?php echo esc_url(get_permalink(get_page_by_path('contact'))); ?>" class="btn" style="display: inline-block; padding: 10px 20px; background-color: #4a7c59; color: #fff; border-radius: 4px; margin-top: 15px; text-decoration: none;"><?php esc_html_e('Learn More', 'bhartiya-krishi'); ?></a>
                </div>

                <!-- Way 2 -->
                <div class="way-item" style="background-color: #fff; border-radius: 8px; padding: 30px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                    <div class="way-icon" style="font-size: 3rem; color: #4a7c59; margin-bottom: 20px;">
                        <i class="fas fa-building"></i>
                    </div>
                    <h3><?php esc_html_e('Corporate Partnerships', 'bhartiya-krishi'); ?></h3>
                    <p><?php esc_html_e('Partner with us through CSR initiatives, employee engagement programs, or in-kind donations to create lasting impact.', 'bhartiya-krishi'); ?></p>
                    <a href="<?php echo esc_url(get_permalink(get_page_by_path('contact'))); ?>" class="btn" style="display: inline-block; padding: 10px 20px; background-color: #4a7c59; color: #fff; border-radius: 4px; margin-top: 15px; text-decoration: none;"><?php esc_html_e('Partner With Us', 'bhartiya-krishi'); ?></a>
                </div>

                <!-- Way 3 -->
                <div class="way-item" style="background-color: #fff; border-radius: 8px; padding: 30px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                    <div class="way-icon" style="font-size: 3rem; color: #4a7c59; margin-bottom: 20px;">
                        <i class="fas fa-bullhorn"></i>
                    </div>
                    <h3><?php esc_html_e('Spread Awareness', 'bhartiya-krishi'); ?></h3>
                    <p><?php esc_html_e('Help raise awareness about the challenges faced by farmers and our work by sharing our mission with your network.', 'bhartiya-krishi'); ?></p>
                    <div class="social-share" style="margin-top: 15px;">
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo esc_url(get_permalink()); ?>" target="_blank" style="display: inline-block; margin-right: 10px; color: #4a7c59; font-size: 1.5rem;"><i class="fab fa-facebook"></i></a>
                        <a href="https://twitter.com/intent/tweet?url=<?php echo esc_url(get_permalink()); ?>&text=<?php echo esc_attr(get_the_title()); ?>" target="_blank" style="display: inline-block; margin-right: 10px; color: #4a7c59; font-size: 1.5rem;"><i class="fab fa-twitter"></i></a>
                        <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo esc_url(get_permalink()); ?>" target="_blank" style="display: inline-block; margin-right: 10px; color: #4a7c59; font-size: 1.5rem;"><i class="fab fa-linkedin"></i></a>
                        <a href="https://api.whatsapp.com/send?text=<?php echo esc_url(get_permalink()); ?>" target="_blank" style="display: inline-block; color: #4a7c59; font-size: 1.5rem;"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Donor Recognition -->
    <section class="donor-recognition" style="padding: 80px 0; background-color: #f5f5f5;">
        <div class="container">
            <div class="section-title" style="text-align: center; margin-bottom: 50px;">
                <h2><?php esc_html_e('Our Supporters', 'bhartiya-krishi'); ?></h2>
                <p><?php esc_html_e('We are grateful to the individuals, organizations, and corporations who support our mission', 'bhartiya-krishi'); ?></p>
            </div>

            <div class="donor-categories" style="margin-bottom: 50px;">
                <!-- Major Donors -->
                <div class="donor-category" style="margin-bottom: 40px;">
                    <h3 style="text-align: center; margin-bottom: 20px; color: #4a7c59;"><?php esc_html_e('Major Donors', 'bhartiya-krishi'); ?></h3>
                    <div class="donor-logos" style="display: flex; flex-wrap: wrap; justify-content: center; gap: 30px; align-items: center;">
                        <img src="<?php echo esc_url(get_theme_mod('major_donor_1_logo', get_template_directory_uri() . '/assets/images/donor-1.jpg')); ?>" alt="<?php esc_attr_e('Donor', 'bhartiya-krishi'); ?>" style="max-height: 80px; width: auto;">
                        <img src="<?php echo esc_url(get_theme_mod('major_donor_2_logo', get_template_directory_uri() . '/assets/images/donor-2.jpg')); ?>" alt="<?php esc_attr_e('Donor', 'bhartiya-krishi'); ?>" style="max-height: 80px; width: auto;">
                        <img src="<?php echo esc_url(get_theme_mod('major_donor_3_logo', get_template_directory_uri() . '/assets/images/donor-3.jpg')); ?>" alt="<?php esc_attr_e('Donor', 'bhartiya-krishi'); ?>" style="max-height: 80px; width: auto;">
                        <img src="<?php echo esc_url(get_theme_mod('major_donor_4_logo', get_template_directory_uri() . '/assets/images/donor-4.jpg')); ?>" alt="<?php esc_attr_e('Donor', 'bhartiya-krishi'); ?>" style="max-height: 80px; width: auto;">
                    </div>
                </div>

                <!-- Corporate Partners -->
                <div class="donor-category" style="margin-bottom: 40px;">
                    <h3 style="text-align: center; margin-bottom: 20px; color: #4a7c59;"><?php esc_html_e('Corporate Partners', 'bhartiya-krishi'); ?></h3>
                    <div class="donor-logos" style="display: flex; flex-wrap: wrap; justify-content: center; gap: 30px; align-items: center;">
                        <img src="<?php echo esc_url(get_theme_mod('corporate_partner_1_logo', get_template_directory_uri() . '/assets/images/partner-1.jpg')); ?>" alt="<?php esc_attr_e('Partner', 'bhartiya-krishi'); ?>" style="max-height: 60px; width: auto;">
                        <img src="<?php echo esc_url(get_theme_mod('corporate_partner_2_logo', get_template_directory_uri() . '/assets/images/partner-2.jpg')); ?>" alt="<?php esc_attr_e('Partner', 'bhartiya-krishi'); ?>" style="max-height: 60px; width: auto;">
                        <img src="<?php echo esc_url(get_theme_mod('corporate_partner_3_logo', get_template_directory_uri() . '/assets/images/partner-3.jpg')); ?>" alt="<?php esc_attr_e('Partner', 'bhartiya-krishi'); ?>" style="max-height: 60px; width: auto;">
                        <img src="<?php echo esc_url(get_theme_mod('corporate_partner_4_logo', get_template_directory_uri() . '/assets/images/partner-4.jpg')); ?>" alt="<?php esc_attr_e('Partner', 'bhartiya-krishi'); ?>" style="max-height: 60px; width: auto;">
                        <img src="<?php echo esc_url(get_theme_mod('corporate_partner_5_logo', get_template_directory_uri() . '/assets/images/partner-5.jpg')); ?>" alt="<?php esc_attr_e('Partner', 'bhartiya-krishi'); ?>" style="max-height: 60px; width: auto;">
                    </div>
                </div>

                <!-- Institutional Supporters -->
                <div class="donor-category">
                    <h3 style="text-align: center; margin-bottom: 20px; color: #4a7c59;"><?php esc_html_e('Institutional Supporters', 'bhartiya-krishi'); ?></h3>
                    <div class="donor-logos" style="display: flex; flex-wrap: wrap; justify-content: center; gap: 30px; align-items: center;">
                        <img src="<?php echo esc_url(get_theme_mod('institution_1_logo', get_template_directory_uri() . '/assets/images/institution-1.jpg')); ?>" alt="<?php esc_attr_e('Institution', 'bhartiya-krishi'); ?>" style="max-height: 60px; width: auto;">
                        <img src="<?php echo esc_url(get_theme_mod('institution_2_logo', get_template_directory_uri() . '/assets/images/institution-2.jpg')); ?>" alt="<?php esc_attr_e('Institution', 'bhartiya-krishi'); ?>" style="max-height: 60px; width: auto;">
                        <img src="<?php echo esc_url(get_theme_mod('institution_3_logo', get_template_directory_uri() . '/assets/images/institution-3.jpg')); ?>" alt="<?php esc_attr_e('Institution', 'bhartiya-krishi'); ?>" style="max-height: 60px; width: auto;">
                    </div>
                </div>
            </div>

            <div class="individual-donors" style="text-align: center;">
                <h3 style="margin-bottom: 20px; color: #4a7c59;"><?php esc_html_e('Individual Donors', 'bhartiya-krishi'); ?></h3>
                <p><?php esc_html_e('We are also grateful to the hundreds of individual donors who support our work. While we cannot list everyone here, we deeply appreciate each contribution.', 'bhartiya-krishi'); ?></p>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="donation-faq" style="padding: 80px 0;">
        <div class="container">
            <div class="section-title" style="text-align: center; margin-bottom: 50px;">
                <h2><?php esc_html_e('Frequently Asked Questions', 'bhartiya-krishi'); ?></h2>
                <p><?php esc_html_e('Find answers to common questions about donating to Bhartiya Krishi Foundation', 'bhartiya-krishi'); ?></p>
            </div>

            <div class="faq-container" style="max-width: 800px; margin: 0 auto;">
                <!-- FAQ Item 1 -->
                <div class="faq-item" style="margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 20px;">
                    <h3 style="margin-bottom: 10px; color: #4a7c59;"><?php esc_html_e('Is my donation tax-deductible?', 'bhartiya-krishi'); ?></h3>
                    <p><?php esc_html_e('Yes, donations to Bhartiya Krishi Foundation are eligible for tax benefits under Section 80G of the Income Tax Act. You will receive a tax receipt for your donation.', 'bhartiya-krishi'); ?></p>
                </div>

                <!-- FAQ Item 2 -->
                <div class="faq-item" style="margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 20px;">
                    <h3 style="margin-bottom: 10px; color: #4a7c59;"><?php esc_html_e('How is my donation used?', 'bhartiya-krishi'); ?></h3>
                    <p><?php esc_html_e('Your donation directly supports our programs that help farmers access government schemes, learn sustainable farming techniques, connect to markets, and recover from disasters. Approximately 75% of donations go directly to program expenses, 15% to administrative costs, and 10% to fundraising efforts.', 'bhartiya-krishi'); ?></p>
                </div>

                <!-- FAQ Item 3 -->
                <div class="faq-item" style="margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 20px;">
                    <h3 style="margin-bottom: 10px; color: #4a7c59;"><?php esc_html_e('Can I make a donation in honor or memory of someone?', 'bhartiya-krishi'); ?></h3>
                    <p><?php esc_html_e('Yes, you can make a tribute gift in honor or memory of someone special. During the donation process, you will have the option to provide the name of the person you wish to honor and, if desired, the contact information for an acknowledgment letter.', 'bhartiya-krishi'); ?></p>
                </div>

                <!-- FAQ Item 4 -->
                <div class="faq-item" style="margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 20px;">
                    <h3 style="margin-bottom: 10px; color: #4a7c59;"><?php esc_html_e('Is my online donation secure?', 'bhartiya-krishi'); ?></h3>
                    <p><?php esc_html_e('Yes, we use industry-standard encryption and security protocols to ensure that your personal and financial information is protected. We do not store your credit card information on our servers.', 'bhartiya-krishi'); ?></p>
                </div>

                <!-- FAQ Item 5 -->
                <div class="faq-item">
                    <h3 style="margin-bottom: 10px; color: #4a7c59;"><?php esc_html_e('Can I donate by check or bank transfer?', 'bhartiya-krishi'); ?></h3>
                    <p><?php esc_html_e('Yes, you can donate by check or bank transfer. Please contact us at donations@bhartiyakrishifoundation.org for our bank details or mailing address. Be sure to include your contact information so we can send you a tax receipt.', 'bhartiya-krishi'); ?></p>
                </div>
            </div>

            <div class="more-questions" style="text-align: center; margin-top: 40px;">
                <p><?php esc_html_e('Have more questions about donating? Please contact us.', 'bhartiya-krishi'); ?></p>
                <a href="<?php echo esc_url(get_permalink(get_page_by_path('contact'))); ?>" class="btn" style="display: inline-block; padding: 10px 25px; background-color: #4a7c59; color: #fff; border-radius: 4px; margin-top: 10px; text-decoration: none;"><?php esc_html_e('Contact Us', 'bhartiya-krishi'); ?></a>
            </div>
        </div>
    </section>
</main><!-- #main -->

<?php
get_footer();