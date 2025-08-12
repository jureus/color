if (typeof window.JRegionsDefine === 'undefined') {
	window.JRegionsDefine = function () {
		var _private = {
			inited: false,
		};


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
		});

		this.init();
	};

	window.JRegionsDefine.prototype = {
		get selectedRegion() {
			return this.getCookie('current_region');
		},

		get selectedLocation() {
			return this.getCookie('current_location');
		},

		get currentRegion() {
			if (
				this.define.result &&
				this.define.result.currentRegion
			) {
				return this.define.result.currentRegion;
			}

			if (arAsproOptions.REGIONALITY.CURRENT_REGION_ID) {
				return {
					ID: arAsproOptions.REGIONALITY.CURRENT_REGION_ID,
				};
			}
			
			return null;
		},

		get realRegion() {
			if (
				this.define.result &&
				BX.Type.isObject(this.define.result.realRegion) &&
				!BX.Type.isArray(this.define.result.realRegion) &&
				this.define.result.realRegion
			) {
				return this.define.result.realRegion;
			}

			return null;
		},

		get realLocation() {
			if (
				this.define.result &&
				this.define.result.realLocation
			) {
				return this.define.result.realLocation;
			}

			return null;
		},

		get realTitle() {
			if (
				this.define.result &&
				this.define.result.realTitle
			) {
				return this.define.result.realTitle;
			}

			return '';
		},

		init: function() {
			if (
				arAsproOptions.THEME.USE_REGIONALITY === 'Y' &&
				(
					!this.selectedRegion ||
					(
						this.currentRegion &&
						this.selectedRegion != this.currentRegion.ID
					)
				)
			) {
				if (
					this.currentRegion &&
					this.currentRegion.ID
				) {
					// set cookie of current region
					// this.default();
				}

				this.define().then(() => {
					if (
						this.realRegion &&
						(
							!this.currentRegion ||
							this.currentRegion.ID != this.realRegion.ID
						)
					) {
						this.confirm();

						console.log(this.realRegion);
						console.log(this.currentRegion);
					}

					if (
						this.realRegion &&
						this.currentRegion &&
						this.currentRegion.ID == this.realRegion.ID
					) {
						// set cookie of current region
						this.default();
					}
				}).catch(
					function(error) {
						throw error;
					}
				);
			}
		},

		getCookie: function(name) {
			let matches = document.cookie.match(new RegExp("(?:^|; )" + name.replace(/([\.$?*|{}\(\)\[\]\\\/\+^])/g, '\\$1') + "=([^;]*)"));

			return matches ? decodeURIComponent(matches[1]) : undefined;
		},

		define: async function() {
			return new Promise((resolve, reject) => {
				if (!this.define.result) {
					this.define.result = {};
	
					let componentAction = 'define';
					let componentName = 'aspro:regionality.list.premier';
					let sessid = BX.message('bitrix_sessid');
					let lang = BX.message('LANGUAGE_ID');
					let siteId = BX.message('SITE_ID');
					let showCity = arAsproOptions.THEME.REGIONALITY_CITY_IN_HEADER === 'Y' ? 'Y' : 'N';
					let url = location.href.replace(location.origin, '');
	
					return BX.ajax({
						url: '/bitrix/services/main/ajax.php?mode=ajax&c=' + encodeURIComponent(componentName) +'&action=' + componentAction + '&sessid=' + sessid + '&SITE_ID=' + siteId + '&siteId=' + siteId + '&lang=' + lang + '&url=' + encodeURIComponent(url) + '&showCity=' + showCity,
						method: 'POST',
						async: true,
						processData: true,
						scriptsRunFirst: true,
						emulateOnload: true,
						start: true,
						cache: false,
						dataType: 'json',
						onsuccess: (response) => {
							if (
								typeof response === 'object' &&
								response &&
								typeof response.data === 'object' &&
								response.data
							) {
								this.define.result = response.data;
								resolve(this.define.result);
							}
						},
						onfailure: function() {
							reject();
						}
					});
				}
				else {
					return this.define.result;
				}
			});
		},

		default: function() {
			BX.loadExt('aspro_set_cookie_on_domains').then(
				() => {
					setCookieOnDomains('current_region', this.currentRegion.ID);
					setCookieOnDomains('current_location', '', {expires: -1});
				},
			);
		},

		confirm: function() {
			BX.loadExt('aspro_regions.confirm').then(
				() => {
					BX.ready(() => {
						JRegionsConfirm.get(this.define.result).show();
					});
				}
			);
		},
	};
}

BX.ready(function() {
	new JRegionsDefine();
});