/**
 * Bagus Motion — tiny dependency-free animation layer.
 *
 *  data-reveal="up|left|right|scale|blur|mask|fade"   reveal once when in view
 *  data-reveal-stagger                                 children reveal in sequence
 *  data-split | data-split="chars"                     split heading into words/chars
 *  data-magnetic                                       subtle pointer attraction (fine pointers)
 *
 * CSS owns the visual states (main.css §20); this file only toggles classes,
 * so everything degrades to static content without JS or with reduced motion.
 */

export const reducedMotion = () => matchMedia('(prefers-reduced-motion: reduce)').matches;

/** Split text nodes into masked word (or char) spans; keeps an accessible copy. */
export function split(el) {
	if (el.dataset.splitDone || el.children.length) return; // only plain-text headings
	const text = el.textContent.trim();
	if (!text) return;
	const chars = el.dataset.split === 'chars';
	const visual = document.createElement('span');
	visual.setAttribute('aria-hidden', 'true');
	let i = 0;
	text.split(/\s+/).forEach((word, wIndex, all) => {
		const parts = chars ? [...word] : [word];
		const w = document.createElement('span');
		w.className = 'w';
		parts.forEach((part) => {
			const inner = document.createElement('span');
			inner.className = 'wi';
			inner.style.setProperty('--wi', i++);
			inner.textContent = part;
			w.append(inner);
		});
		visual.append(w);
		if (wIndex < all.length - 1) visual.append(' ');
	});
	const sr = document.createElement('span');
	sr.className = 'sr-only';
	sr.textContent = text;
	el.replaceChildren(sr, visual);
	el.dataset.splitDone = '1';
}

/** Reveal-on-scroll with IntersectionObserver (one-shot). */
export function initReveal(root = document) {
	root.querySelectorAll('[data-reveal-stagger]').forEach((group) => {
		const base = parseFloat(getComputedStyle(group).getPropertyValue('--d')) || 0;
		group.querySelectorAll(':scope > [data-reveal], :scope > * > [data-reveal]').forEach((child, i) => {
			child.style.setProperty('--d', `${(base + i * 0.08).toFixed(2)}s`);
		});
	});

	const targets = root.querySelectorAll('[data-reveal], [data-split]');
	root.querySelectorAll('[data-split]').forEach(split);

	if (reducedMotion() || !('IntersectionObserver' in window)) {
		targets.forEach((el) => el.classList.add('is-in'));
		return;
	}
	const io = new IntersectionObserver(
		(entries) => {
			for (const entry of entries) {
				if (entry.isIntersecting) {
					entry.target.classList.add('is-in');
					io.unobserve(entry.target);
				}
			}
		},
		{ threshold: 0.12, rootMargin: '0px 0px -6% 0px' }
	);
	targets.forEach((el) => io.observe(el));
}

/** Magnetic hover for buttons on precise pointers. Uses `translate` so it never fights `transform`. */
export function initMagnetic(root = document) {
	if (reducedMotion() || !matchMedia('(hover: hover) and (pointer: fine)').matches) return;
	root.querySelectorAll('[data-magnetic]:not([data-bound])').forEach((el) => {
		el.dataset.bound = '1';
		let frame = 0;
		el.addEventListener('pointermove', (e) => {
			cancelAnimationFrame(frame);
			frame = requestAnimationFrame(() => {
				const r = el.getBoundingClientRect();
				const x = (e.clientX - r.left - r.width / 2) * 0.18;
				const y = (e.clientY - r.top - r.height / 2) * 0.28;
				el.style.translate = `${x.toFixed(1)}px ${y.toFixed(1)}px`;
			});
		});
		el.addEventListener('pointerleave', () => {
			cancelAnimationFrame(frame);
			el.style.translate = '';
		});
	});
}
