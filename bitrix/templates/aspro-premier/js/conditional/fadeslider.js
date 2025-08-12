BX.ready(function () {
    $(document).on("click", ".fadeslider .fadeslider-nav-btn", function () {
        var _this = $(this),
            block = "",
            activeBlock = _this.closest(".fadeslider").find(".fadeslider__item.fadeslider__item--active");

        if (_this.hasClass("slider-button-prev")) {
            activeBlock.fadeOut(function () {
                $(this).removeClass("fadeslider__item--active");
                block = activeBlock.prev(".fadeslider__item");
                if (block.length) {
                    block.fadeIn(function () {
                        $(this).addClass("fadeslider__item--active");
                    });
                } else {
                    _this
                        .closest(".fadeslider")
                        .find(".fadeslider__item:last-of-type")
                        .fadeIn(function () {
                            $(this).addClass("fadeslider__item--active");
                        });
                }
            });
        } else {
            activeBlock.fadeOut(function () {
                $(this).removeClass("fadeslider__item--active");

                block = activeBlock.next(".fadeslider__item");
                if (block.length) {
                    block.fadeIn(function () {
                        $(this).addClass("fadeslider__item--active");
                    });
                } else {
                    _this
                        .closest(".fadeslider")
                        .find(".fadeslider__item:eq(0)")
                        .fadeIn(function () {
                            $(this).addClass("fadeslider__item--active");
                        });
                }
            });
        }
    });
});