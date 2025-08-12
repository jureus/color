<?php
\Bitrix\Main\UI\Extension::load(['axi.ym']);
?>
<script data-skip-moving="true">
	var YA_ID = 0;
	window.dataLayer = window.dataLayer || [];

	function gtag() {
		dataLayer.push(arguments);
	}

	function counterYMInit(m, e, t, r, i, k, a) {
		if (!YA_ID) {
			console.log('counterYMInit - YA_ID not set');

			return;
		}

		m[i] = m[i] || function () {
			(m[i].a = m[i].a || []).push(arguments)
		};
		m[i].l = 1 * new Date();
		for (var j = 0; j < document.scripts.length; j++) {
			if (document.scripts[j].src === r) {
				return;
			}
		}
		k = e.createElement(t);
		a = e.getElementsByTagName(t)[0];
		k.async = 1;
		k.src = r;
		a.parentNode.insertBefore(k, a);

		ym(YA_ID, "init", {
			clickmap: true,
			trackLinks: true,
			accurateTrackBounce: true,
			webvisor: true
		});

		window.dispatchEvent(new CustomEvent('axi.ym.init'));
	}

	function counterGAInit(w, d, u, i) {
		if (!i) {
			console.log('counterGAInit - i not set');
			return;
		}

		var s = d.createElement('script');
		s.async = true;
		s.src = u + i;
		var h = d.getElementsByTagName('script')[0];
		h.parentNode.insertBefore(s, h);

		gtag('js', new Date());
		gtag('config', i);
	}

	function counterGTMInit(w, d, u, i, c) {
		if (!i) {
			console.log('counterGTMInit - i not set');
			return;
		}

		w[c] = w[c] || [];
		w[c].push({
			'gtm.start': new Date().getTime(), event: 'gtm.js'
		});

		var s = 'script',
			f = d.getElementsByTagName(s)[0],
			j = d.createElement(s),
			dl = c !== 'dataLayer' ? '&l=' + c : '';
		j.async = true;
		j.src = u + i + dl;
		f.parentNode.insertBefore(j, f);
	}

	function counterBX24Init(w, d, u) {
		if (!u) {
			console.log('counterBX24Init - u not set');
			return;
		}

		var s = d.createElement('script');
		s.async = true;
		s.src = u + '?' + (Date.now() / 60000 | 0);
		s.onload = Axi.Form.addTraceValue;
		var h = d.getElementsByTagName('script')[0];
		h.parentNode.insertBefore(s, h);
	}

	function pixelVKInit(w, d, u, i) {
		if (!i) {
			console.log('pixelVKInit - i not set');
			return;
		}

		function onloadHandler() {
			VK.Retargeting.Init(i);
			VK.Retargeting.Hit();
		}

		var s = d.createElement('script');
		s.async = true;
		s.src = u;
		s.onload = onloadHandler;
		var h = d.getElementsByTagName('script')[0];
		h.parentNode.insertBefore(s, h);
	}

	function openlinesInit(w, d, u) {
		if (!u) {
			console.log('openlinesInit - u not set');
			return;
		}

		var s = d.createElement('script');
		s.async = true;
		s.src = u + '?' + (Date.now() / 60000 | 0);
		var h = d.getElementsByTagName('script')[0];
		h.parentNode.insertBefore(s, h);
	}

	function initCounters() {
		if (!!AXI_COUNTERS_INITED) {
			return;
        }

		// counterYMInit(window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");
		// counterGAInit(window, document, "https://www.googletagmanager.com/gtag/js?id=", "#GTAG_ID#");
		// counterGTMInit(window, document, "https://www.googletagmanager.com/gtm.js?id=", "#GTM_ID#", 'dataLayer');
		// counterBX24Init(window, document, "https://#B24_DOMAIN#/upload/crm/tag/call.tracker.js");
		// pixelVKInit(window, document, "https://vk.com/js/api/openapi.js?169", "#VK-RTRG_ID#");
		// openlinesInit(window, document, "#B24_OL_SCRIPT_URL#");

		AXI_COUNTERS_INITED = true;
	}

	let AXI_COUNTERS_INITED = false;
	window.addEventListener("load", () => {
		if (!!arAsproOptions["THEME"]["YA_COUNTER_ID"]) {
			YA_ID = arAsproOptions["THEME"]["YA_COUNTER_ID"];
        }

		document.addEventListener('mousemove', initCounters, {once: true});
		document.addEventListener('scroll', initCounters, {once: true});
		document.addEventListener('touchstart', initCounters, {once: true});
		setTimeout(initCounters, 4000);
	});
</script>