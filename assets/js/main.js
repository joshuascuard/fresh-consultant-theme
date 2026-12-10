/**
 * Fresh Consultant – JavaScript tema.
 * Fitur: menu mobile, pencarian header, akordeon, tab dengan scrollspy,
 * filter otomatis, validasi formulir, formulir bertahap, kirim via AJAX, notifikasi.
 */
(function () {
	'use strict';

	var $ = function (sel, ctx) { return (ctx || document).querySelector(sel); };
	var $$ = function (sel, ctx) { return Array.prototype.slice.call((ctx || document).querySelectorAll(sel)); };

	/* --- Menu mobile & pencarian header ---------------------------------- */
	var navToggle = $('.nav-toggle');
	var nav = $('#primary-nav');
	if (navToggle && nav) {
		navToggle.addEventListener('click', function () {
			var open = navToggle.getAttribute('aria-expanded') === 'true';
			navToggle.setAttribute('aria-expanded', String(!open));
			navToggle.setAttribute('aria-label', open ? 'Buka menu' : 'Tutup menu');
			nav.classList.toggle('is-open', !open);
		});
	}
	var searchToggle = $('.search-toggle');
	var searchForm = $('#header-search');
	if (searchToggle && searchForm) {
		searchToggle.addEventListener('click', function () {
			var open = searchToggle.getAttribute('aria-expanded') === 'true';
			searchToggle.setAttribute('aria-expanded', String(!open));
			searchForm.hidden = open;
			if (!open) { $('input', searchForm).focus(); }
		});
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && !searchForm.hidden) {
				searchForm.hidden = true;
				searchToggle.setAttribute('aria-expanded', 'false');
				searchToggle.focus();
			}
		});
	}

	/* --- Akordeon modul --------------------------------------------------- */
	$$('.accordion-head').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var box = btn.closest('.accordion');
			var open = box.classList.toggle('is-open');
			btn.setAttribute('aria-expanded', String(open));
		});
	});

	/* --- Tab halaman detail + scrollspy ----------------------------------- */
	var tabLinks = $$('.tabs [data-tab]');
	if (tabLinks.length && 'IntersectionObserver' in window) {
		var byId = {};
		tabLinks.forEach(function (a) { byId[a.getAttribute('data-tab')] = a; });
		var setActive = function (id) {
			tabLinks.forEach(function (a) { a.classList.toggle('is-active', a.getAttribute('data-tab') === id); });
			var active = byId[id];
			if (active && active.scrollIntoView && window.innerWidth < 960) {
				var bar = active.parentElement;
				bar.scrollTo({ left: active.offsetLeft - 24, behavior: 'smooth' });
			}
		};
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (en) { if (en.isIntersecting) { setActive(en.target.id); } });
		}, { rootMargin: '-30% 0px -60% 0px' });
		Object.keys(byId).forEach(function (id) {
			var sec = document.getElementById(id);
			if (sec) { io.observe(sec); }
		});
		setActive('overview');
	}

	/* --- Filter daftar: kirim otomatis saat pilihan berubah ---------------- */
	$$('.filter-row select').forEach(function (sel) {
		sel.addEventListener('change', function () { sel.form.requestSubmit ? sel.form.requestSubmit() : sel.form.submit(); });
	});
	// Buang parameter kosong agar URL hasil filter tetap rapi.
	$$('.filter-form').forEach(function (form) {
		form.addEventListener('submit', function () {
			$$('input[name], select[name]', form).forEach(function (el) { if (!el.value) { el.disabled = true; } });
		});
	});

	/* --- Notifikasi (toast) ------------------------------------------------ */
	function toast(message, type) {
		var region = $('.toast-region');
		if (!region) { return; }
		var el = document.createElement('div');
		el.className = 'toast is-' + type;
		el.setAttribute('role', type === 'error' ? 'alert' : 'status');
		el.textContent = message;
		region.appendChild(el);
		setTimeout(function () { el.remove(); }, 6500);
	}

	/* --- Formulir ----------------------------------------------------------- */
	var EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
	var PHONE_RE = /^[0-9+\-\s()]{8,20}$/;

	function labelText(input) {
		var lab = input.closest('.field') && $('label', input.closest('.field'));
		if (!lab) { return 'Kolom ini'; }
		return lab.textContent.replace('*', '').replace(/\s+/g, ' ').trim().replace(/Saya menyatakan.*/, 'Persetujuan');
	}
	function setError(input, msg) {
		var field = input.closest('.field');
		var out = field && $('.field-error', field);
		input.classList.toggle('is-invalid', !!msg);
		input.setAttribute('aria-invalid', msg ? 'true' : 'false');
		if (out) { out.textContent = msg || ''; }
	}
	function validateInput(input) {
		var v = input.type === 'checkbox' ? (input.checked ? '1' : '') : input.value.trim();
		var msg = '';
		if (input.required && !v) {
			msg = input.type === 'checkbox' ? 'Anda harus menyetujui pernyataan ini.' : labelText(input) + ' wajib diisi.';
		} else if (v && input.type === 'email' && !EMAIL_RE.test(v)) {
			msg = 'Format email tidak valid.';
		} else if (v && input.type === 'tel' && !PHONE_RE.test(v)) {
			msg = 'Nomor HP tidak valid (8–20 digit).';
		}
		setError(input, msg);
		return !msg;
	}
	function validateScope(scope) {
		var ok = true, first = null;
		$$('input:not([type=hidden]):not([name=fc_website]), textarea', scope).forEach(function (inp) {
			if (!validateInput(inp)) { ok = false; first = first || inp; }
		});
		if (first) { first.focus(); }
		return ok;
	}

	$$('[data-fc-form]').forEach(function (form) {
		var steps = $$('.step', form);
		var current = 0;

		// Hapus galat saat pengguna mengetik ulang.
		form.addEventListener('input', function (e) {
			if (e.target.classList.contains('is-invalid')) { validateInput(e.target); }
		});
		form.addEventListener('change', function (e) {
			if (e.target.type === 'checkbox' && e.target.classList.contains('is-invalid')) { validateInput(e.target); }
		});

		var prev = $('[data-prev]', form), next = $('[data-next]', form), submit = $('[data-submit]', form);
		var bars = $$('.progress .bar', form);
		var count = $('.progress-count', form), pname = $('.progress-name', form);

		function showStep(i) {
			current = i;
			steps.forEach(function (s, idx) { s.classList.toggle('is-active', idx === i); });
			bars.forEach(function (b, idx) {
				b.classList.toggle('is-active', idx === i);
				b.classList.toggle('is-done', idx < i);
			});
			if (count) { count.textContent = 'Langkah ' + (i + 1) + ' dari ' + steps.length; }
			if (pname) { pname.textContent = steps[i].getAttribute('data-name') || ''; }
			prev.hidden = i === 0;
			next.hidden = i === steps.length - 1;
			submit.hidden = i !== steps.length - 1;
		}

		if (steps.length) {
			form.classList.add('is-js');
			showStep(0);
			next.addEventListener('click', function () {
				if (validateScope(steps[current])) {
					showStep(current + 1);
					form.scrollIntoView({ behavior: 'smooth', block: 'start' });
				}
			});
			prev.addEventListener('click', function () { showStep(current - 1); });
			form.addEventListener('keydown', function (e) {
				if (e.key === 'Enter' && e.target.tagName === 'INPUT' && e.target.type !== 'checkbox' && current < steps.length - 1) {
					e.preventDefault();
					next.click();
				}
			});
		}

		form.addEventListener('submit', function (e) {
			e.preventDefault();
			if (!validateScope(form)) {
				// Pada formulir bertahap, buka langkah pertama yang bermasalah.
				var bad = $('.is-invalid', form);
				if (bad && steps.length) { showStep(steps.indexOf(bad.closest('.step'))); bad.focus(); }
				return;
			}
			var btn = $('[type=submit]', form);
			btn.disabled = true;
			btn.classList.add('is-loading');

			fetch(window.fcData.ajaxUrl, { method: 'POST', body: new FormData(form), credentials: 'same-origin' })
				.then(function (r) { return r.json(); })
				.then(function (res) {
					if (res.success) {
						toast(res.message, 'success');
						form.reset();
						$$('.is-invalid', form).forEach(function (el) { setError(el, ''); });
						if (steps.length) { showStep(0); }
					} else {
						toast(res.message || 'Pendaftaran belum terkirim.', 'error');
						var firstBad = null;
						Object.keys(res.errors || {}).forEach(function (k) {
							var inp = form.elements['fc_' + k];
							if (inp) { setError(inp, res.errors[k]); firstBad = firstBad || inp; }
						});
						if (firstBad && steps.length) { showStep(steps.indexOf(firstBad.closest('.step'))); }
					}
				})
				.catch(function () {
					toast('Koneksi bermasalah. Periksa internet Anda lalu coba lagi.', 'error');
				})
				.then(function () {
					btn.disabled = false;
					btn.classList.remove('is-loading');
				});
		});
	});
})();
