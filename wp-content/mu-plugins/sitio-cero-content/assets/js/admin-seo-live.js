(() => {
    const normalizeLength = (value) => Array.from(String(value || '').trim()).length;

    const setStatus = (node, state, message) => {
        if (!(node instanceof HTMLElement)) {
            return;
        }

        node.classList.remove('is-green', 'is-yellow', 'is-red');
        node.classList.add(`is-${state}`);

        const text = node.querySelector('.sitio-cero-seo-live__text');
        if (text) {
            text.textContent = message;
        }
    };

    const evaluateTitle = (length) => {
        if (length === 0) {
            return { state: 'red', message: wp.i18n.__("Sin titulo SEO. Agrega uno para mejorar relevancia.", 'sitio-cero') };
        }
        if (length < 30) {
            return { state: 'yellow', message: wp.i18n.sprintf(wp.i18n.__("Titulo corto (%d). Ideal: 30-60.", 'sitio-cero'), length) };
        }
        if (length <= 60) {
            return { state: 'green', message: wp.i18n.sprintf(wp.i18n.__("Titulo optimo (%d).", 'sitio-cero'), length) };
        }
        if (length <= 75) {
            return { state: 'yellow', message: wp.i18n.sprintf(wp.i18n.__("Titulo algo largo (%d). Ideal: 30-60.", 'sitio-cero'), length) };
        }

        return { state: 'red', message: wp.i18n.sprintf(wp.i18n.__("Titulo muy largo (%d).", 'sitio-cero'), length) };
    };

    const evaluateDescription = (length) => {
        if (length === 0) {
            return { state: 'red', message: wp.i18n.__("Sin meta descripcion. Agrega un resumen de 70-160.", 'sitio-cero') };
        }
        if (length < 70) {
            return { state: 'yellow', message: wp.i18n.sprintf(wp.i18n.__("Descripcion corta (%d). Ideal: 70-160.", 'sitio-cero'), length) };
        }
        if (length <= 160) {
            return { state: 'green', message: wp.i18n.sprintf(wp.i18n.__("Descripcion optima (%d).", 'sitio-cero'), length) };
        }
        if (length <= 220) {
            return { state: 'yellow', message: wp.i18n.sprintf(wp.i18n.__("Descripcion algo larga (%d). Ideal: 70-160.", 'sitio-cero'), length) };
        }

        return { state: 'red', message: wp.i18n.sprintf(wp.i18n.__("Descripcion muy larga (%d).", 'sitio-cero'), length) };
    };

    const initSeoLive = (root) => {
        const titleInput = root.querySelector('[data-seo-live-input="title"]');
        const descriptionInput = root.querySelector('[data-seo-live-input="description"]');
        const titleStatus = root.querySelector('[data-seo-live-status="title"]');
        const descriptionStatus = root.querySelector('[data-seo-live-status="description"]');

        const updateTitle = () => {
            const result = evaluateTitle(normalizeLength(titleInput ? titleInput.value : ''));
            setStatus(titleStatus, result.state, result.message);
        };

        const updateDescription = () => {
            const result = evaluateDescription(normalizeLength(descriptionInput ? descriptionInput.value : ''));
            setStatus(descriptionStatus, result.state, result.message);
        };

        if (titleInput) {
            titleInput.addEventListener('input', updateTitle);
            titleInput.addEventListener('change', updateTitle);
            updateTitle();
        }

        if (descriptionInput) {
            descriptionInput.addEventListener('input', updateDescription);
            descriptionInput.addEventListener('change', updateDescription);
            updateDescription();
        }
    };

    document.addEventListener('DOMContentLoaded', () => {
        const roots = document.querySelectorAll('[data-seo-live-root]');
        roots.forEach((root) => initSeoLive(root));
    });
})();
