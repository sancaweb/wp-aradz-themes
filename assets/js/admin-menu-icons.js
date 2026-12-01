(function () {
    document.addEventListener('change', function (event) {
        const select = event.target.closest('.aradz-menu-icon-select');
        if (!select) {
            return;
        }

        const field = select.closest('.aradz-menu-icon-field');
        const preview = field && field.querySelector('.aradz-menu-icon-preview i');
        if (!preview) {
            return;
        }

        preview.className = select.value
            ? `fa-solid ${select.value}`
            : 'fa-solid fa-icons';
    });
})();
