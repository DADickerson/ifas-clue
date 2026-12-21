/* UF/IFAS CLUE - static site helpers */
(function () {
	'use strict';

	// Pages the search boxes look through. Add a line when you add a page.
	var PAGES = [
		{ url: 'index.html', title: 'Home', words: 'home center for land use efficiency clue featured stories programs grants faculty spotlight' },
		{ url: 'main-page.html', title: 'About CLUE', words: 'about mission ffl florida-friendly landscaping master gardener prec resource efficient communities agricultural best management practices bmp research grants diversity' },
		{ url: 'staff-page.html', title: 'Our Faculty', words: 'faculty staff people affiliated dukes albertin bean campbell hansen iannone jones khachatryan kipp' },
		{ url: 'staff-member.html', title: 'Dr. Michael Dukes', words: 'michael dukes director irrigation water conservation research publications' },
		{ url: 'sub-topic.html', title: 'Plants (Horticulture)', words: 'plants horticulture edibles vegetables fruits houseplants ornamentals trees shrubs palms cycads gardening' },
		{ url: 'blog-main.html', title: 'News Center', words: 'news stories blog articles' },
		{ url: 'story-page.html', title: 'CLUE Programs Win Multiple Awards at ASHS', words: 'awards ashs conference ffl master gardener podcast newsletter bee gardens invasive' },
		{ url: 'contact.html', title: 'Contact Your County Office', words: 'contact county office extension master gardener coordinator phone email alachua' }
	];

	// County Extension / Master Gardener coordinators for the Contact page.
	// Alachua is from the original design; fill in the others the same way.
	var COUNTY_OFFICES = {
		'Alachua': { coordinator: 'Cynthia Nazario-Leary', phone: '352 955-2402', fax: '352 334-0122', email: 'TBD', map: 'images/small-map.png' }
	};

	function ready(fn) { if (document.readyState !== 'loading') fn(); else document.addEventListener('DOMContentLoaded', fn); }

	ready(function () {
		document.querySelectorAll('[data-current-year]').forEach(function (el) { el.textContent = new Date().getFullYear(); });

		// ---- search boxes (header, mobile menu, news sidebar)
		document.querySelectorAll('.site-search-input').forEach(function (input) {
			var form = input.form, list = form.querySelector('.site-search-results');
			function render() {
				var q = input.value.trim().toLowerCase();
				list.innerHTML = '';
				if (!q) { list.hidden = true; return; }
				var terms = q.split(/\s+/);
				var hits = PAGES.filter(function (p) { var h = (p.title + ' ' + p.words).toLowerCase(); return terms.every(function (t) { return h.indexOf(t) > -1; }); });
				if (!hits.length) list.innerHTML = '<li class="no-results">No pages match. Try another word.</li>';
				hits.forEach(function (p) { var li = document.createElement('li'), a = document.createElement('a'); a.href = p.url; a.textContent = p.title; li.appendChild(a); list.appendChild(li); });
				list.hidden = false;
			}
			input.addEventListener('input', render);
			form.addEventListener('submit', function () { render(); var first = list.querySelector('a'); if (first) location.href = first.href; });
			document.addEventListener('click', function (e) { if (!form.contains(e.target)) list.hidden = true; });
		});

		// ---- header search panel (magnifying glass)
		var st = document.querySelector('.search-toggle'), panel = document.getElementById('header-search');
		if (st && panel) {
			st.addEventListener('click', function () {
				var open = panel.hidden;
				panel.hidden = !open; st.setAttribute('aria-expanded', open);
				if (open) panel.querySelector('input').focus();
			});
			document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !panel.hidden) { panel.hidden = true; st.setAttribute('aria-expanded', false); st.focus(); } });
		}

		// ---- county finder (contact.html)
		var sel = document.getElementById('county-select');
		if (sel) {
			var card = document.querySelector('.county-card');
			var img = document.getElementById('county-map-img'), ph = document.querySelector('.county-map-ph');
			var show = function () {
				var c = sel.value, d = COUNTY_OFFICES[c] || {};
				var set = function (k, v) { card.querySelector('[data-field="' + k + '"]').textContent = v; };
				set('county', c);
				set('coordinator', d.coordinator || 'Coordinator name');
				set('phone', d.phone || 'TBD');
				set('fax', d.fax || 'TBD');
				set('email', d.email || 'TBD');
				if (d.map) { img.src = d.map; img.alt = 'Map of ' + c + ' County'; img.hidden = false; ph.hidden = true; }
				else { img.hidden = true; ph.hidden = false; }
			};
			sel.addEventListener('change', show);
			show();
		}
	});
})();
