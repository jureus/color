appAspro.headerPhones = {};

$(document).on("click", ".mobileheader .phones", function (e) {
  e.stopPropagation();

  if (!e.target.closest('.icon-block__only-icon') && !e.target.closest('.mobilephones__close')) {
    return;
  }

  $("#mobilephones")
    .stop()
    .slideToggle("fast", function () {
      if ($(this).is(":visible")) {
        appAspro.addOverlay();
      } else {
        appAspro.removeOverlay();
      }
    });
});

$(document).on("click", ".mobilephones__menu-item a,.mobilephones__close", function (e) {
  e.stopPropagation();

  appAspro.headerPhones.close();
});

appAspro.headerPhones.close = function (cb) {
  const closeCallback = () => {
    appAspro.removeOverlay();

    if (typeof cb === "function") {
      cb();
    }
  }

  const $mobilePhones = $("#mobilephones");
  if ($mobilePhones.length) {
    $mobilePhones.slideUp("fast", closeCallback);
  } else {
    closeCallback();
  }
};

// hide only phones, remain overlay
appAspro.headerPhones.hide = function (cb) {
  appAspro.headerPhones.close();
};
