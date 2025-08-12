<?php
/**
 * Template Name: Transparency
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

    <!-- Transparency Overview -->
    <section class="transparency-overview" style="padding: 80px 0;">
        <div class="container">
            <div class="section-intro" style="text-align: center; max-width: 800px; margin: 0 auto 50px;">
                <p><?php echo esc_html(get_theme_mod('transparency_intro', 'At Bhartiya Krishi Foundation, we are committed to maintaining the highest standards of transparency and accountability. We believe that our donors, partners, and the communities we serve deserve complete visibility into how we operate, how funds are utilized, and the impact of our programs.')); ?></p>
            </div>

            <div class="transparency-content" style="display: grid; grid-template-columns: 1fr 1fr; gap: 50px; align-items: center;">
                <div class="transparency-image">
                    <img src="<?php echo esc_url(get_theme_mod('transparency_main_image', get_template_directory_uri() . '/assets/images/transparency-main.jpg')); ?>" alt="<?php esc_attr_e('Transparency', 'bhartiya-krishi'); ?>" style="width: 100%; height: auto; border-radius: 8px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                </div>
                <div class="transparency-text">
                    <h2><?php esc_html_e('Our Commitment', 'bhartiya-krishi'); ?></h2>
                    <p><?php echo esc_html(get_theme_mod('transparency_commitment', 'We are dedicated to ensuring that every rupee donated to Bhartiya Krishi Foundation is used effectively and efficiently to support our mission of empowering farmers. We maintain rigorous financial controls, undergo regular audits, and provide detailed reports on our activities and expenditures.')); ?></p>
                    <p><?php echo esc_html(get_theme_mod('transparency_commitment_additional', 'Our transparency practices extend beyond financial reporting to include clear communication about our governance structure, decision-making processes, and program outcomes. We welcome questions and feedback from all stakeholders.')); ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Financial Reports -->
    <section class="financial-reports" style="padding: 80px 0; background-color: #f5f5f5;">
        <div class="container">
            <div class="section-title" style="text-align: center; margin-bottom: 50px;">
                <h2><?php esc_html_e('Financial Reports', 'bhartiya-krishi'); ?></h2>
                <p><?php esc_html_e('We publish our financial statements annually, providing a comprehensive overview of our income, expenditures, and assets.', 'bhartiya-krishi'); ?></p>
            </div>

            <div class="reports-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
                <!-- Annual Report -->
                <div class="report-item" style="background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                    <div class="report-content" style="padding: 25px;">
                        <div class="report-icon" style="font-size: 3rem; color: #4a7c59; margin-bottom: 20px;">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <h3><?php esc_html_e('Annual Reports', 'bhartiya-krishi'); ?></h3>
                        <p><?php esc_html_e('Comprehensive reports detailing our activities, achievements, challenges, and financial performance for each fiscal year.', 'bhartiya-krishi'); ?></p>
                        <ul class="report-list" style="margin-top: 20px; list-style: none; padding: 0;">
                            <li style="margin-bottom: 10px;">
                                <a href="<?php echo esc_url(get_theme_mod('annual_report_2023_link', '#')); ?>" style="display: flex; align-items: center; color: #4a7c59; text-decoration: none;">
                                    <i class="fas fa-file-pdf" style="margin-right: 10px;"></i>
                                    <span><?php esc_html_e('Annual Report 2022-2023', 'bhartiya-krishi'); ?></span>
                                </a>
                            </li>
                            <li style="margin-bottom: 10px;">
                                <a href="<?php echo esc_url(get_theme_mod('annual_report_2022_link', '#')); ?>" style="display: flex; align-items: center; color: #4a7c59; text-decoration: none;">
                                    <i class="fas fa-file-pdf" style="margin-right: 10px;"></i>
                                    <span><?php esc_html_e('Annual Report 2021-2022', 'bhartiya-krishi'); ?></span>
                                </a>
                            </li>
                            <li style="margin-bottom: 10px;">
                                <a href="<?php echo esc_url(get_theme_mod('annual_report_2021_link', '#')); ?>" style="display: flex; align-items: center; color: #4a7c59; text-decoration: none;">
                                    <i class="fas fa-file-pdf" style="margin-right: 10px;"></i>
                                    <span><?php esc_html_e('Annual Report 2020-2021', 'bhartiya-krishi'); ?></span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Audit Reports -->
                <div class="report-item" style="background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                    <div class="report-content" style="padding: 25px;">
                        <div class="report-icon" style="font-size: 3rem; color: #4a7c59; margin-bottom: 20px;">
                            <i class="fas fa-balance-scale"></i>
                        </div>
                        <h3><?php esc_html_e('Audit Reports', 'bhartiya-krishi'); ?></h3>
                        <p><?php esc_html_e('Independent audit reports verifying the accuracy and compliance of our financial statements and operations.', 'bhartiya-krishi'); ?></p>
                        <ul class="report-list" style="margin-top: 20px; list-style: none; padding: 0;">
                            <li style="margin-bottom: 10px;">
                                <a href="<?php echo esc_url(get_theme_mod('audit_report_2023_link', '#')); ?>" style="display: flex; align-items: center; color: #4a7c59; text-decoration: none;">
                                    <i class="fas fa-file-pdf" style="margin-right: 10px;"></i>
                                    <span><?php esc_html_e('Audit Report 2022-2023', 'bhartiya-krishi'); ?></span>
                                </a>
                            </li>
                            <li style="margin-bottom: 10px;">
                                <a href="<?php echo esc_url(get_theme_mod('audit_report_2022_link', '#')); ?>" style="display: flex; align-items: center; color: #4a7c59; text-decoration: none;">
                                    <i class="fas fa-file-pdf" style="margin-right: 10px;"></i>
                                    <span><?php esc_html_e('Audit Report 2021-2022', 'bhartiya-krishi'); ?></span>
                                </a>
                            </li>
                            <li style="margin-bottom: 10px;">
                                <a href="<?php echo esc_url(get_theme_mod('audit_report_2021_link', '#')); ?>" style="display: flex; align-items: center; color: #4a7c59; text-decoration: none;">
                                    <i class="fas fa-file-pdf" style="margin-right: 10px;"></i>
                                    <span><?php esc_html_e('Audit Report 2020-2021', 'bhartiya-krishi'); ?></span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Tax Returns -->
                <div class="report-item" style="background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                    <div class="report-content" style="padding: 25px;">
                        <div class="report-icon" style="font-size: 3rem; color: #4a7c59; margin-bottom: 20px;">
                            <i class="fas fa-file-invoice"></i>
                        </div>
                        <h3><?php esc_html_e('Tax Returns', 'bhartiya-krishi'); ?></h3>
                        <p><?php esc_html_e('Our filed tax returns, demonstrating compliance with tax regulations and providing additional financial transparency.', 'bhartiya-krishi'); ?></p>
                        <ul class="report-list" style="margin-top: 20px; list-style: none; padding: 0;">
                            <li style="margin-bottom: 10px;">
                                <a href="<?php echo esc_url(get_theme_mod('tax_return_2023_link', '#')); ?>" style="display: flex; align-items: center; color: #4a7c59; text-decoration: none;">
                                    <i class="fas fa-file-pdf" style="margin-right: 10px;"></i>
                                    <span><?php esc_html_e('Tax Return 2022-2023', 'bhartiya-krishi'); ?></span>
                                </a>
                            </li>
                            <li style="margin-bottom: 10px;">
                                <a href="<?php echo esc_url(get_theme_mod('tax_return_2022_link', '#')); ?>" style="display: flex; align-items: center; color: #4a7c59; text-decoration: none;">
                                    <i class="fas fa-file-pdf" style="margin-right: 10px;"></i>
                                    <span><?php esc_html_e('Tax Return 2021-2022', 'bhartiya-krishi'); ?></span>
                                </a>
                            </li>
                            <li style="margin-bottom: 10px;">
                                <a href="<?php echo esc_url(get_theme_mod('tax_return_2021_link', '#')); ?>" style="display: flex; align-items: center; color: #4a7c59; text-decoration: none;">
                                    <i class="fas fa-file-pdf" style="margin-right: 10px;"></i>
                                    <span><?php esc_html_e('Tax Return 2020-2021', 'bhartiya-krishi'); ?></span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Fund Allocation -->
    <section class="fund-allocation" style="padding: 80px 0;">
        <div class="container">
            <div class="section-title" style="text-align: center; margin-bottom: 50px;">
                <h2><?php esc_html_e('How We Use Your Donations', 'bhartiya-krishi'); ?></h2>
                <p><?php esc_html_e('We are committed to maximizing the impact of every donation by ensuring that the majority of funds go directly to our programs benefiting farmers.', 'bhartiya-krishi'); ?></p>
            </div>

            <div class="allocation-chart" style="max-width: 600px; margin: 0 auto 50px;">
                <img src="<?php echo esc_url(get_theme_mod('fund_allocation_chart', get_template_directory_uri() . '/assets/images/fund-allocation-chart.jpg')); ?>" alt="<?php esc_attr_e('Fund Allocation Chart', 'bhartiya-krishi'); ?>" style="width: 100%; height: auto; border-radius: 8px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
            </div>

            <div class="allocation-breakdown" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px;">
                <!-- Program Expenses -->
                <div class="allocation-item" style="text-align: center;">
                    <div class="allocation-percentage" style="font-size: 3rem; font-weight: bold; color: #4a7c59;">
                        <?php echo esc_html(get_theme_mod('program_expenses_percentage', '75%')); ?>
                    </div>
                    <h3><?php esc_html_e('Program Expenses', 'bhartiya-krishi'); ?></h3>
                    <p><?php esc_html_e('Direct expenses for implementing our farmer support programs, including agricultural training, government scheme delivery, disaster relief, and farmer education.', 'bhartiya-krishi'); ?></p>
                </div>

                <!-- Administrative Expenses -->
                <div class="allocation-item" style="text-align: center;">
                    <div class="allocation-percentage" style="font-size: 3rem; font-weight: bold; color: #4a7c59;">
                        <?php echo esc_html(get_theme_mod('admin_expenses_percentage', '15%')); ?>
                    </div>
                    <h3><?php esc_html_e('Administrative Expenses', 'bhartiya-krishi'); ?></h3>
                    <p><?php esc_html_e('Essential operational costs including staff salaries, office expenses, and technology infrastructure that enable us to deliver our programs effectively.', 'bhartiya-krishi'); ?></p>
                </div>

                <!-- Fundraising Expenses -->
                <div class="allocation-item" style="text-align: center;">
                    <div class="allocation-percentage" style="font-size: 3rem; font-weight: bold; color: #4a7c59;">
                        <?php echo esc_html(get_theme_mod('fundraising_expenses_percentage', '10%')); ?>
                    </div>
                    <h3><?php esc_html_e('Fundraising Expenses', 'bhartiya-krishi'); ?></h3>
                    <p><?php esc_html_e('Costs associated with raising funds to support our mission, including donor communications, fundraising events, and donation processing.', 'bhartiya-krishi'); ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Impact Reporting -->
    <section class="impact-reporting" style="padding: 80px 0; background-color: #f5f5f5;">
        <div class="container">
            <div class="section-title" style="text-align: center; margin-bottom: 50px;">
                <h2><?php esc_html_e('Impact Reports', 'bhartiya-krishi'); ?></h2>
                <p><?php esc_html_e('We regularly measure and report on the impact of our programs to ensure accountability and continuous improvement.', 'bhartiya-krishi'); ?></p>
            </div>

            <div class="impact-metrics" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; margin-bottom: 50px;">
                <!-- Metric 1 -->
                <div class="impact-metric" style="background-color: #fff; border-radius: 8px; padding: 30px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); text-align: center;">
                    <div class="metric-number" style="font-size: 3rem; font-weight: bold; color: #4a7c59;">
                        <?php echo esc_html(get_theme_mod('farmers_reached', '50,000+')); ?>
                    </div>
                    <h3><?php esc_html_e('Farmers Reached', 'bhartiya-krishi'); ?></h3>
                    <p><?php esc_html_e('Number of farmers directly benefiting from our programs across India.', 'bhartiya-krishi'); ?></p>
                </div>

                <!-- Metric 2 -->
                <div class="impact-metric" style="background-color: #fff; border-radius: 8px; padding: 30px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); text-align: center;">
                    <div class="metric-number" style="font-size: 3rem; font-weight: bold; color: #4a7c59;">
                        <?php echo esc_html(get_theme_mod('villages_served', '500+')); ?>
                    </div>
                    <h3><?php esc_html_e('Villages Served', 'bhartiya-krishi'); ?></h3>
                    <p><?php esc_html_e('Number of rural communities where we have implemented our programs.', 'bhartiya-krishi'); ?></p>
                </div>

                <!-- Metric 3 -->
                <div class="impact-metric" style="background-color: #fff; border-radius: 8px; padding: 30px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); text-align: center;">
                    <div class="metric-number" style="font-size: 3rem; font-weight: bold; color: #4a7c59;">
                        <?php echo esc_html(get_theme_mod('income_increase', '35%')); ?>
                    </div>
                    <h3><?php esc_html_e('Average Income Increase', 'bhartiya-krishi'); ?></h3>
                    <p><?php esc_html_e('Average increase in farmer income after participating in our programs.', 'bhartiya-krishi'); ?></p>
                </div>
            </div>

            <div class="impact-reports-list" style="background-color: #fff; border-radius: 8px; padding: 30px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                <h3 style="margin-bottom: 20px;"><?php esc_html_e('Detailed Impact Reports', 'bhartiya-krishi'); ?></h3>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid #eee;">
                        <a href="<?php echo esc_url(get_theme_mod('impact_report_1_link', '#')); ?>" style="display: flex; align-items: center; color: #4a7c59; text-decoration: none;">
                            <i class="fas fa-file-pdf" style="margin-right: 15px; font-size: 1.5rem;"></i>
                            <div>
                                <h4 style="margin: 0 0 5px;"><?php echo esc_html(get_theme_mod('impact_report_1_title', 'Sustainable Farming Initiative Impact Report')); ?></h4>
                                <p style="margin: 0; color: #666;"><?php echo esc_html(get_theme_mod('impact_report_1_date', 'December 2022')); ?></p>
                            </div>
                        </a>
                    </li>
                    <li style="margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid #eee;">
                        <a href="<?php echo esc_url(get_theme_mod('impact_report_2_link', '#')); ?>" style="display: flex; align-items: center; color: #4a7c59; text-decoration: none;">
                            <i class="fas fa-file-pdf" style="margin-right: 15px; font-size: 1.5rem;"></i>
                            <div>
                                <h4 style="margin: 0 0 5px;"><?php echo esc_html(get_theme_mod('impact_report_2_title', 'Government Scheme Delivery Program Evaluation')); ?></h4>
                                <p style="margin: 0; color: #666;"><?php echo esc_html(get_theme_mod('impact_report_2_date', 'August 2022')); ?></p>
                            </div>
                        </a>
                    </li>
                    <li style="margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid #eee;">
                        <a href="<?php echo esc_url(get_theme_mod('impact_report_3_link', '#')); ?>" style="display: flex; align-items: center; color: #4a7c59; text-decoration: none;">
                            <i class="fas fa-file-pdf" style="margin-right: 15px; font-size: 1.5rem;"></i>
                            <div>
                                <h4 style="margin: 0 0 5px;"><?php echo esc_html(get_theme_mod('impact_report_3_title', 'Farmer Education Program Outcomes')); ?></h4>
                                <p style="margin: 0; color: #666;"><?php echo esc_html(get_theme_mod('impact_report_3_date', 'April 2022')); ?></p>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo esc_url(get_theme_mod('impact_report_4_link', '#')); ?>" style="display: flex; align-items: center; color: #4a7c59; text-decoration: none;">
                            <i class="fas fa-file-pdf" style="margin-right: 15px; font-size: 1.5rem;"></i>
                            <div>
                                <h4 style="margin: 0 0 5px;"><?php echo esc_html(get_theme_mod('impact_report_4_title', 'Disaster Relief Response Assessment')); ?></h4>
                                <p style="margin: 0; color: #666;"><?php echo esc_html(get_theme_mod('impact_report_4_date', 'January 2022')); ?></p>
                            </div>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </section>

    <!-- Governance -->
    <section class="governance" style="padding: 80px 0;">
        <div class="container">
            <div class="section-title" style="text-align: center; margin-bottom: 50px;">
                <h2><?php esc_html_e('Governance & Leadership', 'bhartiya-krishi'); ?></h2>
                <p><?php esc_html_e('Our organization is guided by a dedicated board of directors and leadership team committed to ethical governance and effective management.', 'bhartiya-krishi'); ?></p>
            </div>

            <div class="governance-content" style="display: grid; grid-template-columns: 1fr 1fr; gap: 50px; align-items: start;">
                <div class="governance-info">
                    <h3><?php esc_html_e('Board of Directors', 'bhartiya-krishi'); ?></h3>
                    <p><?php echo esc_html(get_theme_mod('board_description', 'Our board comprises experts from agriculture, rural development, finance, and public policy who provide strategic guidance and oversight to ensure we fulfill our mission effectively and ethically.')); ?></p>
                    
                    <div class="board-members" style="margin-top: 30px;">
                        <h4><?php esc_html_e('Board Members', 'bhartiya-krishi'); ?></h4>
                        <ul style="list-style: none; padding: 0;">
                            <li style="margin-bottom: 15px;">
                                <strong><?php echo esc_html(get_theme_mod('board_member_1_name', 'Dr. Rajesh Patel')); ?></strong> - <?php echo esc_html(get_theme_mod('board_member_1_position', 'Chairperson')); ?>
                                <p style="margin: 5px 0 0; color: #666;"><?php echo esc_html(get_theme_mod('board_member_1_bio', 'Agricultural economist with 25 years of experience in rural development policy.')); ?></p>
                            </li>
                            <li style="margin-bottom: 15px;">
                                <strong><?php echo esc_html(get_theme_mod('board_member_2_name', 'Ms. Sunita Sharma')); ?></strong> - <?php echo esc_html(get_theme_mod('board_member_2_position', 'Vice Chairperson')); ?>
                                <p style="margin: 5px 0 0; color: #666;"><?php echo esc_html(get_theme_mod('board_member_2_bio', 'Former Secretary of Agriculture with extensive experience in government scheme implementation.')); ?></p>
                            </li>
                            <li style="margin-bottom: 15px;">
                                <strong><?php echo esc_html(get_theme_mod('board_member_3_name', 'Mr. Vikram Singh')); ?></strong> - <?php echo esc_html(get_theme_mod('board_member_3_position', 'Treasurer')); ?>
                                <p style="margin: 5px 0 0; color: #666;"><?php echo esc_html(get_theme_mod('board_member_3_bio', 'Financial expert specializing in non-profit financial management and transparency.')); ?></p>
                            </li>
                            <li>
                                <strong><?php echo esc_html(get_theme_mod('board_member_4_name', 'Dr. Meena Desai')); ?></strong> - <?php echo esc_html(get_theme_mod('board_member_4_position', 'Secretary')); ?>
                                <p style="margin: 5px 0 0; color: #666;"><?php echo esc_html(get_theme_mod('board_member_4_bio', 'Agricultural scientist with expertise in sustainable farming practices and climate resilience.')); ?></p>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="governance-documents">
                    <h3><?php esc_html_e('Governance Documents', 'bhartiya-krishi'); ?></h3>
                    <p><?php esc_html_e('We maintain a comprehensive set of governance documents that guide our operations and decision-making processes.', 'bhartiya-krishi'); ?></p>
                    
                    <ul class="document-list" style="margin-top: 30px; list-style: none; padding: 0;">
                        <li style="margin-bottom: 15px;">
                            <a href="<?php echo esc_url(get_theme_mod('bylaws_link', '#')); ?>" style="display: flex; align-items: center; color: #4a7c59; text-decoration: none;">
                                <i class="fas fa-file-alt" style="margin-right: 15px; font-size: 1.5rem;"></i>
                                <div>
                                    <h4 style="margin: 0 0 5px;"><?php esc_html_e('Bylaws', 'bhartiya-krishi'); ?></h4>
                                    <p style="margin: 0; color: #666;"><?php esc_html_e('The governing rules and regulations of our organization', 'bhartiya-krishi'); ?></p>
                                </div>
                            </a>
                        </li>
                        <li style="margin-bottom: 15px;">
                            <a href="<?php echo esc_url(get_theme_mod('code_of_ethics_link', '#')); ?>" style="display: flex; align-items: center; color: #4a7c59; text-decoration: none;">
                                <i class="fas fa-file-alt" style="margin-right: 15px; font-size: 1.5rem;"></i>
                                <div>
                                    <h4 style="margin: 0 0 5px;"><?php esc_html_e('Code of Ethics', 'bhartiya-krishi'); ?></h4>
                                    <p style="margin: 0; color: #666;"><?php esc_html_e('Our commitment to ethical conduct and integrity', 'bhartiya-krishi'); ?></p>
                                </div>
                            </a>
                        </li>
                        <li style="margin-bottom: 15px;">
                            <a href="<?php echo esc_url(get_theme_mod('conflict_of_interest_link', '#')); ?>" style="display: flex; align-items: center; color: #4a7c59; text-decoration: none;">
                                <i class="fas fa-file-alt" style="margin-right: 15px; font-size: 1.5rem;"></i>
                                <div>
                                    <h4 style="margin: 0 0 5px;"><?php esc_html_e('Conflict of Interest Policy', 'bhartiya-krishi'); ?></h4>
                                    <p style="margin: 0; color: #666;"><?php esc_html_e('Guidelines for identifying and managing potential conflicts', 'bhartiya-krishi'); ?></p>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo esc_url(get_theme_mod('whistleblower_policy_link', '#')); ?>" style="display: flex; align-items: center; color: #4a7c59; text-decoration: none;">
                                <i class="fas fa-file-alt" style="margin-right: 15px; font-size: 1.5rem;"></i>
                                <div>
                                    <h4 style="margin: 0 0 5px;"><?php esc_html_e('Whistleblower Policy', 'bhartiya-krishi'); ?></h4>
                                    <p style="margin: 0; color: #666;"><?php esc_html_e('Protection for those reporting suspected misconduct', 'bhartiya-krishi'); ?></p>
                                </div>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Accreditations -->
    <section class="accreditations" style="padding: 60px 0; background-color: #f5f5f5; text-align: center;">
        <div class="container">
            <div class="section-title" style="margin-bottom: 40px;">
                <h2><?php esc_html_e('Our Accreditations', 'bhartiya-krishi'); ?></h2>
                <p><?php esc_html_e('We are proud to be recognized by these organizations for our commitment to transparency and accountability.', 'bhartiya-krishi'); ?></p>
            </div>

            <div class="accreditation-logos" style="display: flex; flex-wrap: wrap; justify-content: center; gap: 40px; align-items: center;">
                <div class="accreditation-logo">
                    <img src="<?php echo esc_url(get_theme_mod('accreditation_logo_1', get_template_directory_uri() . '/assets/images/accreditation-1.jpg')); ?>" alt="<?php esc_attr_e('Accreditation', 'bhartiya-krishi'); ?>" style="max-height: 80px; width: auto;">
                </div>
                <div class="accreditation-logo">
                    <img src="<?php echo esc_url(get_theme_mod('accreditation_logo_2', get_template_directory_uri() . '/assets/images/accreditation-2.jpg')); ?>" alt="<?php esc_attr_e('Accreditation', 'bhartiya-krishi'); ?>" style="max-height: 80px; width: auto;">
                </div>
                <div class="accreditation-logo">
                    <img src="<?php echo esc_url(get_theme_mod('accreditation_logo_3', get_template_directory_uri() . '/assets/images/accreditation-3.jpg')); ?>" alt="<?php esc_attr_e('Accreditation', 'bhartiya-krishi'); ?>" style="max-height: 80px; width: auto;">
                </div>
                <div class="accreditation-logo">
                    <img src="<?php echo esc_url(get_theme_mod('accreditation_logo_4', get_template_directory_uri() . '/assets/images/accreditation-4.jpg')); ?>" alt="<?php esc_attr_e('Accreditation', 'bhartiya-krishi'); ?>" style="max-height: 80px; width: auto;">
                </div>
            </div>
        </div>
    </section>

    <!-- Contact for Questions -->
    <section class="contact-questions" style="padding: 60px 0; background-color: #4a7c59; color: #fff; text-align: center;">
        <div class="container">
            <h2><?php esc_html_e('Have Questions About Our Finances or Governance?', 'bhartiya-krishi'); ?></h2>
            <p><?php esc_html_e('We welcome inquiries from donors, partners, and the public. Our team is committed to providing clear and timely responses to all questions.', 'bhartiya-krishi'); ?></p>
            <a href="<?php echo esc_url(get_permalink(get_page_by_path('contact'))); ?>" class="btn" style="display: inline-block; margin-top: 20px; padding: 12px 30px; background-color: #fff; color: #4a7c59; border-radius: 4px; text-decoration: none; font-weight: bold;"><?php esc_html_e('Contact Us', 'bhartiya-krishi'); ?></a>
        </div>
    </section>
</main><!-- #main -->

<?php
get_footer();