(() => {
	'use strict';

	const carousel = document.querySelector('#noticias [data-editorial-news]');
	if (!carousel) return;

	const track = carousel.querySelector('.news-editorial__track');
	const controls = carousel.querySelector('.news-editorial__controls');
	const buttons = [...controls.querySelectorAll('[data-news-editorial-step]')];
	const cards = [...track.children];
	const status = carousel.querySelector('[data-news-editorial-status]');
	const { __, sprintf } = wp.i18n;
	const nativeScrollEnd = 'onscrollend' in track;
	const tolerance = 2;
	let pending = null;
	let visibleStart = 0;
	let scrollTimer;

	function scrollLimit() {
		return Math.max(0, track.scrollWidth - track.clientWidth);
	}

	function updateControls() {
		const limit = scrollLimit();
		const at = pending ?? track.scrollLeft;
		controls.hidden = limit <= tolerance;
		track.tabIndex = controls.hidden ? -1 : 0;
		buttons[0].setAttribute('aria-disabled', String(at <= tolerance));
		buttons[1].setAttribute('aria-disabled', String(at >= limit - tolerance));
	}

	function snapPositions() {
		const start = track.getBoundingClientRect().left;
		const limit = scrollLimit();
		return cards.map((card) => Math.min(limit, Math.max(0, track.scrollLeft + card.getBoundingClientRect().left - start)));
	}

	function settle() {
		pending = null;
		updateControls();
		const start = track.getBoundingClientRect().left;
		const index = cards.findIndex((card) => card.getBoundingClientRect().left >= start - tolerance);
		if (index >= 0 && index !== visibleStart) {
			/* translators: 1: Position of the first visible news item, 2: Total news items. */
			status.textContent = sprintf(__('Noticia %1$d de %2$d', 'sitio-cero'), index + 1, cards.length);
			visibleStart = index;
		}
	}

	function goBy(step) {
		const at = pending ?? track.scrollLeft;
		const positions = snapPositions();
		const target = step > 0
			? positions.find((position) => position > at + tolerance)
			: positions.findLast((position) => position < at - tolerance);

		if (target === undefined) return;
		if (Math.abs(target - track.scrollLeft) <= tolerance) {
			track.scrollTo({ left: target, behavior: 'instant' });
			settle();
			return;
		}
		pending = target;
		updateControls();
		track.scrollTo({ left: target });
	}

	controls.addEventListener('click', (event) => {
		const button = event.target.closest('[data-news-editorial-step]');
		if (button && button.getAttribute('aria-disabled') !== 'true') {
			goBy(Number(button.dataset.newsEditorialStep));
		}
	});

	track.addEventListener('scroll', () => {
		if (pending === null) updateControls();
		if (!nativeScrollEnd) {
			clearTimeout(scrollTimer);
			scrollTimer = setTimeout(settle, 150);
		}
	}, { passive: true });
	if (nativeScrollEnd) track.addEventListener('scrollend', settle);

	track.addEventListener('pointerdown', () => { pending = null; });
	new ResizeObserver(() => {
		pending = null;
		updateControls();
	}).observe(track);

	track.classList.add('news-editorial__track--enhanced');
	updateControls();
})();
