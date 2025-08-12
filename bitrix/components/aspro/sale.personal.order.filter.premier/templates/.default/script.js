if (typeof window.JOrdersFilter === 'undefined') {
	window.JOrdersFilter = function (node, config) {
		node = (typeof node === 'object' && node && node instanceof Node) ? node : ((typeof node === 'string' && node.length) ? document.querySelector(node) : null);
		config = (typeof config === 'object' && config) ? config : {};

		this.node = node;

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

	window.JOrdersFilter.prototype = {
		node: null,
		nodes: {
			form: null,
			clear: null,
			submit: null,
		},
		busy: false,

		get active() {
			let result = false;

			if (this.nodes.form) {
				let radios = this.nodes.form.querySelectorAll('input[type="radio"]:checked');
				Array.prototype.slice.call(radios).every((radio) => {
					let id = radio.getAttribute('id');
					let name = radio.getAttribute('name');
					let value = id.replace(name + '_', '');

					if (value != 'ANY') {
						result = true;

						return false;
					}

					return true;
				});
			}

			return result;
		},

		get url() {
			let url = new URL(location.href);
			url.searchParams.set('show_all', 'Y');

			let radios = this.nodes.form.querySelectorAll('input[type="radio"]:checked');
			for (let i = 0, cnt = radios.length; i < cnt; ++i) {
				let name = radios[i].getAttribute('name');
				let linkUrl = new URL(radios[i].value, location.origin);
				
				if (name === 'by_status') {
					url.searchParams.delete('filter_status');
					url.searchParams.delete('filter_canceled');

					if (linkUrl.searchParams.has('filter_status')) {
						url.searchParams.set('filter_status', linkUrl.searchParams.get('filter_status'))
					}
					if (linkUrl.searchParams.has('filter_canceled')) {
						url.searchParams.set('filter_canceled', linkUrl.searchParams.get('filter_canceled'))
					}
				}
				else if (name === 'by_payed') {
					url.searchParams.delete('filter_payed');

					if (linkUrl.searchParams.has('filter_payed')) {
						url.searchParams.set('filter_payed', linkUrl.searchParams.get('filter_payed'))
					}
				}
				else if (name === 'by_year') {
					url.searchParams.delete('filter_date_from');
					url.searchParams.delete('filter_date_to');

					if (linkUrl.searchParams.has('filter_date_from')) {
						url.searchParams.set('filter_date_from', linkUrl.searchParams.get('filter_date_from'))
					}
					if (linkUrl.searchParams.has('filter_date_to')) {
						url.searchParams.set('filter_date_to', linkUrl.searchParams.get('filter_date_to'))
					}
				}
			}

			return url.pathname + url.search;
		},

		init: function () {
			if (!this.inited) {
				this.inited = true;

				this.node.ordersfilter = this;

				if (this.node) {
					this.nodes.form = this.node.querySelector('form');
					if (this.nodes.form) {
						this.nodes.submit = this.nodes.form.querySelector('.btn[name="set_filter"]');
						this.nodes.clear = this.nodes.form.querySelector('.btn[name="del_filter"]');
					}

					this.bindEvents();
				}
			}
		},
	
		bindEvents: function() {
			if (this.nodes.form) {
				if (typeof this.handlers.onFormSubmit === 'function') {
					BX.bind(
						this.nodes.form,
						'submit',
						BX.proxy(
							this.handlers.onFormSubmit,
							this
						)
					);
				}
			}

			if (typeof this.handlers.onLinkClick === 'function') {
				BX.bindDelegate(
					this.node,
					'click',
					{
						tag: 'a',
					},
					BX.proxy(
						this.handlers.onLinkClick,
						this
					)
				);
			}

			if (this.nodes.clear) {
				if (typeof this.handlers.onClearClick === 'function') {
					BX.bind(
						this.nodes.clear,
						'click',
						BX.proxy(
							this.handlers.onClearClick,
							this
						)
					);
				}
			}
		},

		unbindEvents: function() {
			if (this.nodes.form) {
				if (typeof this.handlers.onFormSubmit === 'function') {
					BX.unbind(
						this.nodes.form,
						'submit',
						BX.proxy(
							this.handlers.onFormSubmit,
							this
						)
					);
				}
			}

			if (this.nodes.clear) {
				if (typeof this.handlers.onClearClick === 'function') {
					BX.unbind(
						this.nodes.clear,
						'click',
						BX.proxy(
							this.handlers.onClearClick,
							this
						)
					);
				}
			}
		},
		
		handlers: {
			onLinkClick: function(event) {
				event = event || window.event;
				event.preventDefault();

				let target = event.target;
				if (target) {
					let link = target.closest('a');
					if (
						link &&
						link.classList.contains('dropdown-menu-item')
					) {
						let url = link.getAttribute('href');

						if (this.nodes.form) {
							let radio = this.nodes.form.querySelector('input[type="radio"][value="' + url + '"]');
							if (radio) {
								radio.checked = true;
							}
						}

						this.selectLink(link);
						this.updateUrls();
						this.refreshList();
					}
				}
			},

			onClearClick: function(event) {
				event = event || window.event;
				event.preventDefault();

				if (this.nodes.form) {
					if (this.nodes.clear) {
						this.nodes.clear.classList.add('loadings');
					}

					let url = this.nodes.form.getAttribute('action');
					location.href = url;
				}
			},

			onFormSubmit: function(event) {
				event = event || window.event;
				event.preventDefault();

				if (this.nodes.form) {
					let radios = this.nodes.form.querySelectorAll('input[type="radio"]:checked');
					for (let i = 0, cnt = radios.length; i < cnt; ++i) {
						let url = radios[i].value;
						let name = radios[i].getAttribute('name');

						if (this.node) {
							let link = this.node.querySelector('.filter-panel__main-info .dropdown-select[data-name="' + name + '"] a.dropdown-menu-item[href="' + url + '"]');
							this.selectLink(link);
						}
					}

					this.updateUrls();
					this.refreshList();
				}
			},
		},

		updateUrls: function() {
			let url = new URL(this.url, location.origin);
			let radios = this.nodes.form.querySelectorAll('input[type="radio"]');

			for (let i = 0, cnt = radios.length; i < cnt; ++i) {
				let name = radios[i].getAttribute('name');
				let linkUrl = new URL(radios[i].value, location.origin);
				let oldUrl = radios[i].value;
				
				if (name === 'by_status') {
					linkUrl.searchParams.delete('filter_payed');
					linkUrl.searchParams.delete('filter_date_from');
					linkUrl.searchParams.delete('filter_date_to');

					if (url.searchParams.has('filter_payed')) {
						linkUrl.searchParams.set('filter_payed', url.searchParams.get('filter_payed'))
					}
					if (url.searchParams.has('filter_date_from')) {
						linkUrl.searchParams.set('filter_date_from', url.searchParams.get('filter_date_from'))
					}
					if (url.searchParams.has('filter_date_to')) {
						linkUrl.searchParams.set('filter_date_to', url.searchParams.get('filter_date_to'))
					}
				}
				else if (name === 'by_payed') {
					linkUrl.searchParams.delete('filter_status');
					linkUrl.searchParams.delete('filter_canceled');
					linkUrl.searchParams.delete('filter_date_from');
					linkUrl.searchParams.delete('filter_date_to');

					if (url.searchParams.has('filter_status')) {
						linkUrl.searchParams.set('filter_status', url.searchParams.get('filter_status'))
					}
					if (url.searchParams.has('filter_canceled')) {
						linkUrl.searchParams.set('filter_canceled', url.searchParams.get('filter_canceled'))
					}
					if (url.searchParams.has('filter_date_from')) {
						linkUrl.searchParams.set('filter_date_from', url.searchParams.get('filter_date_from'))
					}
					if (url.searchParams.has('filter_date_to')) {
						linkUrl.searchParams.set('filter_date_to', url.searchParams.get('filter_date_to'))
					}
				}
				else if (name === 'by_year') {
					linkUrl.searchParams.delete('filter_status');
					linkUrl.searchParams.delete('filter_canceled');
					linkUrl.searchParams.delete('filter_payed');

					if (url.searchParams.has('filter_status')) {
						linkUrl.searchParams.set('filter_status', url.searchParams.get('filter_status'))
					}
					if (url.searchParams.has('filter_canceled')) {
						linkUrl.searchParams.set('filter_canceled', url.searchParams.get('filter_canceled'))
					}
					if (url.searchParams.has('filter_payed')) {
						linkUrl.searchParams.set('filter_payed', url.searchParams.get('filter_payed'))
					}
				}

				let newUrl = linkUrl.pathname + linkUrl.search;
				radios[i].value = newUrl;

				if (this.node) {
					let link = this.node.querySelector('.filter-panel__main-info .dropdown-select[data-name="' + name + '"] a.dropdown-menu-item[href="' + oldUrl + '"]');
					if (link) {
						link.setAttribute('href', newUrl);
					}
					else {
						let span = this.node.querySelector('.filter-panel__main-info .dropdown-select[data-name="' + name + '"] span.dropdown-menu-item[data-url="' + oldUrl + '"]');
						if (span) {
							span.dataset.url = newUrl;
						}
					}
				}
			}
		},

		selectLink: function(link) {
			if (link) {
				let dropdown = link.closest('.dropdown-select');
				if (dropdown) {
					let url = link.getAttribute('href');
					let html = link.innerHTML;
					
					// unset old current item (span => a)
					let currentSpan = dropdown.querySelector('.dropdown-menu-item--current');
					if (currentSpan) {
						let currentHtml = currentSpan.innerHTML;
						let currentUrl = currentSpan.dataset.url;
						let currentLink = BX.create({
							tag: 'a',
							props: {
								className: 'dropdown-menu-item dark_link',
							},
							attrs: {
								href: currentUrl,
							},
							html: currentHtml,
						});
						currentSpan.replaceWith(currentLink);
					}

					// set new current item (a => span)
					let newSpan = BX.create({
						tag: 'span',
						props: {
							className: 'dropdown-menu-item color_222 dropdown-menu-item--current',
						},
						dataset: {
							url: url,
						},
						html: html,
					});
					link.replaceWith(newSpan);

					// change dropdown title
					let dropdownTitle = dropdown.querySelector('.dropdown-select__title');
					if (dropdownTitle) {
						dropdownTitle.classList.remove('opened');

						let span = dropdownTitle.querySelector(':scope > span');
						if (span) {
							span.innerHTML = html;
						}
					}

					let dropdownList = dropdown.querySelector('.dropdown-select__list');
					if (dropdownList) {
						dropdownList.style.display = 'none';
					}
				}		
			}
		},

		refreshList: function() {
			if (this.busy) {
				return;
			}

			this.busy = true;

			if (
				window.History.enabled ||
				window.history.pushState != null
			) {
				window.history.pushState(null, document.title, this.url);

				if (this.config.ordersContainer) {
					let ordersContainer = document.querySelector(this.config.ordersContainer);
					if (ordersContainer) {
						ordersContainer.classList.add('loading-state-before');

						if (this.nodes.submit) {
							this.nodes.submit.classList.add('loadings');
						}
	
						BX.ajax({
							url: this.url,
							data: {
								AJAX_POST: 'Y',
							},
							method: 'POST',
							dataType: 'html',
							async: true,
							processData: false,
							scriptsRunFirst: false,
							emulateOnload: false,
							start: true,
							cache: false,
							onsuccess: BX.proxy(
								function(response) {
									this.busy = false;

									if (this.node) {
										let obData = BX.processHTML(response);
										let html = obData.HTML;
										ordersContainer.outerHTML = html;
										BX.ajax.processScripts(obData.SCRIPT);
	
										this.refreshActive();
										ordersContainer.classList.remove('loading-state-before');
										if (this.nodes.submit) {
											this.nodes.submit.classList.remove('loadings');
										}
									}
								},
								this
							),
							onfailure: function() {
								this.busy = false;

								ordersContainer.classList.remove('loading-state-before');
								if (this.nodes.submit) {
									this.nodes.submit.classList.remove('loadings');
								}
							},
						});
					}
				}
			}
			else {
				location.href = this.url;
			}
		},

		refreshActive: function() {
			let active = this.active;

			if (this.node) {
				let activeMarks = this.node.querySelectorAll('.filter_title');
				if (active) {
					activeMarks.forEach((mark) => {
						mark.classList.add('active-filter');
					});
				}
				else {
					activeMarks.forEach((mark) => {
						mark.classList.remove('active-filter');
					});
				}
			}

			if (this.nodes.form) {
				let activeMarks = this.nodes.form.querySelectorAll('.filter_title');
				if (active) {
					activeMarks.forEach((mark) => {
						mark.classList.add('active-filter');
					});

					this.nodes.clear.style.display = '';
				}
				else {
					activeMarks.forEach((mark) => {
						mark.classList.remove('active-filter');
					});

					this.nodes.clear.style.display = 'none';
				}
			}
		},
	};
}