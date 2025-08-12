BX.addCustomEvent('onAppearBlockShow', (eventdata) => {
	if (!eventdata.target.classList.contains('video_block')) return;

	const nodeListIFrame = eventdata.target.querySelectorAll('iframe');
	nodeListIFrame.forEach((node) => {
		if (node.dataset.src) {
			node.src = node.dataset.src;
			node.removeAttribute('data-src');
		}
	});
});