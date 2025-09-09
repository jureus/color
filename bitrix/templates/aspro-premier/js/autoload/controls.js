$(document).ready(function () {
  // dropdown-select
  $(document).on("click", ".dropdown-select--with-dropdown .dropdown-select__title", function () {
    if (event.target.closest(".delete_filter")) return;

    var _this = $(this),
      menu = _this.parent().find("> .dropdown-select__list");
    if (!_this.hasClass("clicked") && menu.length) {
      _this.addClass("clicked");

      _this.toggleClass("opened", menu.is(":hidden"));

      menu.stop().slideToggle(100, function () {
        _this.removeClass("clicked");
      });
    }
  });

  // close select
  $("html, body").on("mousedown", function (e) {
    if (typeof e.target.className == "string" && e.target.className.indexOf("adm") < 0) {
      e.stopPropagation();
      $(".dropdown-select .dropdown-select__title.opened").each(function () {
        if ($(this).closest("#mobilefilter").length || $(this).hasClass("no-html-close")) return;
        var $select = $(this).closest(".dropdown-select");
        if ($select.data("visible_by_class") && $($select.data("visible_by_class")).is(":visible")) return;

        if ($select.closest(".bx_filter").length) {
          if (!$select.closest(".bx_filter").is(":visible")) return;
        }

        if (!$(e.target).closest($select).length) {
          $(this).click();
        }
      });
    }
  });

  // hint
  $(document).on("click", ".hint", function (e) {
    let _this = $(this);
    let target = e.target;

    e.stopImmediatePropagation();
    if (!(target.tagName === "A")) {
      e.preventDefault();
    }

    if (!target.closest(".tooltip")) {
      _this.toggleClass("active").find(".tooltip").stop().slideToggle(200);
    }
  });
});

// gallery switch
$(document).on("click", ".gallery-view_switch__icons:not(.active)", function () {
  var $this = $(this);
  var animationTime = 200;
  var bSmall = $this.hasClass("gallery-view_switch__icons--small");
  var $switchGallery = $this.closest(".gallery-view_switch");
  var $bigGallery = (
    $this.closest(".big_gallery").length ? $this.closest(".big_gallery") : $this.closest(".gallery")
  ).find(".gallery-big");
  var $bigGalleryCounter = $switchGallery.find(".gallery-view_switch__count-wrapper--big");
  var $smallGallery = (
    $this.closest(".big_gallery").length ? $this.closest(".big_gallery") : $this.closest(".gallery")
  ).find(".gallery-small");
  var $smallGalleryCounter = $switchGallery.find(".gallery-view_switch__count-wrapper--small");
  var $toHideGallery = bSmall ? $bigGallery : $smallGallery;
  var $toHideGalleryCounter = bSmall ? $bigGalleryCounter : $smallGalleryCounter;
  var $toShowGallery = bSmall ? $smallGallery : $bigGallery;
  var $toShowGalleryCounter = bSmall ? $smallGalleryCounter : $bigGalleryCounter;

  $this.addClass("active");
  $this.siblings(".active").removeClass("active");

  $toHideGalleryCounter.fadeOut(animationTime, function () {
    $toShowGalleryCounter.fadeIn(animationTime);
  });

  $toHideGallery.fadeOut(animationTime, function () {
    $toShowGallery.fadeIn(animationTime);
  });
});

// reload captcha
$(document).on("click", ".refresh", function (e) {
  var captcha = $(this).parents(".captcha-row");
  e.preventDefault();
  $.ajax({
    url: arAsproOptions["SITE_DIR"] + "ajax/captcha.php",
  }).done(function (text) {
    captcha.find("input[name=captcha_sid],input[name=captcha_code]").val(text);
    captcha.find("img").attr("src", "/bitrix/tools/captcha.php?captcha_sid=" + text);
    captcha.find("input[name=captcha_word]").val("").removeClass("error");
    captcha.find(".captcha_input").removeClass("error").find(".error").remove();
  });
});
