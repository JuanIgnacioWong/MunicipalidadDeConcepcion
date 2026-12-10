(() => {
	'use strict';

	const editor = document.querySelector('[data-hero-municipal-editor]');
	if (!editor) return;

	const { __, sprintf } = wp.i18n;
	const list = editor.querySelector('[data-hero-slides-editor]');
	const template = editor.querySelector('[data-hero-slide-template]');
	const add = editor.querySelector('[data-hero-slide-add]');
	const max = Number(list.dataset.maxSlides);

	function updateSlideControls() {
		const slides = [...list.children];
		slides.forEach((slide, index) => {
			/* translators: %d: Slide number. */
			slide.querySelector('[data-hero-slide-label]').textContent = sprintf(__('Diapositiva %d', 'sitio-cero'), index + 1);
			slide.querySelectorAll('[name]').forEach((field) => {
				field.name = field.name.replace(/\[slides\]\[[^\]]+\]/, `[slides][${index}]`);
			});
			slide.querySelector('[data-hero-slide-action="up"]').disabled = index === 0;
			slide.querySelector('[data-hero-slide-action="down"]').disabled = index === slides.length - 1;
			slide.querySelector('[data-hero-slide-action="remove"]').disabled = slides.length === 1;
		});
		add.disabled = slides.length >= max;
	}

	function focusTitle(slide) {
		slide.querySelector('[name$="[title]"]').focus();
	}

	add.addEventListener('click', () => {
		if (list.children.length >= max) return;
		list.append(template.content.cloneNode(true));
		updateSlideControls();
		focusTitle(list.lastElementChild);
	});

	list.addEventListener('click', (event) => {
		const button = event.target.closest('[data-hero-slide-action]');
		if (!button) return;
		const slide = button.closest('[data-hero-slide-editor]');
		const next = slide.nextElementSibling;
		const previous = slide.previousElementSibling;
		switch (button.dataset.heroSlideAction) {
			case 'up':
				if (previous) list.insertBefore(slide, previous);
				break;
			case 'down':
				if (next) list.insertBefore(next, slide);
				break;
			case 'remove':
				slide.remove();
				focusTitle(next || previous);
				updateSlideControls();
				return;
		}
		updateSlideControls();
		if (button.disabled) focusTitle(slide);
		else button.focus();
	});

	updateSlideControls();
})();
