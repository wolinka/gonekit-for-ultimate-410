/* global jQuery, gonekitForUltimate410 */
jQuery(function ($) {
    var settings = gonekitForUltimate410;
    var $result = $('#gonekit-for-ultimate-410-tag-result');

    function show(state, text) {
        $result
            .removeClass('is-busy is-success is-error')
            .addClass('is-' + state)
            .text(text);
    }

    $('#gonekit-for-ultimate-410-bulk-tag-form').on('submit', function (e) {
        e.preventDefault();

        // The checkboxes belong to the Ultimate 410 table.
        var selectedRules = $('input[name="delete_ultimate_410_rules[]"]:checked').map(function () {
            return $(this).val();
        }).get();

        if (selectedRules.length === 0) {
            window.alert(settings.i18n.selectUrl);
            return;
        }

        show('busy', settings.i18n.processing);

        $.ajax({
            url: settings.ajaxUrl,
            type: 'POST',
            data: {
                action: settings.action,
                nonce: settings.nonce,
                rule_ids: selectedRules,
                tag_name: $('#gonekit-for-ultimate-410-tag-name').val()
            },
            success: function (response) {
                if (response.success) {
                    show('success', '✓ ' + response.data.message);
                    setTimeout(function () {
                        window.location.reload();
                    }, 1500);
                } else {
                    show('error', '✗ ' + response.data.message);
                }
            },
            error: function (xhr) {
                var data = xhr.responseJSON && xhr.responseJSON.data;
                show('error', '✗ ' + (data && data.message || settings.i18n.error));
            }
        });
    });
});
