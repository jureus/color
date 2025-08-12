function setCookieOnDomains(name, id, config = {}) {
	let domain = location.hostname;
	if (typeof arAsproOptions === 'object' && arAsproOptions['SITE_ADDRESS']) {
		domain = arAsproOptions['SITE_ADDRESS'];
	}

	const defaultConfig = {
		path: '/',
		domain: domain,
	};

	config = Object.assign(
		{},
		defaultConfig,
		config
	);

	$.removeCookie(name);

	if (domain != -1) {
		const domains = domain.split(',');
		if (domains.length) {
			for (let i in domains) {
				const domain = domains[i].replace("\n", '').replace('\'', '');
				config = Object.assign(
					{},
					config,
					{
						domain: domain,
					}
				);

				$.cookie(name, id, config);
			}
		}
	}
	else {
		$.cookie(name, id, config);
	}
}
