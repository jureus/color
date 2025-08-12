function basketAction() {
  checkMinPrice();

  //remove4Cart
  if (typeof BX.Sale !== "undefined" && typeof BX.Sale === "object") {
    if (typeof BX.Sale.BasketComponent !== "undefined" && typeof BX.Sale.BasketComponent === "object") {
      $(document).on("click", ".basket-item-actions-remove", function () {
        var basketID = $(this).closest(".basket-items-list-item-container").data("id");
        if (!basketID) {
          basketID = $(this).closest(".basket-items-list-item-wrapper").data("id");
        }

        if (basketID && BX.Sale.BasketComponent.items && BX.Sale.BasketComponent.items[basketID]) {
          BX.onCustomEvent("onCounterGoals", [
            {
              goal: JItemActionBasket.prototype.getStateGoalCode(false),
              params: {
                id: BX.Sale.BasketComponent.items[basketID].PRODUCT_ID,
              },
            },
          ]);
        }
      });
    }
  }

  if (location.hash) {
    var hash = location.hash.substring(1);
    if ($("#basket_toolbar_button_" + hash).length) $("#basket_toolbar_button_" + hash).trigger("click");

    if ($('.basket-items-list-header-filter a[data-filter="' + hash + '"]').length)
      $('.basket-items-list-header-filter a[data-filter="' + hash + '"]')[0].click();
  }
  var svg_cross =
    '<svg xmlns="http://www.w3.org/2000/svg" width="8" height="8" viewBox="0 0 8 8"><path id="Rounded_Rectangle_568_copy_13" data-name="Rounded Rectangle 568 copy 13" class="cls-1" d="M1615.4,589l2.32,2.315a0.987,0.987,0,0,1,0,1.4,1,1,0,0,1-1.41,0L1614,590.4l-2.31,2.315a1,1,0,0,1-1.41,0,0.987,0.987,0,0,1,0-1.4L1612.6,589l-2.32-2.314a0.989,0.989,0,0,1,0-1.4,1,1,0,0,1,1.41,0l2.31,2.315,2.31-2.315a1,1,0,0,1,1.41,0,0.989,0.989,0,0,1,0,1.4Z" transform="translate(-1610 -585)"/></svg>';

  $(".bx_sort_container").append(
    '<div class="top_control basket_action"><span style="opacity:0;" class="delete_all colored_theme_hover_text remove_all_basket">' +
      svg_cross +
      BX.message("BASKET_CLEAR_ALL_BUTTON") +
      "</span></div>"
  );
  if ($(".basket-items-list-header-filter:not(.no-clear-button)").length) {
    $(".basket-items-list-header-filter").append(
      '<div class="top_control basket_action"><span style="opacity:1;" class="delete_all colored_theme_hover_text remove_all_basket">' +
        svg_cross +
        BX.message("BASKET_CLEAR_ALL_BUTTON") +
        "</span></div>"
    );

    var cur_index = $(".basket-items-list-header-filter > a.active").index();
    //fix delayed
    if (cur_index == 3) cur_index = 2;

    if ($(".basket-items-list-header-filter > a.active").data("filter") == "all") cur_index = "all";

    $(".basket-items-list-header-filter .top_control .delete_all").data("type", cur_index);

    $(".basket-items-list-header-filter > a").on("click", function () {
      var index = $(this).index();

      //fix delayed
      if (index == 3) index = 2;

      if ($(this).data("filter") == "all") index = "all";

      $(".basket-items-list-header-filter .top_control .delete_all").data("type", index);
    });
  } else {
    var cur_index = $(".bx_sort_container a.current").index();
    $(".bx_sort_container .top_control .delete_all").data("type", cur_index);
    if ($(".bx_ordercart > div:eq(" + cur_index + ") table tbody tr td.item").length)
      $(".bx_sort_container .top_control .delete_all").css("opacity", 1);

    $(".bx_ordercart .bx_ordercart_coupon #coupon").wrap('<div class="input"></div>');

    $(".bx_sort_container > a").on("click", function () {
      var index = $(this).index();
      $(".bx_sort_container .top_control .delete_all").data("type", index);

      if ($(".bx_ordercart > div:eq(" + index + ") table tbody tr td.item").length)
        $(".bx_sort_container .top_control .delete_all").css("opacity", 1);
      else $(".bx_sort_container .top_control .delete_all").css("opacity", 0);
    });
  }

  $(".basket_print").on("click", function () {
    // window.open(location.pathname+"?print=Y",'_blank');
    window.print();
  });

  $(document).on("click", ".delete_all", function () {
    if (arAsproOptions["COUNTERS"]["USE_BASKET_GOALS"] !== "N") {
      var eventdata = { goal: "goal_basket_clear", params: { type: $(this).data("type") } };
      BX.onCustomEvent("onCounterGoals", [eventdata]);
    }
    $.post(
      arAsproOptions["SITE_DIR"] + "ajax/item.php",
      "TYPE=" + $(this).data("type") + "&CLEAR_ALL=Y&action=basket_clear&sessid=" + BX.bitrix_sessid(),
      $.proxy(function (data) {
        location.reload();
      })
    );
  });

  if ($.fn.sliceHeight) {
    $(".bx_item_list_section .bx_catalog_item").sliceHeight({ row: ".bx_item_list_slide", item: ".bx_catalog_item" });
  }

  BX.addCustomEvent("onAjaxSuccess", function (e) {
    checkMinPrice();

    var errorText = $.trim($("#warning_message").text());
    $("#basket_items_list .error_text").detach();
    if (errorText != "") {
      $("#warning_message").hide().text("");
      $("#basket_items_list").prepend('<div class="error_text">' + errorText + "</div>");
    }

    if (typeof e === "object" && e && "BASKET_DATA" in e) {
      if ($("#ajax_basket").length) {
        reloadTopBasket("add", $("#ajax_basket"), 200, 5000, "Y");
      }
      if ($("#basket_line .basket_fly").length) {
        basketFly("open", "N");
      }
    }
    if (checkCounters("google")) {
      BX.unbindAll(
        BX.Sale.BasketComponent.getEntity(
          BX.Sale.BasketComponent.getCacheNode(BX.Sale.BasketComponent.ids.basketRoot),
          "basket-checkout-button"
        )
      );
    }
  });
  if (checkCounters("google")) {
    BX.unbindAll(
      BX.Sale.BasketComponent.getEntity(
        BX.Sale.BasketComponent.getCacheNode(BX.Sale.BasketComponent.ids.basketRoot),
        "basket-checkout-button"
      )
    );
  }
  $(document).on(
    "click",
    ".bx_ordercart_order_pay_center .checkout, .basket-checkout-section-inner .basket-btn-checkout",
    function () {
      if (checkCounters("google")) {
        const gotoOrder = function () {
          BX.Sale.BasketComponent.checkOutAction();
        };
        checkoutCounter(1, "start order", gotoOrder);
      }
    }
  );
}

