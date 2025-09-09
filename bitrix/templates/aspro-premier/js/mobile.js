BX.Aspro.Utils.readyDOM(function () {
  //  --- Bind mobile menu  ---
  let $mobileMenu = $("#mobilemenu");
  let $mobileMenuNlo;
  if ($mobileMenu.length) {
    $mobileMenu.isOpen = $mobileMenu.hasClass("show");
    $mobileMenu.isLeftSide = $("body").hasClass("mmenu_leftside");
    $mobileMenuNlo = $mobileMenu.find("[data-nlo]");

    BX.bindDelegate(document, 'click', {class: 'js-burger'}, function () {
      SwipeMobileMenu();
      CloseMobilePhone();
    });

    BX.bindDelegate(document, 'click', {class: 'mobilemenu__close'}, function() {
      CloseMobileMenu();
      $(".mobilemenu__menu-item").removeClass("mobilemenu__menu-item--expanded");
    });

    $(document).on("click", ".mobilemenu__menu .toggle_block", function (e) {
      e.stopPropagation();

      var $this = $(this);
      var $item = $this.closest(".mobilemenu__menu-item");

      if ($item.hasClass("mobilemenu__menu-item--parent")) {
        e.preventDefault();

        $item.addClass("mobilemenu__menu-item--expanded");
        MoveMobileMenuWrapNext();
      }
    });

    BX.bindDelegate(document, 'click', {class: 'mobilemenu__menu-item-back'}, function() {
      const nodeItemExpanded = this.closest('.mobilemenu__menu-item--expanded');
      MoveMobileMenuWrapPrev();

      if (nodeItemExpanded) {
        setTimeout(function () {
          nodeItemExpanded.classList.remove("mobilemenu__menu-item--expanded");
        }, 400);
      }
    });

    $(document).on("click", ".mobilemenu__menu a", function (e) {
      var $this = $(this);
      var $item = $this.closest(".mobilemenu__menu-item");

      const href = $this.attr("href");
      if (typeof href !== "undefined") {
        if (href.length) {
          window.location.href = href;
          return;
        }

        if ($item.hasClass("mobilemenu__menu-item--parent")) {
          e.preventDefault();

          $item.addClass("mobilemenu__menu-item--expanded");
          MoveMobileMenuWrapNext();

          return;
        }

        if ($item.hasClass("mobilemenu__menu-item--title")) {
          e.preventDefault();

          return;
        }
      }

      CloseMobileMenu();
    });

    if ($mobileMenu.isLeftSide) {
      $mobileMenu.parent().append('<div class="mobilemenu__overlay"></div>');
      var $mobileMenuOverlay = $(".mobilemenu__overlay");

      $mobileMenuOverlay.click(function () {
        if ($mobileMenu.isOpen) {
          CloseMobileMenu();
        }
      });
    } else {
      $(document).on("click", "#mobileheader", function (e) {
        if (
          !$(e.target).closest("#mobilemenu").length &&
          !$(e.target).closest(".burger").length &&
          $mobileMenu.isOpen
        ) {
          CloseMobileMenu();
        }
      });
    }

    $(document).on('click', '.mobilemenu__menu--regions .menu_autocomplete .clean_icon', function (e) {
      $(this).closest('.wrapper').find('input[type=text]').val('').trigger('change');
      $(this).hide();
    });

    $(document).on('keyup change paste', '.mobilemenu__menu--regions .menu_autocomplete input[type=text]', function (e) {
      let $btn = $(this).closest('.wrapper').find('.clean_icon');

      if ($(this).val().length) {
        $btn.show();
      }
      else {
        $btn.hide();

        // hide finded cities
        $(this).closest('.dropdown').find('.mobile-cities').show().siblings().hide().empty();
      }
    });

		$(document).on('click', '.mobilemenu__menu-item--city a', function(e) {
			e.preventDefault();

			var _this = $(this);

			let regionId = _this.data('id');
      if (regionId) {
				setCookieOnDomains('current_region', regionId);

				let locationId = _this.data('locid');
				if (locationId) {
					setCookieOnDomains('current_location', locationId);
				}
				else {
					setCookieOnDomains('current_location', '', {expires: -1});
				}
			}

			location.href = _this.attr("href");
		});

    OpenMobileMenu = function () {
      if (!$mobileMenu.isOpen) {
        // hide styleswitcher
        if ($(".style-switcher").hasClass("active")) {
          $(".style-switcher .switch").trigger("click");
        }
        $(".style-switcher .switch").hide();
        $(".style-switcher .switch_presets").hide();

        if ($mobileMenu.isLeftSide) {
          setTimeout(function () {
            // hide body scroll
            $("body").addClass("overflow-block");

            // blur body
            $("#mobileheader").addClass("filter-none");
            $("#mobilemenu").addClass("filter-none");
            $("body").addClass("jqm-initied");

            // show overlay
            $mobileMenuOverlay.fadeIn("fast");
          }, 100);
        } else {
          // hide body scroll
          $("body").addClass("overflow-block");

          // set menu top = bottom of header
          $mobileMenu.css({
            top: +($("#mobileheader")[0].getBoundingClientRect().top + $("#mobileheader").height()) + "px",
          });

          // change burger icon
          // $('#mobileheader .burger').addClass('c');
        }

        // show menu
        $mobileMenu.addClass("show");
        $mobileMenu.isOpen = true;

        var $inner = $mobileMenu.find(".mobilemenu__inner");
        var params = $inner.data("params");
        if (typeof params === "undefined") {
          params = {
            depth: 0,
            scroll: {},
            height: {},
          };
        }
        $inner.data("params", params);

        if ($mobileMenuNlo.length) {
          if (!$mobileMenuNlo.hasClass("nlo-loadings")) {
            $mobileMenuNlo.addClass("nlo-loadings");
            setTimeout(function () {
              $.ajax({
                data: { nlo: $mobileMenuNlo.attr("data-nlo") },
                error: function () {
                  $mobileMenuNlo.removeClass("nlo-loadings");
                },
                complete: function (jqXHR, textStatus) {
                  if (textStatus === "success" || jqXHR.status == 404) {
                    var ob = BX.processHTML($.trim(jqXHR.responseText));
                    BX.ajax.processScripts(ob.SCRIPT);
                    $mobileMenuNlo.replaceWith(ob.HTML);
                  }
                },
              });
            }, 300);
          }
        }
      }
    };

    CloseMobileMenu = function () {
      if ($mobileMenu.isOpen) {
        // hide menu
        $mobileMenu.removeClass("show");
        $mobileMenu.isOpen = false;

        $mobileMenu.find(".mobilemenu__menu-item--expanded").removeClass("mobilemenu__menu-item--expanded");

        // show styleswitcher
        $(".style-switcher .switch").show();
        $(".style-switcher .switch_presets").show();

        if ($mobileMenu.isLeftSide) {
          setTimeout(function () {
            // hide overlay
            $mobileMenuOverlay.fadeOut("fast");

            // show body scroll
            $("body").removeClass("overflow-block");

            // unblur body
            $("body").removeClass("jqm-initied");
            $("#mobilemenu").removeClass("filter-none");
            $("#mobileheader").removeClass("filter-none");
          }, 100);
        } else {
          // change burger icon
          // $('#mobileheader .burger').removeClass('c');

          // show body scroll
          $("body").removeClass("overflow-block");
        }

        setTimeout(function () {
          var $scroller = $mobileMenu.find(".mobilemenu");
          var $inner = $mobileMenu.find(".mobilemenu__inner");
          var params = $inner.data("params");
          params.depth = 0;
          $inner.data("params", params).attr("style", "");
          $mobileMenu.scrollTop(0);
          $scroller.css("height", "");
        }, 400);
      }
    };

    SwipeMobileMenu = function () {
      if ($mobileMenu.isOpen) {
        CloseMobileMenu();
      } else {
        OpenMobileMenu();
      }
    };

    CheckMobileMenu = function () {
      CloseMobileMenu();
    };

    function MoveMobileMenuWrapNext() {
      var $scroller = $mobileMenu.find(".mobilemenu");
      var $inner = $mobileMenu.find(".mobilemenu__inner");
      if ($inner.length) {
        var params = $inner.data("params");
        var $dropdownNext = $mobileMenu
          .find(".mobilemenu__menu-item--expanded>.mobilemenu__menu-dropdown")
          .eq(params.depth);
        if ($dropdownNext.length) {
          var bMobileRegions = $dropdownNext.closest('.mobilemenu__menu--regions').length;
          if (bMobileRegions) {
            var $fixedCities = $dropdownNext.find('.menu-item-fixed');
          }

          // save scroll position
          params.scroll[params.depth] = parseInt($mobileMenu.scrollTop());

          // height while move animating
          params.height[params.depth + 1] = Math.max(
            $dropdownNext.height(),
            !params.depth
              ? $inner.height()
              : $mobileMenu
                  .find(".mobilemenu__menu-item--expanded>.mobilemenu__menu-dropdown")
                  .eq(params.depth - 1)
                  .height()
          );
          $scroller.css("height", params.height[params.depth + 1] + "px");

          // inc depth
          ++params.depth;

          // translateX for move
          $inner.css("transform", "translateX(" + -100 * params.depth + "%)");

          // scroll to top
          setTimeout(function () {
            $mobileMenu.animate({ scrollTop: 0 }, 200);
          }, 100);

          if (bMobileRegions) {
            $fixedCities.css('height', ($mobileMenu.height() - $fixedCities.position().top) + 'px');
          }

          // height on enimating end
          var h = $dropdownNext.outerHeight();
					setTimeout(function () {
						if (h) {
							$scroller.css("height", h + "px");
						} else {
							$scroller.css("height", "");
						}

						if (bMobileRegions) {
							setTimeout(function () {
								// show cities scroll
								$fixedCities.css('overflow', '');
							}, 200);

							initMobileRegions();
						}
					}, 200);
        }

        $inner.data("params", params);
      }
    }

    function MoveMobileMenuWrapPrev() {
      var $scroller = $mobileMenu.find(".mobilemenu");
      var $inner = $mobileMenu.find(".mobilemenu__inner");
      if ($inner.length) {
        var params = $inner.data("params");
        if (params.depth > 0) {
          var $dropdown = $mobileMenu
            .find(".mobilemenu__menu-item--expanded>.mobilemenu__menu-dropdown")
            .eq(params.depth - 1);
          if ($dropdown.length) {
            // height while move animating
            $scroller.css("height", params.height[params.depth] + "px");

            // dec depth
            --params.depth;

            // translateX for move
            $inner.css("transform", "translateX(" + -100 * params.depth + "%)");

            // restore scroll position
            setTimeout(function () {
              $mobileMenu.animate({ scrollTop: params.scroll[params.depth] }, 200);
            }, 100);

            if ($dropdown.closest('.mobilemenu__menu--regions').length) {
              // hide cities scroll
              $dropdown.find('.menu-item-fixed').css('overflow', 'hidden');

              // scroll cities to top
              setTimeout(function () {
                $dropdown.find('.menu-item-fixed').animate({ scrollTop: 0 }, 200);
              }, 100);
            }

            // height on enimating end
            var h = !params.depth
              ? false
              : $mobileMenu
                  .find(".mobilemenu__menu-item--expanded>.mobilemenu__menu-dropdown")
                  .eq(params.depth - 1)
                  .outerHeight();
            setTimeout(function () {
              if (h) {
                $scroller.css("height", h + "px");
              } else {
                $scroller.css("height", "");
              }
            }, 200);
          }
        }

        $inner.data("params", params);
      }
    }

    function initMobileRegions() {
      if (!initMobileRegions.inited) {
        initMobileRegions.inited = true;

        BX.loadExt(
          [
            'aspro_set_cookie_on_domains',
            'aspro_ui'
          ]
        ).then(
          () => {
            function getMainCities() {
              let componentAction = 'getMainCities';
              let componentName = 'aspro:regionality.list.premier';
              let sessid = BX.message('bitrix_sessid');
              let lang = BX.message('LANGUAGE_ID');
              let siteId = BX.message('SITE_ID');
              let url = location.pathname + location.search;
              let lastId = getMainCities.lastId;
              let $loadings = $('.mobilemenu__menu--regions .dropdown .loadings').closest('li');

              BX.ajax({
                url: '/bitrix/services/main/ajax.php?mode=ajax&c=' + encodeURIComponent(componentName) +'&action=' + componentAction + '&sessid=' + sessid + '&SITE_ID=' + siteId + '&siteId=' + siteId + '&url=' + encodeURIComponent(url) + '&lastId=' + lastId + '&lang=' + lang,
                method: 'POST',
                async: true,
                processData: true,
                scriptsRunFirst: true,
                emulateOnload: true,
                start: true,
                cache: false,
                dataType: 'json',
                onsuccess: function(response){
                  if (
                    typeof response === 'object' &&
                    response &&
                    typeof response.data === 'object' &&
                    response.data
                  ) {
                    if (typeof response.data.lastId !== 'undefined') {
                      getMainCities.lastId = response.data.lastId;
                    }

                    if (
                      response.data.cities &&
                      Object.values(response.data.cities).length
                    ) {
                      let itemsHtml = '';

                      for (let i in response.data.cities) {
                        let item = response.data.cities[i];
                        let bCurrent = item.CURRENT == 1;

                        itemsHtml += `
                          <li class="mobilemenu__menu-item mobilemenu__menu-item--city main-city` + (bCurrent ? ' mobilemenu__menu-item--selected stroke-dark-light-block stroke-dark-parent-all' : '') + `">
                            <div class="link-wrapper bg-opacity-theme-parent-hover fill-theme-parent-all">
                              <a href="${item.URL}" rel="nofollow" data-id="${item.ID}" data-locid="${(item.LOCATION_ID ? item.LOCATION_ID : '')}" class="dark_link">
                                <span class="line-block line-block--gap line-block--justify-between line-block--align-flex-start">
                                  <span class="line-block__item">
                                    <span class="font_15">${item.NAME}</span>
                                    ${(item.PATH ? `<div class="secondary-color font_13">${item.PATH}</div>` : '')}
                                  </span>
                                  ${
                                    bCurrent
                                    ? `<span class="line-block__item">
                                        <i class="svg inline icon-block__icon icon-block__icon--sm stroke-dark-target inline mt mt--6" aria-hidden="true">
                                          <svg width="10" height="7">
                                            <use xlink:href="${arAsproOptions.SITE_TEMPLATE_PATH}/images/svg/form_icons.svg#checkmark"></use>
                                          </svg>
                                        </i>
                                      </span>`
                                    : ''
                                  }
                                </span>
                              </a>
                            </div>
                          </li>
                        `;
                      }

                      $(itemsHtml).insertBefore($loadings);

                      if (response.data.more) {
                        getMainCities.observer.observe($loadings[0]);
                      }
                      else {
                        $loadings.remove();
                      }
                    }
                  }
                },
                onfailure: function(){
                  $loadings.remove();
                }
              });
            }

            $("#mobile-region-search").autocomplete({
              minLength: 2,
              appendTo : $('.mobilemenu__menu--regions .dropdown .mobile-cities').closest('.menu-item-fixed'),
              source: function(request, callback){
                let componentAction = 'searchCities';
                let componentName = 'aspro:regionality.list.premier';
                let sessid = BX.message('bitrix_sessid');
                let lang = BX.message('LANGUAGE_ID');
                let siteId = BX.message('SITE_ID');
                let url = location.pathname + location.search;

                BX.ajax({
                  url: '/bitrix/services/main/ajax.php?mode=ajax&c=' + encodeURIComponent(componentName) +'&action=' + componentAction + '&sessid=' + sessid + '&SITE_ID=' + siteId + '&siteId=' + siteId + '&url=' + encodeURIComponent(url) + '&term=' + encodeURIComponent(request.term) + '&lang=' + lang,
                  method: 'POST',
                  async: true,
                  processData: true,
                  scriptsRunFirst: true,
                  emulateOnload: true,
                  start: true,
                  cache: false,
                  dataType: 'json',
                  onsuccess: function(response){
                    if (
                      typeof response === 'object' &&
                      response &&
                      typeof response.data === 'object' &&
                      response.data
                    ) {
                      let cities = Object.values(response.data.cities);
                      $("#mobile-region-search").data('cities', cities);

                      if (cities.length) {
                        callback(response.data.cities);
                      }
                      else {
                        $('.mobilemenu__menu--regions .dropdown .mobile-cities').hide().siblings().empty().show();
                      }
                    }
                  },
                  onfailure: function(){
                  }
                });
              },
              select: function(event, ui) {
                let regionId = ui.item.ID;
                if (regionId) {
                  setCookieOnDomains('current_region', regionId);

                  let locationId = ui.item.LOCATION_ID;
                  if (locationId) {
                    setCookieOnDomains('current_location', locationId);
                  }
                  else {
                    setCookieOnDomains('current_location', '', {expires: -1});
                  }
                }

                $('#mobile-region-search').val(ui.item.label);

                return false;
              },
              focus: function(event, ui) {
                // !!!hack do not remove
                setTimeout(function() {
                  $("#mobile-region-search").val(ui.item.NAME);

                  // highlight
                  let cities = $("#mobile-region-search").data('cities');
                  if (typeof cities === 'object' && cities) {
                    cities.every((item, i) => {
                      if (item.NAME == ui.item.NAME) {
                        $('.mobilemenu__menu--regions .ui-autocomplete .mobilemenu__menu-item').eq(i).addClass('selected').siblings().removeClass('selected');

                        return false;
                      }

                      return true;
                    });
                  }
                }, 0);
              },
              open: function(event, ui) {
                $('.mobilemenu__menu--regions .dropdown .mobile-cities').hide().siblings().show();
              },
              close: function(event, ui) {
                // do not hide finded citties! Hide it only on empty phrase!
                $('.mobilemenu__menu--regions .dropdown .mobile-cities').siblings().show();
              }
            }).data('ui-autocomplete')._renderItem = function(ul, item){
              let html = `
                <li class="mobilemenu__menu-item mobilemenu__menu-item--city">
                  <div class="link-wrapper bg-opacity-theme-parent-hover fill-theme-parent-all">
                    <a href="` + item.URL + `" rel="nofollow" data-id="` + item.ID + `" data-locid="` + (item.LOCATION_ID ? item.LOCATION_ID : '') + `" class="dark_link"><span class="font_15">` + item.NAME + `</span>` + (item.PATH ? '<div class="secondary-color font_13">' + item.PATH + '</div>' : '') + `</a>
                  </div>
                </li>
              `;

              return $(html).appendTo(ul);
            }

            if ($('.mobilemenu__menu--regions .dropdown .loadings').length) {
              getMainCities.lastId = 0;
              getMainCities.observer = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                  if (entry.isIntersecting) {
                    getMainCities.observer.unobserve(entry.target);
                    getMainCities();
                  }
                })
              }, {
                root: null,
                rootMargin: '0px',
                threshold: 0.5,
              });

              getMainCities();
            }
          }
        );
      }
    }
  }
  //  --- END Bind mobile menu  ---

  //  --- Bind mobile phone ---
  if ($("#mobilephones").length) {
    $(document).on("click", ".mobileheader .phones__inner .icon-block__only-icon", function (e) {
      e.stopPropagation();
      SwipeMobilePhone();
    });

    $(document).on("click", ".mobilephones__menu-item a,.mobilephones__close", function (e) {
      e.stopPropagation();
      CloseMobilePhone();
    });
  }

  SwipeMobilePhone = function () {
    if ($("#mobilephones.show").length) {
      CloseMobilePhone();
    } else {
      OpenMobilePhone();
    }
  };

  OpenMobilePhone = function () {
    if (!$("#mobilephones.show").length) {
      CloseMobileMenu();

      // show overlay
      $('<div class="jqmOverlay mobp"></div>').appendTo("body");

      // blur body
      $("#mobileheader").addClass("filter-none");
      $("body").addClass("jqm-initied");

      // toggle phones
      setTimeout(function () {
        $("#mobilephones").slideDown("fast", function () {
          $("#mobilephones").addClass("show");
        });
      }, 100);
    }
  };

  CloseMobilePhone = function () {
    if ($("#mobilephones.show").length) {
      // toggle phones
      setTimeout(function () {
        $("#mobilephones").slideUp("fast", function () {
          $("#mobilephones").removeClass("show");

          // unblur body
          $("body").removeClass("jqm-initied");
          $("#mobileheader").removeClass("filter-none");

          // hide overlay
          $(".jqmOverlay.mobp").remove();
        });
      }, 100);
    }
  };

  checkMobilePhone = function () {
    CloseMobilePhone();
  };
  //  --- END Bind mobile phone ---

  /*  --- Bind mobile filter  --- */
  var $mobilefilter = $("#mobilefilter");
  var $mobiledMenu = $("#mobilemenu");
  if ($mobilefilter.length) {
    $mobilefilter.isOpen = $mobiledMenu.hasClass("show");
    $mobilefilter.isAppendLeft = false;
    $mobilefilter.isWrapFilter = false;
    $mobilefilter.isHorizontalOrCompact = $(".filter_horizontal").length || $(".bx_filter_vertical.compact").length;
    $mobilefilter.close = '<i class="svg svg-close close-icons"></i>';

    $(document).on("click", ".bx-filter-title", function () {
      OpenMobileFilter();
    });

    $(document).on("click", "#mobilefilter .svg-close.close-icons", function () {
      CloseMobileFilter();
    });

    $(document).on("click", ".bx_filter_select_block", function (e) {
      var bx_filter_select_container = $(e.target).parents(".bx_filter_select_container");
      if (bx_filter_select_container.length) {
        var prop_id = bx_filter_select_container.closest(".bx_filter_parameters_box").attr("data-property_id");
        if ($("#smartFilterDropDown" + prop_id).length) {
          $("#smartFilterDropDown" + prop_id).css({
            "max-width": bx_filter_select_container.width(),
            "z-index": "3020",
          });
        }
      }
    });

    $(document).on("click", ".bx_filter_search_button", function (e) {
      // if ($(e.target).hasClass("bx_filter_search_button")) {
        CloseMobileFilter();
      // }
    });

    $(document).on("mouseup", ".bx_filter_parameters_box_title", function (e) {
      $("[id^='smartFilterDropDown']").hide();
      if ($(e.target).hasClass("close-icons")) {
        CloseMobileFilter();
      }
    });

    $mobilefilter.parent().append('<div id="mobilefilter-overlay"></div>');
    var $mobilefilterOverlay = $("#mobilefilter-overlay");

    $mobilefilterOverlay.click(function () {
      if ($mobilefilter.isOpen) {
        CloseMobileFilter();
        //e.stopPropagation();
      }
    });

    mobileFilterNum = function (num, def) {
      if (def) {
        $(".bx_filter_search_button").val(num);
      } else {
        var str = "";
        var $prosLeng = $(".bx_filter_parameters_box > span");

        str +=
          $prosLeng.data("f") +
          " " +
          num
          // " " +
          // declOfNumFilter(num, [$prosLeng.data("fi"), $prosLeng.data("fr"), $prosLeng.data("frm")]);
        $(".bx_filter_search_button").val(str);
      }
    };

    declOfNumFilter = function (number, titles) {
      cases = [2, 0, 1, 1, 1, 2];
      return titles[number % 100 > 4 && number % 100 < 20 ? 2 : cases[number % 10 < 5 ? number % 10 : 5]];
    };

    OpenMobileFilter = function () {
      if (!$mobilefilter.isOpen) {
        $("body").addClass("jqm-initied wf");

        $(".bx_filter_vertical .slide-block__head.filter_title").removeClass("closed");

        $(".bx_filter_vertical .slide-block__head.filter_title + .slide-block__body").show();

        if (!$mobilefilter.isAppendLeft) {
          if (!$mobilefilter.isWrapFilter) {
            $(".bx_filter").wrap("<div id='wrapInlineFilter'></div>");
            $mobilefilter.isWrapFilter = true;
          }
          $(".bx_filter").appendTo($("#mobilefilter"));
          var helper = $("#filter-helper");
          if (helper.length) {
            helper.prependTo($("#mobilefilter .bx_filter_parameters"));
          }
          $mobilefilter.isAppendLeft = true;
        }
        if (typeof checkFilterLandgings === "function") {
          checkFilterLandgings();
        }

        $("#mobilefilter .bx_filter_parameters").addClass("mobile-scroll scrollbar");

        $(".bx_filter_button_box.ajax-btns").addClass("colored_theme_bg");
        $(".bx_filter_button_box.ajax-btns .filter-bnt-wrapper").removeClass("hidden");

        // show overlay
        setTimeout(function () {
          $mobilefilterOverlay.fadeIn("fast");
        }, 100);

        // fix body
        $("body").css({ overflow: "hidden", height: "100vh" });

        // show mobile filter
        $mobilefilter.addClass("show");
        $mobilefilter.find(".bx_filter").css({ display: "block" });
        $mobilefilter.isOpen = true;

        $("#mobilefilter .bx_filter_button_box.btns.ajax-btns").removeClass("hidden");

        var init = $mobilefilter.data("init");
        if (typeof init === "undefined") {
          $mobilefilter.scroll(function () {
            $(".bx_filter_section .bx_filter_select_container").each(function () {
              var prop_id = $(this).closest(".bx_filter_parameters_box").attr("data-property_id");
              if ($("#smartFilterDropDown" + prop_id).length) {
                $("#smartFilterDropDown" + prop_id).hide();
              }
            });
          });

          $mobilefilter.data("init", "Y");
        }
         BX.onCustomEvent('showVisibleProps');
      }
    };

    CloseMobileFilter = function (append) {
      $mobilefilter.find(".bx_filter_parameters").removeClass("scrollbar");

      $("body").removeClass("jqm-initied wf");

      $(".bx_filter:not(.n-ajax) .bx_filter_button_box.ajax-btns .filter-bnt-wrapper").addClass("hidden");

      if ($mobilefilter.isOpen) {
        // scroll to top
        $mobilefilter.find(".bx_filter_parameters").scrollTop(0);

        // unfix body
        $("body").css({ overflow: "", height: "" });

        // hide overlay
        setTimeout(function () {
          $mobilefilterOverlay.fadeOut("fast");
        }, 100);

        // hide mobile filter
        $mobilefilter.removeClass("show");
        $mobilefilter.isOpen = false;
      }

      if (append && $mobilefilter.isAppendLeft) {
        $mobilefilter.find('.bx_filter_parameters_box_title:not(.no-html-close)').removeClass("opened");
        $mobilefilter.find('.bx_filter_block.dropdown-menu-wrapper').hide();

        $(".bx_filter").appendTo($("#wrapInlineFilter")).show();
        var helper = $("#filter-helper");
        if (helper.length) {
          helper.appendTo($("#filter-helper-wrapper"));
        }
        $mobilefilter.isAppendLeft = false;
        $mobilefilter.removeData("init");
      }
    };

    checkMobileFilter = function () {
      if (
        (!window.matchMedia("(max-width: 991px)").matches && !$mobilefilter.isHorizontalOrCompact) ||
        (!window.matchMedia("(max-width: 767px)").matches && $mobilefilter.isHorizontalOrCompact)
      ) {
        CloseMobileFilter(true);
      }
    };
  }
  /*  --- END Bind mobile filter  --- */
});
