(() => {
	'use strict';

	const carousel = document.querySelector('#avisos [data-notices-carousel]');
	if (!carousel || carousel.dataset.noticesReady) return;
	carousel.dataset.noticesReady = 'true';

	const track = carousel.querySelector('.notices-carousel__track');
	const cards = [...track.children];
	const previous = carousel.querySelector('[data-notices-step="-1"]');
	const next = carousel.querySelector('[data-notices-step="1"]');
	const pagination = carousel.querySelector('.notices-carousel__pagination');
	const status = carousel.querySelector('[data-notices-status]');
	const { __, sprintf } = wp.i18n;

	const tolerance = 2;
	const nativeScrollEnd = 'onscrollend' in track;
	let positions = [0];
	let active = -1;
	let announced = 0;
	let pending = null;
	let frame = 0;
	let settleTimer;

	function snapPositions() {
		const start = track.getBoundingClientRect().left;
		const limit = Math.max(0, track.scrollWidth - track.clientWidth);
		const offsets = [0];
		for (const card of cards) {
			const offset = Math.min(limit, track.scrollLeft + card.getBoundingClientRect().left - start);
			if (offset > offsets[offsets.length - 1] + tolerance) {
				offsets.push(offset);
			}
		}
		return offsets;
	}

	function nearestIndex() {
		let nearest = 0;
		for (let index = 1; index < positions.length; index++) {
			if (Math.abs(positions[index] - track.scrollLeft) < Math.abs(positions[nearest] - track.scrollLeft)) {
				nearest = index;
			}
		}
		return nearest;
	}

	function scrollMarkerIntoView(marker) {
		const bounds = pagination.getBoundingClientRect();
		const item = marker.getBoundingClientRect();
		if (item.left < bounds.left) pagination.scrollBy({ left: item.left - bounds.left });
		else if (item.right > bounds.right) pagination.scrollBy({ left: item.right - bounds.right });
	}

	function mark(index) {
		if (index === active) return;
		pagination.children[active]?.removeAttribute('aria-current');
		const marker = pagination.children[index];
		if (marker) {
			marker.setAttribute('aria-current', 'true');
			scrollMarkerIntoView(marker);
		}
		active = index;
		previous.setAttribute('aria-disabled', String(index === 0));
		next.setAttribute('aria-disabled', String(index === positions.length - 1));
	}

	function refresh() {
		positions = snapPositions();
		pending = null;
		const navigable = positions.length > 1;
		const oldFocus = document.activeElement;
		const focusedMarker = pagination.contains(oldFocus);

		previous.hidden = !navigable;
		next.hidden = !navigable;
		pagination.hidden = !navigable;
		track.tabIndex = navigable ? 0 : -1;
		const markerCount = navigable ? positions.length : 0;
		if (pagination.children.length !== markerCount) {
			const dots = document.createDocumentFragment();
			for (let index = 0; index < markerCount; index++) {
				const dot = document.createElement('button');
				dot.className = 'notices-carousel__dot';
				dot.type = 'button';
				dot.dataset.noticePosition = index;
				dot.setAttribute('aria-controls', track.id);
				/* translators: %d: Carousel position. */
				dot.setAttribute('aria-label', sprintf(__('Ir a la posición %d de avisos', 'sitio-cero'), index + 1));
				dots.append(dot);
			}
			pagination.replaceChildren(dots);
			active = -1;
		}
		mark(nearestIndex());

		if (!navigable && (focusedMarker || oldFocus === previous || oldFocus === next)) {
			track.focus({ preventScroll: true });
		} else if (focusedMarker && !pagination.contains(oldFocus)) {
			pagination.children[active]?.focus({ preventScroll: true });
		}
	}

	function settle() {
		pending = null;
		const index = nearestIndex();
		mark(index);
		if (index !== announced) {
			if (positions.length > 1) {
				/* translators: 1: Current carousel position, 2: Total positions. */
				status.textContent = sprintf(__('Posición %1$d de %2$d', 'sitio-cero'), index + 1, positions.length);
			}
			announced = index;
		}
	}

	function goTo(index) {
		const destination = Math.max(0, Math.min(positions.length - 1, index));
		const left = positions[destination];
		if (Math.abs(left - track.scrollLeft) <= tolerance) {
			track.scrollTo({ left, behavior: 'instant' });
			settle();
			return;
		}
		pending = destination;
		mark(destination);
		track.scrollTo({ left });
	}

	carousel.addEventListener('click', (event) => {
		const button = event.target.closest('button');
		if (!button) return;
		if (button.hasAttribute('data-notice-position')) {
			goTo(Number(button.dataset.noticePosition));
		} else if (button.hasAttribute('data-notices-step') && button.getAttribute('aria-disabled') !== 'true') {
			goTo((pending ?? nearestIndex()) + Number(button.dataset.noticesStep));
		}
	});

	track.addEventListener('scroll', () => {
		if (pending === null && !frame) {
			frame = requestAnimationFrame(() => {
				frame = 0;
				if (pending === null) mark(nearestIndex());
			});
		}
		if (!nativeScrollEnd) {
			clearTimeout(settleTimer);
			settleTimer = setTimeout(settle, 150);
		}
	}, { passive: true });
	if (nativeScrollEnd) track.addEventListener('scrollend', settle);
	track.addEventListener('pointerdown', () => { pending = null; });

	track.classList.add('notices-carousel__track--enhanced');
	refresh();

	const initial = Number(track.dataset.noticesInitial);
	const gridAnchor = location.hash === '#avisos-grilla' && track.querySelector('#avisos-grilla');
	const initialIndex = initial || (gridAnchor ? cards.indexOf(gridAnchor.parentElement) : 0);
	if (initialIndex > 0) {
		track.scrollTo({ left: positions[Math.min(positions.length - 1, initialIndex)], behavior: 'instant' });
		mark(nearestIndex());
	}
	announced = active;

	new ResizeObserver(refresh).observe(track);
})();
