/**
 * Page-level behaviours: header/app-bar scroll states, menus, Ken Burns
 * slideshows, scroll-spy chips, read-more, booking & lead forms, welcome sheet.
 */

import { reducedMotion } from './motion.js';
import { openSheet } from './overlays.js';

/* ---------- Header + app bar: scrolled / hide-on-scroll-down ---------- */
export function initScrollState() {
	const header = document.querySelector('[data-header]');
	const appbar = document.querySelector('[data-appbar]');
	let lastY = scrollY;
	let ticking = false;

	const update = () => {
		const y = scrollY;
		const down = y > lastY + 6;
		const up = y < lastY - 6;
		header?.toggleAttribute('data-scrolled', y > 40);
		if (down && y > 420) {
			header?.setAttribute('data-hidden', '');
			appbar?.setAttribute('data-hidden', '');
		} else if (up || y < 200) {
			header?.removeAttribute('data-hidden');
			appbar?.removeAttribute('data-hidden');
		}
		if (down || up) lastY = y;
		ticking = false;
	};
	addEventListener('scroll', () => {
		if (!ticking) {
			ticking = true;
			requestAnimationFrame(update);
		}
	}, { passive: true });
	// Never keep the header hidden while something inside it has focus.
	header?.addEventListener('focusin', () => header.removeAttribute('data-hidden'));
	update();
}

/* ---------- Menus (desktop dropdowns + drawer accordions) ---------- */
export function initMenus() {
	document.querySelectorAll('.menu__toggle').forEach((btn) => {
		btn.addEventListener('click', (e) => {
			e.stopPropagation();
			const li = btn.closest('.menu__item');
			const open = btn.getAttribute('aria-expanded') !== 'true';
			const menu = btn.closest('.menu');
			if (menu.classList.contains('menu--desktop')) {
				menu.querySelectorAll('.menu__item.is-open').forEach((o) => {
					if (o !== li) {
						o.classList.remove('is-open');
						o.querySelectorAll('.menu__toggle').forEach((t) => t.setAttribute('aria-expanded', 'false'));
					}
				});
			}
			li.classList.toggle('is-open', open);
			li.querySelectorAll('.menu__toggle').forEach((t) => t.setAttribute('aria-expanded', String(open)));
		});
	});
	const closeDesktop = () =>
		document.querySelectorAll('.menu--desktop .is-open').forEach((li) => {
			li.classList.remove('is-open');
			li.querySelectorAll('.menu__toggle').forEach((t) => t.setAttribute('aria-expanded', 'false'));
		});
	document.addEventListener('click', (e) => {
		if (!e.target.closest('.menu--desktop')) closeDesktop();
	});
	document.addEventListener('keydown', (e) => {
		if (e.key === 'Escape') closeDesktop();
	});
}

/* ---------- Ken Burns slideshows ---------- */
export function initSlideshows() {
	document.querySelectorAll('[data-slideshow]:not([data-bound])').forEach((show) => {
		show.dataset.bound = '1';
		const imgs = [...show.querySelectorAll('.kenburns__img')];
		const toggle = show.parentElement.querySelector('[data-slideshow-toggle]');
		if (imgs.length < 2 || reducedMotion()) {
			toggle?.remove();
			return;
		}
		const delay = parseInt(show.dataset.slideshow, 10) || 4000;
		let i = 0;
		let timer = 0;
		let paused = false;
		let visible = false;
		const step = () => {
			imgs[i].classList.remove('is-active');
			i = (i + 1) % imgs.length;
			imgs[i].classList.add('is-active');
			imgs[(i + 1) % imgs.length].loading = 'eager'; // warm the next frame
		};
		const run = () => {
			clearInterval(timer);
			timer = !paused && visible && !document.hidden ? setInterval(step, delay) : 0;
		};
		new IntersectionObserver(([e]) => {
			visible = e.isIntersecting;
			run();
		}).observe(show);
		document.addEventListener('visibilitychange', run);
		toggle?.addEventListener('click', () => {
			paused = !paused;
			show.classList.toggle('is-paused', paused);
			toggle.setAttribute('aria-pressed', String(paused));
			toggle.setAttribute('aria-label', paused ? toggle.dataset.playLabel || 'Play slideshow' : toggle.dataset.pauseLabel || 'Pause slideshow');
			toggle.innerHTML = paused
				? '<svg class="icon" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M7 5l12 7-12 7z"/></svg>'
				: '<svg class="icon" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M9 5v14M15 5v14"/></svg>';
			run();
		});
	});
}

/* ---------- Scroll-spy chip rail (villas) ---------- */
export function initScrollSpy() {
	document.querySelectorAll('[data-scrollspy]:not([data-bound])').forEach((rail) => {
		rail.dataset.bound = '1';
		const links = [...rail.querySelectorAll('a[href^="#"]')];
		const map = new Map(links.map((a) => [document.getElementById(a.hash.slice(1)), a]).filter(([t]) => t));
		const io = new IntersectionObserver((entries) => {
			entries.forEach((e) => {
				if (!e.isIntersecting) return;
				const a = map.get(e.target);
				links.forEach((l) => {
					l.classList.toggle('is-active', l === a);
					l.toggleAttribute('aria-current', l === a);
				});
				// Keep the active chip visible inside the rail only (never scroll the page).
				rail.scrollTo({ left: a.offsetLeft - rail.clientWidth / 2 + a.offsetWidth / 2, behavior: reducedMotion() ? 'instant' : 'smooth' });
			});
		}, { rootMargin: '-45% 0px -50% 0px' });
		map.forEach((_, target) => io.observe(target));
	});
}

