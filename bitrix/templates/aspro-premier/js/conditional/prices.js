BX.Aspro.Utils.readyDOM(() => {
	let lastTarget = null;
	let handler = function(event) {
		event = event || window.event;
		let target = event.target || event.srcElement;
	
		if (target) {
			if (target.closest('.price__popup-toggle')) {
				if (typeof BX.Aspro.xPopover !== 'function') {
					target.classList.add('animate');

					if (lastTarget) {
						lastTarget.classList.remove('animate');
					}
					else {
						BX.Aspro.Loader.add({
							ext: 'popover',
						}).then(() => {
							BX.unbind(
								document.body,
								'click',
								handler
							);
							
							lastTarget.classList.remove('animate');
							BX.fireEvent(lastTarget, 'click');								
						});
					}

					lastTarget = target;
				}
			}
		}
	}

	BX.bind(
		document.body,
		'click',
		handler
	);
});