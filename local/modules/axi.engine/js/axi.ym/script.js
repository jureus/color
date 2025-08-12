window.Axi = window.Axi || {};

Axi.YM = {
	getCounters: function () {
		const metrika = (window.Ya && (window.Ya.Metrika || window.Ya.Metrika2)) || null;
		if (!metrika) {
			return [];
		}

		return metrika.counters();
	},

	reachGoal: function (code, debug = false) {
		try {
			const arCounters = Axi.YM.getCounters();
			arCounters.forEach(function (counter) {
				const sCounter = `yaCounter${counter.id}`;
				eval(sCounter).reachGoal(code);

				if (debug) {
					console.log(`${sCounter} send goal: "${code}"`);
				}
			});
		} catch (e) {
			console.log(e);
		}
	},

	ecInited: false,
	haveActiveRequest: false,

	pushActions: function (from) {
		if (Axi.YM.haveActiveRequest) {
			return;
		}

		Axi.YM.haveActiveRequest = true;
		BX.ajax.runAction('axi:engine.yandexMetrica.getActions')
			.then(function (response) {
				if (!!response.data) {
					let arActionsId = [];
					response.data.forEach(function (action) {
						window.dataLayer.push(action['ACTION']);
						arActionsId.push(action['ID']);
					});

					Axi.YM.clearActions(arActionsId);
				}
			}, function (response) {
				console.error(response);
				Axi.YM.haveActiveRequest = false;
			});
	},

	clearActions: function (arActionsId) {
		BX.ajax.runAction('axi:engine.yandexMetrica.clearActions', {
				data: {
					arActions: arActionsId,
				}
			})
			.then(function (response) {
				BX.setCookie('AXI_YM_HAS_ACTION', 'N', {
					expires: -1000,
					path: '/',
					domain: window.location.hostname,
				});

				Axi.YM.haveActiveRequest = false;
			});
	},

	haveActions: function () {
		return BX.getCookie('AXI_YM_HAS_ACTION') === 'Y';
	},
};

window.addEventListener('axi.ym.init', () => {
	if (typeof BX === 'undefined' || typeof BX.ajax === 'undefined' || Axi.YM.ecInited) {
		return;
	}

	Axi.YM.ecInited = true;

	if (Axi.YM.haveActions()) {
		Axi.YM.pushActions('BASE');
	}

	if (typeof jQuery === 'function') {
		jQuery(document).on('ajaxSuccess', function (r) {
			if (Axi.YM.haveActions()) {
				Axi.YM.pushActions('ajaxSuccess');
			}
		});
	}

	BX.addCustomEvent('onAjaxSuccess', function (oResponse, r2, r3) {
		if (Axi.YM.haveActions()) {
			Axi.YM.pushActions('onAjaxSuccess');
		}
	});
});
