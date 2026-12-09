document.addEventListener('DOMContentLoaded', function () {
	var toggle = document.querySelector('[data-menu-toggle]');
	var nav = document.querySelector('[data-primary-nav]');
	if (toggle && nav) {
		toggle.addEventListener('click', function () {
			var open = nav.classList.toggle('is-open');
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		});

		nav.querySelectorAll('.nav-list > li > a').forEach(function (link) {
			link.addEventListener('click', function (event) {
				if (window.matchMedia('(max-width: 900px)').matches) {
					var item = link.parentElement;
					if (item.querySelector('.sub-menu')) {
						event.preventDefault();
						item.classList.toggle('is-open');
					}
				}
			});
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
});
