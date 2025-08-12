(function (window) {
  if (!!window.JCCatalogSocnetsComments) {
    return;
  }

  window.JCCatalogSocnetsComments = function (arParams) {
    var i;

    this.errorCode = 0;

    this.params = {};

    this.serviceList = {
      blog: false,
      facebook: false,
      vk: false,
    };
    this.settings = {
      blog: {
        ajaxUrl: "",
        ajaxParams: {},
        contID: "bx-cat-soc-comments-blg",
      },
      facebook: {
        contID: "bx-cat-soc-comments-fb",
        contWidthID: "",
        parentContID: "soc_comments",
        facebookJSDK: "facebook-jssdk",
        facebookPath: "",
      },
      vk: {},
    };

    this.services = {
      blog: {
        obBlogCont: null,
      },
      facebook: {
        obFBCont: null,
        obFBContWidth: null,
        obFBParentCont: null,
        obFBjSDK: null,
        currentWidth: 0,
      },
    };

    this.activeTabId = "";
    this.currentTab = -1;
    this.tabsContId = "";
    this.tabList = [];
    this.obTabList = [];

    if (typeof arParams === "object") {
      this.params = arParams;
      if (!!this.params.serviceList && typeof this.params.serviceList === "object") {
        for (i in this.serviceList) {
          if (this.serviceList.hasOwnProperty(i) && !!this.params.serviceList[i]) this.serviceList[i] = true;
        }
      }
      if (this.serviceList.blog) this.initParams("blog");
      if (this.serviceList.facebook) this.initParams("facebook");

      if (typeof this.params.tabs === "object") {
        this.activeTabId = this.params.tabs.activeTabId;
        this.tabsContId = this.params.tabs.tabsContId;
        this.tabList = this.params.tabs.tabList;
      }
    } else {
      this.errorCode = -1;
    }

    if (this.errorCode === 0) BX.ready(BX.proxy(this.Init, this));
  };

  window.JCCatalogSocnetsComments.prototype.initParams = function (id) {
    var i;

    if (
      !!this.params.settings &&
      typeof this.params.settings === "object" &&
      typeof this.params.settings[id] === "object"
    ) {
      for (i in this.settings[id]) {
        if (this.settings[id].hasOwnProperty(i) && !!this.params.settings[id][i])
          this.settings[id][i] = this.params.settings[id][i];
      }
    }
  };

  window.JCCatalogSocnetsComments.prototype.Init = function () {
    if (!this.tabList || !BX.type.isArray(this.tabList) || this.tabList.length === 0) {
      this.errorCode = -1;
      return;
    }
    var i, strFullId;

    for (i = 0; i < this.tabList.length; i++) {
      strFullId = this.tabsContId + this.tabList[i];
      this.obTabList[i] = {
        id: this.tabList[i],
        tabId: strFullId,
        contId: strFullId + "_cont",
        tab: BX(strFullId),
        cont: BX(strFullId + "_cont"),
      };
      if (!this.obTabList[i].tab || !this.obTabList[i].cont) {
        this.errorCode = -2;
        break;
      }
      if (this.activeTabId === this.tabList[i]) this.currentTab = i;
      BX.bind(this.obTabList[i].tab, "click", BX.proxy(this.onClick, this));
    }

    if (this.serviceList.blog) {
      this.services.blog.obBlogCont = BX(this.settings.blog.contID);
      if (!this.services.blog.obBlogCont) {
        this.serviceList.blog = false;
        this.errorCode = -16;
      }
    }
    if (this.serviceList.facebook) {
      this.services.facebook.obFBCont = BX(this.settings.facebook.contID);
      if (!this.services.facebook.obFBCont) {
        this.serviceList.facebook = false;
        this.errorCode = -32;
      } else {
        this.services.facebook.obFBContWidth = this.services.facebook.obFBCont.firstChild;
      }
      this.services.facebook.obFBParentCont = BX(this.settings.facebook.parentContID);
    }

    if (this.errorCode === 0) {
      this.showActiveTab();
      if (this.serviceList.blog) this.loadBlog();
      if (this.serviceList.facebook) this.loadFB();
    }

    this.params = {};
  };

  window.JCCatalogSocnetsComments.prototype.loadBlog = function () {
    var postData;

    if (this.errorCode !== 0 || !this.serviceList.blog || this.settings.blog.ajaxUrl.length === 0) {
      return;
    }

    postData = this.settings.blog.ajaxParams;
    postData.sessid = BX.bitrix_sessid();

    const url = new URL(window.location.href);
    const reviewsVariantMode = url.searchParams.get("reviewsVariantMode");
    if (reviewsVariantMode) {
      postData.reviewsVariantMode = reviewsVariantMode !== "offer" ? "all" : "offer";
    }
    BX.ajax({
      timeout: 30,
      method: "POST",
      dataType: "html",
      url: this.settings.blog.ajaxUrl,
      data: postData,
      onsuccess: BX.proxy(this.loadBlogResult, this),
    });
  };

  window.JCCatalogSocnetsComments.prototype.loadBlogResult = function (result) {
    if (BX.type.isNotEmptyString(result)) BX.adjust(this.services.blog.obBlogCont, { html: result });

    BX.onCustomEvent('onAsproLoadBlogResult', [{}]);
  };

  window.JCCatalogSocnetsComments.prototype.loadFB = function () {
    var width;

    if (this.services.facebook.obFBParentCont && this.services.facebook.obFBContWidth) {
      width = parseInt(this.services.facebook.obFBParentCont.offsetWidth, 10);
      if (!isNaN(width)) {
        BX.adjust(this.services.facebook.obFBContWidth, {
          attrs: { "data-width": width - 20 },
        });
        this.services.facebook.currentWidth = width;
      }

      if (!this.services.facebook.obFBjSDK) {
        this.services.facebook.obFBjSDK = true;
        BX.defer(
          BX.proxy(
            (function (d, s, id, fbpath) {
              var js,
                fjs = d.getElementsByTagName(s)[0];
              if (d.getElementById(id)) {
                return;
              }
              js = d.createElement(s);
              js.id = id;
              js.src = fbpath;
              fjs.parentNode.insertBefore(js, fjs);
            })(document, "script", this.settings.facebook.facebookJSDK, this.settings.facebook.facebookPath),
            this
          )
        );
      }
    }
  };

  window.JCCatalogSocnetsComments.prototype.getFBParentWidth = function () {
    var width = 0;
    if (!!this.services.facebook.obFBParentCont) {
      width = parseInt(this.services.facebook.obFBParentCont.offsetWidth, 10);
      if (isNaN(width)) width = 0;
    }
    return width;
  };

  window.JCCatalogSocnetsComments.prototype.setFBWidth = function (width) {
    var obFrame = null,
      src,
      newSrc;

    if (
      this.serviceList.facebook &&
      this.services.facebook.currentWidth !== width &&
      width > 20 &&
      !!this.services.facebook.obFBContWidth
    ) {
      if (
        !!this.services.facebook.obFBContWidth.firstChild &&
        !!this.services.facebook.obFBContWidth.firstChild.fitrstChild
      ) {
        obFrame = this.services.facebook.obFBContWidth.firstChild.fitrstChild;
        if (!!obFrame) {
          src = obFrame.getAttribute("src");
          newSrc = src.replace(/width=(\d+)/gi, "width=" + width);
          BX.adjust(this.services.facebook.obFBContWidth, {
            attrs: { "data-width": width - 20 },
          });
          this.services.facebook.currentWidth = width;
          BX.style(this.services.facebook.obFBContWidth.firstChild, "width", width + "px");
          BX.adjust(obFrame, {
            attrs: { src: newSrc },
            style: { width: width + "px" },
          });
        }
      }
    }
  };

  window.JCCatalogSocnetsComments.prototype.onResize = function () {
    if (this.serviceList.facebook) this.setFBWidth(this.getFBParentWidth());
  };

  window.JCCatalogSocnetsComments.prototype.onClick = function () {
    var target = BX.proxy_context,
      index = -1,
      i;

    for (i = 0; i < this.obTabList.length; i++) {
      if (target.id === this.obTabList[i].tabId) {
        index = i;
        break;
      }
    }
    if (index > -1) {
      if (index !== this.currentTab) {
        this.hideActiveTab();
        this.currentTab = index;
        this.showActiveTab();
      }
    }
  };

  window.JCCatalogSocnetsComments.prototype.hideActiveTab = function () {
    BX.removeClass(this.obTabList[this.currentTab].tab, "active");
    BX.addClass(this.obTabList[this.currentTab].cont, "tab-off");
    BX.addClass(this.obTabList[this.currentTab].cont, "hidden");
  };

  window.JCCatalogSocnetsComments.prototype.showActiveTab = function () {
    BX.onCustomEvent("onAfterBXCatTabsSetActive_" + this.tabsContId, [
      { activeTab: this.obTabList[this.currentTab].id },
    ]);
    BX.addClass(this.obTabList[this.currentTab].tab, "active");
    BX.removeClass(this.obTabList[this.currentTab].cont, "tab-off");
    BX.removeClass(this.obTabList[this.currentTab].cont, "hidden");
  };
})(window);

