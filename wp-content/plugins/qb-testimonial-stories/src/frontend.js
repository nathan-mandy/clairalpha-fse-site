import $ from "jquery";

function onDocumentReady() {
	const $swiperContainer = jQuery('.wp-block-qbt-custom-swiper');

	if ($swiperContainer.length > 0) {
		const slidesPerView = parseFloat($swiperContainer.data('slides-per-view')) || 1;
		const autoplay = $swiperContainer.data('autoplay') === true || $swiperContainer.data('autoplay') === 'true';
		const autoplayDelay = parseInt($swiperContainer.data('autoplay-delay')) || 3000;
		const hasPagination = $swiperContainer.data('has-pagination') === true || $swiperContainer.data('has-pagination') === 'true';
		const hasNavigation = $swiperContainer.data('has-navigation') === true || $swiperContainer.data('has-navigation') === 'true';
		const equalHeight = $swiperContainer.data('equalheight') === true || $swiperContainer.data('equalheight') === 'true';
		const slideLoop = $swiperContainer.data('slideLoop') === true || $swiperContainer.data('slideLoop') === 'true';
		const centered = $swiperContainer.data('has-centered-slides') === true || $swiperContainer.data('has-centered-slides') === 'true';
		const pauseOnMouse = $container.data('pause-on-mouse-enter') === true || $container.data('pause-on-mouse-enter') === 'true';

		// safe JSON parse of breakpoints
		let breakpoints = {};
		try {
			breakpoints = JSON.parse($swiperContainer.attr('data-advanced-settings')) || {};
		} catch (e) {
			console.warn('Invalid advanced-settings JSON', e);
		}

		const swiper = new Swiper('.qbt-testimonial-review', {
			slidesPerView: slidesPerView,
			spaceBetween: 30,
			speed: 300,
			loop: slideLoop,
			autoHeight: equalHeight,
			centeredSlides: centered,

			pagination: hasPagination ? {
				el: '.swiper-pagination',
				clickable: true,
			} : false,

			navigation: hasNavigation ? {
				nextEl: '.swiper-button-next',
				prevEl: '.swiper-button-prev',
			} : false,

			autoplay: autoplay ? {
				delay: autoplayDelay,
				disableOnInteraction: false,
			} : false,

			breakpoints: breakpoints

		});

		// Optional: pause on mouse enter (add additional data-attribute if needed)
		if (pauseOnMouse && swiper.autoplay) {
			$swiperContainer.on('mouseenter', () => swiper.autoplay?.stop());
			$swiperContainer.on('mouseleave', () => swiper.autoplay?.start());
		}
	}
}

document.addEventListener('DOMContentLoaded', onDocumentReady);
