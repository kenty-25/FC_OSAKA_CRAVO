document.addEventListener('DOMContentLoaded', function () {
	var toggle = document.querySelector('[data-menu-toggle]');
	var nav = document.querySelector('[data-primary-nav]');
	if (toggle && nav) {
		var isMobileMenu = function () {
			return window.matchMedia('(max-width: 900px)').matches;
		};

		toggle.addEventListener('click', function () {
			var open = nav.classList.toggle('is-open');
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		});

		nav.querySelectorAll('.nav-list > li > a').forEach(function (link) {
			var item = link.parentElement;
			var submenu = item.querySelector('.sub-menu');
			if (!submenu) {
				return;
			}

			link.setAttribute('aria-expanded', item.classList.contains('is-open') ? 'true' : 'false');
			link.addEventListener('click', function (event) {
				if (isMobileMenu()) {
					event.preventDefault();
					var open = item.classList.toggle('is-open');
					link.setAttribute('aria-expanded', open ? 'true' : 'false');
				}
			});

			item.addEventListener('focusin', function () {
				link.setAttribute('aria-expanded', 'true');
			});
			item.addEventListener('focusout', function (event) {
				if (!item.contains(event.relatedTarget) && !(isMobileMenu() && item.classList.contains('is-open'))) {
					link.setAttribute('aria-expanded', 'false');
				}
			});
			item.addEventListener('mouseenter', function () {
				if (!isMobileMenu()) {
					link.setAttribute('aria-expanded', 'true');
				}
			});
			item.addEventListener('mouseleave', function () {
				if (!isMobileMenu()) {
					link.setAttribute('aria-expanded', 'false');
				}
			});
		});

		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape' && isMobileMenu() && nav.classList.contains('is-open')) {
				nav.classList.remove('is-open');
				toggle.setAttribute('aria-expanded', 'false');
				nav.querySelectorAll('.nav-list > li.is-open').forEach(function (item) {
					item.classList.remove('is-open');
					var link = item.querySelector(':scope > a');
					if (link) {
						link.setAttribute('aria-expanded', 'false');
					}
				});
				toggle.focus();
			}
		});
	}

	var positionFilters = document.querySelectorAll('.position-filters a');
	if (positionFilters.length) {
		var setActivePosition = function (link) {
			positionFilters.forEach(function (item) {
				item.classList.toggle('is-active', item === link);
				if (item === link) {
					item.setAttribute('aria-current', 'true');
				} else {
					item.removeAttribute('aria-current');
				}
			});
		};
		positionFilters.forEach(function (link, index) {
			link.addEventListener('click', function () {
				setActivePosition(link);
			});
			if (window.location.hash && link.getAttribute('href') === window.location.hash) {
				setActivePosition(link);
			} else if (!window.location.hash && index === 0) {
				setActivePosition(link);
			}
		});
	}

	var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var revealSections = document.querySelectorAll('.site-main > section:not(.hero) > .container');
	if (revealSections.length && !reduceMotion && 'IntersectionObserver' in window) {
		var revealObserver = new IntersectionObserver(function (entries, observer) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					entry.target.classList.add('is-visible');
					observer.unobserve(entry.target);
				}
			});
		}, { rootMargin: '0px 0px -40px 0px', threshold: 0.08 });

		revealSections.forEach(function (section) {
			section.classList.add('scroll-reveal');
			revealObserver.observe(section);
		});
	}
});
