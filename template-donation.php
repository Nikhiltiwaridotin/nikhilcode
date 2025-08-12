<?php
/**
 * Template Name: Donation Page
 * Template Post Type: page
 *
 * A custom page template for donation page.
 *
 * @package Bhartiya_Krishi_Foundation
 */

get_header();
?>

<main id="primary" class="site-main donation-page">

    <?php if ( ! get_theme_mod( 'bhartiya_krishi_hide_page_title', false ) ) : ?>
    <header class="page-header">
        <div class="container">
            <h1 class="page-title"><?php the_title(); ?></h1>
            <?php if ( function_exists( 'bhartiya_krishi_breadcrumbs' ) ) : ?>
                <?php bhartiya_krishi_breadcrumbs(); ?>
            <?php endif; ?>
        </div>
    </header><!-- .page-header -->
    <?php endif; ?>

    <div class="container">
        <div class="donation-content">
            <div class="row">
                <div class="col-lg-8 content-area">
                    <?php
                    while ( have_posts() ) :
                        the_post();
                        
                        // Display the page content
                        the_content();
                    endwhile; // End of the loop.
                    ?>
                    
                    <!-- Donation Impact Section -->
                    <section class="donation-impact">
                        <h2><?php echo esc_html( get_theme_mod( 'donation_impact_title', __( 'Your Donation Makes a Difference', 'bhartiya-krishi' ) ) ); ?></h2>
                        <div class="impact-items">
                            <div class="row">
                                <?php
                                // Impact items
                                $impact_items = array(
                                    array(
                                        'icon' => 'fa-seedling',
                                        'title' => get_theme_mod( 'donation_impact_1_title', __( 'Sustainable Farming', 'bhartiya-krishi' ) ),
                                        'description' => get_theme_mod( 'donation_impact_1_desc', __( 'Your donation helps farmers adopt sustainable agricultural practices.', 'bhartiya-krishi' ) ),
                                    ),
                                    array(
                                        'icon' => 'fa-hands-helping',
                                        'title' => get_theme_mod( 'donation_impact_2_title', __( 'Farmer Support', 'bhartiya-krishi' ) ),
                                        'description' => get_theme_mod( 'donation_impact_2_desc', __( 'Provides direct support to farming families in need.', 'bhartiya-krishi' ) ),
                                    ),
                                    array(
                                        'icon' => 'fa-tractor',
                                        'title' => get_theme_mod( 'donation_impact_3_title', __( 'Modern Equipment', 'bhartiya-krishi' ) ),
                                        'description' => get_theme_mod( 'donation_impact_3_desc', __( 'Helps provide modern farming equipment to rural communities.', 'bhartiya-krishi' ) ),
                                    ),
                                    array(
                                        'icon' => 'fa-book-reader',
                                        'title' => get_theme_mod( 'donation_impact_4_title', __( 'Agricultural Education', 'bhartiya-krishi' ) ),
                                        'description' => get_theme_mod( 'donation_impact_4_desc', __( 'Supports educational programs for next-generation farmers.', 'bhartiya-krishi' ) ),
                                    ),
                                );
                                
                                foreach ( $impact_items as $item ) :
                                ?>
                                <div class="col-md-6">
                                    <div class="impact-item">
                                        <div class="impact-icon">
                                            <i class="fas <?php echo esc_attr( $item['icon'] ); ?>"></i>
                                        </div>
                                        <h3><?php echo esc_html( $item['title'] ); ?></h3>
                                        <p><?php echo esc_html( $item['description'] ); ?></p>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </section>
                    
                    <!-- Testimonials Section -->
                    <section class="donation-testimonials">
                        <h2><?php echo esc_html( get_theme_mod( 'donation_testimonials_title', __( 'Donor Stories', 'bhartiya-krishi' ) ) ); ?></h2>
                        <div class="testimonials-slider">
                            <?php
                            // Testimonials
                            $testimonials = array(
                                array(
                                    'quote' => get_theme_mod( 'donation_testimonial_1_quote', __( 'Supporting Bhartiya Krishi Foundation has been one of the most rewarding experiences. Seeing the direct impact on farming communities gives me immense satisfaction.', 'bhartiya-krishi' ) ),
                                    'name' => get_theme_mod( 'donation_testimonial_1_name', __( 'Rajesh Sharma', 'bhartiya-krishi' ) ),
                                    'title' => get_theme_mod( 'donation_testimonial_1_title', __( 'Monthly Donor', 'bhartiya-krishi' ) ),
                                ),
                                array(
                                    'quote' => get_theme_mod( 'donation_testimonial_2_quote', __( 'As a corporate partner, we\'ve seen firsthand how our contributions have transformed agricultural practices in rural India. The foundation\'s work is truly impactful.', 'bhartiya-krishi' ) ),
                                    'name' => get_theme_mod( 'donation_testimonial_2_name', __( 'Priya Patel', 'bhartiya-krishi' ) ),
                                    'title' => get_theme_mod( 'donation_testimonial_2_title', __( 'Corporate Donor', 'bhartiya-krishi' ) ),
                                ),
                                array(
                                    'quote' => get_theme_mod( 'donation_testimonial_3_quote', __( 'I started with a small monthly donation, but after visiting one of their project sites, I was inspired to do more. The transparency and dedication of this organization is commendable.', 'bhartiya-krishi' ) ),
                                    'name' => get_theme_mod( 'donation_testimonial_3_name', __( 'Amit Singh', 'bhartiya-krishi' ) ),
                                    'title' => get_theme_mod( 'donation_testimonial_3_title', __( 'Individual Supporter', 'bhartiya-krishi' ) ),
                                ),
                            );
                            
                            foreach ( $testimonials as $testimonial ) :
                            ?>
                            <div class="testimonial-item">
                                <div class="testimonial-content">
                                    <blockquote>
                                        <p>"<?php echo esc_html( $testimonial['quote'] ); ?>"</p>
                                    </blockquote>
                                    <div class="testimonial-meta">
                                        <h4><?php echo esc_html( $testimonial['name'] ); ?></h4>
                                        <span><?php echo esc_html( $testimonial['title'] ); ?></span>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </section>
                </div>
                
                <div class="col-lg-4">
                    <!-- Donation Form -->
                    <div class="donation-form-wrapper">
                        <h2><?php echo esc_html( get_theme_mod( 'donation_form_title', __( 'Make a Donation', 'bhartiya-krishi' ) ) ); ?></h2>
                        <p class="donation-intro"><?php echo esc_html( get_theme_mod( 'donation_form_intro', __( 'Your contribution helps us support farmers across India. Choose your donation amount below.', 'bhartiya-krishi' ) ) ); ?></p>
                        
                        <form id="donation-form" class="donation-form" action="#" method="post">
                            <div class="form-group">
                                <label for="donation-amount"><?php esc_html_e( 'Select Amount', 'bhartiya-krishi' ); ?></label>
                                <div class="donation-amounts">
                                    <div class="amount-options">
                                        <button type="button" class="amount-option" data-amount="500">₹500</button>
                                        <button type="button" class="amount-option" data-amount="1000">₹1,000</button>
                                        <button type="button" class="amount-option" data-amount="2500">₹2,500</button>
                                        <button type="button" class="amount-option" data-amount="5000">₹5,000</button>
                                    </div>
                                    <div class="custom-amount">
                                        <input type="number" id="custom-amount" name="custom_amount" placeholder="<?php esc_attr_e( 'Custom Amount (₹)', 'bhartiya-krishi' ); ?>">
                                    </div>
                                    <input type="hidden" id="donation-amount" name="donation_amount" value="">
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="donation-type"><?php esc_html_e( 'Donation Type', 'bhartiya-krishi' ); ?></label>
                                <select id="donation-type" name="donation_type" class="form-control">
                                    <option value="one-time"><?php esc_html_e( 'One-time Donation', 'bhartiya-krishi' ); ?></option>
                                    <option value="monthly"><?php esc_html_e( 'Monthly Donation', 'bhartiya-krishi' ); ?></option>
                                    <option value="quarterly"><?php esc_html_e( 'Quarterly Donation', 'bhartiya-krishi' ); ?></option>
                                    <option value="annually"><?php esc_html_e( 'Annual Donation', 'bhartiya-krishi' ); ?></option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="donor-name"><?php esc_html_e( 'Your Name', 'bhartiya-krishi' ); ?></label>
                                <input type="text" id="donor-name" name="donor_name" class="form-control" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="donor-email"><?php esc_html_e( 'Email Address', 'bhartiya-krishi' ); ?></label>
                                <input type="email" id="donor-email" name="donor_email" class="form-control" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="donor-phone"><?php esc_html_e( 'Phone Number', 'bhartiya-krishi' ); ?></label>
                                <input type="tel" id="donor-phone" name="donor_phone" class="form-control">
                            </div>
                            
                            <div class="form-group">
                                <label for="donor-message"><?php esc_html_e( 'Message (Optional)', 'bhartiya-krishi' ); ?></label>
                                <textarea id="donor-message" name="donor_message" class="form-control" rows="3"></textarea>
                            </div>
                            
                            <div class="form-group form-check">
                                <input type="checkbox" class="form-check-input" id="tax-receipt" name="tax_receipt" checked>
                                <label class="form-check-label" for="tax-receipt"><?php esc_html_e( 'I would like a tax receipt', 'bhartiya-krishi' ); ?></label>
                            </div>
                            
                            <div class="form-group form-check">
                                <input type="checkbox" class="form-check-input" id="newsletter-signup" name="newsletter_signup">
                                <label class="form-check-label" for="newsletter-signup"><?php esc_html_e( 'Sign me up for the newsletter', 'bhartiya-krishi' ); ?></label>
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-lg btn-block"><?php esc_html_e( 'Donate Now', 'bhartiya-krishi' ); ?></button>
                            
                            <div class="secure-payment">
                                <i class="fas fa-lock"></i> <?php esc_html_e( 'Secure Payment Process', 'bhartiya-krishi' ); ?>
                            </div>
                        </form>
                    </div>
                    
                    <!-- Other Ways to Give -->
                    <div class="other-ways-to-give">
                        <h3><?php echo esc_html( get_theme_mod( 'donation_other_ways_title', __( 'Other Ways to Support', 'bhartiya-krishi' ) ) ); ?></h3>
                        <ul>
                            <li>
                                <i class="fas fa-hands"></i>
                                <strong><?php esc_html_e( 'Volunteer', 'bhartiya-krishi' ); ?></strong>
                                <p><?php esc_html_e( 'Join our volunteer program and contribute your time and skills.', 'bhartiya-krishi' ); ?></p>
                            </li>
                            <li>
                                <i class="fas fa-building"></i>
                                <strong><?php esc_html_e( 'Corporate Partnerships', 'bhartiya-krishi' ); ?></strong>
                                <p><?php esc_html_e( 'Partner with us for CSR initiatives and employee engagement programs.', 'bhartiya-krishi' ); ?></p>
                            </li>
                            <li>
                                <i class="fas fa-gift"></i>
                                <strong><?php esc_html_e( 'In-kind Donations', 'bhartiya-krishi' ); ?></strong>
                                <p><?php esc_html_e( 'Donate equipment, seeds, or other agricultural supplies.', 'bhartiya-krishi' ); ?></p>
                            </li>
                        </ul>
                        <a href="<?php echo esc_url( get_theme_mod( 'donation_contact_link', '#' ) ); ?>" class="btn btn-outline-primary"><?php esc_html_e( 'Contact Us for More Information', 'bhartiya-krishi' ); ?></a>
                    </div>
                </div>
                <div class="col-lg-4">
                    <?php get_template_part( 'sidebar', 'donation' ); ?>
                </div>
            </div>
        </div>
    </div>

</main><!-- #main -->

<?php
get_footer();