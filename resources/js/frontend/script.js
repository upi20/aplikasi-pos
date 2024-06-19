var THEMEMASCOT = {};
(function ($) {
	"use strict";
	var currentMenu = '';
	var pageTitle = document.title;
	//Hide Loading Box (Preloader)
	function handlePreloader() {
		if ($('.preloader').length) {
			$('.preloader').fadeOut();
		}
	}

	if ($('.filter-list').length) {
		$('.filter-list').mixItUp({});
	}

	// nav position
	const navMenuItem = $('.nav-menu-item').map((i, e) => {
		return $(e).find('a').data('name');
	});

	function checkNavMenuPosition() {
		var windowpos = Number($(window).scrollTop());
		let names = [];
		let latesMenu = currentMenu;
		navMenuItem.each((i, e) => {
			if (e == '' || e == undefined) return;
			names.push(e);
		});

		$('.nav-menu-item').removeClass('current');
		for (let i = 0; i < names.length; i++) {
			const name = names[i];
			const top = Number($(`#${name}`).offset().top);
			if (names[i + 1] == undefined) {
				if (windowpos >= top - 300) {
					if (currentMenu != name) currentMenu = name;
				}
			} else {
				const nameNext = names[i + 1];
				const bottom = $(`#${nameNext}`);
				if (bottom.length == 0) continue
				if (windowpos >= top - 300 && windowpos <= Number(bottom.offset().top) + 300) {
					if (currentMenu != name) currentMenu = name;
				}
			}
		}

		if (latesMenu != currentMenu) {
			$('.nav-menu-item').removeClass('active');
			$(`a[data-name=${currentMenu}]`).each((i, e) => {
				if (e.innerText != '') document.title = `${e.innerText} | ${pageTitle}`;
				$(e).parent().addClass('active');
			});
		}
		// console.log(currentMenu);

		// console.log(names);

		// const section = Number($(`#${e}`).offset().top);
		// if (condition) {

		// }

		// Number($(target).offset().top) + Number(offset)

		// $('.nav-menu-item').removeClass('current');
		// $(`a[data-name=${name}]`).each((i, e) => {
		// 	$(e).parent().addClass('current');
		// });
	}

	//Update Header Style and Scroll to Top
	function headerStyle() {
		if ($('.main-header').length) {
			var windowpos = $(window).scrollTop();
			var siteHeader = $('.header-style-one');
			var scrollLink = $('.scroll-to-top');
			var sticky_header = $('.main-header .sticky-header');
			if (windowpos > 100) {
				sticky_header.addClass("fixed-header animated slideInDown");
				scrollLink.show();
				$('.whatsapp').addClass('up');
			} else {
				sticky_header.removeClass("fixed-header animated slideInDown");
				scrollLink.hide();
				$('.whatsapp').removeClass('up');
			}
			if (windowpos > 1) {
				siteHeader.addClass("fixed-header");
			} else {
				siteHeader.removeClass("fixed-header");
			}
		}
	}
	headerStyle();

	//Submenu Dropdown Toggle
	if ($('.main-header li.dropdown ul').length) {
		$('.main-header .navigation li.dropdown').append('<div class="dropdown-btn"><i class="fa fa-angle-down"></i></div>');
	}

	//Mobile Nav Hide Show
	if ($('.mobile-menu').length) {

		var mobileMenuContent = $('.main-header .main-menu .navigation').html();

		$('.mobile-menu .navigation').append(mobileMenuContent);
		$('.sticky-header .navigation').append(mobileMenuContent);
		$('.mobile-menu .close-btn').on('click', function () {
			$('body').removeClass('mobile-menu-visible');
		});

		//Dropdown Button
		$('.mobile-menu li.dropdown .dropdown-btn').on('click', function () {
			$(this).prev('ul').slideToggle(500);
			$(this).toggleClass('active');
		});

		//Menu Toggle Btn
		$('.mobile-nav-toggler').on('click', function () {
			$('body').addClass('mobile-menu-visible');
		});

		//Menu Toggle Btn
		$('.mobile-menu .menu-backdrop, .mobile-menu .close-btn').on('click', function () {
			$('body').removeClass('mobile-menu-visible');
		});
	}

	//Hidder bar
	if ($('.hidden-bar').length) {
		//Menu Toggle Btn
		$('.toggle-hidden-bar').on('click', function () {
			$('body').addClass('active-hidden-bar');
		});

		//Menu Toggle Btn
		$('.hidden-bar-back-drop, .hidden-bar .close-btn').on('click', function () {
			$('body').removeClass('active-hidden-bar');
		});
	}

	//Header Search
	if ($('.search-btn').length) {
		$('.search-btn').on('click', function () {
			$('.main-header').addClass('moblie-search-active');
		});
		$('.close-search, .search-back-drop').on('click', function () {
			$('.main-header').removeClass('moblie-search-active');
		});
	}

	// Scroll to a Specific Div
	if ($('.scroll-to-target').length) {
		$(".scroll-to-target").on('click', function (e) {
			e.preventDefault();
			var name = $(this).attr('data-name');
			var target = $(this).attr('data-target');
			var offset = $(this).attr('data-offset') ?? 0;
			if (target == '') return;
			// animate
			$('html, body').animate({
				scrollTop: Number($(target).offset().top) + Number(offset)
			}, 0);
		});
	}

	// Elements Animation
	if ($('.wow').length) {
		// var wow = new WOW(
		// 	{
		// 		boxClass: 'wow',      // animated element css class (default is wow)
		// 		animateClass: 'animated', // animation css class (default is animated)
		// 		offset: 0,          // distance to the element when triggering the animation (default is 0)
		// 		mobile: false,       // trigger animations on mobile devices (default is true)
		// 		live: true       // act on asynchronously loaded content (default is true)
		// 	}
		// );
		// wow.init();

		new WOW().init();
	}


	/* ==========================================================================
		When document is Scrollig, do
		========================================================================== */

	$(window).on('scroll', function () {
		headerStyle();
		checkNavMenuPosition();
	});

	/* ==========================================================================
		When document is loading, do
	 ========================================================================== */
	$(window).on('load', function () {
		handlePreloader();
		$('.whatsapp').fadeIn();
	});


	/* ==========================================================================
	Gsap Animations
	 ========================================================================== */
	gsap.registerPlugin(SplitText, ScrollTrigger);
	window.addEventListener("DOMContentLoaded", (event) => {
		//Title Animations
		var tl = gsap.timeline(), mySplitText = new SplitText(".title-anim", { type: "words,chars" }), chars = mySplitText.chars;
		tl.from(chars, {
			duration: 0.8,
			opacity: 0,
			scale: 0,
			delay: 1,
			y: 80,
			rotationX: 180,
			transformOrigin: "0% 50% -50",
			ease: "back",
			stagger: 0.08
		});

		// Split text into spans
		let typeSplit = new SplitType(".text-split", {
			types: "words, chars",
			tagName: "span"
		});

		// Link timelines to scroll position
		function createScrollTrigger(triggerElement, timeline) {
			// Reset tl when scroll out of view past bottom of screen
			ScrollTrigger.create({
				trigger: triggerElement,
				start: "top bottom",
				onLeaveBack: () => {
					timeline.progress(0);
					timeline.pause();
				}
			});
			// Play tl when scrolled into view (60% from top of screen)
			ScrollTrigger.create({
				trigger: triggerElement,
				start: "top 60%",
				onEnter: () => timeline.play()
			});
		}

		$(".words-slide-up").each(function (index) {
			let tl = gsap.timeline({ paused: true });
			tl.from($(this).find(".word"), { opacity: 0, yPercent: 100, duration: 0.5, ease: "back.out(2)", stagger: { amount: 0.5 } });
			createScrollTrigger($(this), tl);
		});

		$(".words-rotate-in").each(function (index) {
			let tl = gsap.timeline({ paused: true });
			tl.set($(this).find(".word"), { transformPerspective: 1000 });
			tl.from($(this).find(".word"), { rotationX: -90, duration: 0.6, ease: "power2.out", stagger: { amount: 0.6 } });
			createScrollTrigger($(this), tl);
		});

		$(".words-slide-from-right").each(function (index) {
			let tl = gsap.timeline({ paused: true });
			tl.from($(this).find(".word"), { opacity: 0, x: "1em", duration: 0.6, ease: "power2.out", stagger: { amount: 0.2 } });
			createScrollTrigger($(this), tl);
		});

		$(".letters-slide-up").each(function (index) {
			let tl = gsap.timeline({ paused: true });
			tl.from($(this).find(".char"), { yPercent: 100, duration: 0.2, ease: "power1.out", stagger: { amount: 0.6 } });
			createScrollTrigger($(this), tl);
		});

		$(".letters-slide-down").each(function (index) {
			let tl = gsap.timeline({ paused: true });
			tl.from($(this).find(".char"), { yPercent: -120, duration: 0.3, ease: "power1.out", stagger: { amount: 0.7 } });
			createScrollTrigger($(this), tl);
		});

		$(".letters-fade-in").each(function (index) {
			let tl = gsap.timeline({ paused: true });
			tl.from($(this).find(".char"), { opacity: 0, duration: 0.2, ease: "power1.out", stagger: { amount: 0.8 } });
			createScrollTrigger($(this), tl);
		});

		$(".letters-fade-in-random").each(function (index) {
			let tl = gsap.timeline({ paused: true });
			tl.from($(this).find(".char"), { opacity: 0, duration: 0.05, ease: "power1.out", stagger: { amount: 0.4, from: "random" } });
			createScrollTrigger($(this), tl);
		});

		$(".scrub-each-word").each(function (index) {
			let tl = gsap.timeline({
				scrollTrigger: {
					trigger: $(this),
					start: "top 90%",
					end: "top center",
					scrub: true
				}
			});
			tl.from($(this).find(".word"), { opacity: 0.2, duration: 0.2, ease: "power1.out", stagger: { each: 0.4 } });
		});

		// Avoid flash of unstyled content
		gsap.set(".text-split", { opacity: 1 });
	});

	$('.lazy').lazy();

	console.log('oke');
})(window.jQuery);

