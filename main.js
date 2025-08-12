/**
 * Main JavaScript file for Bhartiya Krishi Foundation Theme
 *
 * Contains all custom JavaScript functionality for the theme
 */

(function($) {
    'use strict';

    // Document Ready
    $(document).ready(function() {
        // Mobile Menu Toggle
        $('.menu-toggle').on('click', function(e) {
            e.preventDefault();
            $('.main-navigation').toggleClass('toggled');
        });

        // Smooth Scroll for Anchor Links
        $('a[href*="#"]').not('[href="#"]').not('[href="#0"]').click(function(event) {
            if (location.pathname.replace(/^\//, '') === this.pathname.replace(/^\//, '') && location.hostname === this.hostname) {
                var target = $(this.hash);
                target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
                if (target.length) {
                    event.preventDefault();
                    $('html, body').animate({
                        scrollTop: target.offset().top - 100
                    }, 1000);
                }
            }
        });

        // Sticky Header
        var header = $('.site-header');
        var headerOffset = header.offset().top;

        $(window).scroll(function() {
            if ($(window).scrollTop() > headerOffset) {
                header.addClass('sticky-header');
                $('body').addClass('has-sticky-header');
            } else {
                header.removeClass('sticky-header');
                $('body').removeClass('has-sticky-header');
            }
        });

        // Back to Top Button
        var backToTop = $('.back-to-top');
        
        $(window).scroll(function() {
            if ($(window).scrollTop() > 300) {
                backToTop.addClass('show');
            } else {
                backToTop.removeClass('show');
            }
        });

        backToTop.on('click', function(e) {
            e.preventDefault();
            $('html, body').animate({scrollTop: 0}, 800);
        });

        // Donation Form Amount Selection
        $('.donation-amount-option').on('click', function() {
            $('.donation-amount-option').removeClass('selected');
            $(this).addClass('selected');
            $('#custom-amount').val('');
            $('#donation-amount').val($(this).data('amount'));
        });

        $('#custom-amount').on('input', function() {
            $('.donation-amount-option').removeClass('selected');
            $('#donation-amount').val($(this).val());
        });

        // Form Validation
        function validateForm(formId) {
            var isValid = true;
            $('#' + formId + ' [required]').each(function() {
                if ($(this).val() === '') {
                    $(this).addClass('error');
                    isValid = false;
                } else {
                    $(this).removeClass('error');
                }
            });
            return isValid;
        }

        // Contact Form Submission
        $('#contact-form').submit(function(e) {
            e.preventDefault();
            if (validateForm('contact-form')) {
                // Form is valid, show success message (in a real implementation, this would submit to server)
                $('#contact-form').hide();
                $('<div class="alert alert-success">Thank you for your message! We will get back to you soon.</div>').insertAfter('#contact-form');
            }
        });

        // Donation Form Submission
        $('#donation-form').submit(function(e) {
            e.preventDefault();
            if (validateForm('donation-form')) {
                // Form is valid, show success message (in a real implementation, this would submit to payment gateway)
                $('#donation-form').hide();
                $('<div class="alert alert-success">Thank you for your donation! You will be redirected to complete your payment.</div>').insertAfter('#donation-form');
            }
        });

        // FAQ Accordion
        $('.faq-question').click(function() {
            $(this).next('.faq-answer').slideToggle();
            $(this).parent().toggleClass('active');
        });

        // Testimonial/Success Story Slider
        if ($('.testimonial-slider').length) {
            $('.testimonial-slider').slick({
                dots: true,
                arrows: false,
                infinite: true,
                speed: 500,
                slidesToShow: 1,
                adaptiveHeight: true,
                autoplay: true,
                autoplaySpeed: 5000
            });
        }

        // Initiatives Tabs
        $('.tab-nav li a').on('click', function(e) {
            e.preventDefault();
            var target = $(this).attr('href');
            
            // Update tabs
            $('.tab-nav li').removeClass('active');
            $(this).parent().addClass('active');
            
            // Update tab content
            $('.tab-content .tab-pane').removeClass('active');
            $(target).addClass('active');
        });

        // Image Lightbox
        $('.lightbox-image').on('click', function(e) {
            e.preventDefault();
            var imageUrl = $(this).attr('href');
            var lightbox = $('<div class="lightbox"><div class="lightbox-content"><img src="' + imageUrl + '"><span class="close-lightbox">&times;</span></div></div>');
            $('body').append(lightbox);
            
            $('.close-lightbox, .lightbox').on('click', function() {
                $('.lightbox').remove();
            });
            
            $('.lightbox-content').on('click', function(e) {
                e.stopPropagation();
            });
        });

        // Animate elements when they come into view
        function animateOnScroll() {
            $('.animate-on-scroll').each(function() {
                var elementPos = $(this).offset().top;
                var topOfWindow = $(window).scrollTop();
                var windowHeight = $(window).height();
                
                if (elementPos < topOfWindow + windowHeight - 100) {
                    $(this).addClass('animated');
                }
            });
        }
        
        // Run animation check on scroll
        $(window).scroll(function() {
            animateOnScroll();
        });
        
        // Run animation check on page load
        animateOnScroll();
    });

})(jQuery);