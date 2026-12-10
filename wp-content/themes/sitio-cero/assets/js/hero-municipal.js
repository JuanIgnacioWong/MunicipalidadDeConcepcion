(() => {
	'use strict';

	const section = document.getElementById('hero-municipal');
	if (!section) return;

	const track = section.querySelector('.hero-municipal__track');
	const controls = section.querySelector('.hero-municipal__controls');
	const status = section.querySelector('[data-hero-status]');
	const slides = [...track.children];
	if (!controls || slides.length < 2) return;

	const markers = [...controls.querySelectorAll('[data-slide-index]')];
	const nativeScrollEnd = 'onscrollend' in track;
	let active = 0;
	let announced = 0;
	let pending = null;
	let frame = 0;
	let timer;

	const currentSlide = () => Math.min(slides.length - 1, Math.round(Math.abs(track.scrollLeft) / track.clientWidth));

	function mark(index) {
		if (index === active) return;
		markers[active].removeAttribute('aria-current');
		markers[index].setAttribute('aria-current', 'true');
		active = index;
	}

	function settle() {
		const index = currentSlide();
		pending = null;
		mark(index);
		if (index !== announced) {
			status.textContent = slides[index].getAttribute('aria-label');
			announced = index;
		}
	}

	controls.addEventListener('click', (event) => {
		const button = event.target.closest('button');
		if (!button) return;

		const current = pending ?? currentSlide();
		const destination = button.hasAttribute('data-step') ? current + Number(button.dataset.step) : Number(button.dataset.slideIndex);
		const index = (destination + slides.length) % slides.length;
		const distance = slides[index].getBoundingClientRect().left - track.getBoundingClientRect().left;
		if (Math.abs(distance) < 1) {
			track.scrollTo({ left: track.scrollLeft, behavior: 'instant' });
			settle();
			return;
		}
		pending = index;
		mark(index);
		track.scrollBy({ left: distance, behavior: destination === index ? 'auto' : 'instant' });
	});

	track.addEventListener('scroll', () => {
		if (pending === null && !frame) {
			frame = requestAnimationFrame(() => {
				frame = 0;
				if (pending === null) mark(currentSlide());
			});
		}
		if (!nativeScrollEnd) {
			clearTimeout(timer);
			timer = setTimeout(settle, 150);
		}
	}, { passive: true });
	if (nativeScrollEnd) track.addEventListener('scrollend', settle);
	track.addEventListener('pointerdown', () => { pending = null; });

	mark(currentSlide());
	announced = active;
	controls.hidden = false;
	track.classList.add('hero-municipal__track--enhanced');
})();
