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
            //change block
            if (e.target.classList.contains("change-info")) {
                let $parent = e.target.closest(".bx-soa-section");
                if ($parent) {
                    $parent.classList.remove("bx-step-completed");
                    $parent.classList.remove("bx-selected");

                    if (typeof BX !== "undefined" && BX.Sale && BX.Sale.OrderAjaxComponent && BX.Sale.OrderAjaxComponent.opened) {
                        BX.Sale.OrderAjaxComponent.opened[$parent.id] = true;

                        if (BX.Sale.OrderAjaxComponent.deliveryBlockNode && $parent.id === BX.Sale.OrderAjaxComponent.deliveryBlockNode.id
                            && document.getElementById('pickUpMap') && BX.Sale.OrderAjaxComponent.map) {
                            setTimeout(function () {
                                if (BX.Sale.OrderAjaxComponent.map.container && typeof BX.Sale.OrderAjaxComponent.map.container.fitToViewport === "function") {
                                    BX.Sale.OrderAjaxComponent.map.container.fitToViewport();
                                }
                            }, 200);
                        }
                    }
                }
            }

            // change city
            if (e.target.classList.contains("change_city")) {
                let locationSection = $order_wrapper.querySelector(".bx-soa-section-location");
                if (locationSection) {
                    locationSection.classList.toggle("opened");
                    if (window.jQuery || window.$) {
                        $(locationSection).slideToggle();
                    }
                }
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