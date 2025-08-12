BX.namespace('Aspro.SmartSearch.Input');

(() => {
	class JAsproSmartSearchInput {
		constructor(node, params, result) {
			node = typeof node === 'string' && node ? document.querySelector(node) : node;
			node = typeof node === 'object' && node && node instanceof Node ? node : null;
			this.node = node;

			params = typeof params === 'object' && params ? params : {};
			this.params = params;

			result = typeof result === 'object' && result ? result : {};
			this.result = result;

			this.syncHistory();

			if (this.node) {
				this.bindEvents();
			}
		}
	
		bindEvents() {
			if (!this.node) {
				return;
			}

			BX.bind(
				this.node, 
				'focus', 
				BX.proxy(
					this.onInputFocus,
					this
				)
			);
		}
	
		unbindEvents() {
			if (!this.node) {
				return;
			}

			BX.unbind(
				this.node, 
				'focus', 
				BX.proxy(
					this.onInputFocus,
					this
				)
			);
		}

		load(assets) {
			return new Promise((resolve, reject) => {
				assets = BX.Type.isObject(assets) ? assets : {};
				const ext2load = BX.Type.isArray(assets.ext) ? assets.ext : [];
				const css2load = BX.Type.isArray(assets.css) ? assets.css : [];
				const js2load = BX.Type.isArray(assets.js) ? assets.js : [];

				BX.loadExt(ext2load).then(() => {
					if (css2load.length) {
						BX.loadCSS(css2load, () => {
							if (js2load) {
								BX.loadScript(js2load, () => {
									resolve();
								});
							} else {
								resolve();
							}
						});
					} else {
						if (js2load) {
							BX.loadScript(js2load, () => {
								resolve();
							});
						} else {
							resolve();
						}
					}
				});
			});
		}

		syncHistory() {
			if (this.result.history?.enabled) {
				if (
					this.result.history.hash
					&& typeof localStorage === 'object'
					&& localStorage
				) {
					localStorage.setItem('aspro-search-history-sync', this.result.history.hash);
				}
			}
		}
	
		onInputFocus() {
			if (!this.node) {
				return;
			}

			this.unbindEvents();
	
			if (this.result.suggest?.enabled) {
				this.load(this.result.suggest?.load).then(() => {
					if (BX.Type.isFunction(BX.Aspro.SmartSearch.Suggest)) {
						(new BX.Aspro.SmartSearch.Suggest(this.node, this.result.suggest?.params)).importTemplate();
					}
				});
			}

			if (this.result.history?.enabled) {
				this.load(this.result.history?.load).then(() => {
					if (BX.Type.isFunction(BX.Aspro.SmartSearch.History)) {
						(new BX.Aspro.SmartSearch.History(this.node, this.result.history?.params)).importTemplate();
					}
				});
			}
		}
	}

	BX.Aspro.SmartSearch.Input = JAsproSmartSearchInput;
})();
