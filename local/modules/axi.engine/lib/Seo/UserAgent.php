<?php

namespace Axi\Seo;

class UserAgent
{
	public static function isBot(): bool
	{
		$user_agent  = self::getUA();
		$arBotAgents = [
			'APIs-Google',
			'Mediapartners-Google',
			'AdsBot-Google-Mobile',
			'AdsBot-Google-Mobile',
			'AdsBot-Google',
			'Googlebot',
			'Mediapartners-Google',
			'YandexBot',
			'YandexAccessibilityBot',
			'YandexMobileBot',
			'YandexDirectDyn',
			'YandexScreenshotBot',
			'YandexImages',
			'YandexVideo',
			'YandexVideoParser',
			'YandexMedia',
			'YandexBlogs',
			'YandexFavicons',
			'YandexWebmaster',
			'YandexPagechecker',
			'YandexImageResizer',
			'YandexAdNet',
			'YandexDirect',
			'YaDirectFetcher',
			'YandexCalendar',
			'YandexSitelinks',
			'YandexMetrika',
			'YandexNews',
			'YandexNewslinks',
			'YandexCatalog',
			'YandexAntivirus',
			'YandexMarket',
			'YandexVertis',
			'YandexForDomain',
			'YandexSpravBot',
			'YandexSearchShop',
			'YandexMedianaBot',
			'YandexOntoDB',
			'YandexOntoDBAPI',
			'Googlebot',
			'Googlebot-Image',
			'Mediapartners-Google',
			'AdsBot-Google',
			'Mail.RU_Bot',
			'bingbot',
			'Accoona',
			'ia_archiver',
			'Ask Jeeves',
			'OmniExplorer_Bot',
			'W3C_Validator',
			'WebAlta',
			'YahooFeedSeeker',
			'Yahoo!',
			'Ezooms',
			'Tourlentabot',
			'MJ12bot',
			'AhrefsBot',
			'SearchBot',
			'SiteStatus',
			'Nigma.ru',
			'Baiduspider',
			'Statsbot',
			'SISTRIX',
			'AcoonBot',
			'findlinks',
			'proximic',
			'OpenindexSpider',
			'statdom.ru',
			'Exabot',
			'Spider',
			'SeznamBot',
			'oBot',
			'C-T bot',
			'Updownerbot',
			'Snoopy',
			'heritrix',
			'Yeti',
			'DomainVader',
			'DCPbot',
			'PaperLiBot',
		];
		foreach ($arBotAgents as $bot) {
			if (stristr($user_agent, $bot) !== false) {
				return true;
			}
		}

		return false;
	}

	public static function getUA()
	{
		$keyname_ua_arr = [
			'HTTP_X_ORIGINAL_USER_AGENT',
			'HTTP_X_DEVICE_USER_AGENT',
			'HTTP_X_OPERAMINI_PHONE_UA',
			'HTTP_X_BOLT_PHONE_UA',
			'HTTP_X_MOBILE_UA',
			'HTTP_USER_AGENT',
		];
		foreach ($keyname_ua_arr as $keyname_ua) {
			if (!empty($_SERVER[$keyname_ua])) {
				return $_SERVER[$keyname_ua];
			}
		}

		return 'Unknown';
	}
}