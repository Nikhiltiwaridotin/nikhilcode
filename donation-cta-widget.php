<?php
/**
 * Donation Call to Action Widget
 *
 * @package Bhartiya_Krishi_Foundation
 */

/**
 * Donation Call to Action widget class
 */
class Bhartiya_Krishi_Donation_CTA_Widget extends WP_Widget {

    /**
     * Register widget with WordPress.
     */
    public function __construct() {
        parent::__construct(
            'bhartiya_krishi_donation_cta', // Base ID
            esc_html__( 'BK: Donation Call to Action', 'bhartiya-krishi' ), // Name
            array( 'description' => esc_html__( 'Displays a donation call to action box with customizable content.', 'bhartiya-krishi' ) ) // Args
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
        
        $heading = ! empty( $instance['heading'] ) ? $instance['heading'] : esc_html__( 'Support Our Cause', 'bhartiya-krishi' );
        $text = ! empty( $instance['text'] ) ? $instance['text'] : esc_html__( 'Your donation helps us support farmers across India.', 'bhartiya-krishi' );
        $button_text = ! empty( $instance['button_text'] ) ? $instance['button_text'] : esc_html__( 'Donate Now', 'bhartiya-krishi' );
        $button_url = ! empty( $instance['button_url'] ) ? $instance['button_url'] : '#';
        $image_url = ! empty( $instance['image_url'] ) ? $instance['image_url'] : '';
        $bg_color = ! empty( $instance['bg_color'] ) ? $instance['bg_color'] : '#f8f5e4';
        $text_color = ! empty( $instance['text_color'] ) ? $instance['text_color'] : '#333333';
        $button_color = ! empty( $instance['button_color'] ) ? $instance['button_color'] : '#4d7c0f';
        
        // Widget content
        ?>
        <div class="donation-cta-widget" style="background-color: <?php echo esc_attr( $bg_color ); ?>; color: <?php echo esc_attr( $text_color ); ?>">
            <?php if ( ! empty( $image_url ) ) : ?>
                <div class="donation-cta-image">
                    <img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $heading ); ?>">
                </div>
            <?php endif; ?>
            
            <div class="donation-cta-content">
                <h3><?php echo esc_html( $heading ); ?></h3>
                <p><?php echo esc_html( $text ); ?></p>
                <a href="<?php echo esc_url( $button_url ); ?>" class="donation-cta-button" style="background-color: <?php echo esc_attr( $button_color ); ?>">
                    <?php echo esc_html( $button_text ); ?>
                </a>
            </div>
        </div>
        <?php
        
        echo $args['after_widget'];
    }

