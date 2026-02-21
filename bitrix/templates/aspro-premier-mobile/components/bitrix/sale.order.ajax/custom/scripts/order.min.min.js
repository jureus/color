if (typeof window.readyDOM === 'undefined') {
	window.readyDOM = function(fn) {
		if (document.readyState !== "loading") {
			fn();
		} else {
			document.addEventListener("DOMContentLoaded", fn);
		}
	};
}

readyDOM(function () {
	const $order_wrapper = document.getElementById("bx-soa-order-main");
	if ($order_wrapper) {

		$order_wrapper.addEventListener("click", function (e) {
			// change block
			if (e.target.classList.contains("change-info")) {
				let $parent = e.target.closest(".bx-soa-section");
				$parent.classList.remove("bx-step-completed");
				$parent.classList.remove("bx-selected");

				BX.Sale.OrderAjaxComponent.opened[$parent.id] = true;

				if ($parent.id === BX.Sale.OrderAjaxComponent.deliveryBlockNode.id
					&& BX('pickUpMap') && BX.Sale.OrderAjaxComponent.params.SHOW_PICKUP_MAP === 'Y'
					&& BX.Sale.OrderAjaxComponent.maps
				) {
					setTimeout(BX.proxy(BX.Sale.OrderAjaxComponent.maps.pickUpMapFocusWaiter, BX.Sale.OrderAjaxComponent.maps), 200);
				}
			}

			// change city
			if (e.target.classList.contains("change_city")) {
				$order_wrapper.querySelector(".bx-soa-section-location").classList.toggle("opened");
				$($order_wrapper.querySelector(".bx-soa-section-location")).slideToggle();
			}
		});

		const phoneFixer = function (e) {
			if (e.isCustomEvent) return;

			const isPhoneClass = e.target.classList && e.target.classList.contains("phone");
			const isTelAttr = e.target.getAttribute && e.target.getAttribute("autocomplete") === "tel";

			if (isPhoneClass || isTelAttr) {
				let input = e.target;

				setTimeout(function() {
					let val = input.value;
					let originalVal = val;

					if (/^\+7\s*\(\s*[78]/.test(val)) {
						val = val.replace(/^\+7\s*\(\s*[78]/, "+7 (");
					}
					else if (/^\+7\s*[78]/.test(val)) {
						val = val.replace(/^\+7\s*[78]/, "+7 ");
					}
					else if (/^\+7[78]/.test(val)) {
						val = val.replace(/^\+7[78]/, "+7");
					}

					if (originalVal !== val) {
						input.value = val;
						let event = new Event("input", { bubbles: true });
						event.isCustomEvent = true;
						input.dispatchEvent(event);
					}
				}, 10);
			}
		};

		$order_wrapper.addEventListener("keydown", phoneFixer, true);
		$order_wrapper.addEventListener("input", phoneFixer, true);
		$order_wrapper.addEventListener("paste", phoneFixer, true);
	}
});