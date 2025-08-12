readyDOM(function () {
  document.addEventListener("click", function (e) {
    const $label = e.target.closest(".bx_filter_parameters_box_container .sku-props__value");
    const dropdownList = e.target.closest("#mobilefilter .dropdown-select--with-dropdown");

    if ($label) {
      $label.classList.toggle("sku-props__value--active");
    }
    if (dropdownList) {
      dropdownList.removeAttribute("data-expanded");
      setFilterParametersStateToCookies(dropdownList);
    }
  });
});

function setFilterParametersStateToCookies(dropdownList) {
  const CLOSED = 2;
  const OPENED = 3;

  const title = dropdownList.querySelector(".dropdown-select__title");
  const newState = title.classList.contains("opened") ? OPENED : CLOSED;

  const propCode = `PREMIER_filter_prop_${dropdownList.dataset.prop_code}`
  $.cookie.json = true;
  $.cookie(propCode, newState, {
    path: "/",
    domain: "",
    expires: 360,
  });
}
