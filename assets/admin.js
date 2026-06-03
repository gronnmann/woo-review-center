(function ($) {
    'use strict';

    $(function () {
        initProductPicker();
        initEditToggles();
        initDelete();
        initJsonImport();
    });

    function initProductPicker() {
        var $select = $('#wrc-product-search');
        if (!$select.length) {
            return;
        }
        var options = {
            placeholder: $select.data('placeholder'),
            width: 'style'
        };
        if (typeof $select.selectWoo === 'function') {
            $select.selectWoo(options);
        } else if (typeof $select.select2 === 'function') {
            $select.select2(options);
        }
        $select.on('change', function () {
            var id = parseInt($(this).val(), 10);
            if (!id) {
                return;
            }
            var url = new URL(window.WRCData.pageUrl, window.location.origin);
            url.searchParams.set('product_id', String(id));
            window.location.href = url.toString();
        });
    }

    function initEditToggles() {
        $(document).on('click', '.wrc-edit-toggle', function () {
            var $row = $(this).closest('tr.wrc-row');
            var $edit = $row.next('.wrc-edit-row');
            var hidden = $edit.prop('hidden');
            $edit.prop('hidden', !hidden);
            if (hidden) {
                $edit.find('input[type="text"], textarea').first().trigger('focus');
            }
        });

        $(document).on('click', '.wrc-edit-cancel', function () {
            $(this).closest('.wrc-edit-row').prop('hidden', true);
        });
    }

    function initDelete() {
        $(document).on('click', '.wrc-delete', function () {
            var $btn = $(this);
            var $row = $btn.closest('tr.wrc-row');
            var commentId = $row.data('comment-id');
            if (!commentId) {
                return;
            }
            if (!window.confirm(window.WRCData.strings.confirmDelete)) {
                return;
            }
            $btn.prop('disabled', true);
            $.post(window.WRCData.ajaxUrl, {
                action: 'wrc_delete_review',
                nonce: window.WRCData.deleteNonce,
                comment_id: commentId
            }).done(function (resp) {
                if (resp && resp.success) {
                    var $edit = $row.next('.wrc-edit-row');
                    $row.fadeOut(200, function () {
                        $row.remove();
                        $edit.remove();
                    });
                } else {
                    var msg = (resp && resp.data && resp.data.message) || window.WRCData.strings.deleteFailed;
                    window.alert(msg);
                    $btn.prop('disabled', false);
                }
            }).fail(function () {
                window.alert(window.WRCData.strings.deleteFailed);
                $btn.prop('disabled', false);
            });
        });
    }

    function initJsonImport() {
        $(document).on('submit', '.wrc-json-form', function (e) {
            var $form = $(this);
            var $err = $form.find('.wrc-inline-error');
            var $textarea = $form.find('textarea[name="json"]');
            var raw = $textarea.val();
            $err.prop('hidden', true).text('');
            try {
                JSON.parse(raw);
            } catch (ex) {
                e.preventDefault();
                $err.text(window.WRCData.strings.parseError + ' (' + ex.message + ')').prop('hidden', false);
            }
        });
    }
})(jQuery);
