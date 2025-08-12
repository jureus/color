appAspro.headerSearch = {};

$(document).ready(function () {
  var containerHTML = $(".title-search-input").detach();
  $("#title-search").append(containerHTML);

  $(".search-input-close").on("click", function (e) {
    appAspro.headerSearch.close();
  });
  $(".header-search__mobile, .bottom-icons-panel__content-link--search").on("click", function (e) {
    appAspro.headerPhones.close(function () {
      appAspro.addOverlay('#mobileheader');
    });

    appAspro.loadScript([arAsproOptions["SITE_TEMPLATE_PATH"] + "/vendor/jquery.cookie.js"], () => {
      appAspro.headerSearch.open();
    });
  });
});

appAspro.headerSearch.open = () => {
  $(".header-search").addClass("opened");
  appAspro.addOverlay('.layout #mobileheader');
  if (typeof jsControl === "object" && jsControl) {
    setTimeout(() => {
      jsControl.INPUT.focus();
    }, 0);
  }
};
appAspro.headerSearch.close = () => {
  $(".header-search").removeClass("opened");
  appAspro.removeOverlay('layout #mobileheader .overlay');

  if (typeof jsControl === "object" && jsControl) {
    jsControl.onFocusLost();
  }
};
