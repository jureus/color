BX.namespace('Aspro.Phototags.Editor');
BX.namespace('Aspro.Phototags.Edit.Tag');

(() => {
	/**
	 * class JAsproPhototagsEditor
	 */

	class JAsproPhototagsEditor {
		config;
		block;
		slider;
		presetsSelect;
		presetOptions;
		tags;
		slideIndex;
		sidePanel;
		sidePanelButtonsNodes;

		constructor(selector, config) {
			this.config = config;
			this.tags = [];

			if (selector.length) {
				this.block = document.querySelector(selector);
				
				if (this.block) {
					this.block.editor = this;

					this.mkSidePanel();
					this.presetsSelect = this.block.querySelector('.aspro_photoags__editor__presets');
					this.slider = this.block.querySelector('.aspro_photoags__editor__swiper');
	
					this.bindEvents();
					this.applyPreset(this.preset);
					this.initTags();
				}
			}
		}

		get preset() {
			let options = BX.localStorage.get('aspro_photoags__editor');
			if (
				BX.Type.isObject(options) && 
				BX.Type.isObject(options.preset) &&
				options.preset
			) {
				let iblockId = this.config.iblockId;
				if (iblockId > 0) {
					return options.preset[iblockId];
				}
			}

			return 'default';
		}

		set preset(value) {
			let options = BX.localStorage.get('aspro_photoags__editor');
			options = BX.Type.isObject(options) ? options : {};
			options.preset = BX.Type.isObject(options.preset) ? options.preset : {};

			let iblockId = this.config.iblockId;
			if (iblockId > 0) {
				options.preset[iblockId] = value;
			}

			BX.localStorage.set('aspro_photoags__editor', options, 315360000); // 10 years

			return value;
		}

		bindEvents() {
			if (
				this.presetsSelect &&
				BX.type.isFunction(this.onPresetsSelectChange)
			) {
				BX.bind(this.presetsSelect, 'change', BX.proxy(this.onPresetsSelectChange, this));
			}

			if (
				this.slider &&
				BX.type.isFunction(this.onSliderImageDbClick)
			) {
				BX.bindDelegate(
					this.slider,
					'dblclick',
					{
						tag: 'img',
					},
					BX.proxy(this.onSliderImageDbClick, this)
				);
			}

			if (
				this.sidePanel &&
				BX.type.isFunction(this.onSidePanelClose)
			) {
				BX.addCustomEvent(
					'SidePanel.Slider:onClose', 
					BX.proxy(
						this.onSidePanelClose,
						this
					)
				);
			}

			if (
				this.sidePanel &&
				BX.type.isFunction(this.onSidePanelButtonClick)
			) {
				BX.addCustomEvent(
					'button-click',
					BX.proxy(
						this.onSidePanelButtonClick,
						this
					)
				);
			}

			if (this.onDeleteTag) {
				BX.addCustomEvent(
					'onDeleteTag',
					BX.proxy(
						this.onDeleteTag,
						this
					)
				);
			}			
		}

		unbindEvents() {
			if (
				this.presetsSelect &&
				BX.type.isFunction(this.onPresetsSelectChange)
			) {
				BX.unbind(this.presetsSelect, 'change', BX.proxy(this.onPresetsSelectChange, this));
			}

			if (
				this.slider &&
				BX.type.isFunction(this.onSliderImageDbClick)
			) {
				/*
				BX.bindDelegate(
					this.slider,
					'dblclick',
					{
						tag: 'img',
					},
					BX.proxy(this.onSliderImageDbClick, this)
				);
				*/
			}

			if (
				this.sidePanel &&
				BX.type.isFunction(this.onSidePanelClose)
			) {
				BX.removeCustomEvent(
					'SidePanel.Slider:onClose', 
					BX.proxy(
						this.onSidePanelClose,
						this
					)
				);
			}

			if (
				this.sidePanel &&
				BX.type.isFunction(this.onSidePanelButtonClick)
			) {
				BX.removeCustomEvent(
					'button-click',
					BX.proxy(
						this.onSidePanelButtonClick,
						this
					)
				);
			}

			if (this.onDeleteTag) {
				BX.removeCustomEvent(
					'onDeleteTag',
					BX.proxy(
						this.onDeleteTag,
						this
					)
				);
			}			
		}

		applyPreset(presetCode) {
			if (!this.isPresetExists(presetCode)) {
				presetCode = 'default';
			}

			let options = this.getPresetOptions(presetCode);
			if (BX.type.isObject(options)) {
				this.preset = presetCode;
				this.presetOptions = options;

				Object.keys(this.presetOptions).forEach((option) => {
					if (BX.type.isString(this.presetOptions[option])) {
						this.block.style.setProperty('--' + option, this.presetOptions[option]);
					}
				});

				if (this.slider) {
					let objectFit = this.presetOptions['swiper-slide-image-fit'] || 'contain';
					this.slider.classList.remove('object-fit--contain', 'object-fit--cover', 'object-fit--fill');
					this.slider.classList.add('object-fit--' + objectFit);
				}

				this.initSlider();
				this.restoreTags();

				if (
					this.presetsSelect &&
					this.presetsSelect.value != presetCode
				) {
					this.presetsSelect.querySelectorAll('option').forEach((option) => {
						option.selected = option.value == presetCode;
					});
				}
			}
		}

		getPresetOptions(presetCode) {
			if (BX.type.isObject(this.config.presets)) {
				if (BX.type.isObject(this.config.presets[presetCode])) {
					return this.config.presets[presetCode];
				}
			}

			return null;
		}

		isPresetExists(presetCode) {
			if (BX.type.isObject(this.config.presets)) {
				if (BX.type.isObject(this.config.presets[presetCode])) {
					return true;
				}
			}

			return false;
		}

		mkSidePanel() {
			if (!this.sidePanel) {
				this.sidePanel = BX.SidePanel.Instance.getTopSlider();
				if (this.sidePanel) {
					let sidePanelIframeBody = this.sidePanel?.iframe?.contentWindow?.document?.body;
					if (sidePanelIframeBody) {
						this.sidePanelButtonsNodes = {
							save: sidePanelIframeBody.querySelector('.ui-side-panel-wrap-workarea > .ui-button-panel-wrapper #ui-button-panel-save'),
							cancel: sidePanelIframeBody.querySelector('.ui-side-panel-wrap-workarea > .ui-button-panel-wrapper #ui-button-panel-close'),
						};
					}
				}
			}
		}

		initSlider() {
			if (this.slider) {
				if (this.slider.classList.contains('swiper-initialized')) {
					this.reinitSlider();
				}
				else {
					let that = this;
					
					let sliderConfig = {
						pagination: {
							el: '.aspro_photoags__editor__swiper .swiper-pagination',
							dynamicBullets: true,
						},
						navigation: {
							nextEl: '.swiper-button-next',
							prevEl: '.swiper-button-prev',
						  },
						on: {
							tap: (swiper, event) => {
								that.slideIndex = swiper.clickedIndex;
							},
							sliderMove: (swiper, event) => {
								that.hideTagsMenu();
							},
							slideChange: (swiper, event) => {
								that.slideIndex = swiper.realIndex;
							},
						},
					};
	
					if (BX.type.isObject(this.presetOptions)) {
						if (BX.type.isString(this.presetOptions['swiper-space-between'])) {
							sliderConfig.spaceBetween = this.presetOptions['swiper-space-between'];
						}
	
						if (BX.type.isString(this.presetOptions['swiper-slides-per-view'])) {
							sliderConfig.slidesPerView = this.presetOptions['swiper-slides-per-view'];
						}
					}
	
					new Swiper(this.slider, sliderConfig);
				}
			}
		}

		reinitSlider() {
			if (
				this.slider &&
				BX.type.isObject(this.presetOptions)
			) {
				let swiper = this.slider.swiper;

				if (BX.type.isObject(swiper)) {
					if (BX.type.isString(this.presetOptions['swiper-space-between'])) {
						swiper.params.spaceBetween = parseInt(this.presetOptions['swiper-space-between']);
					}

					if (BX.type.isString(this.presetOptions['swiper-slides-per-view'])) {
						swiper.params.slidesPerView = parseInt(this.presetOptions['swiper-slides-per-view']);
					}

					// save last slider index before update
					let slideIndex = this.slideIndex;

					swiper.update();

					// restore last slider index after update
					if (BX.type.isNumber(slideIndex)) {
						swiper.slideTo(slideIndex, 0);
						this.slideIndex = slideIndex;
					}
				}
			}
		}

		appendTag(image, x, y, data) {
			data = BX.type.isObject(data) ? data : {};
			data.elementId = this.config.elementId;
			data.fileId = image ? image.dataset.photoid : null;
			data.field = image ? image.dataset.field : null;

			let tag = new BX.Aspro.Phototags.Editor.Tag(this, image, data);
			if (tag.correct) {
				this.tags.push(tag);
				tag.moveTo(x, y);
				tag.show();
			}

			return tag;
		}

		initTags() {
			if (this.tags) {
				this.tags.forEach((tag) => {
					tag.delete();
				});

				this.tags = [];
			}

			if (BX.type.isObject(this.config.tags)) {
				Object.keys(this.config.tags).forEach((tagId) => {
					let configTag = this.config.tags[tagId];
					let photoId = configTag.fileId;
					let field = configTag.field;
					let image = this.block.querySelector('[data-photoid="' + photoId + '"][data-field="' + field + '"]');
					if (image) {
						let img = new Image();
						img.onload = () => {
							// tag data
							let data = {
								id: configTag.id,
								xmlId: configTag.xmlId,
								fileId: Number(configTag.fileId),
								field: configTag.field,
								x: Number(configTag.x),
								y: Number(configTag.y),
								productId: Number(configTag.productId),
								title: configTag.title,
							};
	
							// create tag
							let tag = this.appendTag(image, 0, 0, data);
	
							// restore tag position on image
							tag.coords.image.x = configTag.x;
							tag.coords.image.y = configTag.y;
							tag.restore();
						}

						img.src = image.getAttribute('src');
					}
				});
			}
		}

		restoreTags() {
			if (this.tags) {
				this.tags.forEach((tag) => {
					tag.restore();
				});
			}
		}

		hideTagsMenu() {
			if (this.tags) {				
				this.tags.forEach((tag) => {
					tag.closeMenu();
				});
			}
		}

		isNeedSaveTags() {
			let result = false;

			if (this.tags) {				
				this.tags.forEach((tag) => {
					if (
						(tag.loaded && tag.changed) ||
						(!tag.loaded && !tag.deleted)
					) {
						result = true;
					}
				});
			}

			return result;
		}

		saveTags() {
			return new Promise(
				(resolve, reject) => {
					if (this.tags) {
						let fd = new FormData();
						
						let tagsData = [];
						this.tags.forEach((tag, i) => {
							tag.data = BX.type.isObject(tag.data) ? tag.data : {};

							if (tag.deleted) {
								delete this.tags[i];
							}
							else {
								if (typeof tag._saveIndex === 'undefined') {
									tag._saveIndex = 'saveIndex--' + BX.Text.getRandom();
								}

								if (
									!tag.loaded ||
									tag.changed 
								) {
									let tagData = BX.clone(tag.data, true);
									tagData._saveIndex = tag._saveIndex;

									tagsData.push(tagData);
								}
							}
						});

						if (tagsData.length) {
							fd.set('tags', encodeURIComponent(JSON.stringify(tagsData)));

							this.sendAction(
								'saveTags',
								fd,
								(response) => {
									if (
										BX.type.isObject(response) &&
										BX.type.isObject(response.data)
									) {
										this.tags.forEach((tag, i) => {
											tag.data = BX.type.isObject(tag.data) ? tag.data : {};

											if (typeof tag._saveIndex !== 'undefined') {
												Object.values(response.data).every((tagData) => {
													if (tag._saveIndex == tagData._saveIndex) {
														delete tagData._saveIndex;

														tag.data = tagData;
														tag.mkInitialData();
														
														return false;
													}

													return true;
												});
											}
										});
									}

									resolve();
								},
								(message) => {
									this.showErrorAlert(message, reject);
								},
								() => {
									this.reloadInfoContent();
								}
							);

							return;
						}
						else {
							this.reloadInfoContent();
						}
					}

					resolve();
				}
			);
		}

		reloadInfoContent() {
			return new Promise(
				(resolve, reject) => {
					// save tags into sidePanel data
					let tagsData = [];
					let value = {};
					let cntTags = 0;
					let filesIds = [];
					let productsIds = [];

					if (this.tags) {
						this.tags.forEach((tag) => {
							tag.dataInitial = BX.type.isObject(tag.dataInitial) ? tag.dataInitial : {};

							let field = tag.dataInitial.field;
							let xmlId = tag.dataInitial.xmlId;
							let elementId = Number(tag.dataInitial.elementId);
							let fileId = Number(tag.dataInitial.fileId);
							
							if (
								xmlId &&
								elementId &&
								fileId &&
								field
							) {
								tagsData.push(tag.dataInitial);

								++cntTags;
								if (!~filesIds.indexOf(fileId)) {
									filesIds.push(fileId);
								}
								
								let productId = tag.dataInitial.productId;
								if (productId && !~productsIds.indexOf(productId)) {
									productsIds.push(productId);
								}

								if (!value[field]) {
									value[field] = [];
								}

								value[field].push(xmlId);
							}
						});
					}

					this.postMessage('tags', tagsData);
					this.postMessage('value', value);

					let cntFiles = filesIds.length;
					let cntProducts = productsIds.length;

					let fd = new FormData();
					fd.set('cntTags', cntTags);
					fd.set('cntFiles', cntFiles);
					fd.set('cntProducts', cntProducts);

					this.sendAction(
						'reloadInfoContent',
						fd,
						(response) => {
							this.postMessage('infoContent', response.data);
						},
					);
				}
			);
		}

		sendAction(componentAction, data, onsuccess, onfailure, oncomplete) {
			let componentName = 'aspro:phototags.editor';

			data.set('sessid', BX.message('bitrix_sessid'));
			data.set('lang', BX.message('LANGUAGE_ID'));
			data.set('signedParams', this.config.signedParams);

			let promise = BX.ajax.runComponentAction(
				componentName,
				componentAction,
				{
					mode: 'ajax',
					data: data,
				}
			);

			promise.then(
				BX.proxy(
					function(response){
						if (typeof onsuccess === 'function') {
							onsuccess(response);
						}
		
						if (typeof oncomplete === 'function') {
							oncomplete();
						}
					},
					this
				),
				BX.proxy(
					function(response){
						console.error(response);

						let message = '';
						for (let i = 0; i < response.errors.length; ++i) {
							if (
								typeof response.errors[i] === 'object' &&
								response.errors[i].message.length
							) {
								if (
									!message.length ||
									response.errors[i].message.length < message.length
								) {
									message = response.errors[i].message;
								}
							}
						}
		
						if (typeof onfailure === 'function') {
							onfailure(message);
						}
		
						if (typeof oncomplete === 'function') {
							oncomplete();
						}
					},
					this
				),
			);
		}

		postMessage(key, value) {
			// bitrix bug! Use TYPE only "cancel" or "dontsave" for edit element in admin list
			BX.SidePanel.Instance.postMessage(
				window, 
				'cancel',
				{
					key: 'aspro.phototags:' + key,
					value: value,
				}
			);
		}

		showNotSavedConfirm(onOk, onCancel) {
			BX.UI.Dialogs.MessageBox.confirm(
				BX.message('ASPRO_PHOTOTAGS_EDITOR_ONCLOSE_NEED_SAVE_MESSAGE'),
				BX.message('ASPRO_PHOTOTAGS_EDITOR_ONCLOSE_NEED_SAVE_TITLE'),
				(messageBox, button, event) => {
					messageBox.close();

					if (this.sidePanel) {
						this.onSidePanelClose.ignore = true;
						this.sidePanel.close();
						this.onSidePanelClose.ignore = false;
					}

					if (BX.type.isFunction(onOk)) {
						onOk();
					}
				},
				BX.message('ASPRO_PHOTOTAGS_EDITOR_ONCLOSE_NEED_SAVE_BUTTON_OK'),
				(messageBox, button, event) => {
					messageBox.close();

					if (this.sidePanelButtonsNodes?.save) {
						this.sidePanelButtonsNodes.save.classList.remove('ui-btn-wait');
					}

					if (this.sidePanelButtonsNodes?.cancel) {
						this.sidePanelButtonsNodes.cancel.classList.remove('ui-btn-wait');
					}

					if (BX.type.isFunction(onCancel)) {
						onCancel();
					}
				},
			);
		}

		showErrorAlert(message, onOk) {
			BX.UI.Dialogs.MessageBox.alert(
				message,
				BX.message('ASPRO_PHOTOTAGS_EDITOR_ALERT_ERROR_TITLE'),
				(messageBox, button, event) => {
					messageBox.close();

					if (this.sidePanelButtonsNodes?.save) {
						this.sidePanelButtonsNodes.save.classList.remove('ui-btn-wait');
					}

					if (this.sidePanelButtonsNodes?.cancel) {
						this.sidePanelButtonsNodes.cancel.classList.remove('ui-btn-wait');
					}

					if (BX.type.isFunction(onOk)) {
						onOk();
					}
				}
			);
		}

		onPresetsSelectChange(event) {
			event = event || window.event;

			let target = event.target || event.srcElement;
			if (target) {
				let value = target.value;
				this.applyPreset(value);
			}
		}

		onSliderImageDbClick(event) {
			event = event || window.event;

			let image = event.target || event.srcElement;
			if (image) {
				if (
					image.offsetLeft >=0 &&
					image.offsetTop >=0
				) {
					let x = event.offsetX;
					let y = event.offsetY;
					this.appendTag(image, x, y, {});
				}
			}
		}

		onDeleteTag(event) {
			let tag2Delete = event.data;
			// do something here
		}

		onSidePanelClose(event) {
			if (
				this.sidePanel &&
				this.sidePanel == event.getSlider()
			) {
				if (
					typeof this.onSidePanelClose.ignore === 'undefined' ||
					!this.onSidePanelClose.ignore
				) {
					if (this.isNeedSaveTags()) {
						event.denyAction();
						this.showNotSavedConfirm();
					}
				}
			}
		}

		onSidePanelButtonClick(event) {
			if (
				BX.type.isObject(event) &&
				event.node
			) {
				if (
					this.sidePanelButtonsNodes?.save &&
					this.sidePanelButtonsNodes.save.isEqualNode(event.node)
				) {
					this.saveTags().then(
						() => {
							this.sidePanel.close();
						},
					);
				}
			}
		}
	}

	BX.Aspro.Phototags.Editor = JAsproPhototagsEditor;


	/**
	 * class JAsproPhototagsEditorTag
	 */

	class JAsproPhototagsEditorTag {
		static PRODUCT_URL = '/bitrix/admin/aspro/phototags/tagproduct.php?lang=#LANGUAGE_ID#';

		node;
		editor;
		image;
		menu;
		coords;
		data;
		dataInitial;

		constructor(editor, image, data) {
			this.editor = editor;
			this.image = image;

			this.node = BX.create({
				tag: 'div',
				props: {
					className: 'aspro_photoags__editor__tag aspro_photoags__editor__tag--hidden swiper-no-swiping',
				},
			});

			this.node.tag = this;

			let parent = this.parent;
			if (parent) {
				if (!parent.style.position) {
					if (getComputedStyle(parent).getPropertyValue('position') === 'static') {
						parent.style.position = 'relative';
					}
				}

				BX.append(this.node, parent);
			}
			
			this.data = BX.type.isObject(data) ? data : {};
			this.mkInitialData();
			this.setProduct(this.data.productId, this.data.title);

			this.bindEvents();
		}

		/*
		get editor() {
			if (this.node instanceof Node) {
				let editorNode = this.node.closest('.aspro_photoags__editor');
				if (editorNode) {
					return editorNode?.editor || null;
				}
			}

			return null;
		}
		*/

		get parent() {
			return this.image instanceof Node ? this.image.parentElement : null;
		}

		get correct() {
			if (
				this.node instanceof Node &&
				this.image instanceof Node &&
				this.parent instanceof Node &&
				this.editor
			) {
				return true;
			}

			return false;
		}

		get changed() {
			return JSON.stringify(this.data) != JSON.stringify(this.dataInitial);
		}

		get loaded() {
			return this.dataInitial?.id > 0;
		}

		get deleted() {
			return this.data?.deleted ? this.data.deleted : false;
		}

		get productId() {
			return this.data?.productId ? this.data.productId : 0;
		}

		set productId(value) {
			if (this.node) {
				if (value) {
					this.node.classList.add('aspro_photoags__editor__tag--product');
				}
				else {
					this.node.classList.remove('aspro_photoags__editor__tag--product');
					this.title = BX.message('ASPRO_PHOTOTAGS_EDITOR_TAG_PRODUCT_EMPTY');
				}
			}

			return value;
		}

		get title() {
			return this.data?.title ? this.data.title : '';
		}

		set title(value) {
			if (this.node) {
				this.node.setAttribute('title', value);
			}

			return value;
		}

		mkInitialData() {
			this.data = BX.type.isObject(this.data) ? this.data : {};
			this.data.x = (Number(this.data.x)).toFixed(BX.Aspro.Phototags.Editor.Tag.coordsPrecision);
			this.data.y = (Number(this.data.y)).toFixed(BX.Aspro.Phototags.Editor.Tag.coordsPrecision);

			this.dataInitial = {};
			Object.assign(this.dataInitial, this.data);
		}

		bindEvents() {
			if (this.node) {
				if (BX.type.isFunction(this.onClick)) {
					BX.bind(this.node, 'click', BX.proxy(this.onClick, this));
				}

				if (BX.type.isFunction(this.onDragStart)) {
					this.node.ondragstart = BX.proxy(this.onDragStart, this);
				}

				if (BX.type.isFunction(this.onPointerDown)) {
					BX.bind(this.node, 'pointerdown', BX.proxy(this.onPointerDown, this));
				}

				if (BX.type.isFunction(this.onPointerUp)) {
					BX.bind(this.node, 'pointerup', BX.proxy(this.onPointerUp, this));
				}
			}
		}

		unbindEvents() {
			if (this.node) {
				if (BX.type.isFunction(this.onClick)) {
					BX.unbind(this.node, 'click', BX.proxy(this.onClick, this));
				}

				if (BX.type.isFunction(this.onDragStart)) {
					this.node.ondragstart = null;
				}

				if (BX.type.isFunction(this.onPointerDown)) {
					BX.unbind(this.node, 'pointerdown', BX.proxy(this.onPointerDown, this));
				}

				if (BX.type.isFunction(this.onPointerUp)) {
					BX.unbind(this.node, 'pointerup', BX.proxy(this.onPointerUp, this));
				}
			}
		}

		show() {
			if (this.node) {
				this.node.classList.remove('aspro_photoags__editor__tag--hidden');
			}
		}

		hide() {
			if (this.node) {
				this.node.classList.add('aspro_photoags__editor__tag--hidden');
			}
		}

		select() {
			if (this.node) {
				this.node.closest('.aspro_photoags__editor').querySelectorAll('.aspro_photoags__editor__tag--selected').forEach((tagNode) => {
					tagNode.classList.remove('aspro_photoags__editor__tag--selected');
				});

				this.node.classList.add('aspro_photoags__editor__tag--selected');
			}
		}

		unselect() {
			if (this.node) {
				this.node.classList.remove('aspro_photoags__editor__tag--selected');
			}
		}

		delete() {
			this.data.deleted = true;

			this.destroyMenu();
			this.unbindEvents();

			if (this.node) {
				this.node.remove();
				delete this.node;

				BX.onCustomEvent(
					'onDeleteTag',
					this
				);
			}
		}

		showDeleteConfirm(onOk, onCancel) {
			BX.UI.Dialogs.MessageBox.confirm(
				BX.message('ASPRO_PHOTOTAGS_EDITOR_ONTAGDELETE_MESSAGE'),
				BX.message('ASPRO_PHOTOTAGS_EDITOR_ONTAGDELETE_TITLE'),
				(messageBox, button, event) => {
					messageBox.close();

					if (BX.type.isFunction(onOk)) {
						onOk();
					}
				},
				BX.message('ASPRO_PHOTOTAGS_EDITOR_ONTAGDELETE_BUTTON_OK'),
				(messageBox, button, event) => {
					messageBox.close();

					if (BX.type.isFunction(onCancel)) {
						onCancel();
					}
				},
			);
		}

		setProduct(productId, productName) {
			productId = Number(productId);
			this.data.productId = productId || 0;
			this.productId = productId;

			if (this.productId) {
				let title = '[' + this.productId + ']';

				if (
					BX.type.isString(productName) &&
					productName.length
				) {
					this.data.title = productName;
					title = productName + ' ' + title;
				}

				this.title = title;
			}
			else {
				this.data.title = '';
			}
		}

		deleteProduct() {
			this.destroyMenu();
			this.setProduct(null, '');
		}

		editProduct() {
			let that = this;

			this.destroyMenu();

			BX.SidePanel.Instance.open(
				JAsproPhototagsEditorTag.PRODUCT_URL.replace('#LANGUAGE_ID#', BX.message('LANGUAGE_ID')),
				{
					cacheable: false,
					allowChangeHistory: false,
					allowChangeTitle: false,
					Title: BX.message('ASPRO_PHOTOTAGS_EDITOR_TAG_PRODUCT_TITLE'),
					requestMethod: 'POST',
					requestParams: {
						productId: that.productId,
						allow_select_parent: 'Y',
						event: 'onSelectTagProduct',
					},
					events: {
						onClose: (event) => {							
							let sidePanel = event.getSlider();
							if (
								sidePanel &&
								BX.type.isObject(sidePanel.data)
							) {
								let product = sidePanel.data.get('product');
								if (BX.type.isObject(product)) {
									that.setProduct(product.id, product.name);
								}
							}
						}
					}
				}
			);
		}

		_calcCoords(x, y) {
			this.coords = {
				x: x,
				y: y,
				parent: null,
				image: null,
			};

			if (this.image instanceof Node) {
				let parent = this.parent;
				if (parent) {
					let parentX = (this.image.offsetLeft + this.coords.x) / parent.offsetWidth * 100;
					let parentY = (this.image.offsetTop + this.coords.y) / parent.offsetHeight * 100;

					let imageNaturalAspectRatio = this.image.naturalWidth / this.image.naturalHeight;
					let imageAspectRatio = this.image.offsetWidth / this.image.offsetHeight;
					let objectFit = getComputedStyle(this.image).getPropertyValue('object-fit');
					
					let imageWidth, imageHeight, imageX, imageY;

					// objectFit === contain
					imageWidth = this.image.offsetWidth;
					imageHeight = this.image.offsetHeight;
					imageX = this.coords.x / imageWidth * 100;
					imageY = this.coords.y / imageHeight * 100;

					if (objectFit === 'cover') {
						if (imageNaturalAspectRatio >= imageAspectRatio) {
							imageWidth = imageHeight * imageNaturalAspectRatio;
							imageX = (this.coords.x + ((imageWidth - this.image.offsetWidth) / 2)) / imageWidth * 100;
						}
						else {
							imageHeight = imageWidth / imageNaturalAspectRatio;
							imageY = (this.coords.y + ((imageHeight - this.image.offsetHeight) / 2)) / imageHeight * 100;
						}
					}

					this.coords.parent = {
						x: parentX,
						y: parentY,
						margin: {
							x: parentX - 50,
							y: (parentY - 50) / (parent.offsetWidth / parent.offsetHeight),
						}
					};
					
					this.coords.image = {
						x: imageX,
						y: imageY,
					};
				}
			}
		}

		moveTo(x, y) {
			this.closeMenu();
			
			this._calcCoords(x, y);
			this.data.x = this.coords.image.x.toFixed(BX.Aspro.Phototags.Editor.Tag.coordsPrecision);
			this.data.y = this.coords.image.y.toFixed(BX.Aspro.Phototags.Editor.Tag.coordsPrecision);

			if (this.node) {
				if (this.coords.parent) {
					this.node.style.margin = this.coords.parent.margin.y + '% 0 0 ' + this.coords.parent.margin.x + '%';
				}
			}
		}

		restore() {
			delete this._imageRect;
			this.destroyMenu();

			let imageX = this.coords.image.x;
			let imageY = this.coords.image.y;

			if (this.image instanceof Node) {
				let imageNaturalAspectRatio = this.image.naturalWidth / this.image.naturalHeight;
				let imageAspectRatio = this.image.offsetWidth / this.image.offsetHeight;
				let objectFit = getComputedStyle(this.image).getPropertyValue('object-fit');

				let x, y, imageWidth, imageHeight;

				// objectFit === contain
				imageWidth = this.image.offsetWidth;
				imageHeight = this.image.offsetHeight;
				x = this.image.offsetWidth * imageX / 100;
				y = this.image.offsetHeight * imageY / 100;
				
				if (objectFit === 'cover') {
					if (imageNaturalAspectRatio >= imageAspectRatio) {
						imageWidth = imageHeight * imageNaturalAspectRatio;
						x = (imageWidth * imageX / 100) - ((imageWidth - this.image.offsetWidth) / 2);
					}
					else {
						imageHeight = imageWidth / imageNaturalAspectRatio;
						y = (imageHeight * imageY / 100) - ((imageHeight - this.image.offsetHeight) / 2);
					}
				}

				this.moveTo(x, y);
			}
		}

		mkMenu() {
			if (
				!this.menu &&
				this.node &&
				!this.deleted
			) {
				let that = this;

				let menuItems = [];
				if (this.productId) {
					let title = that.node ? that.node.getAttribute('title') : that.title;

					menuItems.push({
						text: title,
						title: title,
						items: [{
							text: BX.message('ASPRO_PHOTOTAGS_EDITOR_TAG_MENU_CHANGE_PRODUCT'),
							title: BX.message('ASPRO_PHOTOTAGS_EDITOR_TAG_MENU_CHANGE_PRODUCT'),
							onclick: () => {
								that.editProduct();
							}
						}, {
							text: BX.message('ASPRO_PHOTOTAGS_EDITOR_TAG_MENU_DELETE_PRODUCT'),
							title: BX.message('ASPRO_PHOTOTAGS_EDITOR_TAG_MENU_DELETE_PRODUCT'),
							onclick: () => {
								that.deleteProduct();
							}
						}],
					});
				}
				else {
					menuItems.push({
						text: BX.message('ASPRO_PHOTOTAGS_EDITOR_TAG_MENU_EDIT_PRODUCT'),
						title: BX.message('ASPRO_PHOTOTAGS_EDITOR_TAG_MENU_EDIT_PRODUCT'),
						onclick: () => {
							that.editProduct();
						}
					});
				}

				menuItems.push(
					{
						delimiter: true,
					}, {
					text: BX.message('ASPRO_PHOTOTAGS_EDITOR_TAG_MENU_DELETE_TAG'),
					title: BX.message('ASPRO_PHOTOTAGS_EDITOR_TAG_MENU_DELETE_TAG'),
					onclick: () => {
						that.destroyMenu();
						that.showDeleteConfirm(
							() => {
								that.delete();
							}
						);
					}
				});
	
				let menuParams = {
					offsetLeft: that.node.offsetWidth / 2,
					closeByEsc: true,
					angle: {
						position: 'top',
					},
					events: {
						onPopupClose: () => {
							delete that.menu;
						}
					}
				}
	
				this.menu = new BX.PopupMenuWindow(
					'tag-' + BX.Text.getRandom(),
					this.node,
					menuItems,
					menuParams
				);
			}
		}

		openMenu() {
			if (this.menu) {
				this.menu.popupWindow.show();
			}
		}

		closeMenu() {
			if (this.menu) {
				this.menu.popupWindow.close();
			}
		}

		destroyMenu() {
			this.closeMenu();
			delete this.menu;
		}

		onClick(event) {
			if (typeof this._moved === 'undefined') {
				if (
					!this.menu &&
					this.node
				) {
					this.mkMenu();
				}

				this.openMenu();
			}

			delete this._shiftX;
			delete this._shiftY;
			delete this._moved;
			delete this._imageRect;
		}

		onDragStart(event) {
			return false;
		}

		onPointerDown(event) {
			event = event || window.event;

			this._shiftX = event.clientX - this.node.getBoundingClientRect().left;
			this._shiftY = event.clientY - this.node.getBoundingClientRect().top;

			delete this._moved;
			delete this._imageRect;

			if (BX.type.isFunction(this.onPointerMove)) {
				BX.bind(document, 'pointermove', BX.proxy(this.onPointerMove, this));
			}
		}

		onPointerUp(event) {
			if (BX.type.isFunction(this.onPointerMove)) {
				BX.unbind(document, 'pointermove', BX.proxy(this.onPointerMove, this));
			}
		}

		onPointerMove(event) {
			event = event || window.event;

			this._moved = true;
			if (typeof this._imageRect === 'undefined') {
				this._imageRect = this.image.getBoundingClientRect();
			}

			let widthHalf = this.node.offsetWidth / 2;
			let stopMove = false;

			let x = event.clientX - this._imageRect.left + (widthHalf - this._shiftX);
			if (x > this._imageRect.width) {
				if (x > this._imageRect.width + 4) {
					stopMove = true;
				}
				x = Math.floor(this._imageRect.width);
			}
			if (x < 0) {
				if (x < -4) {
					stopMove = true;
				}
				x = 0;
			}
			
			let y = event.clientY - this._imageRect.top + (widthHalf - this._shiftY);
			if (y > this._imageRect.height) {
				if (y > this._imageRect.height + 4) {
					stopMove = true;
				}
				y = Math.floor(this._imageRect.height);
			}
			if (y < 0) {
				if (y < -4) {
					stopMove = true;
				}
				y = 0;
			}

			if (stopMove) {
				this.onPointerUp(event);
			}

			this.moveTo(x, y);
		}
	}

	BX.Aspro.Phototags.Editor.Tag = JAsproPhototagsEditorTag;
	BX.Aspro.Phototags.Editor.Tag.coordsPrecision = 3;
})();