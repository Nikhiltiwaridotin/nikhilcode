<?php
/**
 * Custom widgets for Bhartiya Krishi Foundation theme
 *
 * @package Bhartiya_Krishi_Foundation
 */

/**
 * Recent Posts widget with thumbnails
 */
class Bhartiya_Krishi_Recent_Posts_Widget extends WP_Widget {

    /**
     * Register widget with WordPress.
     */
    public function __construct() {
        parent::__construct(
            'bhartiya_krishi_recent_posts', // Base ID
            esc_html__( 'BK: Recent Posts with Thumbnails', 'bhartiya-krishi' ), // Name
            array( 'description' => esc_html__( 'Displays recent posts with featured images', 'bhartiya-krishi' ) ) // Args
        );
    }

    /**
     * Front-end display of widget.
     *
     * @param array $args     Widget arguments.
     * @param array $instance Saved values from database.
     */
    public function widget( $args, $instance ) {
        $title = ! empty( $instance['title'] ) ? $instance['title'] : esc_html__( 'Recent Posts', 'bhartiya-krishi' );
        $title = apply_filters( 'widget_title', $title, $instance, $this->id_base );
        $number = ! empty( $instance['number'] ) ? absint( $instance['number'] ) : 5;
        $show_date = isset( $instance['show_date'] ) ? $instance['show_date'] : false;
        $show_excerpt = isset( $instance['show_excerpt'] ) ? $instance['show_excerpt'] : false;

        $recent_posts = new WP_Query( array(
            'posts_per_page'      => $number,
            'post_status'         => 'publish',
            'ignore_sticky_posts' => 1,
        ) );

        echo $args['before_widget'];
        
        if ( $title ) {
            echo $args['before_title'] . $title . $args['after_title'];
        }
        
        if ( $recent_posts->have_posts() ) :
            echo '<ul class="recent-posts-widget">';
            
            while ( $recent_posts->have_posts() ) : $recent_posts->the_post();
                echo '<li class="recent-post-item">';
                
                if ( has_post_thumbnail() ) :
                    echo '<div class="post-thumbnail">';
                    echo '<a href="' . esc_url( get_permalink() ) . '">';
                    the_post_thumbnail( 'thumbnail', array( 'class' => 'img-fluid' ) );
                    echo '</a>';
                    echo '</div>';
                endif;
                
                echo '<div class="post-content">';
                echo '<h4 class="entry-title"><a href="' . esc_url( get_permalink() ) . '">' . get_the_title() . '</a></h4>';
                
                if ( $show_date ) :
                    echo '<span class="post-date">' . get_the_date() . '</span>';
                endif;
                
                if ( $show_excerpt ) :
                    echo '<div class="post-excerpt">' . wp_trim_words( get_the_excerpt(), 15, '...' ) . '</div>';
                endif;
                
                echo '</div>';
                echo '</li>';
            endwhile;
            
            echo '</ul>';
            
            wp_reset_postdata();
        else :
            echo '<p>' . esc_html__( 'No posts found.', 'bhartiya-krishi' ) . '</p>';
        endif;
        
        echo $args['after_widget'];
    }