(() => {

  function reviewFormDispatchSubmitEvent(allow = true) {
    /** @type HTMLFormElement */
    const nodeForm = document.getElementById("review-sort-form");
    if (allow && nodeForm) {
      const event = new Event("submit", {
        bubbles: true,
        cancelable: true,
      });

      nodeForm.dispatchEvent(event);
    }
  }

  function changeOfferTabCommentsCount(OID) {
    const nodeOfferTab = document.querySelector(".comments-offer-filter__button--countable");
    if (nodeOfferTab) {
      const dataCommentCount = nodeOfferTab.dataset.count;
      if (dataCommentCount) {
        try {
          const obOfferCommentsCount = JSON.parse(nodeOfferTab.dataset.count);
          const count = obOfferCommentsCount[OID] || 0;
          nodeOfferTab.dataset.suffix = count;

          const nodeOfferTabInput = nodeOfferTab.querySelector("input");
          nodeOfferTabInput.toggleAttribute("disabled", !count);

          return count;
        } catch (error) {
          console.error(error);
        }
      }
    }

    return 0;
  }

  function onFilterApply(event) {
    event.preventDefault();

    const nodeForm = this;
    const nodeContainer = document.querySelector(".blog-comments");
    const method = nodeForm.method;

    const formData = new FormData(nodeForm);

    for (let value of formData.entries()) {
      if (!value[1]) {
        formData.delete(value[0]);
      }
    }

    const reviewsVariantMode = formData.get("reviewsVariantMode");
    if (reviewsVariantMode) {
      const url = new URL(window.location.href);
      const param = reviewsVariantMode !== "all" ? "offer" : "all";
      url.searchParams.set("reviewsVariantMode", param);
      window.history.pushState({}, "", url);
    }

    if (nodeContainer) {
      nodeContainer.classList.add("blur");
      formData.append("containerId", nodeContainer.id);
    }

    $.ajax({
      data: formData,
      type: method,
      processData: false,
      contentType: false,
      success: function (html) {
        $("#reviews_sort_continer").html(html);
        nodeContainer.classList.remove("blur");
        document.querySelector('button.show-comment').classList.remove('clicked');
      },
    });
  }

  function updateCurrentOfferTab() {
    const nodeOfferFilter = document.querySelector(".comments-block__offer-filter");
    if (!nodeOfferFilter) return;

    nodeOfferFilter.classList.remove('hidden');

    const nodeInputOfferID = nodeOfferFilter.querySelector('.comments-offer-filter input[name="OFFER_ID"]');
    if (nodeInputOfferID) {
      const nodeOfferTab = nodeOfferFilter.querySelector(".comments-offer-filter__button--countable");
      if (nodeOfferTab) {
        const dataCommentCount = nodeOfferTab.dataset.count;
        if (dataCommentCount) {
          try {
            const obOfferCommentsCount = JSON.parse(nodeOfferTab.dataset.count);
            const OID = nodeInputOfferID.value;
            if (obOfferCommentsCount[OID]) {
              obOfferCommentsCount[OID]++;
            } else {
              obOfferCommentsCount[OID] = 1;
            }
          } catch (error) {
            console.error(error);
          }
        }
        if (nodeOfferTab.dataset.suffix) {
          nodeOfferTab.dataset.suffix = nodeOfferTab.dataset.suffix ? parseInt(nodeOfferTab.dataset.suffix) + 1 : 1;
        }

        const nodeOfferTabInput = nodeOfferTab.querySelector('.comments-offer-filter__button-input--current');
        if (nodeOfferTabInput) {
          nodeOfferTabInput.disabled = false;
        }
      }
    }
  }

  /**
   * @todo replace tab/without tab reviews count text
   */
  function updateTotalText() { }

  BX.addCustomEvent("onFinalActionSKUInfo", (eventdata) => {
    const OID = eventdata.offer.ID;
    const nodeListCommentOfferInput = document.querySelectorAll(
      '#form_comment input[name="OFFER_ID"], .comments-offer-filter input[name="OFFER_ID"]'
    );

    const commentCount = changeOfferTabCommentsCount(OID);
    if (nodeListCommentOfferInput.length) {
      nodeListCommentOfferInput.forEach((nodeCommentOfferInput) => {
        nodeCommentOfferInput.value = OID;
      });

      if (commentCount) {
        const url = new URL(window.location.href);
        if (url.searchParams.get("reviewsVariantMode") === "offer") {
          reviewFormDispatchSubmitEvent();
        }
      } else {
        const nodeInputAllOffers = document.querySelector(
          '.review-sort-form__input[name="reviewsVariantMode"][value="all"]'
        );
        nodeInputAllOffers && nodeInputAllOffers.click();
      }
    }

    BX.Aspro.Comments.showCurrentOfferInfo();
  });

  BX.addCustomEvent("onIblockCatalogCommentSubmit", (eventdata) => {
    if (eventdata?.status === "success") {
      updateCurrentOfferTab();
      updateTotalText();
      document.querySelector('button.show-comment')?.classList.remove('clicked');
    }
  });

  BX.addCustomEvent('onAsproRefreshBlogComments', (eventdata) => {

  });

  BX.bindDelegate(document, "click", { class: "bx_filter_search_reset" }, function (event) {
    event.preventDefault();

    const nodeListInput = document.querySelectorAll('.review-sort-form__input');
    if (nodeListInput.length) {
      nodeListInput.forEach(nodeInput => {
        switch (nodeInput.type) {
          case 'radio': break;
          case 'checkbox':
            nodeInput.checked = false;
            break;
          default:
            nodeInput.value = '';
            break;
        }
      });
    }

    reviewFormDispatchSubmitEvent();
  });

  BX.bindDelegate(document, "change", { class: "review-sort-form__input" }, function () {
    reviewFormDispatchSubmitEvent();
  });

  BX.bindDelegate(document, "submit", { class: "review-sort-form" }, onFilterApply);

  BX.bindDelegate(document, "click", { class: "rating-vote__item" }, function (event) {
    if (this.classList.contains("disable")) return;
    event.preventDefault();

    const _this = $(this);
    const action = _this.data("action");
    const $parent = _this.closest(".rating-vote");
    const $likeButton = $parent.find(".rating-vote__item-like");
    const $dislikeButton = $parent.find(".rating-vote__item-dislike");
    const commentId = $parent.data("comment_id");
    const userId = $parent.data("user_id");
    const ajaxUrl = $parent.data("ajax_url");

    $.ajax({
      url: ajaxUrl,
      dataType: "json",
      data: { commentId: commentId, action: action, userId: userId },
      success: function (data) {
        if (typeof data.LIKE !== "undefined") $likeButton.find(".rating-vote__result").text(data.LIKE);

        if (typeof data.DISLIKE !== "undefined") $dislikeButton.find(".rating-vote__result").text(data.DISLIKE);

        if (typeof data.SET_ACTIVE_LIKE !== "undefined") $likeButton.toggleClass("active");

        if (typeof data.SET_ACTIVE_DISLIKE !== "undefined") $dislikeButton.toggleClass("active");
      },
    });
  });

  BX.bindDelegate(document, "click", { class: "blog-comment__load_more" }, function () {
    $(".blog-comment-nav-item-sel").next().click();
    initSwiperSlider();
  });
})();

