(() => {
  let nodeButtonBurgerMenuRegions = '';
  BX.bindDelegate(document, "click", { class: "bottom-icons-panel__content-link--region" }, function () {
    if (typeof SwipeMobileMenu !== "undefined") {
      SwipeMobileMenu();
    } else {
      window?.appAspro?.headerMenu?.open?.();
    }

    if (!nodeButtonBurgerMenuRegions) {
      nodeButtonBurgerMenuRegions = document.querySelector(".mobilemenu__menu--regions .toggle_block");
    }

    BX.fireEvent(nodeButtonBurgerMenuRegions, "click");
  });
})();
