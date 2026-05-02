(function ($) {
    'use strict';

    $(function () {
        // Tab Navigation
        $('.nav-tab-wrapper a').on('click', function (e) {
            e.preventDefault();

            // Remove active classes
            $('.nav-tab-wrapper a').removeClass('nav-tab-active');
            $('.ac-tab-content').hide();

            // Add active class to clicked tab
            $(this).addClass('nav-tab-active');

            // Show target content
            var target = $(this).attr('href');
            $(target).show();

            // Hide the form submit button on AJAX-based tabs (Inbox, Agents, Support Settings)
            var ajaxTabs = ['#tab-inbox', '#tab-agents', '#tab-support'];
            if (ajaxTabs.indexOf(target) !== -1) {
                $('#accelvia-connect-form .submit').hide();
            } else {
                $('#accelvia-connect-form .submit').show();
            }
        });

        // Make buttons sortable
        $('#ac-buttons-container').sortable({
            handle: '.drag-handle',
            update: function (event, ui) {
                updateIndices();
            }
        });

        // Add new button
        $('#ac-add-button').on('click', function () {
            var container = $('#ac-buttons-container');
            var rows = container.find('.ac-button-row');
            var nextIndex = rows.length ? parseInt(rows.last().attr('data-index')) + 1 : 0;

            var template = $('#ac-button-template').html();
            template = template.replace(/{{index}}/g, nextIndex);
            template = template.replace(/{{indexPlusOne}}/g, nextIndex + 1);

            container.append(template);
            updateIndices();
        });

        // Remove button
        $(document).on('click', '.ac-remove-button', function () {
        if (confirm(accelviaAdminData.confirmRemove)) {
                $(this).closest('.ac-button-row').remove();
                updateIndices();
            }
        });

        // Toggle WhatsApp Message field and integration tips
        $(document).on('change', 'select[name*="[type]"]', function () {
            var row = $(this).closest('.ac-button-row');
            var selectedType = $(this).val();

            // Toggle WhatsApp message field
            if (selectedType === 'whatsapp') {
                row.find('.ac-whatsapp-msg').show();
            } else {
                row.find('.ac-whatsapp-msg').hide();
            }

            // Toggle custom icon upload, lottie, and bg opacity (only for 'link' type)
            if (selectedType === 'link') {
                row.find('.ac-custom-icon-wrap').show();
                row.find('.ac-lottie-wrap').show();
                row.find('.ac-bg-opacity-wrap').show();
            } else {
                row.find('.ac-custom-icon-wrap').hide();
                row.find('.ac-lottie-wrap').hide();
                row.find('.ac-bg-opacity-wrap').hide();
            }

            // Toggle integration tips
            row.find('.ac-type-tip').hide();
            row.find('.ac-tip-' + selectedType).show();
        });

        // Custom Icon Upload via WP Media Uploader
        $(document).on('click', '.ac-upload-icon', function (e) {
            e.preventDefault();
            var button = $(this);
            var row = button.closest('.ac-field');
            var urlInput = row.find('.ac-custom-icon-url');
            var preview = row.find('.ac-icon-preview');
            var removeBtn = row.find('.ac-remove-icon');

            var frame = wp.media({
                title: accelviaAdminData.selectIcon,
                button: { text: accelviaAdminData.useIcon },
                multiple: false,
                library: { type: ['image/png', 'image/svg+xml', 'image/jpeg', 'image/gif', 'image/webp'] }
            });

            frame.on('select', function () {
                var attachment = frame.state().get('selection').first().toJSON();
                urlInput.val(attachment.url);
                preview.attr('src', attachment.url).show();
                removeBtn.show();
            });

            frame.open();
        });

        // Remove Custom Icon
        $(document).on('click', '.ac-remove-icon', function (e) {
            e.preventDefault();
            var row = $(this).closest('.ac-field');
            row.find('.ac-custom-icon-url').val('');
            row.find('.ac-icon-preview').attr('src', '').hide();
            $(this).hide();
        });

        // Toggle Visibility Exclude Pages
        $('#ac-global-visibility').on('change', function() {
            if ($(this).val() === 'exclude_pages') {
                $('#ac-exclude-pages-wrap').show();
            } else {
                $('#ac-exclude-pages-wrap').hide();
            }
        });

        // Toggle Trigger Value
        $('#ac-global-trigger').on('change', function() {
            var val = $(this).val();
            var wrap = $('#ac-trigger-value-wrap');
            var label = $('#ac-trigger-label');
            if (val === 'immediate') {
                wrap.hide();
            } else {
                wrap.show();
                if (val === 'scroll') {
                    label.text(accelviaAdminData.scrollPercent);
                } else if (val === 'delay') {
                    label.text(accelviaAdminData.delaySeconds);
                }
            }
        });

        // Toggle Business Hours Settings
        $('#ac-business-hours-enable').on('change', function() {
            if ($(this).is(':checked')) {
                $('#ac-business-hours-wrap').show();
            } else {
                $('#ac-business-hours-wrap').hide();
            }
        });

        // Update indices function
        function updateIndices() {
            $('#ac-buttons-container .ac-button-row').each(function (index) {
                $(this).find('.button-index').text(index + 1);

                // Also update the name attributes to maintain array sequence
                $(this).find('select[name*="accelvia_connect_buttons[buttons]"], input[name*="accelvia_connect_buttons[buttons]"]').each(function () {
                    var name = $(this).attr('name');
                    if (name) {
                        name = name.replace(/\[buttons\]\[\d+\]/, '[buttons][' + index + ']');
                        $(this).attr('name', name);
                    }
                });

                // Update data-index
                $(this).attr('data-index', index);
            });
        }
    });

})(jQuery);