function checkMinPrice() {
  if (arAsproOptions["PAGES"]["BASKET_PAGE"]) {
    var summ_raw = 0,
      summ = 0;
    if ($("#allSum_FORMATED").length) {
      summ_raw = $("#allSum_FORMATED")
        .text()
        .replace(/[^0-9\.,]/g, "");
      summ = parseFloat(summ_raw);
      if ($("#basket_items").length) {
        var summ = 0;
        $("#basket_items tr").each(function () {
          if (typeof $(this).data("item-price") !== "undefined" && $(this).data("item-price"))
            summ +=
              $(this).data("item-price") *
              $(this)
                .find("#QUANTITY_INPUT_" + $(this).attr("id"))
                .val();
        });
      }
      if (!$(".catalog_back").length)
        $(".bx_ordercart_order_pay_center").prepend(
          '<a href="' +
            arAsproOptions["PAGES"]["CATALOG_PAGE_URL"] +
            '" class="catalog_back btn btn-default btn-lg white grey">' +
            BX.message("BASKET_CONTINUE_BUTTON") +
            "</a>"
        );
    }

    if (arAsproOptions["THEME"]["SHOW_ONECLICKBUY_ON_BASKET_PAGE"] == "Y")
      $(".basket-coupon-section").addClass("smallest");

    if (typeof BX.Sale !== "undefined") {
      if (typeof BX.Sale.BasketComponent !== "undefined" && typeof BX.Sale.BasketComponent.result !== "undefined")
        summ = BX.Sale.BasketComponent.result.allSum;
    }

    if (arAsproOptions["PRICES"]["MIN_PRICE"]) {
      if (arAsproOptions["PRICES"]["MIN_PRICE"] > summ) {
        var svgMinPrice =
          '<i class="svg  svg-inline-price colored_theme_svg fill-theme-svg" aria-hidden="true"><svg id="Group_278_copy" data-name="Group 278 copy" xmlns="http://www.w3.org/2000/svg" width="38" height="38" viewBox="0 0 38 38"><path id="Ellipse_305_copy_2" data-name="Ellipse 305 copy 2" class="clswm-1" d="M1851,561a19,19,0,1,1,19-19A19,19,0,0,1,1851,561Zm0-36a17,17,0,1,0,17,17A17,17,0,0,0,1851,525Zm3.97,10.375-0.03.266c-0.01.062-.02,0.127-0.03,0.188l-0.94,7.515h0a2.988,2.988,0,0,1-5.94,0H1848l-0.91-7.525c-0.01-.041-0.01-0.086-0.02-0.128l-0.04-.316h0.01c-0.01-.125-0.04-0.246-0.04-0.375a4,4,0,0,1,8,0c0,0.129-.03.25-0.04,0.375h0.01ZM1851,533a2,2,0,0,0-2,2,1.723,1.723,0,0,0,.06.456L1850,543a1,1,0,0,0,2,0l0.94-7.544A1.723,1.723,0,0,0,1853,535,2,2,0,0,0,1851,533Zm0,14a3,3,0,1,1-3,3A3,3,0,0,1,1851,547Zm0,4a1,1,0,1,0-1-1A1,1,0,0,0,1851,551Z" transform="translate(-1832 -523)"></path>  <path class="clswm-2 op-cls" style="opacity: 0.1" d="M1853,543l-1,1h-2l-1-1-1-8,1-2,1-1h2l1,1,1,2Zm-1,5,1,1v2l-1,1h-2l-1-1v-2l1-1h2Z" transform="translate(-1832 -523)"></path></svg></i>';
        if ($(".oneclickbuy.fast_order").length) $(".oneclickbuy.fast_order").remove();

        if ($(".basket-checkout-container").length) {
          if (!$(".icon_error_wrapper").length) {
            $(".basket-checkout-block.basket-checkout-block-btn").html(
              '<div class="icon_error_wrapper"><div class="icon_error_block">' +
                svgMinPrice +
                BX.message("MIN_ORDER_PRICE_TEXT").replace(
                  "#PRICE#",
                  jsPriceFormat(arAsproOptions["PRICES"]["MIN_PRICE"])
                ) +
                "</div></div>"
            );
          }
        } else {
          if (!$(".icon_error_wrapper").length && typeof jsPriceFormat !== "undefined") {
            $(".bx_ordercart_order_pay_center").prepend(
              '<div class="icon_error_wrapper"><div class="icon_error_block">' +
                svgMinPrice +
                BX.message("MIN_ORDER_PRICE_TEXT").replace(
                  "#PRICE#",
                  jsPriceFormat(arAsproOptions["PRICES"]["MIN_PRICE"])
                ) +
                "</div></div>"
            );
          }
          if ($(".bx_ordercart_order_pay .checkout").length) $(".bx_ordercart_order_pay .checkout").remove();
        }
      } else {
        if ($(".icon_error_wrapper").length) $(".icon_error_wrapper").remove();

        if ($(".basket-checkout-container").length) {
          if (
            !$(".oneclickbuy.fast_order").length &&
            arAsproOptions["THEME"]["SHOW_ONECLICKBUY_ON_BASKET_PAGE"] == "Y" &&
            !$(".basket-btn-checkout.disabled").length
          )
            $(".basket-checkout-section-inner").append(
              '<div class="fastorder pl pl--20"><span class="oneclickbuy btn btn-lg fast_order btn-transparent-border-color" onclick="oneClickBuyBasket()">' +
                BX.message("BASKET_QUICK_ORDER_BUTTON") +
                "</span></div>"
            );
        } else {
          if ($(".bx_ordercart_order_pay .checkout").length)
            $(".bx_ordercart .bx_ordercart_order_pay .checkout").css("opacity", "1");
          else
            $(".bx_ordercart_order_pay_center").append(
              '<a href="javascript:void(0)" onclick="checkOut();" class="checkout" style="opacity: 1;">' +
                BX.message("BASKET_ORDER_BUTTON") +
                "</a>"
            );
          if (!$(".oneclickbuy.fast_order").length && arAsproOptions["THEME"]["SHOW_ONECLICKBUY_ON_BASKET_PAGE"] == "Y")
            $(".bx_ordercart_order_pay_center").append(
              '<span class="oneclickbuy btn btn-lg fast_order btn-transparent-border-color" onclick="oneClickBuyBasket()">' +
                BX.message("BASKET_QUICK_ORDER_BUTTON") +
                "</span>"
            );
        }
      }
    } else {
      if ($(".basket-checkout-container").length) {
        if (
          !$(".oneclickbuy.fast_order").length &&
          arAsproOptions["THEME"]["SHOW_ONECLICKBUY_ON_BASKET_PAGE"] == "Y" &&
          !$(".basket-btn-checkout.disabled").length
        )
          $(".basket-checkout-section-inner").append(
            '<div class="fastorder"><span class="oneclickbuy btn btn-lg fast_order btn-transparent-border-color" onclick="oneClickBuyBasket()">' +
              BX.message("BASKET_QUICK_ORDER_BUTTON") +
              "</span></div>"
          );
      } else {
        $(".bx_ordercart .bx_ordercart_order_pay .checkout").css("opacity", "1");
        if (!$(".oneclickbuy.fast_order").length && arAsproOptions["THEME"]["SHOW_ONECLICKBUY_ON_BASKET_PAGE"] == "Y")
          $(".bx_ordercart_order_pay_center").append(
            '<span class="oneclickbuy btn btn-lg fast_order btn-transparent-border-color" onclick="oneClickBuyBasket()">' +
              BX.message("BASKET_QUICK_ORDER_BUTTON") +
              "</span>"
          );
      }
    }

    showBasketHeadingBtn();

    $("#basket-root .basket-checkout-container .basket-checkout-section .basket-checkout-block .basket-btn-checkout");
    $("#basket-root .basket-checkout-container").addClass("visible");
  }
}

