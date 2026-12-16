document.addEventListener('DOMContentLoaded', function () {
	var root = document.documentElement;
	var header = document.querySelector('[data-header]');
	var toggle = document.querySelector('[data-menu-toggle]');
	var nav = document.querySelector('[data-primary-nav]');
	var desktop = window.matchMedia('(min-width: 1101px)');

	// Header turns solid once the page leaves the hero.
	if (header) {
		var syncHeader = function () {
			header.classList.toggle('is-scrolled', window.scrollY > 24);
		};
		syncHeader();
		window.addEventListener('scroll', syncHeader, { passive: true });
	}

	if (toggle && nav) {
		var setMenu = function (open) {
			nav.classList.toggle('is-open', open);
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			document.body.classList.toggle('fc-menu-open', open);
			if (header) {
				header.classList.toggle('is-menu-open', open);
			}
		};

		toggle.addEventListener('click', function () {
			setMenu(!nav.classList.contains('is-open'));
		});
		nav.addEventListener('click', function (event) {
			if (event.target.closest('a')) {
				setMenu(false);
			}
		});
		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape' && nav.classList.contains('is-open')) {
				setMenu(false);
				toggle.focus();
			}
		});
		var onBreakpoint = function (event) {
			if (event.matches) {
				setMenu(false);
			}
		};
		if (desktop.addEventListener) {
			desktop.addEventListener('change', onBreakpoint);
		}
	}

	// Mark the current section in the global navigation.
	if (nav) {
		var here = window.location.pathname.replace(/\/+$/, '');
		nav.querySelectorAll('.fc-nav__list > li > a').forEach(function (link) {
			var path = new URL(link.href, window.location.href).pathname.replace(/\/+$/, '');
			if (path && path !== '' && (here === path || here.indexOf(path + '/') === 0)) {
				link.setAttribute('aria-current', 'page');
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

	if (typeof HTMLDialogElement !== 'undefined' && typeof HTMLDialogElement.prototype.showModal === 'function') {
		document.querySelectorAll('[data-sponsorship-plan]').forEach(function (details) {
			var summary = details.querySelector('summary');
			var content = details.querySelector('.sponsorship-plan-detail-content');
			var title = content.querySelector('h4');
			var openButton = document.createElement('button');
			var closeButton = document.createElement('button');
			var dialog = document.createElement('dialog');

			openButton.type = 'button';
			openButton.className = 'sponsorship-plan-open';
			while (summary.firstChild) {
				openButton.appendChild(summary.firstChild);
			}
			closeButton.type = 'button';
			closeButton.className = 'sponsorship-plan-close';
			closeButton.textContent = '閉じる';
			content.querySelector('header').appendChild(closeButton);

			dialog.className = 'sponsorship-plan-dialog';
			dialog.setAttribute('aria-labelledby', title.id);
			dialog.appendChild(content);
			document.body.appendChild(dialog);
			details.replaceWith(openButton);

			openButton.addEventListener('click', function () {
				dialog.showModal();
				document.body.classList.add('sponsorship-dialog-open');
			});
			closeButton.addEventListener('click', function () {
				dialog.close();
			});
			dialog.addEventListener('keydown', function (event) {
				if (event.key === 'Escape') {
					event.preventDefault();
					dialog.close();
				}
			});
			dialog.addEventListener('click', function (event) {
				if (event.target === dialog) {
					dialog.close();
				}
			});
			dialog.addEventListener('close', function () {
				document.body.classList.remove('sponsorship-dialog-open');
				openButton.focus();
			});
		});
	}

	var revealTargets = document.querySelectorAll('[data-reveal], .site-main > section:not(.hero) > .container');
	if (revealTargets.length) {
		var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		if (reduceMotion || !('IntersectionObserver' in window)) {
			revealTargets.forEach(function (target) {
				target.classList.add('is-visible');
			});
		} else {
			var revealObserver = new IntersectionObserver(function (entries, observer) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						entry.target.classList.add('is-visible');
						observer.unobserve(entry.target);
					}
				});
			}, { rootMargin: '0px 0px -8% 0px', threshold: 0.06 });

			revealTargets.forEach(function (target) {
				if (!target.hasAttribute('data-reveal')) {
					target.classList.add('scroll-reveal');
				}
				revealObserver.observe(target);
			});
		}
	}
});
