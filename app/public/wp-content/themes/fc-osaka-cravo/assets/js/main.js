document.addEventListener('DOMContentLoaded', function () {
	var toggle = document.querySelector('[data-menu-toggle]');
	var nav = document.querySelector('[data-primary-nav]');
	if (!toggle || !nav) {
		return;
	}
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
});
