const fileInputInit = function (message, reviews = 'N') {
  BX.Aspro.Loader.addExt('uniform').then(() => {
    $("input[type=file]:not('.uniform-ignore')").uniform({
      fileButtonHtml: BX.message("JS_FILE_BUTTON_NAME"),
      fileDefaultHtml: message
    });

    $(document).on("change", "input[type=file]", function () {
      if ($(this).val()) {
        $(this).closest(".uploader").addClass("files_add");
        $(this).valid();
      } else {
        $(this).closest(".uploader").removeClass("files_add");
      }
    });

    BX.bindDelegate(document, 'click', {class: 'add_file'}, function() {
      if (!this.closest('.form')) return;

      const index = $(this).closest(".input").find("input[type=file]").length + 1;

      if (reviews === 'Y') {
        $('<input type="file" class="form-control inputfile" tabindex="3" id="comment_images_n' + index + '" name="comment_images[]" value=""  />').insertBefore(this);
      } else {
        $('<input type="file" id="POPUP_FILE' + index + '" name="FILE_n' + index + '"   class="inputfile" value="" />').inserBefore(this);
      }

      $("input[type=file]:not('.uniform-ignore')").uniform({
        fileButtonHtml: BX.message("JS_FILE_BUTTON_NAME"),
        fileDefaultHtml: message,
      });
    });
  })
}
