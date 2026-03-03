BX.saleOrderAjax = {
	// bad solution, actually, a singleton at the page

	BXCallAllowed: false,

	options: {},
	indexCache: {},
	controls: {},

	modes: {},
	properties: {},

	// called once, on component load
	init: function (options) {
		var ctx = this;
		this.options = options;

		this.fillSelectedShopProp = function () {
			try {
				if (!BX.Sale || !BX.Sale.OrderAjaxComponent) {
					return;
				}
				var propId = 0;
				if (BX.Sale.OrderAjaxComponent.result && BX.Sale.OrderAjaxComponent.result.AXI_SELECTED_SHOP_PROP_ID) {
					propId = parseInt(BX.Sale.OrderAjaxComponent.result.AXI_SELECTED_SHOP_PROP_ID, 10) || 0;
				}
				if (!propId) {
					return;
				}

				var cookieVal = BX.getCookie('AXI_GEO_SELECTED_SHOP_ID');

				if (cookieVal === null || typeof cookieVal === 'undefined') {
					return;
				}
				var node = document.querySelector('input[name="ORDER_PROP_' + propId + '"], select[name="ORDER_PROP_' + propId + '"], textarea[name="ORDER_PROP_' + propId + '"]');
				if (node) {
					node.value = cookieVal;
				}
			} catch (e) {

			}
		};

		BX.addCustomEvent('bx-soa-order-save-aspro', function () {
			ctx.fillSelectedShopProp && ctx.fillSelectedShopProp();
		});

		window.submitFormProxy = BX.proxy(function () {
			ctx.submitFormProxy.apply(ctx, arguments);
		}, this);

		BX(function () {
			ctx.initDeferredControl();
		});
		BX(function () {
			ctx.BXCallAllowed = true; // unlock form refresher
		});

		this.controls.scope = BX("bx-soa-order-main");

		// user presses "add location" when he cannot find location in popup mode
		BX.bindDelegate(this.controls.scope, "click", {className: "-bx-popup-set-mode-add-loc"}, function () {
			var input = BX.create("input", {
				attrs: {
					type: "hidden",
					name: "PERMANENT_MODE_STEPS",
					value: "1",
				},
			});

			BX.prepend(input, BX("bx-soa-order-main"));

			ctx.BXCallAllowed = false;
			ctx.fillSelectedShopProp && ctx.fillSelectedShopProp();
			BX.Sale.OrderAjaxComponent.sendRequest();
		});
	},

	cleanUp: function () {
		for (var k in this.properties) {
			if (this.properties.hasOwnProperty(k)) {
				if (typeof this.properties[k].input != "undefined") {
					BX.unbindAll(this.properties[k].input);
					this.properties[k].input = null;
				}

				if (typeof this.properties[k].control != "undefined") BX.unbindAll(this.properties[k].control);
			}
		}

		this.properties = {};
	},

	addPropertyDesc: function (desc) {
		this.properties[desc.id] = desc.attributes;
		this.properties[desc.id].id = desc.id;
	},

	// called each time form refreshes
	initDeferredControl: function () {
		var ctx = this,
			k,
			row,
			input,
			locPropId,
			m,
			control,
			code,
			townInputFlag,
			adapter;

		this.fillSelectedShopProp && this.fillSelectedShopProp();

		// first, init all controls
		if (typeof window.BX.locationsDeferred != "undefined") {
			this.BXCallAllowed = false;

			for (k in window.BX.locationsDeferred) {
				window.BX.locationsDeferred[k].call(this);
				window.BX.locationsDeferred[k] = null;
				delete window.BX.locationsDeferred[k];

				this.properties[k].control = window.BX.locationSelectors[k];
				delete window.BX.locationSelectors[k];
			}
		}

		for (k in this.properties) {
			// zip input handling
			if (this.properties[k].isZip) {
				row = this.controls.scope && this.controls.scope.querySelector('[data-property-id-row="' + k + '"]');
				if (BX.type.isElementNode(row)) {
					input = row.querySelector('input[type="text"]');
					if (BX.type.isElementNode(input)) {
						this.properties[k].input = input;

						// set value for the first "location" property met
						locPropId = false;
						for (m in this.properties) {
							if (this.properties[m].type == "LOCATION") {
								locPropId = m;
								break;
							}
						}

						if (locPropId !== false) {
							BX.bindDebouncedChange(input, function (value) {
								var zipChangedNode = BX("ZIP_PROPERTY_CHANGED");
								zipChangedNode && (zipChangedNode.value = "Y");

								input = null;
								row = null;

								if (BX.type.isNotEmptyString(value) && /^\s*\d+\s*$/.test(value) && value.length > 3) {
									ctx.getLocationsByZip(
										value,
										function (locationsData) {
											ctx.properties[locPropId].control.setValueByLocationIds(locationsData);
										},
										function () {
											try {
												// ctx.properties[locPropId].control.clearSelected();
											} catch (e) {
											}
										}
									);
								}
							});
						}
					}
				}
			}

			// location handling, town property, etc...
			if (this.properties[k].type == "LOCATION") {
				if (typeof this.properties[k].control != "undefined") {
					control = this.properties[k].control; // reference to sale.location.selector.*
					code = control.getSysCode();

					// we have town property (alternative location)
					if (typeof this.properties[k].altLocationPropId != "undefined") {
						if (code == "sls") {
							// for sale.location.selector.search
							// replace default boring "nothing found" label for popup with "-bx-popup-set-mode-add-loc" inside
							control.replaceTemplate("nothing-found", this.options.messages.notFoundPrompt);
						}

						if (code == "slst") {
							// for sale.location.selector.steps
							(function (k, control) {
								// control can have "select other location" option
								control.setOption("pseudoValues", ["other"]);

								// insert "other location" option to popup
								control.bindEvent("control-before-display-page", function (adapter) {
									control = null;

									var parentValue = adapter.getParentValue();

									// you can choose "other" location only if parentNode is not root and is selectable
									if (parentValue == this.getOption("rootNodeValue") || !this.checkCanSelectItem(parentValue)) return;

									var controlInApater = adapter.getControl();

									if (typeof controlInApater.vars.cache.nodes["other"] == "undefined") {
										controlInApater.fillCache(
											[
												{
													CODE: "other",
													DISPLAY: ctx.options.messages.otherLocation,
													IS_PARENT: false,
													VALUE: "other",
												},
											],
											{
												modifyOrigin: true,
												modifyOriginPosition: "prepend",
											}
										);
									}
								});

								townInputFlag = BX("LOCATION_ALT_PROP_DISPLAY_MANUAL[" + parseInt(k) + "]");

								control.bindEvent("after-select-real-value", function () {
									// some location chosen
									if (BX.type.isDomNode(townInputFlag)) townInputFlag.value = "0";
								});
								control.bindEvent("after-select-pseudo-value", function () {
									// option "other location" chosen
									if (BX.type.isDomNode(townInputFlag)) townInputFlag.value = "1";
								});

								// when user click at default location or call .setValueByLocation*()
								control.bindEvent("before-set-value", function () {
									if (BX.type.isDomNode(townInputFlag)) townInputFlag.value = "0";
								});

								// restore "other location" label on the last control
								if (BX.type.isDomNode(townInputFlag) && townInputFlag.value == "1") {
									// a little hack: set "other location" text display
									adapter = control.getAdapterAtPosition(control.getStackSize() - 1);

									if (typeof adapter != "undefined" && adapter !== null)
										adapter.setValuePair("other", ctx.options.messages.otherLocation);
								}
							})(k, control);
						}
					}
				}
			}
		}

		this.BXCallAllowed = true;

		//set location initialized flag and refresh region & property actual content
		if (BX.Sale.OrderAjaxComponent) BX.Sale.OrderAjaxComponent.locationsCompletion();
	},

	checkMode: function (propId, mode) {
		//if(typeof this.modes[propId] == 'undefined')
		//	this.modes[propId] = {};

		//if(typeof this.modes[propId] != 'undefined' && this.modes[propId][mode])
		//	return true;

		if (mode == "altLocationChoosen") {
			if (this.checkAbility(propId, "canHaveAltLocation")) {
				var input = this.getInputByPropId(this.properties[propId].altLocationPropId);
				var altPropId = this.properties[propId].altLocationPropId;

				if (
					input !== false &&
					input.value.length > 0 &&
					!input.disabled &&
					this.properties[altPropId].valueSource != "default"
				) {
					//this.modes[propId][mode] = true;
					return true;
				}
			}
		}

		return false;
	},

	checkAbility: function (propId, ability) {
		if (typeof this.properties[propId] == "undefined") this.properties[propId] = {};

		if (typeof this.properties[propId].abilities == "undefined") this.properties[propId].abilities = {};

		if (typeof this.properties[propId].abilities != "undefined" && this.properties[propId].abilities[ability])
			return true;

		if (ability == "canHaveAltLocation") {
			if (this.properties[propId].type == "LOCATION") {
				// try to find corresponding alternate location prop
				if (
					typeof this.properties[propId].altLocationPropId != "undefined" &&
					typeof this.properties[this.properties[propId].altLocationPropId]
				) {
					var altLocPropId = this.properties[propId].altLocationPropId;

					if (
						typeof this.properties[propId].control != "undefined" &&
						this.properties[propId].control.getSysCode() == "slst"
					) {
						if (this.getInputByPropId(altLocPropId) !== false) {
							this.properties[propId].abilities[ability] = true;
							return true;
						}
					}
				}
			}
		}

		return false;
	},

	getInputByPropId: function (propId) {
		if (typeof this.properties[propId].input != "undefined") return this.properties[propId].input;

		var row = this.getRowByPropId(propId);
		if (BX.type.isElementNode(row)) {
			var input = row.querySelector('input[type="text"]');
			if (BX.type.isElementNode(input)) {
				this.properties[propId].input = input;
				return input;
			}
		}

		return false;
	},

	getRowByPropId: function (propId) {
		if (typeof this.properties[propId].row != "undefined") return this.properties[propId].row;

		var row = this.controls.scope.querySelector('[data-property-id-row="' + propId + '"]');
		if (BX.type.isElementNode(row)) {
			this.properties[propId].row = row;
			return row;
		}

		return false;
	},

	getAltLocPropByRealLocProp: function (propId) {
		if (typeof this.properties[propId].altLocationPropId != "undefined")
			return this.properties[this.properties[propId].altLocationPropId];

		return false;
	},

	toggleProperty: function (propId, way, dontModifyRow) {
		var prop = this.properties[propId];

		if (typeof prop.row == "undefined") prop.row = this.getRowByPropId(propId);

		if (typeof prop.input == "undefined") prop.input = this.getInputByPropId(propId);

		if (!way) {
			if (!dontModifyRow) BX.hide(prop.row);
			prop.input.disabled = true;
		} else {
			if (!dontModifyRow) BX.show(prop.row);
			prop.input.disabled = false;
		}
	},

	submitFormProxy: function (item, control) {
		var propId = false;
		for (var k in this.properties) {
			if (typeof this.properties[k].control != "undefined" && this.properties[k].control == control) {
				propId = k;
				break;
			}
		}

		// turning LOCATION_ALT_PROP_DISPLAY_MANUAL on\off

		if (item != "other") {
			if (this.BXCallAllowed) {
				this.BXCallAllowed = false;
				setTimeout(function () {
					ctx.fillSelectedShopProp && ctx.fillSelectedShopProp();
					BX.Sale.OrderAjaxComponent.sendRequest();
				}, 20);
			}
		}
	},

	getPreviousAdapterSelectedNode: function (control, adapter) {
		var index = adapter.getIndex();
		var prevAdapter = control.getAdapterAtPosition(index - 1);

		if (typeof prevAdapter !== "undefined" && prevAdapter != null) {
			var prevValue = prevAdapter.getControl().getValue();

			if (typeof prevValue != "undefined") {
				var node = control.getNodeByValue(prevValue);

				if (typeof node != "undefined") return node;

				return false;
			}
		}

		return false;
	},
	getLocationsByZip: function (value, successCallback, notFoundCallback) {
		if (typeof this.indexCache[value] != "undefined") {
			successCallback.apply(this, [this.indexCache[value]]);
			return;
		}

		var ctx = this;

		BX.ajax({
			url: this.options.source,
			method: "post",
			dataType: "json",
			async: true,
			processData: true,
			emulateOnload: true,
			start: true,
			data: {ACT: "GET_LOCS_BY_ZIP", ZIP: value},
			//cache: true,
			onsuccess: function (result) {
				if (result.result) {
					ctx.indexCache[value] = result.data;
					successCallback.apply(ctx, [result.data]);
				} else {
					notFoundCallback.call(ctx);
				}
			},
			onfailure: function (type, e) {
				// on error do nothing
			},
		});
	},
};

