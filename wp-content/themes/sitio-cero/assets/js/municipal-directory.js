(() => {
	const directory = document.querySelector('.municipal-directory');
	if (!directory) {
		return;
	}

	const controls = directory.querySelector('[data-controls]');
	const results = directory.querySelector('[data-results]');
	const cards = results.querySelector('ul');
	const search = directory.querySelector('input[type="search"]');
	const count = directory.querySelector('[data-count]');
	const empty = directory.querySelector('[data-empty]');
	const clear = controls.querySelector('[data-clear]');
	const buttons = [...controls.querySelectorAll('[data-directory-view]')];
	const collator = new Intl.Collator('es-CL', { sensitivity: 'base', numeric: true });
	const number = new Intl.NumberFormat(document.documentElement.lang || 'es-CL');
	const commonWords = new Set(['de', 'del', 'el', 'la', 'las', 'los', 'y']);

	function normalize(text) {
		return text.toLocaleLowerCase('es-CL').normalize('NFD')
			.replace(/\p{M}/gu, '').replace(/[^\p{L}\p{N}]+/gu, ' ').trim();
	}

	const entries = [...cards.children].map(item => ({
		item,
		name: item.dataset.name,
		words: normalize(item.dataset.search).split(' '),
		acronyms: item.dataset.acronyms.split(',').map(normalize).filter(Boolean),
	}));
	let groups = [];
	let openBeforeSearch = null;
	let searchTimer;

	function formatCount(total) {
		const label = total === 1 ? directory.dataset.oneLabel : directory.dataset.manyLabel;
		return `${number.format(total)} ${label}`;
	}

	function updateResults() {
		const query = normalize(search.value);
		directory.toggleAttribute('data-filtered', Boolean(query));
		const tokens = query.split(' ').filter(Boolean);
		const meaningful = tokens.filter(token => !commonWords.has(token));
		const terms = meaningful.length ? meaningful : tokens;
		const acronymMatch = entries.some(entry => entry.acronyms.includes(query));
		let total = 0;

		for (const entry of entries) {
			const match = acronymMatch ? entry.acronyms.includes(query)
				: terms.every(term => entry.words.some(word => word.startsWith(term)));
			entry.item.hidden = !match;
			total += Number(match);
		}

		if (query && openBeforeSearch === null) {
			openBeforeSearch = new Set(groups.filter(group => group.element.open));
		}
		for (const group of groups) {
			const visible = group.entries.filter(entry => !entry.item.hidden).length;
			group.element.hidden = visible === 0;
			if (group.jump) {
				group.jump.hidden = visible === 0;
			}
			if (group.count) {
				group.count.textContent = formatCount(visible);
				if (query) {
					group.element.open = visible > 0;
				} else if (openBeforeSearch) {
					group.element.open = openBeforeSearch.has(group);
				}
			}
		}
		if (!query) {
			openBeforeSearch = null;
		}

		const message = formatCount(total);
		if (count.textContent.trim() !== message) {
			count.textContent = message;
		}
		clear.hidden = !search.value;
		results.hidden = total === 0;
		empty.hidden = total !== 0;
	}

	function groupEntries(view) {
		const byKey = new Map();
		for (const entry of entries) {
			const initial = entry.name.trim().toLocaleUpperCase('es-CL').normalize('NFC').match(/^\p{L}/u)?.[0] ?? '#';
			const letter = initial === 'Ñ' ? initial : initial.normalize('NFD').replace(/\p{M}/gu, '');
			const key = view === 'index' ? letter : entry.item.dataset.topic;
			if (!byKey.has(key)) {
				byKey.set(key, { label: view === 'index' ? letter : entry.item.dataset.topicName, entries: [] });
			}
			byKey.get(key).entries.push(entry);
		}
		return [...byKey.entries()].sort(([leftKey, left], [rightKey, right]) => {
			if (view === 'topics' && (leftKey === '0' || rightKey === '0')) {
				return leftKey === '0' ? 1 : -1;
			}
			return collator.compare(left.label, right.label);
		}).map(([, group]) => group);
	}

	function renderGroups(view) {
		const content = document.createDocumentFragment();
		const jumps = document.createElement('nav');
		if (view === 'index') {
			jumps.className = 'municipal-directory__letters';
			jumps.setAttribute('aria-label', directory.dataset.indexLabel);
			content.append(jumps);
		}

		groups = groupEntries(view);
		for (const [index, group] of groups.entries()) {
			const list = document.createElement('ul');
			list.className = 'municipal-directory__list';
			list.setAttribute('role', 'list');
			list.append(...group.entries.sort((a, b) => collator.compare(a.name, b.name)).map(entry => entry.item));

			if (view === 'topics') {
				const summary = document.createElement('summary');
				group.count = document.createElement('span');
				summary.append(group.label, group.count);
				group.element = document.createElement('details');
				group.element.open = index === 0;
				group.element.append(summary, list);
			} else {
				const heading = document.createElement('h2');
				heading.id = `municipal-directory-letter-${group.label.codePointAt(0).toString(16)}`;
				heading.tabIndex = -1;
				heading.textContent = group.label;
				group.jump = document.createElement('a');
				group.jump.href = `#${heading.id}`;
				group.jump.textContent = group.label;
				group.jump.addEventListener('click', () => heading.focus({ preventScroll: true }));
				jumps.append(group.jump);
				group.element = document.createElement('section');
				group.element.append(heading, list);
			}
			content.append(group.element);
		}
		results.replaceChildren(content);
	}

	for (const button of buttons) {
		button.addEventListener('click', () => {
			const view = button.dataset.directoryView;
			if (view === directory.dataset.view) {
				return;
			}
			for (const other of buttons) {
				other.setAttribute('aria-pressed', String(other === button));
			}
			directory.dataset.view = view;
			openBeforeSearch = null;
			groups = [];
			if (view === 'cards') {
				cards.append(...entries.map(entry => entry.item));
				results.replaceChildren(cards);
			} else {
				renderGroups(view);
			}
			updateResults();
		});
	}

	for (const button of directory.querySelectorAll('[data-clear]')) {
		button.addEventListener('click', () => {
			search.value = '';
			updateResults();
			search.focus();
		});
	}
	search.addEventListener('input', () => {
		window.clearTimeout(searchTimer);
		searchTimer = window.setTimeout(updateResults, 150);
	});
	updateResults();
	controls.hidden = false;
})();
