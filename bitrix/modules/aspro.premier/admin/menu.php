<?
use Bitrix\Main\Localization\Loc,
	Bitrix\Main\Loader;

IncludeModuleLangFile(__FILE__);

AddEventHandler('main', 'OnBuildGlobalMenu', 'OnBuildGlobalMenuHandlerPremier');
function OnBuildGlobalMenuHandlerPremier(&$arGlobalMenu, &$arModuleMenu) {
	if (!defined('PREMIER_MENU_INCLUDED')) {
		define('PREMIER_MENU_INCLUDED', true);

		IncludeModuleLangFile(__FILE__);
		$moduleID = 'aspro.premier';
		$modulePath = str_replace('.', '/', $moduleID);

		$GLOBALS['APPLICATION']->SetAdditionalCss('/bitrix/css/'.$moduleID.'/menu.css');

		if ($GLOBALS['APPLICATION']->GetGroupRight($moduleID) >= 'R') {
			$arInstalledModules = Bitrix\Main\ModuleManager::getInstalledModules();

			$arGenerate = [
				'text' => Loc::getMessage('PREMIER_MENU_GENERATE_FILES_TEXT'),
				'title' => Loc::getMessage('PREMIER_MENU_GENERATE_FILES_TITLE'),
				'sort' => 20,
				'icon' => 'seo_menu_icon',
				'page_icon' => 'pi_typography',
				'items_id' => 'gfiles',
				'items' => [
					[
						'text' => Loc::getMessage('PREMIER_MENU_GENERATE_ROBOTS_TEXT'),
						'title' => Loc::getMessage('PREMIER_MENU_GENERATE_ROBOTS_TITLE'),
						'sort' => 20,
						'url' => '/bitrix/admin/'.$modulePath.'/generate_robots.php?mid=main&lang='.LANGUAGE_ID,
						'icon' => '',
						'page_icon' => 'pi_typography',
						'items_id' => 'grobots',
					]
				]
			];

			if (isset($arInstalledModules['seo'])) {
				$arGenerate['items'][] = [
					'text' => Loc::getMessage('PREMIER_MENU_GENERATE_SITEMAP_TEXT'),
					'title' => Loc::getMessage('PREMIER_MENU_GENERATE_SITEMAP_TITLE'),
					'sort' => 20,
					'url' => '/bitrix/admin/'.$modulePath.'/generate_sitemap.php?mid=main&lang='.LANGUAGE_ID,
					'icon' => '',
					'page_icon' => 'pi_typography',
					'items_id' => 'gsitemap',
				];
			}

			$arGenerate['items'][] = [
				'text' => 'mobile',
				'title' => 'mobile',
				'sort' => 20,
				'url' => '/bitrix/admin/'.$modulePath.'/mobile.php?mid=main&lang='.LANGUAGE_ID,
				'icon' => '',
				'page_icon' => 'pi_typography',
				'items_id' => 'gmobile',
			];

			$arMenu = [
				'menu_id' => 'global_menu_aspro_premier',
				'text' => Loc::getMessage('PREMIER_GLOBAL_MENU_TEXT'),
				'title' => Loc::getMessage('PREMIER_GLOBAL_MENU_TITLE'),
				'sort' => 1,
				'items_id' => 'global_menu_aspro_premier_items',
				'icon' => 'imi imi_light',
				'items' => [],
			];

			// contol center
			$arMenu['items'][] = [
				'text' => Loc::getMessage('PREMIER_MENU_CONTROL_CENTER_TEXT'),
				'title' => Loc::getMessage('PREMIER_MENU_CONTROL_CENTER_TITLE'),
				'sort' => 10,
				'url' => '/bitrix/admin/'.$modulePath.'/mc.php?lang='.LANGUAGE_ID,
				'icon' => 'imi imi_control_center',
				'page_icon' => 'pi_control_center',
				'items_id' => 'control_center',
			];

			// settings
			$arMenu['items'][] = [
				'text' => Loc::getMessage('PREMIER_MENU_TYPOGRAPHY_TEXT'),
				'title' => Loc::getMessage('PREMIER_MENU_TYPOGRAPHY_TITLE'),
				'sort' => 20,
				'url' => '/bitrix/admin/'.$modulePath.'/options.php?mid=main&lang='.LANGUAGE_ID,
				'icon' => 'imi imi_typography',
				'page_icon' => 'pi_typography',
				'items_id' => 'main',
				'more_url' => [
					'/bitrix/admin/'.$modulePath.'/options_tabs.php',
				],
			];

			// pwa
			$arMenu['items'][] = [
				'text' => Loc::getMessage('PREMIER_MENU_PWA_TEXT'),
				'title' => Loc::getMessage('PREMIER_MENU_PWA_TITLE'),
				'sort' => 40,
				'url' => '/bitrix/admin/'.$modulePath.'/pwa.php?lang='.urlencode(LANGUAGE_ID),
				'icon' => 'imi imi_pwa',
				'page_icon' => 'pi_pwa',
				'items_id' => 'pwa',
			];

			// stickers
			$arMenu['items'][] = [
				'text' => Loc::getMessage('PREMIER_MENU_STICKERS_AUTO_TEXT'),
				'title' => Loc::getMessage('PREMIER_MENU_STICKERS_AUTO_TITLE'),
				'sort' => 30,
				'url' => '/bitrix/admin/'.$modulePath.'/stickers_auto.php?mid=main&lang='.LANGUAGE_ID,
				'icon' => 'imi imi_stickers',
				'page_icon' => 'pi_stickers',
				'items_id' => 'main',
			];

			// stores filter
			$arMenu['items'][] = [
				'text' => Loc::getMessage('PREMIER_MENU_FILTER_STORES_TEXT'),
				'title' => Loc::getMessage('PREMIER_MENU_FILTER_STORES_TITLE'),
				'sort' => 60,
				'url' => '/bitrix/admin/'.$modulePath.'/filter_stores.php?lang='.urlencode(LANGUAGE_ID),
				'icon' => 'imi imi_pages',
				'page_icon' => 'pi_typography',
				'items_id' => 'main',
			];

			// crm
			$arMenu['items'][] = [
				'text' => Loc::getMessage('PREMIER_MENU_CRM_TEXT'),
				'title' => Loc::getMessage('PREMIER_MENU_CRM_TITLE'),
				'sort' => 20,
				'icon' => 'imi imi_marketing',
				'page_icon' => 'pi_typography',
				'items_id' => 'ncrm',
				'items' => [
					[
						'text' => Loc::getMessage('PREMIER_MENU_AMO_CRM_TEXT'),
						'title' => Loc::getMessage('PREMIER_MENU_AMO_CRM_TITLE'),
						'sort' => 20,
						'url' => '/bitrix/admin/'.$modulePath.'/crm_amo.php?mid=main&lang='.LANGUAGE_ID,
						'icon' => '',
						'page_icon' => 'pi_typography',
						'items_id' => 'grobots',
					],
					[
						'text' => Loc::getMessage('PREMIER_MENU_FLOWLU_CRM_TEXT'),
						'title' => Loc::getMessage('PREMIER_MENU_FLOWLU_CRM_TITLE'),
						'sort' => 20,
						'url' => '/bitrix/admin/'.$modulePath.'/crm_flowlu.php?mid=main&lang='.LANGUAGE_ID,
						'icon' => '',
						'page_icon' => 'pi_typography',
						'items_id' => 'gsitemap',
					],
					[
						'text' => Loc::getMessage('PREMIER_MENU_ACLOUD_CRM_TEXT'),
						'title' => Loc::getMessage('PREMIER_MENU_ACLOUD_CRM_TITLE'),
						'sort' => 20,
						'url' => '/bitrix/admin/'.$modulePath.'/crm_acloud.php?mid=main&lang='.LANGUAGE_ID,
						'icon' => '',
						'page_icon' => 'pi_typography',
						'items_id' => 'gsitemap',
					],
				]
			];

			// marketplace
			if (isset($arInstalledModules['sale'])) {
				$arMenu['items'][] = [
					'text' => Loc::getMessage('PREMIER_MENU_MARKETPLACE'),
					'title' => Loc::getMessage('PREMIER_MENU_MARKETPLACE'),
					'sort' => 50,
					'icon' => 'imi imi_marketing',
					'page_icon' => 'pi_typography',
					'items_id' => 'gfiles',
					"items" => [
						[
							'text' => Loc::getMessage('PREMIER_MENU_MARKETPLACE_WB'),
							'title' => Loc::getMessage('PREMIER_MENU_MARKETPLACE_WB'),
							'sort' => 10,
							'url' => '/bitrix/admin/'.$modulePath.'/mp_wildberries.php?lang='.urlencode(LANGUAGE_ID),
							'icon' => '',
							'page_icon' => 'pi_typography',
							'items_id' => 'grobots',
						],
						[
							'text' => Loc::getMessage('PREMIER_MENU_MARKETPLACE_OZON'),
							'title' => Loc::getMessage('PREMIER_MENU_MARKETPLACE_OZON'),
							'sort' => 10,
							'url' => '/bitrix/admin/'.$modulePath.'/mp_ozon.php?lang='.urlencode(LANGUAGE_ID),
							'icon' => '',
							'page_icon' => 'pi_typography',
							'items_id' => 'grobots',
						],
					]
				];
			}

			// for developers
			$arMenu['items'][] = [
				'text' => Loc::getMessage('PREMIER_MENU_DEVELOP_TEXT'),
				'title' => Loc::getMessage('PREMIER_MENU_DEVELOP_TITLE'),
				'sort' => 20,
				'url' => '/bitrix/admin/'.$modulePath.'/develop.php?mid=main',
				'icon' => 'util_menu_icon',
				'page_icon' => 'pi_typography',
				'items_id' => 'develop',
			];

			// file generation
			$arMenu['items'][] = $arGenerate;

			// capmaign master
			$arMenu['items'][] = [
				'text' => Loc::getMessage('PREMIER_MENU_CAMPAIGN_MASTER_TEXT'),
				'title' => Loc::getMessage('PREMIER_MENU_CAMPAIGN_MASTER_TITLE'),
				'sort' => 10,
				'url' => 'javascript:window.open("https://aspro.ru/cabinet/yamaster/", "_blank");void(0);',
				'icon' => 'imi imi_campaign_master',
			];

			// smart seo
			if (!isset($arInstalledModules['aspro.smartseo'])) {
				$arMenu['items'][] = [
					'text' => Loc::getMessage('PREMIER_SMARTSEO__DOWNLOAD_TEXT'),
					'title' => Loc::getMessage('PREMIER_SMARTSEO__DOWNLOAD_TITLE'),
					'sort' => 1000,
					'url' => '/bitrix/admin/'.$modulePath.'/smartseo_load.php?lang='.urlencode(LANGUAGE_ID),
					'icon' => 'imi imi_smartseo',
				];
			}

			// analyticsorder
			if (!isset($arInstalledModules['aspro.analyticsorder'])) {
				$arMenu['items'][] = [
					'text' => Loc::getMessage('PREMIER_ANALYTICSORDER__DOWNLOAD_TEXT'),
					'title' => Loc::getMessage('PREMIER_ANALYTICSORDER__DOWNLOAD_TITLE'),
					'sort' => 1000,
					'url' => '/bitrix/admin/'.$modulePath.'/module_analyticsorder.php?lang='.urlencode(LANGUAGE_ID),
					'icon' => 'imi imi_main_analyticsorder',
				];
			}

			// phototags
			if (!isset($arInstalledModules['aspro.phototags'])) {
				$arMenu['items'][] = [
					'text' => Loc::getMessage('PREMIER_PHOTOTAGS__DOWNLOAD_TEXT'),
					'title' => Loc::getMessage('PREMIER_PHOTOTAGS__DOWNLOAD_TITLE'),
					'sort' => 1000,
					'url' => '/bitrix/admin/'.$modulePath.'/module_phototags.php?lang='.urlencode(LANGUAGE_ID),
					'icon' => 'imi imi_main_phototags',
				];
			}

			// ai
			if (!isset($arInstalledModules['aspro.ai'])) {
				$arMenu['items'][] = [
					'text' => Loc::getMessage('PREMIER_AI__DOWNLOAD_TEXT'),
					'title' => Loc::getMessage('PREMIER_AI__DOWNLOAD_TITLE'),
					'sort' => 1000,
					'url' => '/bitrix/admin/'.$modulePath.'/module_ai.php?lang='.urlencode(LANGUAGE_ID),
					'icon' => 'imi imi_main_ai',
				];
			}

			// popup
			if (!isset($arInstalledModules['aspro.popup'])) {
				$arMenu['items'][] = [
					'text' => Loc::getMessage('PREMIER_POPUP__DOWNLOAD_TEXT'),
					'title' => Loc::getMessage('PREMIER_POPUP__DOWNLOAD_TITLE'),
					'sort' => 1000,
					'url' => '/bitrix/admin/'.$modulePath.'/module_popup.php?lang='.urlencode(LANGUAGE_ID),
					'icon' => 'imi imi_main_popup',
				];
			}

			// smartsearch
			if (!isset($arInstalledModules['aspro.smartsearch'])) {
				$arMenu['items'][] = [
					'text' => Loc::getMessage('PREMIER_SMARTSEARCH__DOWNLOAD_TEXT'),
					'title' => Loc::getMessage('PREMIER_SMARTSEARCH__DOWNLOAD_TITLE'),
					'sort' => 1000,
					'url' => '/bitrix/admin/'.$modulePath.'/module_smartsearch.php?lang='.urlencode(LANGUAGE_ID),
					'icon' => 'imi imi_main_smartsearch',
				];
			}

			// $arMenu['items'][] = [
			// 	'text' => Loc::getMessage('PREMIER_MENU_GS_TEXT'),
			// 	'title' => Loc::getMessage('PREMIER_MENU_GS_TITLE'),
			// 	'sort' => 1000,
			// 	'url' => '/bitrix/admin/'.$modulePath.'/gs.php?lang='.urlencode(LANGUAGE_ID),
			// 	'icon' => 'imi imi_gs',
			// 	'page_icon' => 'pi_gs',
			// 	'items_id' => 'gs',
			// );

			if (!isset($arGlobalMenu['global_menu_aspro'])) {
				$arGlobalMenu['global_menu_aspro'] = [
					'menu_id' => 'global_menu_aspro',
					'text' => Loc::getMessage('ASPRO_PREMIER_GLOBAL_ASPRO_MENU_TEXT'),
					'title' => Loc::getMessage('ASPRO_PREMIER_GLOBAL_ASPRO_MENU_TITLE'),
					'sort' => 1000,
					'items_id' => 'global_menu_aspro_items',
				];
			}

			$arGlobalMenu['global_menu_aspro']['items'][$moduleID] = $arMenu;
		}
	}
}
?>