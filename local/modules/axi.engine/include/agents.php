<?php

function agentCatalog(): string
{
	// \Axi\Models\Catalog::updatePriceProperty();

	return "agentCatalog();";
}

function agentGenerateSitemapXmlExt()
{

	\Bitrix\Main\Loader::includeModule("iblock");

	$siteId = \Axi\App::getSetting('seo' , 'sitemapXmlSite');
	$useHttps = \Axi\App::getSetting('seo' , 'sitemapXmlUseHttps');
	$arParams = \Axi\App::getSetting('seo' , 'sitemapXmlParams');

	$sitemap = new \Axi\Seo\Sitemap($siteId, $useHttps, $arParams);

	return 'agentGenerateSitemapXmlExt();';
}