/**
 * Aplausos del blog: hasta flmmClaps.max por sesión y artículo.
 * Junta los clics y los manda juntos al endpoint REST.
 */
(function () {
	'use strict';
	var cfg = window.flmmClaps;
	var box = document.querySelector('[data-claps]');
	if (!cfg || !box) {
		return;
	}
	var id = box.getAttribute('data-id');
	var btn = box.querySelector('.flmm-claps__btn');
	var label = box.querySelector('.flmm-claps__label');
	var bubble = box.querySelector('.flmm-claps__bubble');
	var key = 'flmm_claps_' + id;
	var count = parseInt(box.getAttribute('data-count'), 10) || 0;
	var given = 0;
	var pending = 0;
	var timer = null;

	try {
		given = parseInt(window.sessionStorage.getItem(key), 10) || 0;
	} catch (e) {
		given = 0;
	}

	function text() {
		if (given >= cfg.max) {
			return cfg.done + ' (' + (count === 1 ? cfg.one : cfg.many.replace('%d', count)) + ')';
		}
		if (count === 0) {
			return cfg.first;
		}
		return count === 1 ? cfg.one : cfg.many.replace('%d', count);
	}

	function render() {
		label.textContent = text();
		box.classList.toggle('is-clapped', given > 0);
		box.classList.toggle('is-done', given >= cfg.max);
		btn.disabled = given >= cfg.max;
	}

	function save() {
		try {
			window.sessionStorage.setItem(key, String(given));
		} catch (e) {}
	}

	function send(keepalive) {
		if (!pending) {
			return;
		}
		var n = pending;
		pending = 0;
		fetch(cfg.url, {
			method: 'POST',
			headers: { 'Content-Type': 'application/json' },
			body: JSON.stringify({ id: Number(id), n: n }),
			keepalive: !!keepalive,
			credentials: 'omit'
		})
			.then(function (r) { return r.json(); })
			.then(function (d) {
				if (d && d.ok && typeof d.count === 'number') {
					count = d.count + pending;
					render();
				}
			})
			.catch(function () {});
	}

	btn.addEventListener('click', function () {
		if (given >= cfg.max) {
			return;
		}
		given += 1;
		pending += 1;
		count += 1;
		save();
		bubble.textContent = '+' + given;
		box.classList.remove('is-pop');
		void box.offsetWidth; // Reinicia la animación.
		box.classList.add('is-pop');
		render();
		clearTimeout(timer);
		timer = setTimeout(send, 800);
		if (window.dataLayer) {
			window.dataLayer.push({ event: 'blog_clap', post_id: Number(id), claps: given });
		}
	});

	window.addEventListener('pagehide', function () {
		send(true);
	});

	render();
	fetch(cfg.url + (cfg.url.indexOf('?') === -1 ? '?' : '&') + 'id=' + encodeURIComponent(id), { credentials: 'omit', cache: 'no-store' })
		.then(function (r) { return r.json(); })
		.then(function (d) {
			if (d && d.ok && typeof d.count === 'number') {
				count = d.count + pending;
				render();
			}
		})
		.catch(function () {});
})();
