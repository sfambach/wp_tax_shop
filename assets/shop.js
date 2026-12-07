/* Taxmod Shop: remember variants for a purchase of several pieces (stage 1 handover page). Kept in this browser only. */
(function () {
	'use strict';
	var KEY = 'taxmodShopCart';
	var cfg = window.taxmodShop || {};

	function read() {
		try {
			var data = JSON.parse(window.localStorage.getItem(KEY) || '{}');
			return data && typeof data === 'object' ? data : {};
		} catch (e) {
			return {};
		}
	}

	function write(data) {
		try {
			window.localStorage.setItem(KEY, JSON.stringify(data));
		} catch (e) { /* storage blocked: nothing remembered */ }
	}

	function list(data) {
		return Object.keys(data).filter(function (id) { return /^\d+$/.test(id); }).map(function (id) {
			return id + ':' + Math.max(1, parseInt(data[id], 10) || 1);
		}).join(',');
	}

	function address(data) {
		var url = new URL(cfg.handover || '/shop/uebergabe/', window.location.href);
		url.searchParams.set('w', list(data));
		return url.toString();
	}

	function refresh() {
		var data = read();
		var count = Object.keys(data).length;
		document.querySelectorAll('.taxmod-shop-cart').forEach(function (link) {
			link.hidden = count === 0;
			link.href = address(data);
			var n = link.querySelector('.taxmod-shop-cart-count');
			if (n) { n.textContent = String(count); }
		});
	}

	document.addEventListener('click', function (event) {
		var remember = event.target.closest('[data-taxmod-shop-remember]');
		var forget = event.target.closest('[data-taxmod-shop-forget]');
		var data = read();

		if (remember) {
			var id = remember.getAttribute('data-taxmod-shop-remember');
			data[id] = (parseInt(data[id], 10) || 0) + 1;
			write(data);
			remember.classList.add('is-remembered');
			remember.textContent = (cfg.added || 'Gemerkt') + ' (' + data[id] + ')';
			refresh();
		}

		if (forget) {
			delete data[forget.getAttribute('data-taxmod-shop-forget')];
			write(data);
			window.location.assign(address(data));
		}
	});

	refresh();

	// The handover page opened without a list (e.g. from the menu): fill it from this browser.
	var here = new URL(window.location.href);
	if (document.body.classList.contains('taxmod-shop-page') && here.pathname.replace(/\/$/, '') === new URL(cfg.handover || '/', here).pathname.replace(/\/$/, '')
		&& !here.searchParams.has('w') && list(read()) !== '') {
		window.location.replace(address(read()));
	}
}());
