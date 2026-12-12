(function ($) {
    'use strict';

    const updateMoveButtons = ($root) => {
        const $rows = $root.find('[data-pc-list]').first().children('[data-pc-row]');
        $rows.each((index, row) => {
            $(row).find('[data-pc-move="up"]').prop('disabled', index === 0);
            $(row).find('[data-pc-move="down"]').prop('disabled', index === $rows.length - 1);
        });
    };

    const addRow = ($root) => {
        const $list = $root.find('[data-pc-list]').first();
        const template = $root.find('template[data-pc-template]')[0];
        if ($list.length === 0 || !(template instanceof HTMLTemplateElement)) {
            return;
        }

        const fragment = template.content.cloneNode(true);
        const $row = $(fragment).filter('[data-pc-row]').first();
        const $target = $row.length > 0 ? $row : $(fragment).find('[data-pc-row]').first();
        if ($target.length === 0) {
            return;
        }

        $list.append($target);
        updateMoveButtons($root);
    };

    const ensureRow = ($root) => {
        const $list = $root.find('[data-pc-list]').first();
        if ($list.length === 0) {
            return;
        }

        if ($list.find('[data-pc-row]').length === 0) {
            addRow($root);
        }
    };

    const initRepeater = (rootElement) => {
        const $root = $(rootElement);
        const $list = $root.find('[data-pc-list]').first();
        if ($list.length === 0) {
            return;
        }

        $root.find('[data-pc-add]').on('click', (event) => {
            event.preventDefault();
            addRow($root);
        });

        $root.on('click', '[data-pc-remove]', (event) => {
            event.preventDefault();
            $(event.currentTarget).closest('[data-pc-row]').remove();
            ensureRow($root);
            updateMoveButtons($root);
        });

        $root.on('click', '[data-pc-move]', (event) => {
            const button = event.currentTarget;
            const $row = $(button).closest('[data-pc-row]');
            const up = button.dataset.pcMove === 'up';
            const $sibling = up ? $row.prev('[data-pc-row]') : $row.next('[data-pc-row]');
            if (!$sibling.length) return;
            if (up) $row.insertBefore($sibling);
            else $row.insertAfter($sibling);
            updateMoveButtons($root);
            // Keep keyboard focus on the moved row, including at the list edges.
            const nextButton = button.disabled
                ? $row.find(up ? '[data-pc-move="down"]' : '[data-pc-move="up"]')[0]
                : button;
            nextButton?.focus();
        });

        ensureRow($root);
        updateMoveButtons($root);
    };

    $(() => {
        $('[data-pc-repeater]').each((_, element) => {
            initRepeater(element);
        });
    });
})(jQuery);
