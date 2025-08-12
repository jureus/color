if (typeof window.JCountryPhoneSet === 'undefined') {
	window.JCountryPhoneSet = function(node, config) {
		node = (typeof node === 'object' && node && node instanceof Node) ? node : null;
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
	}

	window.JCountryPhoneSet.prototype = {
		node: null,
		selectedCountries: null,
		favoriteCountries: null,
		dataUrl: '',
		loadDataPromise: null,

		init: function() {
			if (!this.inited) {
				this.dataUrl = this.node.dataset.url;

				let block = this.node.closest('.block');
				if (block) {
					this.selectedCountries = block.querySelector('input[name^="PHONE_CITIES"]');
					this.favoriteCountries = block.querySelector('input[name^="PHONE_CITIES_FAVORITE"]');			
				}

				if (
					this.selectedCountries &&
					this.favoriteCountries
				) {
					this.mk();
					this.inited = true;
				}
			}
		},

		bindEvents: function() {
			if (typeof this.handlers.onButtonMoveClick === 'function') {
				BX.bindDelegate(
					this.node,
					'click',
					{
						tag: 'input',
						class: 'countryphoneset__move',
					},
					BX.proxy(
						this.handlers.onButtonMoveClick,
						this
					)
				);
			}

			if (typeof this.handlers.onButtonCopyAddClick === 'function') {
				BX.bindDelegate(
					this.node,
					'click',
					{
						tag: 'input',
						class: 'countryphoneset__copy--add',
					},
					BX.proxy(
						this.handlers.onButtonCopyAddClick,
						this
					)
				);
			}

			if (typeof this.handlers.onButtonCopyRmClick === 'function') {
				BX.bindDelegate(
					this.node,
					'click',
					{
						tag: 'input',
						class: 'countryphoneset__copy--rm',
					},
					BX.proxy(
						this.handlers.onButtonCopyRmClick,
						this
					)
				);
			}

			if (typeof this.handlers.onSelectKeyDown === 'function') {
				BX.bindDelegate(
					this.node,
					'keydown',
					{
						tag: 'select',
					},
					BX.proxy(
						this.handlers.onSelectKeyDown,
						this
					)
				);
			}

			if (typeof this.handlers.onSelectChange === 'function') {
				BX.bindDelegate(
					this.node,
					'change',
					{
						tag: 'select',
					},
					BX.proxy(
						this.handlers.onSelectChange,
						this
					)
				);
			}

			if (typeof this.handlers.onSearch === 'function') {
				BX.bindDelegate(
					this.node,
					'keyup',
					{
						tag: 'input',
						attrs: {
							type: 'text',
						}
					},
					BX.proxy(
						this.handlers.onSearch,
						this
					)
				);

				BX.bindDelegate(
					this.node,
					'paste',
					{
						tag: 'input',
						attrs: {
							type: 'text',
						}
					},
					BX.proxy(
						this.handlers.onSearch,
						this
					)
				);

				BX.bindDelegate(
					this.node,
					'cut',
					{
						tag: 'input',
						attrs: {
							type: 'text',
						}
					},
					BX.proxy(
						this.handlers.onSearch,
						this
					)
				);
			}
		},

		unbindEvents: function() {
		},

		mk: function() {
			if (!this.inited) {
				this.node.innerHTML = `
					<div class="countryphoneset__search">
						<input type="text" value="" placeholder="` + BX.message('COUNTRYPHONESET_SEARCH') + `" />
					</div>

					<div class="countryphoneset__columns">
						<div class="countryphoneset__column">
							<div class="title_wrapper"><div class="subtitle">` + BX.message('COUNTRYPHONESET_ALL') + `</div></div>
							<select class="countryphoneset__list countryphoneset__list--all" multiple size="8">
							</select>
						</div>

						<div class="countryphoneset__column">
							<input type="button" class="countryphoneset__copy countryphoneset__copy--add" value="&nbsp; > &nbsp;" title="` + BX.message('COUNTRYPHONESET_COPY_ADD') + `" disabled>
							<input type="button" class="countryphoneset__copy countryphoneset__copy--rm" value="&nbsp; < &nbsp;" title="` + BX.message('COUNTRYPHONESET_COPY_RM') + `" disabled>
						</div>

						<div class="countryphoneset__column">
							<div class="title_wrapper"><div class="subtitle">` + BX.message('COUNTRYPHONESET_SELECTED') + `</div></div>
							<select class="countryphoneset__list countryphoneset__list--selected" multiple size="8">
							</select>
						</div>

						<div class="countryphoneset__column">
							<input type="button" class="countryphoneset__copy countryphoneset__copy--add countryphoneset__copy--favorite" value="&nbsp; > &nbsp;" title="` + BX.message('COUNTRYPHONESET_COPY_ADD') + `" disabled>
							<input type="button" class="countryphoneset__copy countryphoneset__copy--rm countryphoneset__copy--favorite" value="&nbsp; < &nbsp;" title="` + BX.message('COUNTRYPHONESET_COPY_RM') + `" disabled>
						</div>

						<div class="countryphoneset__column">
							<div class="title_wrapper"><div class="subtitle">` + BX.message('COUNTRYPHONESET_FAVORITE') + `</div></div>
							<select name="countryphoneset__list--favorite[]" class="countryphoneset__list countryphoneset__list--favorite" multiple size="8">
							</select>
						</div>

						<div class="countryphoneset__column">
							<input type="button" class="countryphoneset__move countryphoneset__move--up" value="` + BX.message('COUNTRYPHONESET_MOVE_UP') + `" title="` + BX.message('COUNTRYPHONESET_MOVE_UP') + `">
							<input type="button" class="countryphoneset__move countryphoneset__move--down" value="` + BX.message('COUNTRYPHONESET_MOVE_DOWN') + `" title="` + BX.message('COUNTRYPHONESET_MOVE_DOWN') + `">
						</div>
					</div>
				`;

				this.loadData().then((countries) => {
					let allOptions = selectedOptions = favoriteOptions = '';

					if (countries) {
						let selectedCountries = this.selectedCountries.value ? this.selectedCountries.value.split(',') : [];
						let favoriteCountries = this.favoriteCountries.value ? this.favoriteCountries.value.split(',') : [];

						for (let i = 0, c = countries.length; i < c; ++i) {
							allOptions += '<option value="' + countries[i].iso2 + '">' + countries[i].name + '</option>\n';

							if (!selectedCountries.length || selectedCountries.includes(countries[i].iso2)) {
								selectedOptions += '<option value="' + countries[i].iso2 + '">' + countries[i].name + '</option>\n';
							}
						}

						for (let i = 0, c = favoriteCountries.length; i < c; ++i) {
							for (let j = 0, cc = countries.length; j < cc; ++j) {
								if (countries[j].iso2 == favoriteCountries[i]) {
									if (!selectedCountries.length || selectedCountries.includes(countries[j].iso2)) {
										favoriteOptions += '<option value="' + countries[j].iso2 + '">' + countries[j].name + '</option>\n';
									}
								}
							}
						}
					}

					this.node.querySelector('.countryphoneset__list--all').innerHTML = allOptions;
					this.node.querySelector('.countryphoneset__list--selected').innerHTML = selectedOptions;
					this.node.querySelector('.countryphoneset__list--favorite').innerHTML = favoriteOptions;

					this.bindEvents();
				});
			}
		},

		loadData: function() {
			if (!this.loadDataPromise) {
				this.loadDataPromise = new Promise(
					(resolve, reject) => {
						if (typeof window.allCountries !== 'undefined') {
							resolve(window.allCountries);
						}
						else {
							if (!this.dataUrl) {
								reject();
							}

							BX.ajax({
								url: this.dataUrl,
								data: {},
								method: 'GET',
								dataType: 'script',
								async: true,
								scriptsRunFirst: true,
								start: true,
								cache: false,
								onsuccess: function() {
									resolve(window.allCountries);
								},
								onfailure: function() {
									reject();
								}
							});
						}
					}
				);
			}

			return this.loadDataPromise;
		},

		add: function(selectFrom) {
			if (selectFrom) {
				let selectAll = this.node.querySelector('.countryphoneset__list--all');
				let selectSelected = this.node.querySelector('.countryphoneset__list--selected');
				let selectFavorite = this.node.querySelector('.countryphoneset__list--favorite');
				let bFavorite = selectFrom.classList.contains('countryphoneset__list--selected');
				let selectTo = bFavorite ? selectFavorite : selectSelected;
				if (selectTo) {
					let alreadyAddedOptions = '';
					let optionToAfter = null;
					let optionsTo = selectTo.options;
					let cntTo = optionsTo.length;
					for (let i = 0; i < cntTo; ++i) {
						let optionTo = optionsTo[i];
						optionTo.selected = false;
						alreadyAddedOptions += (alreadyAddedOptions.length ? ',' : '') + optionTo.value;

						if (optionTo.selected && !optionToAfter) {
							optionToAfter = optionTo;
						}
					}

					let optionsFrom = selectFrom.options;
					let cntFrom = optionsFrom.length;

					from:
					for (let i = 0; i < cntFrom; ++i) {
						let optionFrom = optionsFrom[i];
						if (optionFrom.selected) {
							if (!alreadyAddedOptions.includes(optionFrom.value)) {
								alreadyAddedOptions += (alreadyAddedOptions.length ? ',' : '') + optionFrom.value;

								let clone = optionFrom.cloneNode(true);
								clone.selected = true;
								if (bFavorite) {
									if (optionToAfter) {
										optionToAfter.parentNode.insertBefore(clone, optionToAfter.nextSibling);
									}
									else {
										selectTo.append(clone);
									}
								}
								else {
									optionsTo = selectTo.options;
									cntTo = optionsTo.length;
									for (let i = 0; i < cntTo; ++i) {
										let optionTo = optionsTo[i];
										if (optionTo.text >= clone.text) {
											optionTo.parentNode.insertBefore(clone, optionTo);
											continue from;
										}
									}

									selectTo.append(clone);
								}
							}
						}
					}

					this.store();
				}
			}
		},

		remove: function(selectFrom) {
			if (selectFrom) {
				let selectFavorite = this.node.querySelector('.countryphoneset__list--favorite');
				let bFavorite = selectFrom.classList.contains('countryphoneset__list--favorite');

				let optionsFrom = selectFrom.options;
				let cntFrom = optionsFrom.length;
				for (let i = 0; i < cntFrom; ++i) {
					let optionFrom = optionsFrom[i];
					if (optionFrom.selected) {
						if (!bFavorite && selectFavorite) {
							let optionsFavorite = selectFavorite.options;
							let cntFavorite = optionsFavorite.length;
							for (let j = 0; j < cntFavorite; ++j) {
								let optionFavorite = optionsFavorite[j];
								if (optionFrom.value == optionFavorite.value) {
									optionFavorite.remove();
									--cntFavorite;
									--j;
								}
							}
						}

						optionFrom.remove();
						--cntFrom;
						--i;
					}
				}

				this.store();
			}
		},

		up: function() {
			let selectFavorite = this.node.querySelector('.countryphoneset__list--favorite');
			if (selectFavorite) {
				let options = selectFavorite.options;
				let cnt = options.length;
				for (let i = 0; i < cnt; ++i) {
					let option = options[i];
					if (option.selected) {
						if (i) {
							let prevOption = option.previousElementSibling;
							option.parentNode.insertBefore(option, prevOption);
						}
					}
				}

				this.store();
			}
		},

		down: function() {
			let selectFavorite = this.node.querySelector('.countryphoneset__list--favorite');
			if (selectFavorite) {
				let options = selectFavorite.options;
				let cnt = options.length;
				for (let i = cnt - 1; i >= 0; --i) {
					let option = options[i];
					if (option.selected) {
						if (i < (cnt - 1)) {
							option.parentNode.insertBefore(option, option.nextElementSibling.nextSibling);
						}
					}
				}

				this.store();
			}
		},

		store: function() {
			let allSelected = this.node.querySelector('.countryphoneset__list--all');
			let allCountriesValue = '';
			if (allSelected) {
				BX.fireEvent(allSelected, 'change');

				let optionsAll = allSelected.options;
				allCountriesValue = Array.prototype.slice.call(optionsAll).map((option) => {
					return option.value;
				}).join(',');
			}

			let selectSelected = this.node.querySelector('.countryphoneset__list--selected');
			if (selectSelected) {
				BX.fireEvent(selectSelected, 'change');

				let value = '';
				let optionsSelected = selectSelected.options;
				value = Array.prototype.slice.call(optionsSelected).map((option) => {
					return option.value;
				}).join(',');

				if (allCountriesValue == value) {
					this.selectedCountries.value = '';
				}
				else {
					this.selectedCountries.value = value;
				}
			}

			let selectFavorite = this.node.querySelector('.countryphoneset__list--favorite');
			if (selectFavorite) {
				BX.fireEvent(selectFavorite, 'change');

				let value = '';
				let optionsFavorite = selectFavorite.options;
				value = Array.prototype.slice.call(optionsFavorite).map((option) => {
					return option.value;
				}).join(',');

				this.favoriteCountries.value = value;
			}
		},

		handlers: {
			onButtonMoveClick: function(event) {
				event = event || window.event;
				let target = event.target || event.srcElement;

				let bUp = target.classList.contains('countryphoneset__move--up');
				bUp ? this.up() : this.down();
			},

			onButtonCopyAddClick: function(event) {
				event = event || window.event;
				let target = event.target || event.srcElement;
				
				let bFavorite = target.classList.contains('countryphoneset__copy--favorite');
				let selectAll = this.node.querySelector('.countryphoneset__list--all');
				let selectSelected = this.node.querySelector('.countryphoneset__list--selected');
				let selectFrom = bFavorite ? selectSelected : selectAll;
				this.add(selectFrom);
			},

			onButtonCopyRmClick: function(event) {
				event = event || window.event;
				let target = event.target || event.srcElement;
				
				let bFavorite = target.classList.contains('countryphoneset__copy--favorite');
				let selectSelected = this.node.querySelector('.countryphoneset__list--selected');
				let selectFavorite = this.node.querySelector('.countryphoneset__list--favorite');
				let selectFrom = bFavorite ? selectFavorite : selectSelected;
				this.remove(selectFrom);
			},

			onSelectKeyDown: function(event) {
				event = event || window.event;
				let target = event.target || event.srcElement;

				let bAll = target.classList.contains('countryphoneset__list--all');
				if (bAll) {
					if (
						event.code == 'ArrowRight' &&
						event.ctrlKey
					) {
						this.add(target);
					}
				}
				else {
					if (event.code == 'Enter') {
						this.add(target);
						event.preventDefault();
						event.stopImmediatePropagation();
					}
					else if (
						event.code == 'Delete' ||
						event.code == 'Backspace'
					) {
						this.remove(target);
					}
					else if (event.ctrlKey) {
						if (event.code == 'ArrowLeft') {
							this.remove(target);
						}
						else if (event.code == 'ArrowRight') {
							this.add(target);
						}
						else if (event.code == 'ArrowUp') {
							this.up(target);
						}
						else if (event.code == 'ArrowDown') {
							this.down(target);
						}
					}
				}
			},

			onSelectChange: function(event) {
				event = event || window.event;
				let target = event.target || event.srcElement;

				let column = target.closest('.countryphoneset__column');
				if (column) {
					let previousColumn = column.previousElementSibling;
					if (previousColumn) {
						let copyRm = previousColumn.querySelector('.countryphoneset__copy--rm');
						if (copyRm) {
							copyRm.disabled = !!!target.value;
						}
					}

					let nextColumn = column.nextElementSibling;
					if (nextColumn) {
						let copyAdd = nextColumn.querySelector('.countryphoneset__copy--add');
						if (copyAdd) {
							copyAdd.disabled = !!!target.value;
						}
					}
				}
			},

			onSearch: function(event) {
				event = event || window.event;
				let target = event.target || event.srcElement;

				setTimeout(() => {
					let value = target.value;
					let selectAll = this.node.querySelector('.countryphoneset__list--all');
					let selectSelected = this.node.querySelector('.countryphoneset__list--selected');
					let selectFavorite = this.node.querySelector('.countryphoneset__list--favorite');

					let tmp = '';
					for (let i = 0, c = value.length; i < c; ++i) {
						tmp += (tmp.length ? '[^()]*' : '') + value[i];
					}
					let pattern = new RegExp(tmp, 'i');

					[selectAll, selectSelected, selectFavorite].forEach((select) => {
						let options = select.options;
						let cnt = options.length;
						for (let i = 0; i < cnt; ++i) {
							let option = options[i];
							if (option.text.match(pattern)) {
								option.style.display = '';
							}
							else {
								option.style.display = 'none';
							}
						}
					});
				});
			},
		},
	}
}

BX.ready(function() {
	let nodes = document.querySelectorAll('.countryphoneset');
	nodes.forEach(function(node) {
		new JCountryPhoneSet(node);
	});
});
