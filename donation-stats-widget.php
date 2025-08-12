<?php
/**
 * Donation Statistics Widget
 *
 * @package Bhartiya_Krishi_Foundation
 */

/**
 * Donation Statistics widget class
 */
class Bhartiya_Krishi_Donation_Stats_Widget extends WP_Widget {

    /**
     * Register widget with WordPress.
     */
    public function __construct() {
        parent::__construct(
            'bhartiya_krishi_donation_stats', // Base ID
            esc_html__( 'BK: Donation Statistics', 'bhartiya-krishi' ), // Name
            array( 'description' => esc_html__( 'Displays donation statistics and impact metrics.', 'bhartiya-krishi' ) ) // Args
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
        
        // Get stats from instance or use defaults
        $stats = array();
        for ( $i = 1; $i <= 4; $i++ ) {
            $stats[] = array(
                'number' => ! empty( $instance['stat' . $i . '_number'] ) ? $instance['stat' . $i . '_number'] : '',
                'label' => ! empty( $instance['stat' . $i . '_label'] ) ? $instance['stat' . $i . '_label'] : '',
                'icon' => ! empty( $instance['stat' . $i . '_icon'] ) ? $instance['stat' . $i . '_icon'] : ''
            );
        }
        
        // Widget content
        ?>
        <div class="donation-stats-widget">
            <?php if ( ! empty( $instance['intro_text'] ) ) : ?>
                <p class="stats-intro"><?php echo esc_html( $instance['intro_text'] ); ?></p>
            <?php endif; ?>
            
            <div class="stats-grid">
                <?php foreach ( $stats as $stat ) : ?>
                    <?php if ( ! empty( $stat['number'] ) && ! empty( $stat['label'] ) ) : ?>
                        <div class="stat-item">
                            <?php if ( ! empty( $stat['icon'] ) ) : ?>
                                <div class="stat-icon">
                                    <i class="<?php echo esc_attr( $stat['icon'] ); ?>"></i>
                                </div>
                            <?php endif; ?>
                            <div class="stat-number"><?php echo esc_html( $stat['number'] ); ?></div>
                            <div class="stat-label"><?php echo esc_html( $stat['label'] ); ?></div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
            
            <?php if ( ! empty( $instance['footer_text'] ) ) : ?>
                <p class="stats-footer"><?php echo esc_html( $instance['footer_text'] ); ?></p>
            <?php endif; ?>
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
        $title = ! empty( $instance['title'] ) ? $instance['title'] : esc_html__( 'Our Impact', 'bhartiya-krishi' );
        $intro_text = ! empty( $instance['intro_text'] ) ? $instance['intro_text'] : esc_html__( 'Your donations have helped us achieve:', 'bhartiya-krishi' );
        $footer_text = ! empty( $instance['footer_text'] ) ? $instance['footer_text'] : esc_html__( 'Thank you for your continued support!', 'bhartiya-krishi' );
        
        // Default stats
        $default_stats = array(
            array(
                'number' => '10,000+',
                'label' => esc_html__( 'Farmers Supported', 'bhartiya-krishi' ),
                'icon' => 'fas fa-users'
            ),
            array(
                'number' => '500+',
                'label' => esc_html__( 'Villages Reached', 'bhartiya-krishi' ),
                'icon' => 'fas fa-map-marker-alt'
            ),
            array(
                'number' => '₹50L+',
                'label' => esc_html__( 'Funds Raised', 'bhartiya-krishi' ),
                'icon' => 'fas fa-rupee-sign'
            ),
            array(
                'number' => '25+',
                'label' => esc_html__( 'Programs Launched', 'bhartiya-krishi' ),
                'icon' => 'fas fa-seedling'
            )
        );
        
        // Get saved stats or use defaults
        $stats = array();
        for ( $i = 1; $i <= 4; $i++ ) {
            $stats[] = array(
                'number' => ! empty( $instance['stat' . $i . '_number'] ) ? $instance['stat' . $i . '_number'] : $default_stats[$i-1]['number'],
                'label' => ! empty( $instance['stat' . $i . '_label'] ) ? $instance['stat' . $i . '_label'] : $default_stats[$i-1]['label'],
                'icon' => ! empty( $instance['stat' . $i . '_icon'] ) ? $instance['stat' . $i . '_icon'] : $default_stats[$i-1]['icon']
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
        
        <p><strong><?php esc_html_e( 'Statistics:', 'bhartiya-krishi' ); ?></strong></p>
        
        <?php for ( $i = 1; $i <= 4; $i++ ) : ?>
            <div style="margin-bottom: 10px; padding-bottom: 10px; border-bottom: 1px solid #eee;">
                <p>
                    <label for="<?php echo esc_attr( $this->get_field_id( 'stat' . $i . '_number' ) ); ?>"><?php printf( esc_html__( 'Stat %d Number:', 'bhartiya-krishi' ), $i ); ?></label>
                    <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'stat' . $i . '_number' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'stat' . $i . '_number' ) ); ?>" type="text" value="<?php echo esc_attr( $stats[$i-1]['number'] ); ?>">
                </p>
                
                <p>
                    <label for="<?php echo esc_attr( $this->get_field_id( 'stat' . $i . '_label' ) ); ?>"><?php printf( esc_html__( 'Stat %d Label:', 'bhartiya-krishi' ), $i ); ?></label>
                    <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'stat' . $i . '_label' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'stat' . $i . '_label' ) ); ?>" type="text" value="<?php echo esc_attr( $stats[$i-1]['label'] ); ?>">
                </p>
                
                <p>
                    <label for="<?php echo esc_attr( $this->get_field_id( 'stat' . $i . '_icon' ) ); ?>"><?php printf( esc_html__( 'Stat %d Icon Class:', 'bhartiya-krishi' ), $i ); ?></label>
                    <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'stat' . $i . '_icon' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'stat' . $i . '_icon' ) ); ?>" type="text" value="<?php echo esc_attr( $stats[$i-1]['icon'] ); ?>">
                    <small><?php esc_html_e( 'Enter Font Awesome icon class (e.g. fas fa-users).', 'bhartiya-krishi' ); ?></small>
                </p>
            </div>
        <?php endfor; ?>
        
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'footer_text' ) ); ?>"><?php esc_html_e( 'Footer Text:', 'bhartiya-krishi' ); ?></label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'footer_text' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'footer_text' ) ); ?>" type="text" value="<?php echo esc_attr( $footer_text ); ?>">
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
        $instance['intro_text'] = ( ! empty( $new_instance['intro_text'] ) ) ? sanitize_text_field( $new_instance['intro_text'] ) : '';
        $instance['footer_text'] = ( ! empty( $new_instance['footer_text'] ) ) ? sanitize_text_field( $new_instance['footer_text'] ) : '';
        
        // Save stats
        for ( $i = 1; $i <= 4; $i++ ) {
            $instance['stat' . $i . '_number'] = ( ! empty( $new_instance['stat' . $i . '_number'] ) ) ? sanitize_text_field( $new_instance['stat' . $i . '_number'] ) : '';
            $instance['stat' . $i . '_label'] = ( ! empty( $new_instance['stat' . $i . '_label'] ) ) ? sanitize_text_field( $new_instance['stat' . $i . '_label'] ) : '';
            $instance['stat' . $i . '_icon'] = ( ! empty( $new_instance['stat' . $i . '_icon'] ) ) ? sanitize_text_field( $new_instance['stat' . $i . '_icon'] ) : '';
        }

        return $instance;
    }
}