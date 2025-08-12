BX.Aspro.Utils.readyDOM(() => {
  $(document).on("click", ".show-more-items-btn", function (e) {
    e.stopImmediatePropagation();

    let _this = $(this);
    let bOpened = _this.hasClass("opened");
    let childSpan = _this.find("button");
    let parent = _this.parent();
    let collapsed = parent.find(".collapsed");

    if (collapsed.length) {
      collapsed.slideToggle(200);

      if (bOpened) {
        childSpan.text(BX.message("SHOW"));
      } else {
        childSpan.text(BX.message("HIDE"));
      }
      _this.toggleClass("opened");
    }
  });
});