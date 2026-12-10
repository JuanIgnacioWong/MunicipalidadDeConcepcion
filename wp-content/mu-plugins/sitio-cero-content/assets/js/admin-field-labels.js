(() => {
    const init = () => {
        let sequence = 0;
        const assign = () => {
            document.querySelectorAll('.postbox input[name^="sitio_cero_"], .postbox select[name^="sitio_cero_"], .postbox textarea[name^="sitio_cero_"]').forEach((field) => {
                if (['hidden', 'button', 'submit'].includes(field.type)) return;
                const parent = field.parentElement;
                if (field.id && document.querySelectorAll(`[id="${CSS.escape(field.id)}"]`).length > 1) {
                    const oldId = field.id;
                    let nextId;
                    do { nextId = `sitio-cero-field-${++sequence}`; } while (document.getElementById(nextId));
                    field.id = nextId;
                    parent.querySelectorAll(`label[for="${CSS.escape(oldId)}"]`).forEach((label) => { label.htmlFor = nextId; });
                }
                if (field.labels?.length || field.hasAttribute('aria-label') || field.hasAttribute('aria-labelledby')) return;
                const label = Array.from(parent.querySelectorAll('label:not([for])')).find((candidate) => candidate.parentElement === parent && !candidate.querySelector('input,select,textarea'));
                const makeId = () => {
                    let id;
                    do { id = `sitio-cero-field-${++sequence}`; } while (document.getElementById(id));
                    return id;
                };
                if (!field.id || document.querySelectorAll(`[id="${CSS.escape(field.id)}"]`).length > 1) field.id = makeId();
                if (label) {
                    label.htmlFor = field.id;
                } else {
                    const description = field.getAttribute('placeholder') || field.name.replace(/^sitio_cero_/, '').replace(/[_\[\]]+/g, ' ').trim();
                    const accessibleLabel = document.createElement('label');
                    accessibleLabel.className = 'screen-reader-text';
                    accessibleLabel.htmlFor = field.id;
                    accessibleLabel.textContent = description;
                    parent.insertBefore(accessibleLabel, field);
                }
            });
        };
        assign();
        const root = document.getElementById('poststuff');
        if (root) new MutationObserver(assign).observe(root, { childList: true, subtree: true });
    };
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
    else init();
})();
