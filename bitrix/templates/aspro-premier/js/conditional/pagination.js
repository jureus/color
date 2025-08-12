BX.namespace('BX.Aspro.Pagination');

BX.Aspro.Pagination = {
  lazyLoad: () => {
    setTimeout(() => {
      if ($(".with-load-block .ajax_load_btn:not(.appear-block)").length) {
        $(".with-load-block .ajax_load_btn:not(.appear-block)").iAppear(
          function () {
            var $this = $(this);
            $this.addClass("appear-block").trigger("click");
          },
          {
            rootMargin: "-10% 0px 0px 0px",
            accX: 0,
            accY: 200
          }
        );
      }
    }, 200);
  }
}

BX.Aspro.Utils.readyDOM(() => {
  BX.Aspro.Pagination.lazyLoad();

  BX.addCustomEvent("onCompleteAction", function (eventdata) {
    try {
      if (eventdata.action === "jsLoadBlock" || eventdata.action === "ajaxContentLoaded") {
        BX.Aspro.Pagination.lazyLoad();
      }
    } catch (e) {
      console.error(e);
    }
  });
});
