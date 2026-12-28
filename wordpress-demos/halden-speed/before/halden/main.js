jQuery(function ($) {
	$('.slides').slick({ dots: true, arrows: true, speed: 500 });
	// Cards fade in as they scroll into view.
	function reveal() {
		$('.wow').each(function () {
			if ($(this).offset().top < $(window).scrollTop() + $(window).height()) {
				$(this).addClass('animate__animated animate__fadeInUp').removeClass('wow');
			}
		});
	}
	$(window).on('scroll', reveal);
	reveal();
});
