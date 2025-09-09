appAspro.headerMenu = {};

BX.Aspro.Utils.readyDOM(() => {
  $("#mobileheader .burger").on("click", function () {
    // SwipeMobileMenu();
    const $menu = $("#mobilemenu");
    appAspro.headerPhones.close(() => {
      if ($menu.hasClass("opened")) {
        appAspro.headerMenu.close($menu);
      } else {
        appAspro.loadScript([arAsproOptions["SITE_TEMPLATE_PATH"] + "/vendor/jquery.cookie.js"]);
        appAspro.headerMenu.open($menu);
      }
    });
  });

  $(".mobilemenu__close").on("click", function () {
    appAspro.headerMenu.close();
  });
});

appAspro.headerMenu.moveMobileMenuWrapNext = function ($menu) {
  const $scroller = $menu.find(".mobilemenu");
  const $inner = $menu.find(".mobilemenu__inner");
  if ($inner.length) {
    const params = $inner.data("params");
    const $dropdownNext = $menu.find(".mobilemenu__menu-item--expanded>.mobilemenu__menu-dropdown").eq(params.depth);
    if ($dropdownNext.length) {
      const bMobileRegions = $dropdownNext.closest('.mobilemenu__menu--regions').length;
      const $fixedCities = bMobileRegions ? $dropdownNext.find('.menu-item-fixed') : null;

      // save scroll position
      params.scroll[params.depth] = parseInt($menu.scrollTop());

      // height while move animating
      params.height[params.depth + 1] = Math.max(
        $dropdownNext.height(),
        !params.depth
          ? $inner.height()
          : $menu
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
        $menu.animate({ scrollTop: 0 }, 200);
      }, 100);

      if (bMobileRegions) {
        $fixedCities.css('height', ($menu.height() - $fixedCities.position().top - parseInt($dropdownNext.css('padding-bottom'))) + 'px');
      }

      // height on enimating end
      const h = $dropdownNext.outerHeight();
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

          appAspro.headerMenu.regions.init();
        }
      }, 200);
    }

    $inner.data("params", params);
  }
};

