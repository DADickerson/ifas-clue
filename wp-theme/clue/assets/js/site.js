/* UF/IFAS CLUE theme scripts: header search panel and the county office finder. */
(function () {
	'use strict';

	function ready(fn) { if (document.readyState !== 'loading') fn(); else document.addEventListener('DOMContentLoaded', fn); }

	ready(function () {
		// Header search panel (magnifying glass)
		var toggle = document.querySelector('.search-toggle'), panel = document.getElementById('header-search');
		if (toggle && panel) {
			toggle.addEventListener('click', function () {
				var open = panel.hidden;
				panel.hidden = !open;
				toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
				if (open) panel.querySelector('input').focus();
			});
			document.addEventListener('keydown', function (e) {
				if (e.key === 'Escape' && !panel.hidden) { panel.hidden = true; toggle.setAttribute('aria-expanded', 'false'); toggle.focus(); }
			});
		}

		// County office finder (Contact page). Offices come from Site Settings as JSON.
		Array.prototype.forEach.call(document.querySelectorAll('[data-county-finder]'), function (root) {
			var sel = root.querySelector('.county-select');
			var data = {};
			try { data = JSON.parse(root.querySelector('.county-data').textContent) || {}; } catch (err) { data = {}; }
			var img = root.querySelector('.county-map-img'), ph = root.querySelector('.county-map-ph');
			function set(k, v) { root.querySelector('[data-field="' + k + '"]').textContent = v; }
			function show() {
				var c = sel.value, d = data[c] || {};
				set('county', c);
				set('coordinator', d.coordinator || 'Coordinator name');
				set('phone', d.phone || 'TBD');
				set('fax', d.fax || 'TBD');
				set('email', d.email || 'TBD');
				if (d.map) { img.src = d.map; img.alt = 'Map of ' + c + ' County'; img.hidden = false; ph.hidden = true; }
				else { img.hidden = true; ph.hidden = false; }
			}
			sel.addEventListener('change', show);
		});
	});
})();
