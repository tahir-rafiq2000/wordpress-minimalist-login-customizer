(function($) {
    'use strict';

    $(function() {
        // Elements
        var $previewBox = $('#mlc-login-preview-box');
        var $previewLogo = $('.preview-logo');
        var $previewButton = $('.preview-button');
        var $logoUrlInput = $('#mlc_logo_url');
        var $logoWidthInput = $('input[name="mlc_options[logo_width]"]');
        var $logoHeightInput = $('input[name="mlc_options[logo_height]"]');

        // Update Preview Function
        function updatePreview() {
            // Background Color
            var bgColor = $('input[name="mlc_options[bg_color]"]').val();
            $previewBox.css('background-color', bgColor);

            // Button Colors
            var btnColor = $('input[name="mlc_options[btn_color]"]').val();
            var btnTextColor = $('input[name="mlc_options[btn_text_color]"]').val();
            $previewButton.css({
                'background-color': btnColor,
                'color': btnTextColor
            });

            // Logo
            var logoUrl = $logoUrlInput.val();
            var logoWidth = $logoWidthInput.val() || 60;
            var logoHeight = $logoHeightInput.val() || 60;

            if (logoUrl) {
                $previewLogo.css({
                    'background-image': 'url(' + logoUrl + ')',
                    'width': logoWidth + 'px', // Note: scaling down for preview
                    'height': logoHeight + 'px',
                    'background-color': 'transparent'
                });
            } else {
                $previewLogo.css({
                    'background-image': 'none',
                    'background-color': '#ccc',
                    'width': '60px',
                    'height': '60px'
                });
            }
        }

        // Initialize Color Picker with Change Callback
        $('.mlc-color-picker').wpColorPicker({
            change: function(event, ui) {
                // Small timeout to allow input value to update
                setTimeout(updatePreview, 10);
            },
            clear: function() {
                setTimeout(updatePreview, 10);
            }
        });

        // Event listeners for inputs
        $('.mlc-number-input').on('input', updatePreview);

        // Media Uploader
        $('.mlc-upload-button').on('click', function(e) {
            e.preventDefault();

            var custom_uploader = wp.media({
                title: 'Choose Logo',
                button: {
                    text: 'Use this logo'
                },
                multiple: false
            }).on('select', function() {
                var attachment = custom_uploader.state().get('selection').first().toJSON();
                $('#mlc-logo-preview').html('<img src="' + attachment.url + '" style="max-width: 200px; height: auto;">');
                $('#mlc_logo_id').val(attachment.id);
                $logoUrlInput.val(attachment.url);
                $('.mlc-remove-button').show();
                updatePreview();
            }).open();
        });

        // Remove Logo
        $('.mlc-remove-button').on('click', function(e) {
            e.preventDefault();
            $('#mlc-logo-preview').empty();
            $('#mlc_logo_id').val('');
            $logoUrlInput.val('');
            $(this).hide();
            updatePreview();
        });

        // Initial update
        updatePreview();
    });

})(jQuery);
