(function () {
	'use strict';

	var STORAGE_KEY = 'vbx-theme';
	var mediaDark = window.matchMedia('(prefers-color-scheme: dark)');

	function getStoredTheme() {
		try {
			var stored = localStorage.getItem(STORAGE_KEY);
			return stored === 'dark' || stored === 'light' ? stored : null;
		} catch (e) {
			return null;
		}
	}

	function setStoredTheme(theme) {
		try {
			localStorage.setItem(STORAGE_KEY, theme);
		} catch (e) {}
	}

	function systemTheme() {
		return mediaDark.matches ? 'dark' : 'light';
	}

	function resolveTheme() {
		return getStoredTheme() || systemTheme();
	}

	function currentTheme() {
		return document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
	}

	function applyTheme(theme) {
		var next = theme === 'dark' ? 'dark' : 'light';
		if (next === 'dark') {
			document.documentElement.setAttribute('data-theme', 'dark');
		} else {
			document.documentElement.removeAttribute('data-theme');
		}

		document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
			var isDark = next === 'dark';
			btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
			btn.setAttribute(
				'aria-label',
				isDark ? 'Chuyển sang giao diện sáng' : 'Chuyển sang giao diện tối'
			);
		});
	}

	function initThemeToggle() {
		applyTheme(resolveTheme());

		document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
			btn.addEventListener('click', function () {
				var next = currentTheme() === 'dark' ? 'light' : 'dark';
				setStoredTheme(next);
				applyTheme(next);
			});
		});

		var onSystemChange = function () {
			if (!getStoredTheme()) {
				applyTheme(systemTheme());
			}
		};

		if (typeof mediaDark.addEventListener === 'function') {
			mediaDark.addEventListener('change', onSystemChange);
		} else if (typeof mediaDark.addListener === 'function') {
			mediaDark.addListener(onSystemChange);
		}
	}

	initThemeToggle();

	var toggle = document.querySelector('.menu-toggle');
	var nav = document.querySelector('.main-navigation');

	if (toggle && nav) {
		toggle.addEventListener('click', function () {
			var open = nav.classList.toggle('is-open');
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
	}

	var reveals = document.querySelectorAll('.reveal');
	if (!reveals.length) {
		return;
	}

	var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	if (reduceMotion || !('IntersectionObserver' in window)) {
		reveals.forEach(function (el) {
			el.classList.add('is-visible');
		});
		return;
	}

	var observer = new IntersectionObserver(
		function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					entry.target.classList.add('is-visible');
					observer.unobserve(entry.target);
				}
			});
		},
		{ threshold: 0.12, rootMargin: '0px 0px -8% 0px' }
	);

	reveals.forEach(function (el) {
		observer.observe(el);
	});
})();
