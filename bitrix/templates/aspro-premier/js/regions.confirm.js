if (typeof window.JRegionsConfirm === 'undefined') {
	window.JRegionsConfirm = function (config) {
		config = (typeof config === 'object' && config) ? config : {};

		var _private = {
			inited: false,
		};

		let _config = JSON.stringify(config);

		Object.defineProperties(this, {
			inited: {
				get: function () {
					return _private.inited;
				},
				set: function (value) {
					if (value) {
					_private.inited = true;
					}
				},
			},

			config: {
				get: function() {
					return JSON.parse(_config);
				},
			},
		});

		this.init();
	};

	window.JRegionsConfirm.prototype = {
		nodes: [],

		init: function() {
			this.add();
		},

		bindEvents: function() {
			if (this.nodes.length) {
				this.nodes.forEach((node) => {
					if (this.handlers.onNodeClick) {
						node.addEventListener(
							'click',
							BX.proxy(
								this.handlers.onNodeClick,
								this
							)
						);
					}
				});
			}

			if (this.handlers.onNameEnter) {
				let desktopRegionNames = document.querySelectorAll('.regions__chooser');
				if (desktopRegionNames.length) {
					desktopRegionNames.forEach((desktopRegionName) => {
						desktopRegionName.addEventListener(
							'mouseenter',
							BX.proxy(
								this.handlers.onNameEnter,
								this
							)
						);
					});
				}
			}
		},

		unbindEvents: function() {
			if (this.nodes.length) {
				this.nodes.forEach((node) => {
					if (this.handlers.onNodeClick) {
						node.removeEventListener(
							'click',
							BX.proxy(
								this.handlers.onNodeClick,
								this
							)
						);
					}
				});
			}

			if (this.handlers.onNameEnter) {
				let desktopRegionNames = document.querySelectorAll('.regions__chooser');
				if (desktopRegionNames.length) {
					desktopRegionNames.forEach((desktopRegionName) => {
						desktopRegionName.removeEventListener(
							'mouseenter',
							BX.proxy(
								this.handlers.onNameEnter,
								this
							)
						);
					});
				}
			}
		},

		show: function() {
			if (this.nodes.length) {
				this.nodes.forEach((node) => {
					node.classList.remove('hidden');
				});
			}
		},

		hide: function() {
			if (this.nodes.length) {
				this.nodes.forEach((node) => {
					node.classList.add('hidden');
				});
			}
		},

		add: function() {
			if (this.nodes.length) {
				return;
			}

			let href = location.href;
			let bTop = arAsproOptions.THEME.REGIONALITY_CONFIRM === 'TOP' || arAsproOptions.SITE_TEMPLATE_PATH_MOBILE;
			let node = BX.create({
				tag: 'div',
				props: {
					className: 'confirm_region theme-root hidden confirm_region--top' + (bTop ? '' : ' confirm_region--mobile'),
				},
				html: `
					<div class="title">
						` + BX.message('REGION_CONFIRM_CITY') + `<span class="city">` + this.config.realTitle + ` ?</span>
					</div>
					<div class="buttons">
						<span><span class="btn btn-default btn-lg aprove" data-id="` + this.config.realRegion.ID + `"` + (href ? ' data-href="' + href + '"' : '') + `>` + BX.message('REGION_CONFIRM_YES') + `</span></span>
						<span><span class="btn btn-secondary-black btn-lg js_city_change">` + BX.message('REGION_CONFIRM_NO') + `</span></span>
					</div>
					<span class="jqmClose top-close fill-grey-hover region-close" title="` + BX.message('REGION_CONFIRM_CLOSE') + `">
						<i class="svg inline close" aria-hidden="true"><svg width="14" height="14"><use xlink:href="` + arAsproOptions.SITE_TEMPLATE_PATH + `/images/svg/header_icons.svg#close-14-14"></use></svg></i>
					</span>
				`,
			});

			node.confirm = this;

			// mobile
			let bxPanel = document.querySelector('#panel');
			if (bxPanel) {
				bxPanel.parentNode.insertBefore(node, bxPanel.nextSibling);
			}
			else {
				document.body.insertBefore(node, document.body.firstChild);
			}
			this.nodes.push(node);

			if (!bTop) {
				// desktop
				let desktopTarget = document.querySelector('header .regions');
				if (desktopTarget) {
					node = node.cloneNode(true);
					node.classList.remove('confirm_region--top');
					node.classList.remove('confirm_region--mobile');
					node.confirm = this;
					desktopTarget.appendChild(node);
					this.nodes.push(node);
				}
			}

			this.bindEvents();

			// scroll to top on mobile
			/*
			if (
				window.matchMedia('(max-width:991px)').matches ||
				arAsproOptions.SITE_TEMPLATE_PATH_MOBILE ||
				bTop
			) {
				// do not use BX.ready() or readyDOM()
				addEventListener('load', (event) => {
					this.scrollToTop();
				});
			}
			*/
		},

		remove: function() {
			this.unbindEvents();

			if (this.nodes.length) {
				this.nodes.forEach((node) => {
					node.remove();
				});
			}

			this.nodes = [];
		},

		showPopup: function() {
			let href = location.href.replace(location.origin, '');

			let trigger = BX.create({
				tag: 'div',
				attrs: {
					'data-event': 'jqm',
					'data-name': 'city_chooser_small',
					'data-param-form_id': 'city_chooser',
					'data-param-url': encodeURIComponent(href),
				},
			});

			BX.append(trigger, document.body);
			$(trigger).jqmEx();

			// do not click with mobile template
			if (!arAsproOptions.SITE_TEMPLATE_PATH_MOBILE) {
				BX.fireEvent(trigger, 'click');
			}

			trigger.remove();
		},

		showMenu: function() {
			BX.fireEvent(document.querySelector('#mobileheader .burger'), 'click');
			BX.fireEvent(document.querySelector('.mobilemenu__menu--regions > ul > li > div > a > .toggle_block'), 'click');
		},

		scrollToTop: function() {
			if (this.nodes.length) {
				if (typeof scrollToBlock === 'function') {
					scrollToBlock(this.nodes[0]);
				}
				else {
					window.scrollTo(0, 0);
				}
			}
		},

		handlers: {
			onNodeClick: function(event) {
				event = event || window.event;
				event.stopPropagation();

				let target = event.target || event.srcElement;

				if (target.closest('.js_city_change')) {
					// no
					if (
						window.matchMedia('(min-width:992px)').matches &&
						!arAsproOptions.SITE_TEMPLATE_PATH_MOBILE
					) {
						// desktop
						this.showPopup();
					}
					else {
						// mobile
						this.showMenu();
					}
				}
				else if (target.closest('.aprove')) {
					this.remove();

					// yes
					setCookieOnDomains('current_region', this.config.realRegion.ID);

					if (
						this.config.realLocation &&
						this.config.realLocation.ID
					) {
						setCookieOnDomains('current_location', this.config.realLocation.ID);
					}
					else {
						setCookieOnDomains('current_location', '', {expires: -1});
					}

					location.href = this.config.realRegion.URL ? this.config.realRegion.URL : location.href;
				}
				else if (target.closest('.top-close')) {
					// close
					this.hide();

					if (
						this.config.currentRegion &&
						this.config.currentRegion.ID
					) {
						setCookieOnDomains('current_region', this.config.currentRegion.ID);
					}
				}
			},

			onNameEnter: function(event) {
				this.show();
			},
		},
	};

	window.JRegionsConfirm.get = function(config) {
		if (!window.JRegionsConfirm.instance) {
			window.JRegionsConfirm.instance = new JRegionsConfirm(config);
		}

		return window.JRegionsConfirm.instance;
	}
}
