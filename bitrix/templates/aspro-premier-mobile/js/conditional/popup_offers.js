(() => {
  BX.Aspro.Utils.readyDOM(() => {
    const nodeModal = document.querySelector("#popup-offers");
    nodeModal.classList.remove("hidden");

    const nodeTitle = nodeModal.querySelector(".scrollbar-filter__title");
    if (nodeTitle) {
      nodeTitle.textContent = BX.message("JS_POPUP_OFFER_TITLE");
    }

    let modalItemID;

    BX.bindDelegate(document, "click", { class: "js-offer-modal" }, function () {
      const nodeModalContent = nodeModal.querySelector(".scrollbar-filter__content");
      nodeModal.dataset.modalAction = this.dataset.action;

      // replace content for new item
      const currentID = this.dataset.id;
      if (modalItemID !== currentID) {
        modalItemID = currentID;

        const nodeJSPopupBlock = this.closest(".js-popup-block");
        const nodePopupItem = BX.create({
          tag: "div",
          props: {
            className: `scrollbar-filter__item js-popup-block catalog-items`,
          },
          children: getContentNode(nodeJSPopupBlock),
        });

        nodeModalContent.innerHTML = "";
        nodeModalContent.appendChild(nodePopupItem);
      }

      JItemAction.actual();

      appAspro.filter.open($(nodeModal));
    });
  });

  function getContentNode(node) {
    const nodeJSSkuConfig = node.closest(".catalog-items")?.querySelector(".js-sku-config")?.cloneNode();
    const nodeButtonWrapper = node.querySelector(".js-popup-buttons").cloneNode(true);
    const nodeJSOffersTpl = node.querySelector(".offers-template-json")?.cloneNode(true);
    const nodeJSSkuProps = getSKUProps(node);
    const nodeJSItemInfo = getItemInfo(node);

    setButtonActions(nodeJSSkuConfig, nodeButtonWrapper);

    return [
      // extra data for offers
      BX.create("div", {
        props: {
          className: "scrollbar-filter__meta hidden",
        },
        children: [nodeJSOffersTpl, nodeJSSkuConfig],
      }),

      // sku props
      BX.create("div", {
        props: {
          className: "scrollbar-filter__props scrollbar",
        },
        children: [nodeJSSkuProps],
      }),

      // bottom block
      BX.create("div", {
        props: {
          className: "scrollbar-filter__bottom border-top",
        },
        children: [
          // price block
          nodeJSItemInfo,

          // buttons
          BX.create("div", {
            props: {
              className: "scrollbar-filter__buttons",
            },
            children: [nodeButtonWrapper],
          }),
        ],
      }),
    ];
  }

  function getSKUProps(parentNode) {
    const nodeProps = parentNode.querySelector(".sku-props")?.cloneNode(true);
    nodeProps.className = 'sku-props';

    const nodePropsDescription = nodeProps.querySelector(".properties");
    if (nodePropsDescription) {
      nodePropsDescription.remove();
    }

    return nodeProps;
  }

  function getItemInfo(parentNode) {
    const nodeItemInfo = parentNode.querySelector(".js-popup-info")?.cloneNode();
    if (nodeItemInfo) {
      nodeItemInfo.removeAttribute("style");

      const nodeJSPopupPrice = parentNode.querySelector(".js-popup-price")?.cloneNode(true);
      const nodeJSStatus = parentNode.querySelector(".js-popup-status")?.cloneNode(true);

      nodeItemInfo.appendChild(
        BX.create("div", {
          props: {
            className:
              "scrollbar-filter__price line-block line-block--gap line-block--gap-12 line-block--justify-between",
          },
          children: [nodeJSPopupPrice, nodeJSStatus],
        })
      );
    }

    return nodeItemInfo;
  }

  function setButtonActions(nodeSkuConfig, nodeButtonWrapper) {
    const nodeListButtonAction = nodeButtonWrapper.querySelectorAll(".js-offer-modal");
    if (nodeListButtonAction.length) {
      let btnConfig = { CLASS: "" };
      if (nodeSkuConfig?.dataset.value) {
        try {
          const skuConfig = JSON.parse(nodeSkuConfig.dataset.value);
          btnConfig = { ...btnConfig, ...skuConfig.ICONS_PROPS };
        } catch (e) {}
      }

      nodeListButtonAction.forEach((nodeButtonAction) => {
        BX.removeClass(nodeButtonAction, "js-offer-modal");
        BX.addClass(nodeButtonAction, "js-item-action");

        btnConfig.CLASS.split(" ").forEach((value) => {
          BX.addClass(nodeButtonAction, value);
        });
      });
    }
  }
})();