(function () {
	"use strict";

	function gcvIsValidEmail(email) {
		return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
	}

	function gcvBaseDomain(host) {
		host = String(host || "")
			.toLowerCase()
			.replace(/:\d+$/, "")
			.trim();

		var parts = host.split(".").filter(Boolean);

		// c93glavcvettorg.axitest.ru -> axitest.ru
		if (parts.length >= 2) {
			return parts.slice(-2).join(".");
		}

		// на крайний случай
		return host || "example.com";
	}

	function gcvBuildFakeEmail(phone) {
		var digits = String(phone || "").replace(/\D+/g, "");
		var local;

		// ВАЖНО: local-part должен содержать буквы — некоторые платёжки режут "чисто цифры"
		if (digits.length >= 6) {
			local = "noemail-" + digits;
		} else {
			local =
				"noemail-order-" +
				Date.now().toString() +
				"-" +
				Math.floor(Math.random() * 1000000).toString();
		}

		// Домен берём “реальный” (база домена сайта), чтобы платёжка не ругалась
		var domain = gcvBaseDomain(window.location.hostname);

		// Ограничим local-part до 64 символов (RFC)
		if (local.length > 64) {
			local = local.slice(0, 64);
		}

		return local + "@" + domain;
	}

	function gcvEnsureCheckoutEmail() {
		// Ваши поля: email = ORDER_PROP_2, телефон = ORDER_PROP_3
		var emailInput = document.querySelector('input[name="ORDER_PROP_2"]');
		if (!emailInput) return;

		var phoneInput = document.querySelector('input[name="ORDER_PROP_3"]');
		var email = (emailInput.value || "").trim();

		if (!email || !gcvIsValidEmail(email)) {
			var phoneVal = phoneInput ? phoneInput.value : "";
			var fakeEmail = gcvBuildFakeEmail(phoneVal);

			// 1) В свойство заказа (именно его часто берут платёжные обработчики)
			emailInput.value = fakeEmail;

			// 2) В поля авторегистрации, если они есть в DOM
			var authEmail = document.querySelector('#bx-soa-auth input[name="NEW_EMAIL"]');
			if (authEmail && !(authEmail.value || "").trim()) {
				authEmail.value = fakeEmail;
			}

			var authLogin = document.querySelector('#bx-soa-auth input[name="NEW_LOGIN"]');
			if (authLogin && !(authLogin.value || "").trim()) {
				authLogin.value = fakeEmail;
			}
		}
	}

	function gcvHookOrderAjax() {
		if (!(window.BX && BX.Sale && BX.Sale.OrderAjaxComponent)) return false;

		var c = BX.Sale.OrderAjaxComponent;

		if (!c.__gcvEmailHooked && typeof c.sendRequest === "function") {
			c.__gcvEmailHooked = true;
			c.__gcvOldSendRequest = c.sendRequest;

			c.sendRequest = function (action, params) {
				if (action === "saveOrderAjax") {
					gcvEnsureCheckoutEmail();
				}
				return c.__gcvOldSendRequest.apply(this, arguments);
			};
		}

		return true;
	}

	var tries = 0;
	var timer = setInterval(function () {
		tries++;
		if (gcvHookOrderAjax() || tries >= 50) {
			clearInterval(timer);
		}
	}, 100);
})();