BX.namespace("Aspro.Comments");
BX.Aspro.Comments = {
  showCurrentOfferInfo() {
    const OID = document.querySelector('.comments-offer-filter input[name="OFFER_ID"]')?.value;
    if (!OID) return;

    const nodeOfferTemplate = document.getElementById("comments-offer-card")?.content.cloneNode(true);
    if (!nodeOfferTemplate) return;

    let image = document.querySelector(".js-detail-img img");
    let title = document.querySelector(".catalog-detail__main .js-popup-title")?.textContent;
    let props = document.querySelectorAll(".catalog-detail__main .sku-props .sku-props__title");

    if (image) {
      nodeOfferTemplate.querySelector(".comments-offer-card__image img").src = image.dataset.src || image.src;
    } else {
      nodeOfferTemplate.querySelector(".comments-offer-card__image").classList.add("hidden");
    }

    if (title) {
      nodeOfferTemplate.querySelector(".comments-offer-card__title").textContent = title;
    } else {
      nodeOfferTemplate.querySelector(".comments-offer-card__title").classList.add("hidden");
    }

    if (props.length) {
      props.forEach((node) => {
        const nodeTmpProp = node.cloneNode(true);
        nodeTmpProp.classList.add("font_13", "secondary-color");
        nodeTmpProp.querySelector(".sku-props__js-size")?.classList.add("color_dark");
        nodeOfferTemplate.querySelector(".comments-offer-card__properties").appendChild(nodeTmpProp);
      });
    } else {
      nodeOfferTemplate.querySelector(".comments-offer-card__properties").classList.add("hidden");
    }

    const nodeCardContainer = document.querySelector(".comments-offer-card");
    if (nodeCardContainer) {
      nodeCardContainer.replaceChildren(nodeOfferTemplate);
    }
  },
  refreshRatingInput(values) {
    const nodeListRatingInput = document.querySelectorAll('.review-sort-form__input[name="filter[RATING][]"]');
    if (nodeListRatingInput.length) {
      nodeListRatingInput.forEach(nodeRatingInput => {
        nodeRatingInput.disabled = !values.includes(nodeRatingInput.value);
      });

      const isFilterSet = document.querySelectorAll('.review-sort-form__input[name="filter[RATING][]"]:checked:not(:disabled)').length > 0;
      nodeListRatingInput[0].closest('.bx_filter_parameters_box')?.classList.toggle('set', isFilterSet);
    }
  },
  refreshPhotoInput(isActive) {
    const nodePhotoInput = document.querySelector('.review-sort-form__input[name="filter[PHOTO]"]');
    if (nodePhotoInput) {
      nodePhotoInput.disabled = !isActive;
      nodePhotoInput.closest('.bx_filter_parameters_box')?.classList?.toggle('set', isActive && nodePhotoInput.checked);
    }
  },
  refreshTextInput(isActive) {
    const nodeTextInput = document.querySelector('.review-sort-form__input[name="filter[TEXT]"]');
    if (nodeTextInput) {
      nodeTextInput.disabled = !isActive;
      nodeTextInput.closest('.bx_filter_parameters_box')?.classList?.toggle('set', isActive && nodeTextInput.checked);
    }
  },
  refreshResetButton(isActive) {
    const nodeResetButton = document.querySelector('.bx_filter_search_reset');
    if (nodeResetButton) {
      nodeResetButton.classList.toggle('hidden', !isActive);
    }
  },
};
