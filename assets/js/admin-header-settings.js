(function () {
    if (!window.wp || !wp.media) {
        return;
    }

    function bindImagePicker(config) {
        const input = document.getElementById(config.inputId);
        const preview = document.getElementById(config.previewId);
        const selectButton = document.getElementById(config.selectButtonId);
        const clearButton = document.getElementById(config.clearButtonId);

        if (!input || !preview || !selectButton || !clearButton) {
            return;
        }

        let mediaFrame;

        selectButton.addEventListener('click', function (event) {
            event.preventDefault();

            if (!mediaFrame) {
                mediaFrame = wp.media({
                    title: config.mediaTitle,
                    button: { text: config.mediaButtonText },
                    library: { type: 'image' },
                    multiple: false,
                });

                mediaFrame.on('select', function () {
                    const attachment = mediaFrame.state().get('selection').first().toJSON();
                    const image = document.createElement('img');
                    const thumbnail = attachment.sizes && (attachment.sizes.thumbnail || attachment.sizes.medium);

                    image.className = config.imageClass;
                    image.alt = attachment.alt || attachment.title || '';
                    image.src = thumbnail ? thumbnail.url : attachment.url;
                    preview.replaceChildren(image);
                    input.value = attachment.id;
                    clearButton.disabled = false;
                });
            }

            mediaFrame.open();
        });

        clearButton.addEventListener('click', function (event) {
            event.preventDefault();
            input.value = '0';
            preview.replaceChildren();
            clearButton.disabled = true;
        });
    }

    bindImagePicker({
        inputId: 'aradz-header-brand-logo-id',
        previewId: 'aradz-header-logo-preview',
        selectButtonId: 'aradz-select-header-logo',
        clearButtonId: 'aradz-clear-header-logo',
        imageClass: 'aradz-header-logo-preview-image',
        mediaTitle: 'Select brand logo',
        mediaButtonText: 'Use this image',
    });

    bindImagePicker({
        inputId: 'aradz-site-icon',
        previewId: 'aradz-site-icon-preview',
        selectButtonId: 'aradz-select-site-icon',
        clearButtonId: 'aradz-clear-site-icon',
        imageClass: 'aradz-site-icon-preview-image',
        mediaTitle: 'Select favicon image',
        mediaButtonText: 'Use this image',
    });
})();
