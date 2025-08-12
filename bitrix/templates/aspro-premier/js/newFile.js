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
				get: function () {
					return JSON.parse(_config);
				},
			},
		});

		this.init();
	};

	window.JRegionsConfirm.prototype = {
		nodes: [],

		init: function () {
		},

		bindEvents: function () {
		},

		add: function () {
			let href = location.href;

			let bTop = arAsproOptions.THEME.REGIONALITY_CONFIRM === 'TOP';

			let node = BX.create({
				tag: 'div',
				props: {
					className: 'confirm_region' + (bTop ? ' confirm_region--top' : ''),
				},
				html: `
					<div class="title">
						` + BX.message('REGION_CONFIRM_CITY') + `<span class="city">` + this.config.realTitle + ` ?</span>
					</div>
					<div class="buttons">
						<span><span class="btn btn-default btn-md aprove" data-id="` + this.config.realRegion.ID + `"` + (href ? ' data-href="' + href + '"' : '') + `>` + BX.message('REGION_CONFIRM_YES') + `</span></span>
						<span><span class="btn btn-md btn-transparent js_city_change">` + BX.message('REGION_CONFIRM_NO') + `</span></span>
					</div>
					<span class="jqmClose top-close fill-theme-hover fill-use-svg-999 region-close" title="` + BX.message('REGION_CONFIRM_CLOSE') + `">
						<i class="svg inline close" aria-hidden="true"><svg width="14" height="14"><use xlink:href="` + arAsproOptions.SITE_TEMPLATE_PATH + `/images/svg/header_icons.svg#close-14-14"></use></svg></i>
					</span>
				`,
			});

			if (bTop) {
				let bxPanel = document.querySelector('#panel');
				if (bxPanel) {
					bxPanel.parentNode.insertBefore(node, bxPanel.nextSibling);
				}
				else {
					mobileTarget.insertBefore(node, document.firstChild);
				}
			}
			else {
				let desktopTarget = document.querySelector('header .regions');
				if (desktopTarget) {
					desktopTarget.appendChild(node);
					this.nodes.push(node);
				}

				node = node.cloneNode(true);
				node.classList.add('confirm_region--mobile');
				node.classList.add('confirm_region--top');
				let mobileTarget = document.querySelector('.body') || document.querySelector('.layout');
				if (desktopTarget) {
					mobileTarget.insertBefore(node, mobileTarget.firstChild);
				}
			}
		},

		remove: function () {
			if (this.desktopNode) {
				this.desktopNode.remove();
			}

			if (this.mobileNode) {
				this.mobileNode.remove();
			}
		},
	};
}
