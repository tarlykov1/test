(function () {
	'use strict';

	document.addEventListener('click', function (event) {
		var link = event.target.closest('.gsp-children-page a[href^="#"]');
		var target;

		if (!link) {
			return;
		}

		target = document.getElementById(link.getAttribute('href').slice(1));
		if (!target) {
			return;
		}

		event.preventDefault();
		target.scrollIntoView({ behavior: 'smooth', block: 'start' });
	}, { passive: false });
}());
