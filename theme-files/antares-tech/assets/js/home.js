/**
 * Initialize Swiper sliders for Antares Tech homepage
 */
(function() {
	'use strict';

	function initSliders() {
		if ( typeof Swiper === 'undefined' ) return;

		// Our Expertise carousel
		var expertEl = document.querySelector( '.our_expertse .real-time.swiper-container' );
		if ( expertEl && ! expertEl.swiper ) {
			new Swiper( expertEl, {
				slidesPerView: 'auto',
				spaceBetween: 20,
				loop: true,
				navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
				breakpoints: { 320: { slidesPerView: 1 }, 768: { slidesPerView: 2 }, 1024: { slidesPerView: 4 } }
			});
		}

		// Crafts carousel
		var craftEl = document.querySelector( '.craft_sec .team_slider.swiper-container' );
		if ( craftEl && ! craftEl.swiper ) {
			new Swiper( craftEl, {
				slidesPerView: 1,
				spaceBetween: 30,
				loop: true,
				navigation: {
					nextEl: '.craft_sec .swiper-button-next2',
					prevEl: '.craft_sec .swiper-button-prev2'
				},
				breakpoints: { 768: { slidesPerView: 2 }, 1024: { slidesPerView: 3 } }
			});
		}
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', initSliders );
	} else {
		initSliders();
	}
})();