/* ---------- Read more (long copy on phones) ---------- */
export function initReadMore() {
	const mq = matchMedia('(max-width: 767px)');
	document.querySelectorAll('[data-readmore]:not([data-bound])').forEach((box, n) => {
		box.dataset.bound = '1';
		if (!mq.matches || box.scrollHeight < 420) return;
		box.id ||= `readmore-${n}`;
		box.classList.add('is-collapsible', 'is-collapsed');
		const btn = document.createElement('button');
		btn.type = 'button';
		btn.className = 'btn btn--link readmore__btn';
		btn.setAttribute('aria-expanded', 'false');
		btn.setAttribute('aria-controls', box.id);
		const more = document.documentElement.lang?.startsWith('id') ? 'Baca selengkapnya' : 'Read more';
		const less = document.documentElement.lang?.startsWith('id') ? 'Tutup' : 'Read less';
		btn.innerHTML = `<span>${more}</span>`;
		box.after(btn);
		btn.addEventListener('click', () => {
			const collapsed = box.classList.toggle('is-collapsed');
			btn.setAttribute('aria-expanded', String(!collapsed));
			btn.firstElementChild.textContent = collapsed ? more : less;
			if (collapsed) box.scrollIntoView({ block: 'nearest' });
		});
	});
}

/* ---------- Booking form: keep check-out after check-in ---------- */
export function initBookingForms() {
	const plusDay = (iso) => {
		const d = new Date(`${iso}T12:00:00`);
		d.setDate(d.getDate() + 1);
		return d.toISOString().slice(0, 10);
	};
	document.querySelectorAll('[data-booking-form]:not([data-bound])').forEach((form) => {
		form.dataset.bound = '1';
		const cin = form.querySelector('[name="checkin"]');
		const cout = form.querySelector('[name="checkout"]');
		cin?.addEventListener('change', () => {
			if (!cin.value) return;
			const min = plusDay(cin.value);
			cout.min = min;
			if (!cout.value || cout.value < min) cout.value = min;
		});
	});
}

/* ---------- Lead forms (fetch enhancement) ---------- */
export function initLeadForms() {
	document.querySelectorAll('[data-lead-form]:not([data-bound])').forEach((form) => {
		form.dataset.bound = '1';
		form.addEventListener('submit', async (e) => {
			if (!form.dataset.ajax || !window.fetch) return;
			e.preventDefault();
			const msg = form.querySelector('.lead-form__msg');
			form.classList.add('is-busy');
			try {
				const res = await fetch(form.dataset.ajax, { method: 'POST', body: new FormData(form), credentials: 'same-origin' });
				const data = await res.json();
				msg.textContent = data.message || '';
				if (data.ok) {
					form.reset();
					const list = form.querySelector('.lead-form__files');
					if (list) list.hidden = false;
				}
			} catch {
				form.submit(); // network/JSON failure → classic POST
			} finally {
				form.classList.remove('is-busy');
			}
		});
	});
}

/* ---------- Welcome / promo sheet: once per session, after real engagement ---------- */
export function initWelcome() {
	const dialog = document.querySelector('[data-welcome]');
	if (!dialog) return;
	const KEY = 'bagus-welcome-seen';
	try {
		if (sessionStorage.getItem(KEY)) return;
	} catch {
		/* storage blocked: still show at most once per page view */
	}
	let shown = false;
	const show = () => {
		if (shown || document.querySelector('dialog[open]')) return;
		shown = true;
		try {
			sessionStorage.setItem(KEY, '1');
		} catch {}
		openSheet(dialog.id);
		removeEventListener('scroll', onScroll);
	};
	// Triggered after 30% scroll depth or desktop exit-intent — never on load,
	// so it does not count as an intrusive interstitial for Google.
	const onScroll = () => {
		const depth = scrollY / (document.documentElement.scrollHeight - innerHeight);
		if (depth > 0.3) show();
	};
	addEventListener('scroll', onScroll, { passive: true });
	if (matchMedia('(hover: hover)').matches) {
		document.addEventListener('mouseout', (e) => {
			if (!e.relatedTarget && e.clientY < 8) show();
		});
	}
}

/* ---------- Block-editor galleries: swipe + lightbox ---------- */
export function initContentGalleries() {
	document.querySelectorAll('.entry-content .wp-block-gallery:not([data-lightbox])').forEach((gallery) => {
		gallery.setAttribute('data-lightbox', '');
		gallery.querySelectorAll('img').forEach((img) => {
			if (img.closest('a')) {
				img.closest('a').setAttribute('data-lightbox-item', '');
				return;
			}
			const a = document.createElement('a');
			a.href = img.currentSrc || img.src;
			a.setAttribute('data-lightbox-item', '');
			a.setAttribute('aria-label', img.alt || 'View larger image');
			img.replaceWith(a);
			a.append(img);
		});
	});
}
