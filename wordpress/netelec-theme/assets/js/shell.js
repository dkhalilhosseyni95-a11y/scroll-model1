/**
 * NETELEC — shell interactions for the storefront design system.
 *
 * Covers only the pieces the ported markup needs on top of main.js: the
 * department mega menu, the compact sticky header, the mobile drawer
 * accordions and the footer newsletter form.
 */
(function () {
	'use strict';

	var $ = function (selector, context) {
		return (context || document).querySelector(selector);
	};
	var $$ = function (selector, context) {
		return Array.prototype.slice.call((context || document).querySelectorAll(selector));
	};

	/* ---------------------------------------------------------------------
	 * Department mega menu (hover intent + click + escape)
	 * ------------------------------------------------------------------- */
	var departments = $('.nav__departments');
	var mega = $('#mega-menu');
	var megaTimer = null;

	function openMega() {
		if (!mega || !departments) {
			return;
		}
		window.clearTimeout(megaTimer);
		mega.hidden = false;
		departments.setAttribute('aria-expanded', 'true');
	}

	function closeMega() {
		if (!mega || !departments) {
			return;
		}
		window.clearTimeout(megaTimer);
		mega.hidden = true;
		departments.setAttribute('aria-expanded', 'false');
	}

	function scheduleClose() {
		window.clearTimeout(megaTimer);
		megaTimer = window.setTimeout(closeMega, 180);
	}

	if (departments && mega) {
		departments.addEventListener('click', function () {
			if (mega.hidden) {
				openMega();
			} else {
				closeMega();
			}
		});
		departments.addEventListener('mouseenter', openMega);
		departments.addEventListener('mouseleave', scheduleClose);
		mega.addEventListener('mouseenter', openMega);
		mega.addEventListener('mouseleave', scheduleClose);

		document.addEventListener('click', function (event) {
			if (!mega.contains(event.target) && !departments.contains(event.target)) {
				closeMega();
			}
		});
		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape') {
				closeMega();
			}
		});
	}

	/* ---------------------------------------------------------------------
	 * Compact sticky header
	 * ------------------------------------------------------------------- */
	var header = $('.header');
	if (header) {
		var onScroll = function () {
			header.classList.toggle('is-compact', window.scrollY > 110);
		};
		onScroll();
		window.addEventListener('scroll', onScroll, { passive: true });
	}

	/* ---------------------------------------------------------------------
	 * Mobile drawer category accordions
	 * ------------------------------------------------------------------- */
	$$('.mnav__toggle').forEach(function (button) {
		button.addEventListener('click', function () {
			var panel = document.getElementById(button.getAttribute('aria-controls'));
			var open = button.getAttribute('aria-expanded') === 'true';
			button.setAttribute('aria-expanded', open ? 'false' : 'true');
			if (panel) {
				panel.hidden = open;
			}
		});
	});

	/* ---------------------------------------------------------------------
	 * Footer newsletter — the address is emailed to the store through the
	 * theme's existing contact endpoint (no third-party mailing list).
	 * ------------------------------------------------------------------- */
	var newsletter = $('[data-newsletter]');
	var note = $('[data-newsletter-note]');

	if (newsletter) {
		newsletter.addEventListener('submit', function (event) {
			event.preventDefault();

			var data = window.netelecData || {};
			var button = $('button', newsletter);
			var body = new URLSearchParams(new FormData(newsletter));
			body.append('action', 'netelec_contact');
			body.append('nonce', data.nonce || '');

			if (button) {
				button.disabled = true;
			}

			fetch(data.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
				body: body.toString()
			})
				.then(function (response) {
					return response.json();
				})
				.then(function (json) {
					if (!json || !json.success) {
						throw new Error(json && json.data && json.data.message ? json.data.message : 'ثبت ایمیل ناموفق بود.');
					}
					newsletter.reset();
					if (note) {
						note.textContent = 'ایمیل شما ثبت شد.';
						note.hidden = false;
					}
				})
				.catch(function (error) {
					if (note) {
						note.textContent = error.message;
						note.hidden = false;
					}
				})
				.finally(function () {
					if (button) {
						button.disabled = false;
					}
				});
		});
	}
})();
