BX.bindDelegate(
	document, 
	"click", 
	{
		class: 'choise'
	}, 
	function () {
		var $this = $(this);
		if (typeof $this.data("block") !== "undefined") {
			var block = $this.attr("data-block");

			try {
				var $block = BX(block) ? $("#" + block) : $(".detail-block." + block);
			} catch (e) {
				var $block = $(block);
			}

			if (!$block.length) return;

			if ($block.closest(".tab-pane").length) {
				var offset = -206;
				if (typeof arAsproOptions !== "undefined") {
					if (window.matchMedia("(max-width:991px)").matches) {
						offset = arAsproOptions.THEME.HEADER_MOBILE_FIXED !== "Y" || arAsproOptions.THEME.HEADER_MOBILE_SHOW !== "ALWAYS"
							? -187 + 62
							: -187
					} else {
						offset = arAsproOptions.THEME.TOP_MENU_FIXED !== "Y"
							? -206 + 81
							: -206;
					}
				}

				$block.data("offset", offset);
				
				const blockID = $block.closest('.tab-pane').attr('id');
				$(`.ordered-block a[href='#${blockID}']`).click();
			}

			scrollToBlock($block);
		}
	}
);