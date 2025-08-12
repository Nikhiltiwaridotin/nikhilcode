/**
 * Donation page JavaScript functionality
 */

(function($) {
    'use strict';
    
    // Initialize donation form functionality when document is ready
    $(document).ready(function() {
        initDonationForm();
        initTestimonialsSlider();
    });
    
    /**
     * Initialize donation form functionality
     */
    function initDonationForm() {
        const donationForm = $('#donation-form');
        
        if (!donationForm.length) {
            return;
        }
        
        // Amount selection
        const amountOptions = $('.amount-option');
        const customAmountInput = $('#custom-amount');
        const hiddenAmountInput = $('#donation-amount');
        
        // Set default amount
        hiddenAmountInput.val(1000);
        amountOptions.filter('[data-amount="1000"]').addClass('active');
        
        // Handle amount option selection
        amountOptions.on('click', function(e) {
            e.preventDefault();
            
            const amount = $(this).data('amount');
            
            // Update UI
            amountOptions.removeClass('active');
            $(this).addClass('active');
            
            // Clear custom amount
            customAmountInput.val('');
            
            // Set the selected amount
            hiddenAmountInput.val(amount);
        });
        
        // Handle custom amount input
        customAmountInput.on('input', function() {
            const customAmount = $(this).val();
            
            if (customAmount && !isNaN(customAmount) && customAmount > 0) {
                // Clear selected options
                amountOptions.removeClass('active');
                
                // Set the custom amount
                hiddenAmountInput.val(customAmount);
            } else if (customAmount === '') {
                // If custom amount is cleared, reselect the default option
                amountOptions.filter('[data-amount="1000"]').trigger('click');
            }
        });
        
        // Form validation
        donationForm.on('submit', function(e) {
            e.preventDefault();
            
            // Basic validation
            let isValid = true;
            const requiredFields = donationForm.find('[required]');
            
            requiredFields.each(function() {
                const field = $(this);
                
                if (!field.val().trim()) {
                    isValid = false;
                    field.addClass('is-invalid');
                } else {
                    field.removeClass('is-invalid');
                }
            });
            
            // Validate amount
            const amount = hiddenAmountInput.val();
            if (!amount || isNaN(amount) || amount <= 0) {
                isValid = false;
                customAmountInput.addClass('is-invalid');
            } else {
                customAmountInput.removeClass('is-invalid');
            }
            
            // Validate email format
            const emailField = $('#donor-email');
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            
            if (emailField.val() && !emailRegex.test(emailField.val())) {
                isValid = false;
                emailField.addClass('is-invalid');
            }
            
            // If form is valid, proceed with submission
            if (isValid) {
                // In a real implementation, this would submit to a payment gateway
                // For demo purposes, show a success message
                showDonationSuccess();
            } else {
                // Show validation error message
                showValidationError();
            }
        });
    }
    
    /**
     * Show donation success message
     */
    function showDonationSuccess() {
        // Hide the form
        $('#donation-form').hide();
        
        // Create success message
        const successMessage = $('<div class="donation-success alert alert-success">' +
            '<h3><i class="fas fa-check-circle"></i> Thank You for Your Donation!</h3>' +
            '<p>Your generous contribution will help us support farmers across India. ' +
            'You will receive a confirmation email shortly with the details of your donation.</p>' +
            '<p>Tax receipt will be sent to your email address within 24 hours.</p>' +
            '<button type="button" class="btn btn-success mt-3" id="donation-reset">Make Another Donation</button>' +
            '</div>');
        
        // Append to form wrapper
        $('.donation-form-wrapper').append(successMessage);
        
        // Handle reset button
        $('#donation-reset').on('click', function() {
            $('#donation-form').trigger('reset').show();
            $('.donation-success').remove();
            $('.amount-option').filter('[data-amount="1000"]').trigger('click');
        });
    }
    
    /**
     * Show validation error message
     */
    function showValidationError() {
        // Remove any existing error messages
        $('.donation-validation-error').remove();
        
        // Create error message
        const errorMessage = $('<div class="donation-validation-error alert alert-danger mt-3">' +
            '<p><i class="fas fa-exclamation-triangle"></i> Please fill in all required fields correctly.</p>' +
            '</div>');
        
        // Append to form
        $('#donation-form').prepend(errorMessage);
        
        // Scroll to error message
        $('html, body').animate({
            scrollTop: errorMessage.offset().top - 100
        }, 500);
        
        // Auto-remove after 5 seconds
        setTimeout(function() {
            errorMessage.fadeOut(300, function() {
                $(this).remove();
            });
        }, 5000);
    }
    
    /**
     * Initialize testimonials slider
     */
    function initTestimonialsSlider() {
        const testimonialsSlider = $('.testimonials-slider');
        
        if (!testimonialsSlider.length) {
            return;
        }
        
        // Initialize Slick Carousel if available
        if (typeof $.fn.slick === 'function') {
            testimonialsSlider.slick({
                dots: true,
                arrows: false,
                infinite: true,
                speed: 500,
                slidesToShow: 1,
                adaptiveHeight: true,
                autoplay: true,
                autoplaySpeed: 5000,
                fade: true,
                cssEase: 'linear'
            });
        } else {
            // Fallback if Slick is not available
            console.log('Slick carousel not available. Using basic testimonial display.');
            
            // Show only the first testimonial
            testimonialsSlider.find('.testimonial-item:not(:first-child)').hide();
            
            // Create simple navigation
            const navHtml = '<div class="testimonial-nav text-center mt-4">' +
                '<button type="button" class="btn btn-sm btn-outline-secondary testimonial-prev"><i class="fas fa-chevron-left"></i></button>' +
                '<button type="button" class="btn btn-sm btn-outline-secondary testimonial-next ml-2"><i class="fas fa-chevron-right"></i></button>' +
                '</div>';
            
            testimonialsSlider.after(navHtml);
            
            // Simple navigation functionality
            let currentIndex = 0;
            const testimonials = testimonialsSlider.find('.testimonial-item');
            const totalItems = testimonials.length;
            
            $('.testimonial-next').on('click', function() {
                testimonials.eq(currentIndex).hide();
                currentIndex = (currentIndex + 1) % totalItems;
                testimonials.eq(currentIndex).fadeIn();
            });
            
            $('.testimonial-prev').on('click', function() {
                testimonials.eq(currentIndex).hide();
                currentIndex = (currentIndex - 1 + totalItems) % totalItems;
                testimonials.eq(currentIndex).fadeIn();
            });
            
            // Auto-rotate every 5 seconds
            setInterval(function() {
                $('.testimonial-next').trigger('click');
            }, 5000);
        }
    }
    
})(jQuery);