jQuery(document).ready(function($){
  function initMediaUploader(buttonClass, inputClass, imageClass) {
    $(document).on('click', buttonClass, function(e){
      e.preventDefault();
      var button = $(this);
      var input = button.siblings(inputClass);
      var image = button.siblings(imageClass);

      var custom_uploader = wp.media({
        title: 'Selecionar Imagem',
        button: {
          text: 'Usar esta imagem'
        },
        multiple: false
      });

      custom_uploader.on('select', function() {
        var attachment = custom_uploader.state().get('selection').first().toJSON();
        input.val(attachment.url);
        image.attr('src', attachment.url).show();
      });

      custom_uploader.open();
    });
  }

  initMediaUploader('.select-custom-logo', '.custom-logo-url', '.custom-logo-preview');
});
