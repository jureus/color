$(document).ready(function () {
  /* close search block */
  $("html, body").on("mousedown", function (e) {
    e.stopPropagation();
  });

  $(".region_wrapper")
    .find("*")
    .on("mousedown", function (e) {
      e.stopPropagation();
    });

  $(".region_wrapper .dropdown-menu-item:not(.dropdown-menu-item--current)").on("click", function (e) {
    BX.loadExt("aspro_set_cookie_on_domains").then(() => {
      const item = $(this);

      setCookieOnDomains("current_region", item.data("region_id"));
      setCookieOnDomains("current_location", "", { expires: -1 });

      location.href = `${item.data("prefix")}${item.data("href").replace(item.data("prefix"), "")}`;
    });
  });
});
