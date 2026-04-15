/**
 * EmDash Flavor — Theme JS
 * Dark mode toggle, Table of Contents, Ctrl+K search focus
 */

(function () {
	'use strict';

	// ── Theme Switcher ───────────────────────────────────
	var THEME_REGEX = /theme=([^;]+)/;
	var themeBtns = document.querySelectorAll('.theme-btn');
	var root = document.documentElement;

	function setCookie(name, value, maxAge) {
		maxAge = maxAge || 31536000;
		var secure = location.protocol === 'https:' ? '; Secure' : '';
		if (value === '') {
			document.cookie = name + '=; path=/; max-age=0; SameSite=Lax' + secure;
		} else {
			document.cookie = name + '=' + value + '; path=/; max-age=' + maxAge + '; SameSite=Lax' + secure;
		}
	}

	function setTheme(theme) {
		if (theme === 'system') {
			setCookie('theme', '');
			root.classList.remove('light', 'dark');
			if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
				root.classList.add('dark');
			}
		} else {
			setCookie('theme', theme);
			root.classList.remove('light', 'dark');
			root.classList.add(theme);
		}
		updateActiveBtn(theme);
	}

	function updateActiveBtn(theme) {
		themeBtns.forEach(function (btn) {
			btn.classList.toggle('active', btn.getAttribute('data-theme') === theme);
		});
	}

	function getStoredTheme() {
		var match = document.cookie.match(THEME_REGEX);
		return match ? match[1] : 'system';
	}

	// Initialize
	var storedTheme = getStoredTheme();
	setTheme(storedTheme);

	themeBtns.forEach(function (btn) {
		btn.addEventListener('click', function () {
			setTheme(btn.getAttribute('data-theme') || 'system');
		});
	});

	// Listen for system preference changes
	window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function (e) {
		if (getStoredTheme() === 'system') {
			root.classList.toggle('dark', e.matches);
		}
	});

	// ── Table of Contents ────────────────────────────────
	function buildToc() {
		var content = document.querySelector('.article-content');
		var tocContainer = document.getElementById('toc-content');
		if (!content || !tocContainer) return;

		var headings = content.querySelectorAll('h2, h3');
		if (headings.length === 0) {
			var toc = document.querySelector('.toc');
			if (toc) toc.style.display = 'none';
			return;
		}

		var list = document.createElement('ul');
		list.className = 'toc-list';

		headings.forEach(function (heading, index) {
			if (!heading.id) {
				heading.id = 'heading-' + index;
			}

			var li = document.createElement('li');
			li.className = heading.tagName === 'H3' ? 'toc-item toc-item--nested' : 'toc-item';

			var link = document.createElement('a');
			link.href = '#' + heading.id;
			link.className = 'toc-link';
			link.textContent = heading.textContent;

			li.appendChild(link);
			list.appendChild(li);
		});

		tocContainer.appendChild(list);

		// Highlight current section on scroll
		var observer = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				var id = entry.target.id;
				var link = tocContainer.querySelector('a[href="#' + id + '"]');
				if (link) {
					if (entry.isIntersecting) {
						tocContainer.querySelectorAll('.toc-link').forEach(function (l) {
							l.classList.remove('active');
						});
						link.classList.add('active');
					}
				}
			});
		}, { rootMargin: '-80px 0px -80% 0px' });

		headings.forEach(function (heading) {
			observer.observe(heading);
		});
	}

	buildToc();

	// ── Ctrl+K / Cmd+K to Focus Search ──────────────────
	document.addEventListener('keydown', function (e) {
		if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
			e.preventDefault();
			var searchInput = document.querySelector('.site-search-input');
			if (searchInput) {
				searchInput.focus();
			}
		}
	});
})();
