<?php
/**
 * Donation Testimonial Widget
 *
 * @package Bhartiya_Krishi_Foundation
 */

/**
 * Donation Testimonial widget class
 */
class Bhartiya_Krishi_Donation_Testimonial_Widget extends WP_Widget {

    /**
     * Register widget with WordPress.
     */
    public function __construct() {
        parent::__construct(
            'bhartiya_krishi_donation_testimonial', // Base ID
            esc_html__( 'BK: Donation Testimonials', 'bhartiya-krishi' ), // Name
            array( 'description' => esc_html__( 'Displays donor testimonials in a simple slider.', 'bhartiya-krishi' ) ) // Args
        );
    }

    /**
     * Front-end display of widget.
     *
     * @param array $args     Widget arguments.
     * @param array $instance Saved values from database.
     */
    public function widget( $args, $instance ) {
        echo $args['before_widget'];
        
        if ( ! empty( $instance['title'] ) ) {
            echo $args['before_title'] . apply_filters( 'widget_title', $instance['title'] ) . $args['after_title'];
        }
        
        // Get testimonials from instance
        $testimonials = array();
        for ( $i = 1; $i <= 3; $i++ ) {
            if ( ! empty( $instance['testimonial' . $i . '_quote'] ) ) {
                $testimonials[] = array(
                    'quote' => $instance['testimonial' . $i . '_quote'],
                    'name' => ! empty( $instance['testimonial' . $i . '_name'] ) ? $instance['testimonial' . $i . '_name'] : '',
                    'title' => ! empty( $instance['testimonial' . $i . '_title'] ) ? $instance['testimonial' . $i . '_title'] : ''
                );
            }
        }
        
        // Only display if we have testimonials
        if ( ! empty( $testimonials ) ) :
        ?>
        <div class="donation-testimonial-widget">
            <?php if ( ! empty( $instance['intro_text'] ) ) : ?>
                <p class="testimonial-intro"><?php echo esc_html( $instance['intro_text'] ); ?></p>
            <?php endif; ?>
            
            <div class="testimonials-slider">
                <?php foreach ( $testimonials as $testimonial ) : ?>
                    <div class="testimonial-item">
                        <div class="testimonial-quote">
                            <i class="fas fa-quote-left"></i>
                            <p><?php echo esc_html( $testimonial['quote'] ); ?></p>
                        </div>
                        <div class="testimonial-author">
                            <p class="testimonial-name"><?php echo esc_html( $testimonial['name'] ); ?></p>
                            <?php if ( ! empty( $testimonial['title'] ) ) : ?>
                                <p class="testimonial-title"><?php echo esc_html( $testimonial['title'] ); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php
        endif;
        
        echo $args['after_widget'];
    }

