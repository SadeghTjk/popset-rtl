(function ($) {
  'use strict';

  $(function () {
    // Initialize WP Color Pickers
    if ($.fn.wpColorPicker) {
      $('.popset-color-field').wpColorPicker();
    }

    // Media Uploader for Story Avatar & Hero Banner
    $(document).on('click', '.popset-upload-btn', function (e) {
      e.preventDefault();
      var $btn = $(this);
      var targetSel = $btn.data('target');
      var previewSel = $btn.data('preview');

      var frame = wp.media({
        title: 'انتخاب تصویر برای فندوم',
        button: { text: 'استفاده از این تصویر' },
        multiple: false,
      });

      frame.on('select', function () {
        var attachment = frame.state().get('selection').first().toJSON();
        $(targetSel).val(attachment.id);
        var url = (attachment.sizes && attachment.sizes.medium)
          ? attachment.sizes.medium.url
          : attachment.url;
        $(previewSel).html('<img class="popset-media-preview" src="' + url + '" alt="">');
      });

      frame.open();
    });

    // Clear Media Field
    $(document).on('click', '.popset-clear-btn', function (e) {
      e.preventDefault();
      var $btn = $(this);
      $($btn.data('target')).val('');
      $($btn.data('preview')).empty();
    });
  });
})(jQuery);
