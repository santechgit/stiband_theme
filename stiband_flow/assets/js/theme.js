(function () {
	'use strict';

	// Mobile menu toggle.
	var toggle = document.querySelector('.menu-toggle');
	var menu   = document.getElementById('primary-menu');
	if (toggle && menu) {
		toggle.addEventListener('click', function () {
			var open = toggle.getAttribute('aria-expanded') === 'true';
			toggle.setAttribute('aria-expanded', !open);
			toggle.classList.toggle('is-open');
			menu.classList.toggle('is-open');
			document.body.classList.toggle('sf-menu-open');
		});
	}

	// Sticky bar shadow on scroll.
	var bar = document.querySelector('.sf-bar');
	if (bar) {
		var setShadow = function () {
			if (window.scrollY > 32) {
				bar.classList.add('is-scrolled');
			} else {
				bar.classList.remove('is-scrolled');
			}
		};
		setShadow();
		window.addEventListener('scroll', setShadow, { passive: true });
	}

	// Smooth scroll for in-page anchors.
	document.querySelectorAll('a[href^="#"]').forEach(function (a) {
		a.addEventListener('click', function (e) {
			var id = a.getAttribute('href');
			if (id.length < 2) return;
			var target = document.querySelector(id);
			if (target) {
				e.preventDefault();
				target.scrollIntoView({ behavior: 'smooth', block: 'start' });
			}
		});
	});

	// Scroll to top button.
	var top = document.getElementById('sf-to-top');
	if (top) {
		var toggleTop = function () {
			top.classList.toggle('is-visible', window.scrollY > 600);
		};
		toggleTop();
		window.addEventListener('scroll', toggleTop, { passive: true });
		top.addEventListener('click', function () {
			window.scrollTo({ top: 0, behavior: 'smooth' });
		});
	}

	// Reveal on scroll.
	if ('IntersectionObserver' in window) {
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (e) {
				if (e.isIntersecting) {
					e.target.classList.add('is-visible');
					io.unobserve(e.target);
				}
			});
		}, { threshold: 0.12 });
		document.querySelectorAll('.sf-section, .sf-album, .sf-post-card, .sf-tour-row').forEach(function (el) {
			el.classList.add('sf-reveal');
			io.observe(el);
		});
	}
})();
