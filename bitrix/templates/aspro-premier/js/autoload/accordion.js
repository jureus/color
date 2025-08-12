BX.Aspro.Utils.readyDOM(() => {
  $(".panel-collapse").on("show.bs.collapse", function () {
    $(this).parent().toggleClass("opened");

    const $accordionHead = $(this).prev();
    if ($accordionHead.hasClass("accordion-head") && !$accordionHead.hasClass("accordion-head--visual-only")) {
      $accordionHead.removeClass("accordion-close");
      $accordionHead.addClass("accordion-open");
    }
  });

  $(".panel-collapse").on("hide.bs.collapse", function () {
    const $accordionHead = $(this).prev();
    if ($accordionHead.hasClass("accordion-head") && !$accordionHead.hasClass("accordion-head--visual-only")) {
      $accordionHead.removeClass("accordion-open");
      $accordionHead.addClass("accordion-close");
    }
  });

  $(".panel-collapse").on("hidden.bs.collapse", function () {
    $(this).parent().toggleClass("opened");
  });
});