(function () {
	"use strict";

	function gcvGetConsentCheckboxes() {
		var a = document.getElementById("licenses_order");
		var b = document.getElementById("offer_order");
		var res = [];
		if (a && a.type === "checkbox") res.push(a);
		if (b && b.type === "checkbox") res.push(b);
		return res;
	}

	function gcvUncheckConsents() {
		var cbs = gcvGetConsentCheckboxes();
		if (!cbs.length) return;

		cbs.forEach(function (cb) {
			// Снимаем только если реально отмечено
			if (cb.checked) {
				cb.checked = false;
				// чтобы Aspro/валидатор увидели изменение
				cb.dispatchEvent(new Event("change", { bubbles: true }));
			}
		});
	}

	function gcvShowConsentErrors() {
		// Показываем тексты ошибок, которые уже есть в DOM
		var licErr = document.querySelector('label[data-for="licenses_order"]');
		var offErr = document.querySelector('label[data-for="offer_order"]');

		if (licErr) {
			licErr.classList.remove("hidden");
			licErr.classList.add("error");
		}
		if (offErr) {
			offErr.classList.remove("hidden");
			offErr.classList.add("error");
		}
	}

	function gcvHideConsentErrorsIfOk() {
		var lic = document.getElementById("licenses_order");
		var off = document.getElementById("offer_order");
		var licErr = document.querySelector('label[data-for="licenses_order"]');
		var offErr = document.querySelector('label[data-for="offer_order"]');

		if (lic && lic.checked && licErr) {
			licErr.classList.add("hidden");
		}
		if (off && off.checked && offErr) {
			offErr.classList.add("hidden");
		}
	}

	function gcvBindConsentGuards() {
		var form =
			document.querySelector('form[name="ORDER_FORM"]') ||
			document.querySelector("form.bx-soa-order-form") ||
			document.querySelector("form");

		if (!form || form.__gcvConsentsBound) return;
		form.__gcvConsentsBound = true;

		// Убираем ошибки при ручной отметке
		["licenses_order", "offer_order"].forEach(function (id) {
			var el = document.getElementById(id);
			if (el && !el.__gcvConsentChangeBound) {
				el.__gcvConsentChangeBound = true;
				el.addEventListener("change", function () {
					gcvHideConsentErrorsIfOk();
				});
			}
		});

		// Страховка: Aspro иногда отправляет ajax минуя submit,
		// поэтому перехватываем клики по кнопкам оформления.
		document.addEventListener(
			"click",
			function (e) {
				var btn = e.target && e.target.closest
					? e.target.closest('button, input[type="submit"], a')
					: null;
				if (!btn) return;

				// Кнопка оформления/продолжения (ловим по тексту и типовым классам Aspro)
				var text = (btn.textContent || "").toLowerCase();
				var isOrderButton =
					btn.matches('button[type="submit"], input[type="submit"]') ||
					btn.classList.contains("btn") ||
					btn.classList.contains("btn-default") ||
					btn.classList.contains("btn-lg");

				if (!isOrderButton) return;

				// Срабатываем только на релевантных кнопках
				if (
					text.indexOf("оформ") === -1 &&
					text.indexOf("продол") === -1 &&
					text.indexOf("заказ") === -1
				) {
					return;
				}

				var lic = document.getElementById("licenses_order");
				var off = document.getElementById("offer_order");

				if ((lic && !lic.checked) || (off && !off.checked)) {
					e.preventDefault();
					e.stopPropagation();
					gcvShowConsentErrors();
					alert("Для оформления заказа необходимо подтвердить согласие с политикой конфиденциальности и публичной офертой.");
					return false;
				}
			},
			true
		);

		// Обычный submit (на случай если форма отправляется классически)
		form.addEventListener(
			"submit",
			function (e) {
				var lic = document.getElementById("licenses_order");
				var off = document.getElementById("offer_order");

				if ((lic && !lic.checked) || (off && !off.checked)) {
					e.preventDefault();
					e.stopPropagation();
					gcvShowConsentErrors();
					return false;
				}
			},
			true
		);
	}

	function gcvInitConsents() {
		gcvUncheckConsents();
		gcvBindConsentGuards();
	}

	// Инициализация при загрузке
	if (document.readyState === "loading") {
		document.addEventListener("DOMContentLoaded", gcvInitConsents);
	} else {
		gcvInitConsents();
	}

	// Переинициализация при ajax-перерисовках Bitrix/Aspro
	if (window.BX && typeof BX.addCustomEvent === "function") {
		BX.addCustomEvent("onAjaxSuccess", function () {
			setTimeout(gcvInitConsents, 0);
		});
	}

	// Доп. страховка: если блок условий подгружается/меняется мутациями
	var root = document.querySelector(".bx-soa-cart-conditions") || document.querySelector(".bx-soa") || document.body;
	if (root && window.MutationObserver) {
		var mo = new MutationObserver(function () {
			gcvInitConsents();
		});
		mo.observe(root, { childList: true, subtree: true });
	}
})();