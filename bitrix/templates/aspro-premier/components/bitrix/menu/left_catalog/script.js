BX.Aspro.Utils.readyDOM(() => {
	const nodeLeftMenu = document.querySelector('.left-menu');
	if (nodeLeftMenu) {
		BX.Aspro.Loader.addExt('menu_aim').then(() => {
			$('.left-menu__container').menuAim({
				rowSelector: ' > .left-menu__wrapper > .left-menu__item > .left-menu__item-container',
				activate: (target) => {
					const $nodeContainer = $(target);
					$nodeContainer.addClass('hovered');
					
					/* clone parent sidebar */
					if ($nodeContainer.hasClass('left-menu__item-container--has-child')) {
						const $nodeSidebarContainer = $nodeContainer.find(' > .left-menu__sidebar');
						const $nodeSidebarContent = $nodeSidebarContainer.find(' > .left-menu__sidebar-content');
		
						if (!$nodeSidebarContent.length) {
							const $nodeParentSidebarContent = $(target).parent().closest('.left-menu__item-container').find(' > .left-menu__sidebar .left-menu__sidebar-content');
							if ($nodeParentSidebarContent.length) {
								$nodeParentSidebarContent.clone().appendTo($nodeSidebarContainer);
							}
						}
					}
				},
				deactivate: (target) => {
					const $nodeContainer = $(target);
					$nodeContainer.removeClass('hovered');
				},
				exitMenu: () => true,
			})
		});
	}
});