    /**
     * Back-end widget form.
     *
     * @param array $instance Previously saved values from database.
     */
    public function form( $instance ) {
        $title = ! empty( $instance['title'] ) ? $instance['title'] : esc_html__( 'Recent Posts', 'bhartiya-krishi' );
        $number = ! empty( $instance['number'] ) ? absint( $instance['number'] ) : 5;
        $show_date = isset( $instance['show_date'] ) ? (bool) $instance['show_date'] : false;
        $show_excerpt = isset( $instance['show_excerpt'] ) ? (bool) $instance['show_excerpt'] : false;
        ?>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title:', 'bhartiya-krishi' ); ?></label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
        </p>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'number' ) ); ?>"><?php esc_html_e( 'Number of posts to show:', 'bhartiya-krishi' ); ?></label>
            <input class="tiny-text" id="<?php echo esc_attr( $this->get_field_id( 'number' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'number' ) ); ?>" type="number" step="1" min="1" value="<?php echo esc_attr( $number ); ?>" size="3">
        </p>
        <p>
            <input class="checkbox" type="checkbox" <?php checked( $show_date ); ?> id="<?php echo esc_attr( $this->get_field_id( 'show_date' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'show_date' ) ); ?>">
            <label for="<?php echo esc_attr( $this->get_field_id( 'show_date' ) ); ?>"><?php esc_html_e( 'Display post date?', 'bhartiya-krishi' ); ?></label>
        </p>
        <p>
            <input class="checkbox" type="checkbox" <?php checked( $show_excerpt ); ?> id="<?php echo esc_attr( $this->get_field_id( 'show_excerpt' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'show_excerpt' ) ); ?>">
            <label for="<?php echo esc_attr( $this->get_field_id( 'show_excerpt' ) ); ?>"><?php esc_html_e( 'Display post excerpt?', 'bhartiya-krishi' ); ?></label>
        </p>
        <?php
    }

    /**
     * Sanitize widget form values as they are saved.
     *
     * @param array $new_instance Values just sent to be saved.
     * @param array $old_instance Previously saved values from database.
     *
     * @return array Updated safe values to be saved.
     */
    public function update( $new_instance, $old_instance ) {
        $instance = array();
        $instance['title'] = ( ! empty( $new_instance['title'] ) ) ? sanitize_text_field( $new_instance['title'] ) : '';
        $instance['number'] = ( ! empty( $new_instance['number'] ) ) ? absint( $new_instance['number'] ) : 5;
        $instance['show_date'] = isset( $new_instance['show_date'] ) ? (bool) $new_instance['show_date'] : false;
        $instance['show_excerpt'] = isset( $new_instance['show_excerpt'] ) ? (bool) $new_instance['show_excerpt'] : false;

        return $instance;
    }
}

/**
 * Social Media Links Widget
 */
class Bhartiya_Krishi_Social_Widget extends WP_Widget {

    /**
     * Register widget with WordPress.
     */
    public function __construct() {
        parent::__construct(
            'bhartiya_krishi_social', // Base ID
            esc_html__( 'BK: Social Media Links', 'bhartiya-krishi' ), // Name
            array( 'description' => esc_html__( 'Display social media links from theme customizer', 'bhartiya-krishi' ) ) // Args
        );
    }

    /**
     * Front-end display of widget.
     *
     * @param array $args     Widget arguments.
     * @param array $instance Saved values from database.
     */
    public function widget( $args, $instance ) {
        $title = ! empty( $instance['title'] ) ? $instance['title'] : esc_html__( 'Follow Us', 'bhartiya-krishi' );
        $title = apply_filters( 'widget_title', $title, $instance, $this->id_base );
        $show_labels = isset( $instance['show_labels'] ) ? $instance['show_labels'] : false;

        echo $args['before_widget'];
        
        if ( $title ) {
            echo $args['before_title'] . $title . $args['after_title'];
        }
        
        $social_links = bhartiya_krishi_get_social_links();
        
        if ( ! empty( $social_links ) ) :
            echo '<div class="social-links-widget">';
            
            foreach ( $social_links as $platform => $data ) :
                echo '<a href="' . esc_url( $data['url'] ) . '" target="_blank" rel="noopener noreferrer" class="social-link ' . esc_attr( $platform ) . '">';
                echo '<i class="' . esc_attr( $data['icon'] ) . '" aria-hidden="true"></i>';
                
                if ( $show_labels ) :
                    echo '<span class="social-label">' . esc_html( $data['label'] ) . '</span>';
                endif;
                
                echo '</a>';
            endforeach;
            
            echo '</div>';
        else :
            echo '<p>' . esc_html__( 'No social links found. Please add them in the Theme Customizer.', 'bhartiya-krishi' ) . '</p>';
        endif;
        
        echo $args['after_widget'];
    }

