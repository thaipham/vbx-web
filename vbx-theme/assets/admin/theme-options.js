/**
 * VBX Theme Options — tab state + repeater CRUD.
 */
(function () {
	'use strict';

	function qs(sel, root) {
		return (root || document).querySelector(sel);
	}

	function qsa(sel, root) {
		return Array.prototype.slice.call((root || document).querySelectorAll(sel));
	}

	function updateFaqTitles(list) {
		qsa('.vbx-crud__row', list).forEach(function (row, i) {
			var title = qs('.vbx-crud__row-title', row);
			if (title) {
				title.textContent = 'Câu hỏi ' + (i + 1);
			}
		});
	}

	function updateFeatureTitles(list) {
		qsa('.vbx-crud__row', list).forEach(function (row, i) {
			var title = qs('.vbx-crud__row-title', row);
			if (title) {
				title.textContent = 'Điểm nổi bật ' + (i + 1);
			}
		});
	}

	function reindexFaq(list) {
		qsa('.vbx-crud__row', list).forEach(function (row, i) {
			qsa('[name]', row).forEach(function (input) {
				var name = input.getAttribute('name') || '';
				input.setAttribute(
					'name',
					name.replace(/vbx_site\[solutions_faq\]\[\d+\]/, 'vbx_site[solutions_faq][' + i + ']')
				);
			});
		});
		updateFaqTitles(list);
	}

	function reindexFeatures(list) {
		var slug = list.getAttribute('data-slug') || '';
		qsa('.vbx-crud__row', list).forEach(function (row, i) {
			qsa('[name]', row).forEach(function (input) {
				input.setAttribute(
					'name',
					'vbx_site[product_lines][' + slug + '][features][' + i + ']'
				);
			});
		});
		updateFeatureTitles(list);
	}

	function bindRemove(row, onRemove) {
		var btn = qs('.vbx-crud__remove', row);
		if (!btn) {
			return;
		}
		btn.addEventListener('click', function () {
			var list = row.parentNode;
			var maxKeep = parseInt(list.getAttribute('data-min') || '0', 10);
			var rows = qsa('.vbx-crud__row', list);
			if (rows.length <= maxKeep) {
				qsa('input, textarea', row).forEach(function (el) {
					el.value = '';
				});
				return;
			}
			row.parentNode.removeChild(row);
			onRemove(list);
		});
	}

	function initFaq() {
		var list = qs('#vbx-faq-list');
		var addBtn = qs('#vbx-faq-add');
		var tpl = qs('#vbx-faq-row-template');
		if (!list || !addBtn || !tpl) {
			return;
		}

		var max = parseInt(list.getAttribute('data-max') || '8', 10);

		qsa('.vbx-crud__row', list).forEach(function (row) {
			bindRemove(row, reindexFaq);
		});

		addBtn.addEventListener('click', function () {
			if (qsa('.vbx-crud__row', list).length >= max) {
				return;
			}
			var html = tpl.innerHTML.replace(/__INDEX__/g, String(qsa('.vbx-crud__row', list).length));
			var wrap = document.createElement('div');
			wrap.innerHTML = html.trim();
			var row = wrap.firstChild;
			list.appendChild(row);
			bindRemove(row, reindexFaq);
			reindexFaq(list);
			var first = qs('input, textarea', row);
			if (first) {
				first.focus();
			}
		});
	}

	function initFeatures() {
		qsa('.vbx-features-list').forEach(function (list) {
			var slug = list.getAttribute('data-slug');
			var addBtn = qs('.vbx-features-add[data-slug="' + slug + '"]');
			var tpl = qs('#vbx-feature-row-template');
			if (!addBtn || !tpl) {
				return;
			}

			var max = parseInt(list.getAttribute('data-max') || '8', 10);

			qsa('.vbx-crud__row', list).forEach(function (row) {
				bindRemove(row, reindexFeatures);
			});

			addBtn.addEventListener('click', function () {
				if (qsa('.vbx-crud__row', list).length >= max) {
					return;
				}
				var index = qsa('.vbx-crud__row', list).length;
				var html = tpl.innerHTML
					.replace(/__SLUG__/g, slug)
					.replace(/__INDEX__/g, String(index));
				var wrap = document.createElement('div');
				wrap.innerHTML = html.trim();
				var row = wrap.firstChild;
				list.appendChild(row);
				bindRemove(row, reindexFeatures);
				reindexFeatures(list);
				var first = qs('input', row);
				if (first) {
					first.focus();
				}
			});
		});
	}

	function initTabs() {
		var wrap = qs('.vbx-options-wrap');
		if (!wrap) {
			return;
		}

		var tabs = qsa('.nav-tab', wrap);
		var panels = qsa('.vbx-options-panel', wrap);
		var hidden = qs('#vbx_active_tab');

		function activate(tabId) {
			tabs.forEach(function (tab) {
				var id = tab.getAttribute('data-tab');
				var on = id === tabId;
				tab.classList.toggle('nav-tab-active', on);
				tab.setAttribute('aria-selected', on ? 'true' : 'false');
			});
			panels.forEach(function (panel) {
				var on = panel.getAttribute('data-tab') === tabId;
				panel.classList.toggle('is-active', on);
				if (on) {
					panel.removeAttribute('hidden');
				} else {
					panel.setAttribute('hidden', 'hidden');
				}
			});
			if (hidden) {
				hidden.value = tabId;
			}
			try {
				var url = new URL(window.location.href);
				url.searchParams.set('tab', tabId);
				window.history.replaceState({}, '', url.toString());
			} catch (e) {
				/* older browsers */
			}
		}

		tabs.forEach(function (tab) {
			tab.addEventListener('click', function (e) {
				e.preventDefault();
				activate(tab.getAttribute('data-tab'));
			});
		});
	}

	document.addEventListener('DOMContentLoaded', function () {
		initTabs();
		initFaq();
		initFeatures();
	});
})();
