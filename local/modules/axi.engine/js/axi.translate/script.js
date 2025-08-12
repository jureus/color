window.Axi = window.Axi || {};

Axi.YTranslate = {
	config: {
		lang: 'ru',
		langFirstVisit: 'en',
	},

	Init: function (isInvisible = false) {
		const config = Axi.YTranslate.config;
		if (config.langFirstVisit && !localStorage.getItem('yt-widget')) {
			Axi.YTranslate.SetLang(config.langFirstVisit);
		}

		let div = document.createElement('div');
		div.setAttribute('id', 'ytWidget');
		div.style.position = 'fixed';
		div.style.display = 'none';
		document.getElementsByTagName('body')[0].appendChild(div);

		let script = document.createElement('script');
		script.src = `https://translate.yandex.net/website-widget/v1/widget.js?widgetId=ytWidget&pageLang=${config.lang}&widgetTheme=light&autoMode=false`;
		document.getElementsByTagName('head')[0].appendChild(script);

		if (isInvisible) {
			return;
		}

		Axi.YTranslate.HtmlHandler(Axi.YTranslate.GetCode());

		Axi.YTranslate.EventHandler('click', '[data-ya-lang]', function (el) {
			Axi.YTranslate.SetLang(el.getAttribute('data-ya-lang'), true);
		})
	},
	SetLang: function (lang, reload = false) {
		localStorage.setItem('yt-widget', JSON.stringify({
			"lang": lang,
			"active": true
		}));

		if (reload) {
			window.location.reload();
		}
	},
	GetCode: function () {
		return (localStorage["yt-widget"] !== undefined && JSON.parse(localStorage["yt-widget"]).lang !== undefined)
			? JSON.parse(localStorage["yt-widget"]).lang
			: Axi.YTranslate.config.lang;
	},
	HtmlHandler: function (code) {
		document.querySelector('[data-lang-active]').innerHTML = `<img class="axiyt__img axiyt__img_select" src="/upload/_base/lang/lang-${code}.png" alt="${code}">`;
		document.querySelector(`[data-ya-lang="${code}"]`).remove();
	},
	EventHandler: function (event, selector, handler) {
		document.addEventListener(event, function (e) {
			let el = e.target.closest(selector);
			if (el) handler(el);
		});
	},
};

document.addEventListener('DOMContentLoaded', function () {
	Axi.YTranslate.Init(true);
});