    /**
     * Back-end widget form.
     *
     * @param array $instance Previously saved values from database.
     */
    public function form( $instance ) {
        $title = ! empty( $instance['title'] ) ? $instance['title'] : esc_html__( 'Follow Us', 'bhartiya-krishi' );
        $show_labels = isset( $instance['show_labels'] ) ? (bool) $instance['show_labels'] : false;
        ?>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title:', 'bhartiya-krishi' ); ?></label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
        </p>
        <p>
            <input class="checkbox" type="checkbox" <?php checked( $show_labels ); ?> id="<?php echo esc_attr( $this->get_field_id( 'show_labels' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'show_labels' ) ); ?>">
            <label for="<?php echo esc_attr( $this->get_field_id( 'show_labels' ) ); ?>"><?php esc_html_e( 'Display social media labels?', 'bhartiya-krishi' ); ?></label>
        </p>
        <p class="description"><?php esc_html_e( 'Social media links are configured in the Theme Customizer under the Social Media section.', 'bhartiya-krishi' ); ?></p>
        <?php
    }

    /**
     * Sanitize widget form values as they are saved.
     *
     * @param array $new_instance Values just sent to be saved.
     * @param array $old_instance Previously saved values from database.
     *
     * @return array Updated safe values to be saved.
     */
    public function update( $new_instance, $old_instance ) {
        $instance = array();
        $instance['title'] = ( ! empty( $new_instance['title'] ) ) ? sanitize_text_field( $new_instance['title'] ) : '';
        $instance['show_labels'] = isset( $new_instance['show_labels'] ) ? (bool) $new_instance['show_labels'] : false;

        return $instance;
    }
}

/**
 * Contact Information Widget
 */
class Bhartiya_Krishi_Contact_Widget extends WP_Widget {

    /**
     * Register widget with WordPress.
     */
    public function __construct() {
        parent::__construct(
            'bhartiya_krishi_contact', // Base ID
            esc_html__( 'BK: Contact Information', 'bhartiya-krishi' ), // Name
            array( 'description' => esc_html__( 'Display contact information from theme customizer', 'bhartiya-krishi' ) ) // Args
        );
    }

    /**
     * Front-end display of widget.
     *
     * @param array $args     Widget arguments.
     * @param array $instance Saved values from database.
     */
    public function widget( $args, $instance ) {
        $title = ! empty( $instance['title'] ) ? $instance['title'] : esc_html__( 'Contact Us', 'bhartiya-krishi' );
        $title = apply_filters( 'widget_title', $title, $instance, $this->id_base );
        $show_address = isset( $instance['show_address'] ) ? $instance['show_address'] : true;
        $show_phone = isset( $instance['show_phone'] ) ? $instance['show_phone'] : true;
        $show_email = isset( $instance['show_email'] ) ? $instance['show_email'] : true;

        echo $args['before_widget'];
        
        if ( $title ) {
            echo $args['before_title'] . $title . $args['after_title'];
        }
        
        echo '<div class="contact-widget">';
        
        if ( $show_address ) :
            $address = get_theme_mod( 'contact_address', '' );
            if ( ! empty( $address ) ) :
                echo '<div class="contact-address">';
                echo '<i class="fas fa-map-marker-alt" aria-hidden="true"></i>';
                echo '<span>' . esc_html( $address ) . '</span>';
                echo '</div>';
            endif;
        endif;
        
        if ( $show_phone ) :
            $phone_tollfree = get_theme_mod( 'contact_phone_tollfree', '' );
            $phone_office = get_theme_mod( 'contact_phone_office', '' );
            
            if ( ! empty( $phone_tollfree ) ) :
                echo '<div class="contact-phone">';
                echo '<i class="fas fa-phone-alt" aria-hidden="true"></i>';
                echo '<span>' . esc_html__( 'Toll-Free: ', 'bhartiya-krishi' ) . esc_html( $phone_tollfree ) . '</span>';
                echo '</div>';
            endif;
            
            if ( ! empty( $phone_office ) ) :
                echo '<div class="contact-phone">';
                echo '<i class="fas fa-phone-office" aria-hidden="true"></i>';
                echo '<span>' . esc_html__( 'Office: ', 'bhartiya-krishi' ) . esc_html( $phone_office ) . '</span>';
                echo '</div>';
            endif;
        endif;
        
        if ( $show_email ) :
            $email = get_theme_mod( 'contact_email_general', '' );
            if ( ! empty( $email ) ) :
                echo '<div class="contact-email">';
                echo '<i class="fas fa-envelope" aria-hidden="true"></i>';
                echo '<a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>';
                echo '</div>';
            endif;
        endif;
        
        echo '</div>';
        
        echo $args['after_widget'];
    }

