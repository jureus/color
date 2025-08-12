BX.Aspro.Utils.readyDOM(() => {
  const $sectionToggleLabel = $("section.toggle > label");

  const previewParentClosedHeight = 25;
  let previewParentAnimateHeight = 0;

  $sectionToggleLabel.prepend($("<i />").addClass("fa fa-plus"));
  $sectionToggleLabel.prepend($("<i />").addClass("fa fa-minus"));
  $("section.toggle.active > p").addClass("preview-active");
  $("section.toggle.active > div.toggle-content").slideDown(350, function () {});

  $sectionToggleLabel.click(function (e) {
    const $parentSection = $(this).parent();
    const $parentWrapper = $(this).parents("div.toogle");

    if (
      $parentWrapper.hasClass("toogle-accordion")
      && typeof e.originalEvent !== "undefined"
    ) {
      $parentWrapper.find("section.toggle.active > label").trigger("click");
    }

    $parentSection.toggleClass("active");

    // preview paragraph
    let $previewParent;
    if ($parentSection.find("> p").get(0)) {
      $previewParent = $parentSection.find("> p");
      $previewParent.css("height", "auto");
      $previewParent.css("height", $previewParent.css("height"));

      previewParentAnimateHeight = $previewParent.css("height");
    }

    // content
    const $toggleContent = $parentSection.find("> div.toggle-content");
    if ($parentSection.hasClass("active")) {
      $($previewParent).animate(
        {
          height: previewParentAnimateHeight,
        },
        350,
        function () {
          $(this).addClass("preview-active");
        }
      );
      $toggleContent.slideDown(350, function () {});
    } else {
      $($previewParent).animate(
        {
          height: previewParentClosedHeight,
        },
        350,
        function () {
          $(this).removeClass("preview-active");
        }
      );
      $toggleContent.slideUp(350, function () {});
    }
  });
});
