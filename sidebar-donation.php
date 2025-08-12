<?php
/**
 * The sidebar for the donation page
 *
 * @package Bhartiya_Krishi_Foundation
 */

// Check if donation sidebar is active, otherwise fall back to main sidebar
if (is_active_sidebar('sidebar-donation')) {
    ?>
    <aside id="secondary" class="widget-area sidebar donation-sidebar">
        <?php dynamic_sidebar('sidebar-donation'); ?>
    </aside><!-- #secondary -->
    <?php
} else {
    // Fall back to default sidebar
    get_sidebar();
}