    /**
     * Back-end widget form.
     *
     * @param array $instance Previously saved values from database.
     */
    public function form( $instance ) {
        $title = ! empty( $instance['title'] ) ? $instance['title'] : esc_html__( 'Donor Testimonials', 'bhartiya-krishi' );
        $intro_text = ! empty( $instance['intro_text'] ) ? $instance['intro_text'] : esc_html__( 'What our donors say:', 'bhartiya-krishi' );
        
        // Default testimonials
        $default_testimonials = array(
            array(
                'quote' => esc_html__( 'Supporting Bhartiya Krishi Foundation has been one of the most rewarding experiences. Seeing the direct impact on farmers\'s lives is incredible.', 'bhartiya-krishi' ),
                'name' => esc_html__( 'Rajesh Kumar', 'bhartiya-krishi' ),
                'title' => esc_html__( 'Monthly Donor', 'bhartiya-krishi' )
            ),
            array(
                'quote' => esc_html__( 'I\'ve been donating for three years now, and I\'m amazed at how transparent the foundation is with their use of funds.', 'bhartiya-krishi' ),
                'name' => esc_html__( 'Priya Sharma', 'bhartiya-krishi' ),
                'title' => esc_html__( 'Corporate Partner', 'bhartiya-krishi' )
            ),
            array(
                'quote' => esc_html__( 'As someone from a farming family, I know how important this work is. Proud to support an organization making real change.', 'bhartiya-krishi' ),
                'name' => esc_html__( 'Amit Patel', 'bhartiya-krishi' ),
                'title' => esc_html__( 'Annual Donor', 'bhartiya-krishi' )
            )
        );
        
        // Get saved testimonials or use defaults
        $testimonials = array();
        for ( $i = 1; $i <= 3; $i++ ) {
            $testimonials[] = array(
                'quote' => ! empty( $instance['testimonial' . $i . '_quote'] ) ? $instance['testimonial' . $i . '_quote'] : $default_testimonials[$i-1]['quote'],
                'name' => ! empty( $instance['testimonial' . $i . '_name'] ) ? $instance['testimonial' . $i . '_name'] : $default_testimonials[$i-1]['name'],
                'title' => ! empty( $instance['testimonial' . $i . '_title'] ) ? $instance['testimonial' . $i . '_title'] : $default_testimonials[$i-1]['title']
            );
        }
        ?>
        
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title:', 'bhartiya-krishi' ); ?></label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
        </p>
        
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'intro_text' ) ); ?>"><?php esc_html_e( 'Intro Text:', 'bhartiya-krishi' ); ?></label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'intro_text' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'intro_text' ) ); ?>" type="text" value="<?php echo esc_attr( $intro_text ); ?>">
        </p>
        
        <p><strong><?php esc_html_e( 'Testimonials:', 'bhartiya-krishi' ); ?></strong></p>
        
        <?php for ( $i = 1; $i <= 3; $i++ ) : ?>
            <div style="margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid #eee;">
                <p>
                    <label for="<?php echo esc_attr( $this->get_field_id( 'testimonial' . $i . '_quote' ) ); ?>"><?php printf( esc_html__( 'Testimonial %d Quote:', 'bhartiya-krishi' ), $i ); ?></label>
                    <textarea class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'testimonial' . $i . '_quote' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'testimonial' . $i . '_quote' ) ); ?>" rows="4"><?php echo esc_textarea( $testimonials[$i-1]['quote'] ); ?></textarea>
                </p>
                
                <p>
                    <label for="<?php echo esc_attr( $this->get_field_id( 'testimonial' . $i . '_name' ) ); ?>"><?php printf( esc_html__( 'Testimonial %d Name:', 'bhartiya-krishi' ), $i ); ?></label>
                    <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'testimonial' . $i . '_name' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'testimonial' . $i . '_name' ) ); ?>" type="text" value="<?php echo esc_attr( $testimonials[$i-1]['name'] ); ?>">
                </p>
                
                <p>
                    <label for="<?php echo esc_attr( $this->get_field_id( 'testimonial' . $i . '_title' ) ); ?>"><?php printf( esc_html__( 'Testimonial %d Title/Role:', 'bhartiya-krishi' ), $i ); ?></label>
                    <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'testimonial' . $i . '_title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'testimonial' . $i . '_title' ) ); ?>" type="text" value="<?php echo esc_attr( $testimonials[$i-1]['title'] ); ?>">
                </p>
            </div>
        <?php endfor; ?>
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
        $instance['intro_text'] = ( ! empty( $new_instance['intro_text'] ) ) ? sanitize_text_field( $new_instance['intro_text'] ) : '';
        
        // Save testimonials
        for ( $i = 1; $i <= 3; $i++ ) {
            $instance['testimonial' . $i . '_quote'] = ( ! empty( $new_instance['testimonial' . $i . '_quote'] ) ) ? sanitize_textarea_field( $new_instance['testimonial' . $i . '_quote'] ) : '';
            $instance['testimonial' . $i . '_name'] = ( ! empty( $new_instance['testimonial' . $i . '_name'] ) ) ? sanitize_text_field( $new_instance['testimonial' . $i . '_name'] ) : '';
            $instance['testimonial' . $i . '_title'] = ( ! empty( $new_instance['testimonial' . $i . '_title'] ) ) ? sanitize_text_field( $new_instance['testimonial' . $i . '_title'] ) : '';
        }

        return $instance;
    }
}