    /**
     * Back-end widget form.
     *
     * @param array $instance Previously saved values from database.
     */
    public function form( $instance ) {
        $title = ! empty( $instance['title'] ) ? $instance['title'] : '';
        $heading = ! empty( $instance['heading'] ) ? $instance['heading'] : esc_html__( 'Support Our Cause', 'bhartiya-krishi' );
        $text = ! empty( $instance['text'] ) ? $instance['text'] : esc_html__( 'Your donation helps us support farmers across India.', 'bhartiya-krishi' );
        $button_text = ! empty( $instance['button_text'] ) ? $instance['button_text'] : esc_html__( 'Donate Now', 'bhartiya-krishi' );
        $button_url = ! empty( $instance['button_url'] ) ? $instance['button_url'] : '#';
        $image_url = ! empty( $instance['image_url'] ) ? $instance['image_url'] : '';
        $bg_color = ! empty( $instance['bg_color'] ) ? $instance['bg_color'] : '#f8f5e4';
        $text_color = ! empty( $instance['text_color'] ) ? $instance['text_color'] : '#333333';
        $button_color = ! empty( $instance['button_color'] ) ? $instance['button_color'] : '#4d7c0f';
        ?>
        
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title:', 'bhartiya-krishi' ); ?></label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
        </p>
        
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'heading' ) ); ?>"><?php esc_html_e( 'Heading:', 'bhartiya-krishi' ); ?></label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'heading' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'heading' ) ); ?>" type="text" value="<?php echo esc_attr( $heading ); ?>">
        </p>
        
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'text' ) ); ?>"><?php esc_html_e( 'Text:', 'bhartiya-krishi' ); ?></label>
            <textarea class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'text' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'text' ) ); ?>" rows="4"><?php echo esc_textarea( $text ); ?></textarea>
        </p>
        
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'button_text' ) ); ?>"><?php esc_html_e( 'Button Text:', 'bhartiya-krishi' ); ?></label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'button_text' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'button_text' ) ); ?>" type="text" value="<?php echo esc_attr( $button_text ); ?>">
        </p>
        
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'button_url' ) ); ?>"><?php esc_html_e( 'Button URL:', 'bhartiya-krishi' ); ?></label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'button_url' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'button_url' ) ); ?>" type="url" value="<?php echo esc_url( $button_url ); ?>">
        </p>
        
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'image_url' ) ); ?>"><?php esc_html_e( 'Image URL:', 'bhartiya-krishi' ); ?></label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'image_url' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'image_url' ) ); ?>" type="url" value="<?php echo esc_url( $image_url ); ?>">
            <small><?php esc_html_e( 'Enter the URL for an image to display (optional).', 'bhartiya-krishi' ); ?></small>
        </p>
        
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'bg_color' ) ); ?>"><?php esc_html_e( 'Background Color:', 'bhartiya-krishi' ); ?></label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'bg_color' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'bg_color' ) ); ?>" type="text" value="<?php echo esc_attr( $bg_color ); ?>">
            <small><?php esc_html_e( 'Enter a color code (e.g. #f8f5e4).', 'bhartiya-krishi' ); ?></small>
        </p>
        
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'text_color' ) ); ?>"><?php esc_html_e( 'Text Color:', 'bhartiya-krishi' ); ?></label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'text_color' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'text_color' ) ); ?>" type="text" value="<?php echo esc_attr( $text_color ); ?>">
            <small><?php esc_html_e( 'Enter a color code (e.g. #333333).', 'bhartiya-krishi' ); ?></small>
        </p>
        
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'button_color' ) ); ?>"><?php esc_html_e( 'Button Color:', 'bhartiya-krishi' ); ?></label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'button_color' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'button_color' ) ); ?>" type="text" value="<?php echo esc_attr( $button_color ); ?>">
            <small><?php esc_html_e( 'Enter a color code (e.g. #4d7c0f).', 'bhartiya-krishi' ); ?></small>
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
        $instance['heading'] = ( ! empty( $new_instance['heading'] ) ) ? sanitize_text_field( $new_instance['heading'] ) : '';
        $instance['text'] = ( ! empty( $new_instance['text'] ) ) ? sanitize_textarea_field( $new_instance['text'] ) : '';
        $instance['button_text'] = ( ! empty( $new_instance['button_text'] ) ) ? sanitize_text_field( $new_instance['button_text'] ) : '';
        $instance['button_url'] = ( ! empty( $new_instance['button_url'] ) ) ? esc_url_raw( $new_instance['button_url'] ) : '';
        $instance['image_url'] = ( ! empty( $new_instance['image_url'] ) ) ? esc_url_raw( $new_instance['image_url'] ) : '';
        $instance['bg_color'] = ( ! empty( $new_instance['bg_color'] ) ) ? sanitize_hex_color( $new_instance['bg_color'] ) : '#f8f5e4';
        $instance['text_color'] = ( ! empty( $new_instance['text_color'] ) ) ? sanitize_hex_color( $new_instance['text_color'] ) : '#333333';
        $instance['button_color'] = ( ! empty( $new_instance['button_color'] ) ) ? sanitize_hex_color( $new_instance['button_color'] ) : '#4d7c0f';

        return $instance;
    }
}