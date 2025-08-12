/**
 * File customizer.js.
 *
 * Theme Customizer enhancements for a better user experience.
 *
 * Contains handlers to make Theme Customizer preview reload changes asynchronously.
 */

( function( $ ) {

	// Site title and description.
	wp.customize( 'blogname', function( value ) {
		value.bind( function( to ) {
			$( '.site-title a' ).text( to );
		} );
	} );
	wp.customize( 'blogdescription', function( value ) {
		value.bind( function( to ) {
			$( '.site-description' ).text( to );
		} );
	} );

	// Header text color.
	wp.customize( 'header_textcolor', function( value ) {
		value.bind( function( to ) {
			if ( 'blank' === to ) {
				$( '.site-title, .site-description' ).css( {
					'clip': 'rect(1px, 1px, 1px, 1px)',
					'position': 'absolute'
				} );
			} else {
				$( '.site-title, .site-description' ).css( {
					'clip': 'auto',
					'position': 'relative'
				} );
				$( '.site-title a, .site-description' ).css( {
					'color': to
				} );
			}
		} );
	} );

	// Primary color.
	wp.customize( 'primary_color', function( value ) {
		value.bind( function( to ) {
			// Update CSS variables
			document.documentElement.style.setProperty('--primary-color', to);
			
			// Update specific elements
			$('.btn-primary, .main-navigation .current-menu-item > a, .main-navigation .current_page_item > a').css('background-color', to);
			$('.section-title:after, .entry-title:after').css('background-color', to);
			$('a, .main-navigation a:hover').css('color', to);
		} );
	} );

	// Secondary color.
	wp.customize( 'secondary_color', function( value ) {
		value.bind( function( to ) {
			// Update CSS variables
			document.documentElement.style.setProperty('--secondary-color', to);
			
			// Update specific elements
			$('.btn-secondary').css('background-color', to);
			$('.section-subtitle, .entry-meta').css('color', to);
		} );
	} );

	// Hero section.
	wp.customize( 'hero_title', function( value ) {
		value.bind( function( to ) {
			$( '.hero-title' ).text( to );
		} );
	} );

	wp.customize( 'hero_subtitle', function( value ) {
		value.bind( function( to ) {
			$( '.hero-subtitle' ).text( to );
		} );
	} );

	wp.customize( 'hero_button_text', function( value ) {
		value.bind( function( to ) {
			$( '.hero-button' ).text( to );
		} );
	} );

	wp.customize( 'hero_button_url', function( value ) {
		value.bind( function( to ) {
			$( '.hero-button' ).attr( 'href', to );
		} );
	} );

	// About section.
	wp.customize( 'about_title', function( value ) {
		value.bind( function( to ) {
			$( '.about-title' ).text( to );
		} );
	} );

	wp.customize( 'about_content', function( value ) {
		value.bind( function( to ) {
			$( '.about-content' ).html( to );
		} );
	} );

	// Initiatives section.
	wp.customize( 'initiatives_title', function( value ) {
		value.bind( function( to ) {
			$( '.initiatives-title' ).text( to );
		} );
	} );

	wp.customize( 'initiatives_subtitle', function( value ) {
		value.bind( function( to ) {
			$( '.initiatives-subtitle' ).text( to );
		} );
	} );

	// Update each initiative
	for (let i = 1; i <= 6; i++) {
		wp.customize( 'initiative_' + i + '_title', function( value ) {
			value.bind( function( to ) {
				$( '.initiative-' + i + ' .initiative-title' ).text( to );
			} );
		} );

		wp.customize( 'initiative_' + i + '_description', function( value ) {
			value.bind( function( to ) {
				$( '.initiative-' + i + ' .initiative-description' ).text( to );
			} );
		} );

		wp.customize( 'initiative_' + i + '_icon', function( value ) {
			value.bind( function( to ) {
				$( '.initiative-' + i + ' .initiative-icon i' ).attr('class', 'fas ' + to);
			} );
		} );
	}

	// Disaster Relief section.
	wp.customize( 'disaster_relief_title', function( value ) {
		value.bind( function( to ) {
			$( '.disaster-relief-title' ).text( to );
		} );
	} );

	wp.customize( 'disaster_relief_content', function( value ) {
		value.bind( function( to ) {
			$( '.disaster-relief-content' ).html( to );
		} );
	} );

	wp.customize( 'disaster_relief_button_text', function( value ) {
		value.bind( function( to ) {
			$( '.disaster-relief-button' ).text( to );
		} );
	} );

	wp.customize( 'disaster_relief_button_url', function( value ) {
		value.bind( function( to ) {
			$( '.disaster-relief-button' ).attr( 'href', to );
		} );
	} );

	// Transparency section.
	wp.customize( 'transparency_title', function( value ) {
		value.bind( function( to ) {
			$( '.transparency-title' ).text( to );
		} );
	} );

	wp.customize( 'transparency_content', function( value ) {
		value.bind( function( to ) {
			$( '.transparency-content' ).html( to );
		} );
	} );

	wp.customize( 'transparency_button_text', function( value ) {
		value.bind( function( to ) {
			$( '.transparency-button' ).text( to );
		} );
	} );

	wp.customize( 'transparency_button_url', function( value ) {
		value.bind( function( to ) {
			$( '.transparency-button' ).attr( 'href', to );
		} );
	} );

	// Farmer Portal section.
	wp.customize( 'farmer_portal_title', function( value ) {
		value.bind( function( to ) {
			$( '.farmer-portal-title' ).text( to );
		} );
	} );

	wp.customize( 'farmer_portal_content', function( value ) {
		value.bind( function( to ) {
			$( '.farmer-portal-content' ).html( to );
		} );
	} );

	wp.customize( 'farmer_portal_button_text', function( value ) {
		value.bind( function( to ) {
			$( '.farmer-portal-button' ).text( to );
		} );
	} );

	wp.customize( 'farmer_portal_button_url', function( value ) {
		value.bind( function( to ) {
			$( '.farmer-portal-button' ).attr( 'href', to );
		} );
	} );

	// CTA section.
	wp.customize( 'cta_title', function( value ) {
		value.bind( function( to ) {
			$( '.cta-title' ).text( to );
		} );
	} );

	wp.customize( 'cta_content', function( value ) {
		value.bind( function( to ) {
			$( '.cta-content' ).html( to );
		} );
	} );

	wp.customize( 'cta_button_text', function( value ) {
		value.bind( function( to ) {
			$( '.cta-button' ).text( to );
		} );
	} );

	wp.customize( 'cta_button_url', function( value ) {
		value.bind( function( to ) {
			$( '.cta-button' ).attr( 'href', to );
		} );
	} );

	wp.customize( 'cta_background_color', function( value ) {
		value.bind( function( to ) {
			$( '.cta-section' ).css( 'background-color', to );
		} );
	} );

	// Footer copyright.
	wp.customize( 'footer_copyright', function( value ) {
		value.bind( function( to ) {
			$( '.site-info' ).html( to );
		} );
	} );

} )( jQuery );