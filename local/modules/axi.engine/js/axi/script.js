window.Axi = {
	test: (a) => {
		console.log(a);
	},
	testController: () => {
		BX.ajax.runAction('axi:engine.test.testI', {
				data: {
					a: 123,
					b: 345,
					i: 999,
				}
			})
			.then(function (response) {
				console.log(response);
			})
			.catch(function (response) {
				console.error(response);
			});
	},

	getJqueryIfNot: function (node) {
		if (node instanceof jQuery) {
			return node;
		} else {
			return $(node);
		}
	},

	Wait: {
		settings: {
			effect: 'bounce',
			text: '',
			bg: 'rgba(255,255,255,0.7)',
			color: '#b3be40',
			maxSize: '',
			waitTime: '-1',
			textPos: 'vertical',
			fontSize: '',
			source: '',
			onClose: function () {
			}
		},
		start: function ($el, settingsAdd = {}) {
			const settings = {
				...Axi.Wait.settings,
				...settingsAdd
			};
			Axi.getJqueryIfNot($el).waitMe(settings);
		},
		stop: function ($el) {
			Axi.getJqueryIfNot($el).waitMe('hide');
		},
		toggle: function ($el) {
			Axi.getJqueryIfNot($el).hasClass('waitMe_container') ? Axi.Wait.stop($el) : Axi.Wait.start($el);
		}
	},

	Ajax: {
		errorsToString: function (arErrors) {
			let sErrors = "";
			arErrors.forEach(function (obError) {
				sErrors += obError.message;
				if (Array.isArray(obError.customData) && obError.customData.length > 0) {
					sErrors += ": ";
					sErrors += obError.customData.join(', ');
				}
			});

			return sErrors;
		},

		downloadFile: function (href, name, download = true) {
			const link = document.createElement('a');
			link.href = href;
			if (download === true) {
				link.download = name;
			} else {
				link.target = "_blank";
			}
			link.click();
		},
	}
};

Axi.Form = {
	validate: function (form) {
		// some validation

		return true;
	},
	send: function (form) {
		if (Axi.USE_RECAPTCHA === 'Y' && !Axi.RECAPTCHA_PUBLIC_KEY) {
			console.error("set RECAPTCHA_PUBLIC_KEY");

			return;
		}

		if (!Axi.validateForm(form)) {
			console.error("Form is not valid");

			return;
		}

		grecaptcha.ready(function () {
			const formData = new FormData(form);
			const uid = form.uid.value;
			grecaptcha.execute(Axi.RECAPTCHA_PUBLIC_KEY, {action: uid}).then(function (token) {
				if (token) {
					formData.append('recaptcha_response', token);

					// send
				}
			});
		});
	},
	addTraceValue: function () {
		try {
			const trace = b24Tracker.guest.getTrace();
			if (!trace) {
				console.log('addTraceValue - trace not set');
				return;
			}

			let input = document.createElement('input');
			input.type = 'hidden';
			input.name = 'b24_trace';
			input.value = trace;

			const forms = document.querySelectorAll('form[name*="aspro"]');
			forms.forEach(function (form) {
				if (!form?.['b24_trace']) {
					console.log(form);
					form.appendChild(input);
				}
			});

			BX.addCustomEvent('onCompleteAction', function (event, sender) {
				if (event?.action === 'loadForm') {
					Axi.Form.addTraceValue();
				}
			});
		} catch (e) {
			console.log(e);
		}
	},
}
