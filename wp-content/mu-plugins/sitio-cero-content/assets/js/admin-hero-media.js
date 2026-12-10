(() => {
	'use strict';

	const editor = document.querySelector('[data-hero-media-editor]');
	if (!editor) return;

	const { __ } = wp.i18n;
	let frame;
	let currentMedia;
	editor.addEventListener('click', (event) => {
		const media = event.target.closest('[data-hero-media]');
		if (!media) return;

		if (event.target.closest('[data-hero-image-remove]')) {
			setImage(media);
			media.querySelector('[data-hero-image-select]').focus();
		}
		if (event.target.closest('[data-hero-image-select]') && wp.media) {
			currentMedia = media;
			if (!frame) {
				frame = wp.media({
					title: editor.dataset.heroMediaEditor,
					button: { text: __('Usar esta imagen', 'sitio-cero') },
					library: { type: 'image' },
					multiple: false,
				});
				frame.on('open', () => {
					frame.state().get('selection').reset();
				});
				frame.on('select', () => {
					const selected = frame.state().get('selection').first()?.toJSON();
					if (selected) setImage(currentMedia, selected);
				});
			}
			frame.open();
		}
	});

	function setImage(media, image) {
		const preview = media.querySelector('[data-hero-image-preview]');
		const element = preview.querySelector('img');
		media.querySelector('[data-hero-image-id]').value = image?.id || '0';
		if (image) element.src = image.sizes?.medium?.url || image.url;
		else element.removeAttribute('src');
		preview.hidden = !image;
		media.querySelector('[data-hero-image-remove]').hidden = !image;
	}
})();
