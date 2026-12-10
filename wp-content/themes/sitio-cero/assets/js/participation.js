(() => {
	const page = document.querySelector('.municipal-participation');
	if (!page) return;

	let preparedNavigation;
	const openResource = (hash) => {
		let id;
		try {
			id = decodeURIComponent(hash.slice(1));
		} catch (error) {
			return false;
		}

		const target = document.getElementById(id);
		const resource = target?.closest('details.participation-resource');
		if (!resource || !page.contains(resource)) return false;

		resource.open = true;
		return true;
	};

	// Reveal the resource before the browser computes its scroll destination.
	page.addEventListener('click', (event) => {
		if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
		const link = event.target.closest('a[href^="#"]:not([target])');
		if (!link) return;

		const opened = openResource(link.hash);
		preparedNavigation = opened && link.href !== window.location.href
			? { from: window.location.href, to: link.href }
			: undefined;
	});

	window.addEventListener('hashchange', ({ oldURL, newURL }) => {
		if (newURL !== window.location.href) return;
		const prepared = preparedNavigation?.from === oldURL && preparedNavigation.to === newURL;
		preparedNavigation = undefined;
		if (!prepared) openResource(window.location.hash);
	});
	openResource(window.location.hash);
})();
