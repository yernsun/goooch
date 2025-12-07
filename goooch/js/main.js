/**
 * Goooch Theme Scripts
 */

(function() {
	'use strict';

	// Initialize dropdown menus for desktop hover effect
	document.addEventListener('DOMContentLoaded', function() {
		// Dropdown menu hover effects (desktop only)
		if (window.innerWidth > 992) {
			const dropdownToggles = document.querySelectorAll('.dropdown-toggle');

			dropdownToggles.forEach(toggle => {
				const parentLi = toggle.parentElement;

				// Show on hover
				parentLi.addEventListener('mouseenter', function() {
					const dropdown = this.querySelector('.dropdown-menu');
					if (dropdown) {
						const bsDropdown = new bootstrap.Dropdown(toggle, {
							autoClose: false
						});
						bsDropdown.show();
					}
				});

				// Hide on mouse leave
				parentLi.addEventListener('mouseleave', function() {
					const dropdown = this.querySelector('.dropdown-menu');
					if (dropdown) {
						const bsDropdown = bootstrap.Dropdown.getInstance(toggle);
						if (bsDropdown) {
							bsDropdown.hide();
						}
					}
				});
			});
		}

		// Smooth scroll for anchor links
		const links = document.querySelectorAll('a[href^="#"]');
		links.forEach(link => {
			link.addEventListener('click', function(e) {
				const href = this.getAttribute('href');
				if (href !== '#' && document.querySelector(href)) {
					e.preventDefault();
					const target = document.querySelector(href);
					const offsetTop = target.getBoundingClientRect().top + window.pageYOffset - 70;
					window.scrollTo({
						top: offsetTop,
						behavior: 'smooth'
					});
				}
			});
		});

		// Carousel auto-slide (pause on interaction)
		const carousels = document.querySelectorAll('.carousel');
		carousels.forEach(carousel => {
			const bsCarousel = new bootstrap.Carousel(carousel, {
				interval: 5000,
				ride: 'carousel',
				pause: 'hover'
			});
		});

		// Responsive navbar
		const navbarToggler = document.querySelector('.navbar-toggler');
		if (navbarToggler) {
			navbarToggler.addEventListener('click', function() {
				const navbarCollapse = document.querySelector('.navbar-collapse');
				if (navbarCollapse) {
					navbarCollapse.classList.toggle('show');
				}
			});
		}

		// Add scroll effect to navbar
		const navbar = document.querySelector('.navbar');
		window.addEventListener('scroll', function() {
			if (window.scrollY > 50) {
				navbar.classList.add('scrolled');
			} else {
				navbar.classList.remove('scrolled');
			}
		});
	});

	// Intersection Observer for fade-in animations
	const observerOptions = {
		threshold: 0.1,
		rootMargin: '0px 0px -100px 0px'
	};

	const observer = new IntersectionObserver(function(entries) {
		entries.forEach(entry => {
			if (entry.isIntersecting) {
				entry.target.classList.add('fade-in');
				observer.unobserve(entry.target);
			}
		});
	}, observerOptions);

	// Observe feature cards and testimonials
	document.addEventListener('DOMContentLoaded', function() {
		const animatedElements = document.querySelectorAll('.feature-card, .testimonial-card, .product-card');
		animatedElements.forEach(el => {
			observer.observe(el);
		});
	});

})();
