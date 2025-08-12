document.addEventListener("click", function (e) {
  const $target = e.target.closest(".fancy-plus");

  if ($target && typeof $.fn.fancybox === "function") {
    e.preventDefault();

    const $itemsContainer = $target.closest("[data-additional_items]");

    if ($itemsContainer) {
      const arItems = $itemsContainer.dataset.additional_items
        ? JSON.parse($itemsContainer.dataset.additional_items)
        : false;

      if (arItems && arItems.length) {
        const index = Array.prototype.slice.call($target.parentNode.children).indexOf($target);

        $.fancybox.open(arItems, { loop: false, buttons: ["close"] }, index);
      }
    }
  }

  similarHandler(e);
});
document.addEventListener("DOMContentLoaded", function () {
//   similarHandler();
  showMoreGalleryHandler();
});

function similarHandler(e) {
    const $target = e.target.closest(".similar-gallery");
    if (!$target) return;

    $($target.parentElement.querySelector(".swiper-slide-active a")).click();

  /* document.querySelector(".similar-gallery")?.addEventListener("click", function () {

    $(this.parentElement.querySelector(".swiper-slide-active a")).click();
  }); */
}
function showMoreGalleryHandler() {
  document.querySelector(".show-more-gallery__btn")?.addEventListener("click", function () {
    this.closest('.js-detail-img').querySelectorAll(".hidden").forEach(el => el.classList.remove("hidden"));
    this.parentElement.remove();
  });
}
