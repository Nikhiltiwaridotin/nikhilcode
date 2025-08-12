/**
 * File customizer-controls.js.
 *
 * Theme Customizer enhancements for a better user experience.
 *
 * Contains handlers to make Theme Customizer controls more intuitive.
 */

( function( $ ) {

	// Add event handlers for the customizer controls
	wp.customize.bind( 'ready', function() {
		
		// Toggle visibility of initiative fields based on number of initiatives
		var initiativeControls = [];
		
		// Collect all initiative controls
		for (var i = 1; i <= 6; i++) {
			initiativeControls.push('initiative_' + i + '_title');
			initiativeControls.push('initiative_' + i + '_description');
			initiativeControls.push('initiative_' + i + '_icon');
		}
		
		// Initialize color pickers with alpha channel support
		$('.alpha-color-control').each(function() {
			// Get the color value from the input
			var colorInput = $(this);
			var colorValue = colorInput.val();
			
			// Initialize the color picker
			colorInput.wpColorPicker({
				change: function(event, ui) {
					// Update the value when the color changes
					var color = ui.color.toString();
					colorInput.val(color).trigger('change');
				}
			});
		});
		
		// Initialize image controls with media uploader
		$('.custom-media-button').on('click', function(e) {
			e.preventDefault();
			
			var button = $(this);
			var customControl = button.closest('.custom-media-control');
			var inputField = customControl.find('.custom-media-url');
			var previewImage = customControl.find('.custom-media-preview img');
			
			// Create a media frame
			var frame = wp.media({
				title: 'Select or Upload Media',
				button: {
					text: 'Use this media'
				},
				multiple: false
			});
			
			// When an image is selected in the media frame...
			frame.on('select', function() {
				// Get media attachment details
				var attachment = frame.state().get('selection').first().toJSON();
				
				// Set the image URL in the input field
				inputField.val(attachment.url).trigger('change');
				
				// Update the preview image
				if (attachment.type === 'image') {
					previewImage.attr('src', attachment.url);
					previewImage.parent().show();
				}
			});
			
			// Open the media frame
			frame.open();
		});
		
		// Handle the remove media button
		$('.custom-media-remove').on('click', function(e) {
			e.preventDefault();
			
			var button = $(this);
			var customControl = button.closest('.custom-media-control');
			var inputField = customControl.find('.custom-media-url');
			var previewImage = customControl.find('.custom-media-preview');
			
			// Clear the input field
			inputField.val('').trigger('change');
			
			// Hide the preview
			previewImage.hide();
		});
		
		// Initialize Font Awesome icon picker
		$('.icon-picker').each(function() {
			var iconPicker = $(this);
			var iconInput = iconPicker.find('.icon-picker-input');
			var iconPreview = iconPicker.find('.icon-picker-preview i');
			var iconList = iconPicker.find('.icon-picker-list');
			
			// Common Font Awesome icons for agriculture and NGO themes
			var commonIcons = [
				'fa-seedling', 'fa-tractor', 'fa-leaf', 'fa-tree', 'fa-water',
				'fa-sun', 'fa-cloud-sun', 'fa-cloud-rain', 'fa-mountain',
				'fa-hand-holding-usd', 'fa-hands-helping', 'fa-handshake',
				'fa-users', 'fa-user-friends', 'fa-heart', 'fa-graduation-cap',
				'fa-book', 'fa-chart-line', 'fa-chart-bar', 'fa-chart-pie',
				'fa-coins', 'fa-donate', 'fa-hand-holding-heart', 'fa-globe-asia',
				'fa-home', 'fa-building', 'fa-phone', 'fa-envelope',
				'fa-map-marker-alt', 'fa-calendar-alt', 'fa-clock'
			];
			
			// Populate the icon list
			var iconListHtml = '';
			$.each(commonIcons, function(index, icon) {
				iconListHtml += '<div class="icon-item" data-icon="' + icon + '"><i class="fas ' + icon + '"></i></div>';
			});
			iconList.html(iconListHtml);
			
			// Toggle the icon list
			iconPicker.find('.icon-picker-selector').on('click', function() {
				iconList.toggle();
			});
			
			// Select an icon
			iconList.on('click', '.icon-item', function() {
				var icon = $(this).data('icon');
				iconInput.val(icon).trigger('change');
				iconPreview.attr('class', 'fas ' + icon);
				iconList.hide();
			});
			
			// Close the icon list when clicking outside
			$(document).on('click', function(e) {
				if (!iconPicker.is(e.target) && iconPicker.has(e.target).length === 0) {
					iconList.hide();
				}
			});
		});
	});

} )( jQuery );