BX.namespace('Aspro.Phototags.Item');
BX.namespace('Aspro.Phototags.Item.Tag');

(() => {
	/**
	 * class JAsproPhototagsItem
	 */

	class JAsproPhototagsItem {
		config;
		node;
		tags;

		constructor(selector, config) {
			this.config = config;
			this.tags = [];
		
			if (selector.length) {
				this.node = document.querySelector(selector);
				if (this.node) {
					this.node.item = this;

					this.bindEvents();
					this.initTags();
				}
			}
		}

		bindEvents() {
			if (BX.type.isFunction(this.onWindowResize)) {
				window.addEventListener('resize', BX.proxy(this.onWindowResize, this), true);
			}	
		}

		unbindEvents() {
			if (BX.type.isFunction(this.onWindowResize)) {
				window.removeEventListener('resize', BX.proxy(this.onWindowResize, this), true);
			}	
		}

		lazy(image) {
			return new Promise((resolve, reject) => {
				if (
					image
				) {
					if (
						image.classList.contains('lazy') &&
						!image.classList.contains('lazyloaded') &&
						image.getAttribute('data-src')?.length
					) {
						let interval = setInterval(() => {
							if (image.classList.contains('lazyloaded')) {
								clearInterval(interval);
								resolve();
							}
						}, 200);

						return;
					}

					resolve();
				}

				reject();
			});
		}

		appendTag(image, x, y, data) {
			data = BX.type.isObject(data) ? data : {};
			data.elementId = this.config.elementId;
			data.fileId = image ? image.dataset.photoid : null;
			data.field = image ? image.dataset.field : null;

			let tag = new BX.Aspro.Phototags.Item.Tag(this, image, data);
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

					document.querySelectorAll('[data-photoid="' + photoId + '"][data-field="' + field + '"]').forEach((image) => {
						this.lazy(image).then(() => {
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
						});
					});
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

		getTagsContent(tags) {
			return new Promise(
				(resolve, reject) => {
					if (
						BX.Type.isArray(tags) &&
						tags.length
					) {
						let ids = [];

						for (let i in tags) {
							let id = tags[i].dataInitial?.id;
							if (id > 0) {
								ids.push(id);
							}
						}

						if (ids.length) {
							let fd = new FormData();
							fd.set('ids', encodeURIComponent(JSON.stringify(ids)));

							this.sendAction(
								'getTagsContent',
								fd,
								(response) => {
									if (
										BX.type.isObject(response) &&
										BX.type.isString(response.data)
									) {
										resolve(response.data);
									}
								},
								(message) => {
									reject(message);
								}
							);

							return;
						}
					}

					reject();
				}
			);
		}

		sendAction(componentAction, data, onsuccess, onfailure, oncomplete) {
			let componentName = 'aspro:phototags.item';

			data.set('sessid', BX.message('bitrix_sessid'));
			data.set('lang', BX.message('LANGUAGE_ID'));
			data.set('siteId', BX.message('SITE_ID'));
			data.set('signedParams', this.config.signedParams);

			let promise = BX.ajax.runComponentAction(
				componentName,
				componentAction,
				{
					mode: 'ajax',
					data: data,
					headers: arAsproOptions ? [{ name: 'X-Bitrix-Site-Template-Id', value: arAsproOptions.SITE_TEMPLATE_PATH.split('/').pop() }] : []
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

		onWindowResize(event) {
			if (this.onWindowResize.timer) {
				clearTimeout(this.onWindowResize.timer);
			}

			this.onWindowResize.timer = setTimeout(() => {
				this.restoreTags();
			}, 100);
		}
	}

	BX.Aspro.Phototags.Item = JAsproPhototagsItem;


	/**
	 * class JAsproPhototagsItemTag
	 */

	class JAsproPhototagsItemTag {
		node;
		item;
		image;
		coords;
		data;
		dataInitial;

		constructor(item, image, data) {
			this.item = item;
			this.image = image;

			this.node = BX.create({
				tag: 'div',
				props: {
					className: 'aspro_photoags__item__tag aspro_photoags__item__tag--hidden swiper-no-swiping',
				},
			});

			this.node.tag = this;

			let parent = this.parent;
			if (parent) {
				let computedStyles = getComputedStyle(parent);
				if (!parent.style.position) {
					if (computedStyles.getPropertyValue('position') === 'static') {
						parent.style.position = 'relative';
					}
				}

				if (!parent.style.overflow) {
					if (computedStyles.getPropertyValue('overflow') === 'visible') {
						parent.style.overflow = 'hidden';
					}
				}

				BX.append(this.node, parent);
			}
			
			this.data = BX.type.isObject(data) ? data : {};
			this.mkInitialData();
			this.setProduct(this.data.productId, this.data.title);

			this.bindEvents();
		}

		get parent() {
			return this.image instanceof Node ? this.image.parentElement : null;
		}

		get correct() {
			if (
				this.node instanceof Node &&
				this.image instanceof Node &&
				this.parent instanceof Node
			) {
				return true;
			}

			return false;
		}

		get loaded() {
			return !!(this.dataInitial?.id);
		}

		get productId() {
			return this.data?.productId ? this.data.productId : 0;
		}

		set productId(value) {
			if (this.node) {
				if (value) {
					this.node.classList.add('aspro_photoags__item__tag--product');
				}
				else {
					this.node.classList.remove('aspro_photoags__item__tag--product');
					this.title = BX.message('ASPRO_PHOTOTAGS_ITEM_TAG_PRODUCT_EMPTY');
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

		get popover() {
			if (
				this.node &&
				this.node.classList.contains('xpopover-toggle') &&
				typeof BX.Aspro.xPopover === 'function'
			) {
				let popover = BX.Aspro.xPopover.get(this.node);
				if (popover) {
					return popover;
				}
			}

			return null;
		}

		mkInitialData() {
			this.data = BX.type.isObject(this.data) ? this.data : {};
			this.data.x = (Number(this.data.x)).toFixed(BX.Aspro.Phototags.Item.Tag.coordsPrecision);
			this.data.y = (Number(this.data.y)).toFixed(BX.Aspro.Phototags.Item.Tag.coordsPrecision);

			this.dataInitial = {};
			Object.assign(this.dataInitial, this.data);
		}

		bindEvents() {
			if (this.node) {
				if (BX.type.isFunction(this.onClick)) {
					BX.bind(this.node, 'click', BX.proxy(this.onClick, this));
				}
			}
		}

		unbindEvents() {
			if (this.node) {
				if (BX.type.isFunction(this.onClick)) {
					BX.unbind(this.node, 'click', BX.proxy(this.onClick, this));
				}
			}
		}

		show() {
			if (this.node) {
				this.node.classList.remove('aspro_photoags__item__tag--hidden');
			}
		}

		hide() {
			if (this.node) {
				this.node.classList.add('aspro_photoags__item__tag--hidden');
			}
		}

		select() {
			if (this.node) {
				document.querySelectorAll('.aspro_photoags__item__tag--selected').forEach((tagNode) => {
					tagNode.classList.remove('aspro_photoags__item__tag--selected');
				});

				this.node.classList.add('aspro_photoags__item__tag--selected');
			}
		}

		unselect() {
			if (this.node) {
				this.node.classList.remove('aspro_photoags__item__tag--selected');
			}
		}

		delete() {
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

		setProduct(productId, productName) {
			productId = Number(productId);
			this.data.productId = productId || 0;
			this.productId = productId;

			if (this.productId) {
				let title = '';

				if (
					BX.type.isString(productName) &&
					productName.length
				) {
					this.data.title = productName;
					title = productName;
				}

				this.title = title;
			}
			else {
				this.data.title = '';
			}
		}

		deleteProduct() {
			this.setProduct(null, '');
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
			this._calcCoords(x, y);
			this.data.x = this.coords.image.x.toFixed(BX.Aspro.Phototags.Item.Tag.coordsPrecision);
			this.data.y = this.coords.image.y.toFixed(BX.Aspro.Phototags.Item.Tag.coordsPrecision);

			if (this.node) {
				if (this.coords.parent) {
					this.node.style.margin = this.coords.parent.margin.y + '% 0 0 ' + this.coords.parent.margin.x + '%';
				}
			}
		}

		restore() {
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

		getContent() {
			if (this.popover) {
				return this.popover.getContent();
			}

			return null;
		}

		loadContent() {
			return new Promise(
				(resolve, reject) => {
					if (
						this.node &&
						this.item
					) {
						let tags = [];
						tags.push(this);

						this.item.getTagsContent(tags).then((content) => {
							if (content.length) {
								let obData = BX.processHTML(content);
								content = obData.HTML.trim();
								BX.ajax.processScripts(obData.SCRIPT);
							}

							resolve(content);
						}).catch((message) => {
							reject(BX.message('ASPRO_PHOTOTAGS_ITEM_POPOVER_ERROR'));
						});

						return;
					}

					reject(BX.message('ASPRO_PHOTOTAGS_ITEM_POPOVER_ERROR'));
				}
			);
		}

		addPopover() {
			return new Promise(
				(resolve, reject) => {
					this.node.classList.add('animate');

					this.loadContent().then(
						(content) => {
							if (content.length) {
								content = `
									<div class="scrollbar">
										<div class="xpopover-content">
											<div class="item_tag">` + content + `</div>
										</div>
									</div>`;
		
								this.node.classList.add('xpopover-toggle');
								this.node.setAttribute(
									'data-xpopover', 
									JSON.stringify({
										placement: 'right',
										offset: ['10px', 'calc(-50% + 8px)'],
										sticky: false,
										hideOnChanged: false,
									})
								);
				
								if (this.popover) {
									this.popover.setContent(content);
								}

								resolve(content);
							}
						}
					).finally(() => {
						this.node.classList.remove('animate');
					});
				}
			);
		}

		onClick(event) {
			event = event || window.event;
			
			BX.PreventDefault(event);

			if (this.node) {
				if (typeof BX.Aspro.xPopover !== 'function') {
					this.node.classList.add('animate');

					if (BX.Aspro.Phototags.Item.Tag.lastTarget) {
						BX.Aspro.Phototags.Item.Tag.lastTarget.classList.remove('animate');
					}
					else {
						BX.Aspro.Loader.add({
							ext: ['popover'],
						}).then(() => {							
							BX.Aspro.Phototags.Item.Tag.lastTarget.classList.remove('animate'); // do not move to .finally()
							BX.fireEvent(BX.Aspro.Phototags.Item.Tag.lastTarget, 'click');							
						}).catch(() => {
							BX.Aspro.Phototags.Item.Tag.lastTarget.classList.remove('animate'); // do not move to .finally()
						});
					}

					BX.Aspro.Phototags.Item.Tag.lastTarget = this.node;
				}
				else {
					if (this.popover) {
						this.popover.toggle();
					}
					else {
						this.addPopover().then(() => {
							this.popover?.toggle();
						});
					}
				}
			}
		}
	}

	BX.Aspro.Phototags.Item.Tag = JAsproPhototagsItemTag;
	BX.Aspro.Phototags.Item.Tag.coordsPrecision = 3;
})();