function showBasketHeadingBtn() {
  if (
    BX.Sale &&
    BX.Sale.BasketComponent &&
    "items" in BX.Sale.BasketComponent &&
    "result" in BX.Sale.BasketComponent &&
    BX.Sale.BasketComponent.result.BASKET_ITEMS_COUNT
  ) {
    if (document.querySelector(".page-top h1")) {
      var topicHeading = document.querySelector(".page-top .topic__heading");

      if (topicHeading) {
        BX.addClass(topicHeading, "flexbox--wrap-nowrap");

        if (arAsproOptions["THEME"]["SHOW_DOWNLOAD_BASKET"] === "Y") {
          if (!document.querySelector(".btn_basket_heading--download")) {
            var btnDownloadBasket = BX.create({
              tag: "div",
              attrs: {
                class: "heading-icons flexbox--align-self-center",
              },
              events: {
                click: BX.proxy(function (e) {
                  if (!e) {
                    e = window.event;
                  }

                  BX.PreventDefault(e);

                  var button = e.target.querySelector(".btn_basket_heading");
                  if (button) {
                    if (BX.hasClass(button, "loadings")) {
                      return;
                    }

                    BX.addClass(button, "loadings");
                    setTimeout(function () {
                      BX.removeClass(button, "loadings");
                    }, 2000);
                  }

                  location.href =
                    arAsproOptions["SITE_DIR"] + "ajax/download_basket.php?params[type]=" +
                    arAsproOptions["THEME"]["BASKET_FILE_DOWNLOAD_TEMPLATE"];
                }, this),
              },
              html:
                '<div class="item-action item-action--horizontal fill-theme-hover hover-block"><div class="hover-block__item"><div class="btn-heading btn_basket_heading btn_basket_heading--download item-action__inner item-action__inner--sm stroke-dark-light btn_heading--with_title1" title="' +
                arAsproOptions["THEME"]["EXPRESSION_FOR_DOWNLOAD_BASKET"] +
                '" data-event="jqm" data-param-form_id="share_basket" data-name="share_basket"><i class="svg wrapper"><svg class="svg-file-download" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2 18H18" stroke="#B8B8B9" stroke-width="2" stroke-linecap="round"/><path d="M10 2V12M10 12L14 9M10 12L6 9" stroke="#B8B8B9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></i>' +
                "</div></div></div>",
            });
            BX.append(btnDownloadBasket, topicHeading);
          }
        }

        if (arAsproOptions["THEME"]["SHOW_BASKET_PRINT"] === "Y") {
          if (!document.querySelector(".btn_basket_heading--print")) {
            var btnPrintBasket = BX.create({
              tag: "div",
              attrs: {
                class: "heading-icons flexbox--align-self-center",
              },
              html:
                '<div class="item-action item-action--horizontal hover-block"><div class="hover-block__item"><div class="print-link pointer btn-heading btn_basket_heading item-action__inner item-action__inner--sm fill-dark-light btn_heading--with_title1 btn_basket_heading--print" title="' +
                arAsproOptions["THEME"]["EXPRESSION_FOR_PRINT_PAGE"] +
                '"><i class="svg wrapper"><svg class="svg-print" width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M6 2V4H12V2H6ZM14 4C16.2091 4 18 5.79086 18 8V11C18 13.2091 16.2091 15 14 15V16C14 17.1046 13.1046 18 12 18H6C4.89543 18 4 17.1046 4 16V15C1.79086 15 0 13.2091 0 11V8C0 5.79086 1.79086 4 4 4V2C4 0.895431 4.89543 0 6 0H12C13.1046 0 14 0.89543 14 2V4ZM4 13C2.89543 13 2 12.1046 2 11V8C2 6.89543 2.89543 6 4 6H14C15.1046 6 16 6.89543 16 8V11C16 12.1046 15.1046 13 14 13V10C14 9.44772 13.5523 9 13 9H5C4.44772 9 4 9.44772 4 10V13ZM12 16H6V11H12V16Z" fill="#B8B8B9"/></svg></i>' +
                "</div></div></div>",
            });
            BX.append(btnPrintBasket, topicHeading);
          }
        }

        if (arAsproOptions["THEME"]["SHOW_SHARE_BASKET"] === "Y") {
          if (!document.querySelector(".btn_basket_heading--share")) {
            var btnShareBasket = BX.create({
              tag: "div",
              attrs: {
                class: "heading-icons flexbox--align-self-center",
              },
              html:
                '<div class="item-action item-action--horizontal hover-block"><div class="hover-block__item"><div class="btn-heading btn_basket_heading item-action__inner item-action__inner--sm stroke-dark-light basket-checkout-block btn_basket_heading--share animate-load  btn_heading--with_title1" title="' +
                arAsproOptions["THEME"]["EXPRESSION_FOR_SHARE_BASKET"] +
                '" data-event="jqm" data-param-form_id="share_basket" data-name="share_basket"><i class="svg wrapper"><svg class="svg-share" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2 10V14C2 16.2091 3.79086 18 6 18H14C16.2091 18 18 16.2091 18 14V10" stroke="#B8B8B9" stroke-width="2" stroke-linecap="round"/><path d="M10 12V2M10 2L14 5M10 2L6 5" stroke="#B8B8B9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></i>' +
                "</div></div></div>",
            });

            BX.append(btnShareBasket, topicHeading);
          }
        }

        var eventdata = { parent: topicHeading };
        BX.onCustomEvent("onShowBasketHeadingBtn", [eventdata]);
      }
    }
  } else {
    BX.remove(document.querySelector(".btn_basket_heading--download"));
    BX.remove(document.querySelector(".btn_basket_heading--print"));
    BX.remove(document.querySelector(".btn_basket_heading--share"));
  }
}

readyDOM(function () {
  basketAction();
});