    /**
     * Back-end widget form.
     *
     * @param array $instance Previously saved values from database.
     */
    public function form( $instance ) {
        $title = ! empty( $instance['title'] ) ? $instance['title'] : esc_html__( 'Contact Us', 'bhartiya-krishi' );
        $show_address = isset( $instance['show_address'] ) ? (bool) $instance['show_address'] : true;
        $show_phone = isset( $instance['show_phone'] ) ? (bool) $instance['show_phone'] : true;
        $show_email = isset( $instance['show_email'] ) ? (bool) $instance['show_email'] : true;
        ?>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title:', 'bhartiya-krishi' ); ?></label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
        </p>
        <p>
            <input class="checkbox" type="checkbox" <?php checked( $show_address ); ?> id="<?php echo esc_attr( $this->get_field_id( 'show_address' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'show_address' ) ); ?>">
            <label for="<?php echo esc_attr( $this->get_field_id( 'show_address' ) ); ?>"><?php esc_html_e( 'Display address?', 'bhartiya-krishi' ); ?></label>
        </p>
        <p>
            <input class="checkbox" type="checkbox" <?php checked( $show_phone ); ?> id="<?php echo esc_attr( $this->get_field_id( 'show_phone' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'show_phone' ) ); ?>">
            <label for="<?php echo esc_attr( $this->get_field_id( 'show_phone' ) ); ?>"><?php esc_html_e( 'Display phone numbers?', 'bhartiya-krishi' ); ?></label>
        </p>
        <p>
            <input class="checkbox" type="checkbox" <?php checked( $show_email ); ?> id="<?php echo esc_attr( $this->get_field_id( 'show_email' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'show_email' ) ); ?>">
            <label for="<?php echo esc_attr( $this->get_field_id( 'show_email' ) ); ?>"><?php esc_html_e( 'Display email?', 'bhartiya-krishi' ); ?></label>
        </p>
        <p class="description"><?php esc_html_e( 'Contact information is configured in the Theme Customizer under the Contact Page Options section.', 'bhartiya-krishi' ); ?></p>
        <?php
    }

    /**
     * Sanitize widget form values as they are saved.
     *
     * @param array $new_instance Values just sent to be saved.
     * @param array $old_instance Previously saved values from database.
     *
     * @return array Updated safe values to be saved.
     */
    public function update( $new_instance, $old_instance ) {
        $instance = array();
        $instance['title'] = ( ! empty( $new_instance['title'] ) ) ? sanitize_text_field( $new_instance['title'] ) : '';
        $instance['show_address'] = isset( $new_instance['show_address'] ) ? (bool) $new_instance['show_address'] : false;
        $instance['show_phone'] = isset( $new_instance['show_phone'] ) ? (bool) $new_instance['show_phone'] : false;
        $instance['show_email'] = isset( $new_instance['show_email'] ) ? (bool) $new_instance['show_email'] : false;

        return $instance;
    }
}

// Include donation widgets
require get_template_directory() . '/inc/widgets/donation-cta-widget.php';
require get_template_directory() . '/inc/widgets/donation-stats-widget.php';
require get_template_directory() . '/inc/widgets/donation-testimonial-widget.php';

/**
 * Register custom widgets
 */
function bhartiya_krishi_register_widgets() {
    register_widget( 'Bhartiya_Krishi_Recent_Posts_Widget' );
    register_widget( 'Bhartiya_Krishi_Social_Widget' );
    register_widget( 'Bhartiya_Krishi_Contact_Widget' );
    register_widget( 'Bhartiya_Krishi_Donation_CTA_Widget' );
    register_widget( 'Bhartiya_Krishi_Donation_Stats_Widget' );
    register_widget( 'Bhartiya_Krishi_Donation_Testimonial_Widget' );
}
add_action( 'widgets_init', 'bhartiya_krishi_register_widgets' );