BX.Aspro.Utils.readyDOM(() => {
	const containerEl = document.querySelector(".mixitup-container");
	if (containerEl) {
		var config = {
			selectors: {
				target: '[data-ref="mixitup-target"]',
			},
			animation: {
				effects: "", // Set a 'stagger' effect for the loading animation
			},
			load: {
				filter: "none", // Ensure all targets start from hidden (i.e. display: none;)
			},
			animation: {
				duration: 350,
			},
			controls: {
				scope: "local",
			},
			callbacks: {
				onMixStart: function (state) {
					// console.log(state);
				},
				onMixClick: function (state, event) {
					let $item = event.target.children.length ? event.target : event.target.parentElement;
					$($item).siblings().removeClass("color-theme head-block__item--active active");
					$($item).addClass("color-theme head-block__item--active active");
				},
				onMixEnd: function () {
					// InitLazyLoad();
				},
			},
		};
		var mixer = mixitup(containerEl, config);

		containerEl.classList.add("mixitup-ready");

		mixer.show().then(function () {
			// Remove the stagger effect for any subsequent operations
			mixer.configure({
				animation: {
					effects: "fade scale",
				},
			});
		});
	}

	// dropdown-select change item
	BX.bindDelegate(document, 'click', {class: 'dropdown-select__list'}, function() {
		if (!this.closest('.mixitup-item')) return;

		const nodeDropdown = this.closest('.dropdown-select');
		const nodeDropdownText = nodeDropdown.querySelector('.dropdown-select__title span');
		const nodeDropdownTitle = nodeDropdown.querySelector('.dropdown-select__title.opened');
		if (nodeDropdownText) {
			nodeDropdownText.innerText = this.innerText;
		}
		if (nodeDropdownTitle) {
			nodeDropdownTitle.click();
		}
	});
})