(() => {
  const getAnimationTime = () => {
    let animationTime = 0;
    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      const mapList = document.querySelector('.map-list');
      animationTime = mapList ? parseInt(getComputedStyle(mapList).getPropertyValue("--animation-time")) : 200;
    }

    return animationTime;
  }

  /**
   * show map detail
   */
  BX.bindDelegate(document, "click", {class: "_btn-map-items__show-detail"}, function (e) {
    if (e.target.closest('a') !== null) return;

    var _this = $(this),
      itemID = _this.data("id"),
      animationTime = getAnimationTime();

    _this.closest(".map-wrapper").find(".index-block__subtitle").addClass("hidden");
    _this.closest(".map-wrapper").find(".index-block__title-wrapper").addClass("hidden");
    _this.closest(".map-wrapper").find(".index-block__preview").addClass("hidden");

    _this.closest(".map-container").find(" > .map-detail-items__item-svg").fadeIn(animationTime);

    _this.closest(".map-items").fadeOut(animationTime, function () {
      _this.closest(".map-container").find(".map-detail-items").fadeIn(animationTime);
      _this
        .closest(".map-container")
        .find(".map-detail-items .map-detail-items__item[data-id=" + itemID + "]")
        .fadeIn(animationTime);

      var arCoordinates = _this.data("coordinates").split(",");

      if (typeof map === "object" && map !== null && "setCenter" in map) {
        if ($(".bx-google-map").length) {
          map.setCenter({ lat: +arCoordinates[0], lng: +arCoordinates[1] });
          map.setZoom(17);
        } else {
          map.setCenter([arCoordinates[0], arCoordinates[1]], 15);
        }
      }
    });
  });

  /**
   * show map list
   */
  BX.bindDelegate(document, "click", {class: "_btn-map-items__show-list"}, function (e) {    
    var _this = $(this).closest(".map-container").find(".map-detail-items__item:visible"),
      animationTime = getAnimationTime();

    _this.fadeOut(animationTime);

    _this.closest(".map-container").find(" > .map-detail-items__item-svg").fadeOut(10);

    _this
      .closest(".map-container")
      .find(".map-detail-items")
      .fadeOut(animationTime, function () {
        _this.closest(".map-container").find(".map-items").fadeIn(animationTime);

        _this.closest(".map-wrapper").find(".index-block__subtitle").removeClass("hidden");
        _this.closest(".map-wrapper").find(".index-block__title-wrapper").removeClass("hidden");
        _this.closest(".map-wrapper").find(".index-block__preview").removeClass("hidden");

        if (typeof map === "object" && map !== null) {
          if (typeof clusterer === "object" && clusterer !== null && "setBounds" in map && "getBounds" in clusterer) {
            map.setBounds(clusterer.getBounds(), {
              zoomMargin: 40,
              // checkZoomRange: true
            });
          } else if (typeof bounds === "object" && bounds !== null && "fitBounds" in map && "getCenter" in bounds) {
            map.fitBounds(bounds);
          }
        }
      });
  });

  /**
   * show|hide map list 
   */
  BX.bindDelegate(document, 'click', { class: '_btn-map-items__toggle-list' }, function () {
    if (this.closest('._open')) {
      BX.Aspro.Map?.closeBaloons();

      const animationTime = getAnimationTime();
      this.nextElementSibling.classList.remove('_hidden');
  
      setTimeout(() => {
        this.classList.add('hidden');
      }, animationTime);
    }

    if (this.closest('._close')) {
      const nodeMapToggleContainer = this.closest('.map-container--toggle');

      nodeMapToggleContainer.previousElementSibling.classList.remove('hidden');
      nodeMapToggleContainer.classList.add('_hidden');
    }
  });
})();