appAspro.headerMenu.moveMobileMenuWrapPrev = function ($menu) {
  const $scroller = $menu.find(".mobilemenu");
  const $inner = $menu.find(".mobilemenu__inner");
  if ($inner.length) {
    const params = $inner.data("params");
    if (params.depth > 0) {
      const $dropdown = $menu.find(".mobilemenu__menu-item--expanded>.mobilemenu__menu-dropdown").eq(params.depth - 1);
      if ($dropdown.length) {
        // height while move animating
        $scroller.css("height", params.height[params.depth] + "px");

        // dec depth
        --params.depth;

        // translateX for move
        $inner.css("transform", "translateX(" + -100 * params.depth + "%)");

        // restore scroll position
        setTimeout(function () {
          $menu.animate({ scrollTop: params.scroll[params.depth] }, 200);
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
        const h = !params.depth
          ? false
          : $menu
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
};

appAspro.headerMenu.open = ($menu = $("#mobilemenu")) => {
  if ($("body").hasClass("mmenu_leftside")) {
    // blur body
    $("#mobileheader").addClass("filter-none");
    $menu.addClass("filter-none");

    appAspro.removeOverlay();
    appAspro.addOverlay("#mobileheader");
  } else {
    // set menu top = bottom of header
    $menu.css({
      top: +($("#mobileheader")[0].getBoundingClientRect().top + $("#mobileheader").height()) + "px",
    });
    // change burger icon
    // $('#mobileheader .burger').addClass('c');
  }
  // show menu
  appAspro.loadCSS("/bitrix/templates/aspro-premier/css/left-menu.css");
  $menu.addClass("show");

  const $inner = $menu.find(".mobilemenu__inner");
  let params = $inner.data("params");
  if (typeof params === "undefined") {
    params = {
      depth: 0,
      scroll: {},
      height: {},
    };
  }
  $inner.data("params", params);
};

appAspro.headerMenu.close = ($menu = $("#mobilemenu")) => {
  $menu.removeClass("show");

  $("#mobileheader").removeClass("filter-none");
  $menu.removeClass("filter-none");

  appAspro.removeOverlay();
};

appAspro.headerMenu.regions = {
  inited: false,

  init: function() {
    if (!appAspro.headerMenu.regions.inited) {
      appAspro.headerMenu.regions.inited = true;

      BX.loadExt(
        [
          'aspro_set_cookie_on_domains',
          'aspro_ui'
        ]
      ).then(
        () => {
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

                    if (Object.values(cities).length) {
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
            appAspro.headerMenu.regions.getMainCities.lastId = 0;
            appAspro.headerMenu.regions.getMainCities.observer = new IntersectionObserver((entries, observer) => {
              entries.forEach(entry => {
                if (entry.isIntersecting) {
                  appAspro.headerMenu.regions.getMainCities.observer.unobserve(entry.target);
                  appAspro.headerMenu.regions.getMainCities();
                }
              });
            }, {
              root: null,
              rootMargin: '0px',
              threshold: 0.5,
            });

            appAspro.headerMenu.regions.getMainCities();
          }
        }
      );
    }
  },

  getMainCities: function() {
    let componentAction = 'getMainCities';
    let componentName = 'aspro:regionality.list.premier';
    let sessid = BX.message('bitrix_sessid');
    let lang = BX.message('LANGUAGE_ID');
    let siteId = BX.message('SITE_ID');
    let url = location.pathname + location.search;
    let lastId = appAspro.headerMenu.regions.getMainCities.lastId;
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
            appAspro.headerMenu.regions.getMainCities.lastId = response.data.lastId;
          }

          if (
            response.data.cities &&
            Object.values(response.data.cities).length
          ) {
            let itemsHtml = '';

            for (let i in response.data.cities) {
              let item = response.data.cities[i];
              let bCurrent = item.CURRENT == 1;

              itemsHtml +=`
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
                </li>`;
            }

            $(itemsHtml).insertBefore($loadings);

            if (response.data.more) {
              appAspro.headerMenu.regions.getMainCities.observer.observe($loadings[0]);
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
  },
};

$(document).on("click", ".mobilemenu__menu .toggle_block", function (e) {
  e.stopPropagation();

  const $menu = $("#mobilemenu");

  const $this = $(this);
  const $item = $this.closest(".mobilemenu__menu-item");

  if ($item.hasClass("mobilemenu__menu-item--parent")) {
    e.preventDefault();

    $item.addClass("mobilemenu__menu-item--expanded");
    appAspro.headerMenu.moveMobileMenuWrapNext($menu);
  }
});

BX.bindDelegate(document, 'click', {class: 'mobilemenu__menu-item-back'}, function() {
  const $menu = $("#mobilemenu");
  const nodeItemExpanded = this.closest('.mobilemenu__menu-item--expanded');

  appAspro.headerMenu.moveMobileMenuWrapPrev($menu);
  if (nodeItemExpanded) {
    setTimeout(function () {
      nodeItemExpanded.classList.remove("mobilemenu__menu-item--expanded");
    }, 400);
  }
});

$(document).on("click", ".mobilemenu__menu a", function (e) {
  const $menu = $("#mobilemenu");
  const $this = $(this);
  const $item = $this.closest(".mobilemenu__menu-item");

  const href = $this.attr("href");
  if (typeof href !== "undefined") {
    if (href.length) {
      window.location.href = href;
      //window.location.reload();
    } else {
      if ($item.hasClass("mobilemenu__menu-item--parent")) {
        e.preventDefault();

        $item.addClass("mobilemenu__menu-item--expanded");
        appAspro.headerMenu.moveMobileMenuWrapNext($menu);

        return;
      } else if ($item.hasClass("mobilemenu__menu-item--title")) {
        e.preventDefault();

        return;
      }
    }
  }

  appAspro.headerMenu.close();
});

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
