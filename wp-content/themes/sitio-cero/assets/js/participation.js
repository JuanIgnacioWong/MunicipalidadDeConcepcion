(() => {
	const page = document.querySelector('.municipal-participation, .dm-redesign');
	const directory = page?.querySelector('.participation-resource-directory');
	if (!directory) return;

	const panels = Array.from(directory.querySelectorAll('.participation-resource-directory__panels > .participation-resource'));
	const topics = Array.from(directory.querySelectorAll('.participation-resource-directory__index a[href^="#"]'));
	if (!panels.length || panels.length !== topics.length) return;

	const targetFor = (hash) => {
		try {
			return document.getElementById(decodeURIComponent(hash.slice(1)));
		} catch {
			return null;
		}
	};

	const panelFor = (target) => {
		const panel = target?.closest('.participation-resource');
		return panels.includes(panel) ? panel : null;
	};

	const select = (active) => {
		const previousFocus = panelFor(document.activeElement);
		panels.forEach((panel, index) => {
			panel.hidden = panel !== active;
			if (panel === active) {
				topics[index].setAttribute('aria-current', 'location');
			} else {
				topics[index].removeAttribute('aria-current');
			}
		});

		if (previousFocus && previousFocus !== active) {
			topics[panels.indexOf(active)].focus({ preventScroll: true });
		}
	};

	const target = targetFor(window.location.hash);
	select(panelFor(target) || panels[0]);

	page.addEventListener('click', (event) => {
		if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
		const link = event.target.closest('a[href^="#"]:not([target]):not([download])');
		if (!link) return;

		const destination = targetFor(link.hash);
		const panel = panelFor(destination);
		if (!panel) return;

		event.preventDefault();
		if (link.hash !== window.location.hash) {
			window.history.pushState(null, '', link.hash);
		}
		select(panel);
		if (destination === panel) {
			panel.querySelector('.participation-resource__heading h3')?.focus({ preventScroll: true });
		} else if (destination instanceof HTMLElement) {
			destination.focus({ preventScroll: true });
		}
		destination.scrollIntoView({ block: 'start' });
	});

	window.addEventListener('hashchange', () => {
		const destination = targetFor(window.location.hash);
		const panel = panelFor(destination);

		if (panel) {
			const wasHidden = panel.hidden;
			select(panel);
			if (wasHidden) destination.scrollIntoView({ block: 'start' });
		} else if (!window.location.hash) {
			select(panels[0]);
		}
	});
})();
