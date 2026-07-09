(function () {
	'use strict';

	function copyClass(button) {
		var className = button.getAttribute('data-class');

		function markCopied() {
			var originalText = button.textContent;
			button.textContent = 'Copied';
			window.setTimeout(function () {
				button.textContent = originalText;
			}, 1400);
		}

		if (navigator.clipboard && navigator.clipboard.writeText) {
			navigator.clipboard.writeText(className).then(markCopied);
			return;
		}

		var input = document.createElement('input');
		input.value = className;
		document.body.appendChild(input);
		input.select();
		document.execCommand('copy');
		document.body.removeChild(input);
		markCopied();
	}

	document.addEventListener('click', function (event) {
		var button = event.target.closest('.eal-copy');

		if (button) {
			copyClass(button);
		}
	});

	document.addEventListener('change', function (event) {
		var toggle = event.target.closest('.eal-switch input');

		if (!toggle) {
			return;
		}

		var card = toggle.closest('.eal-card');
		var label = toggle.closest('.eal-switch').querySelector('.eal-switch__label');

		if (card) {
			card.classList.toggle('is-active', toggle.checked);
		}

		if (label) {
			label.textContent = toggle.checked ? 'Active' : 'Inactive';
		}
	});

	document.addEventListener('mouseenter', function (event) {
		var preview = event.target.closest('.eal-card__preview');

		if (!preview) {
			return;
		}

		var target = preview.querySelector('.eal-preview-target');

		if (!target) {
			return;
		}

		target.style.animation = 'none';
		target.offsetHeight;
		target.style.animation = '';
	}, true);
})();
