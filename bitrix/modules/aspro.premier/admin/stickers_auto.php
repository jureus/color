<?
use Bitrix\Main\Config\Option,
	Bitrix\Main\Localization\Loc,
	Aspro\Premier\Agents\Stickers,
	CPremier as Solution,
	CPremierCache as Cache;

require_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_admin_before.php');
require($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_admin_after.php');

global $APPLICATION;
IncludeModuleLangFile(__FILE__);
$APPLICATION->AddHeadString('<base href="/bitrix/admin/">', true);

$moduleClass = 'CPremier';
$moduleID = 'aspro.premier';
Bitrix\Main\Loader::includeModule('iblock');
Bitrix\Main\Loader::includeModule('catalog');
Bitrix\Main\Loader::includeModule($moduleID);

// title
$GLOBALS['APPLICATION']->SetTitle(Loc::getMessage('ASPRO_PREMIER_PAGE_TITLE'));

// css & js
$APPLICATION->SetAdditionalCss('/bitrix/css/'.$moduleID.'/style.css');
CJSCore::Init(['jquery3']);

// rights
$RIGHT = $APPLICATION->GetGroupRight($moduleID);
if ($RIGHT < 'R') {
	echo CAdminMessage::ShowMessage(GetMessage('ASPRO_PREMIER_NO_RIGHTS_FOR_VIEWING'));
}

$by = 'sort';
$sort = 'asc';

$arSites = [];
$db_res = CSite::GetList($by, $sort, ['ACTIVE' => 'Y']);
while ($res = $db_res->Fetch()) {
	$arSites[] = $res;
}

$arTabs = [];
$arTabsForView = COption::GetOptionString($moduleID, 'TABS_FOR_VIEW_ASPRO_PREMIER', '');
if ($arTabsForView) {
	$arTabsForView = explode(',', $arTabsForView);
}

foreach ($arSites as $key => $arSite) {
	if ($arTabsForView) {
		if (in_array($arSite['ID'], $arTabsForView)) {
			$optionsSiteID = $arSite['ID'];

			$arTabs[] = [
				'DIV' => 'edit'.($key + 1),
				'TAB' => Loc::getMessage('MAIN_OPTIONS_SITE_TITLE', ['#SITE_NAME#' => $arSite['NAME'], '#SITE_ID#' => $arSite['ID']]),
				'ICON' => 'settings',
				'PAGE_TYPE' => 'site_settings',
				'SITE_ID' => $arSite['ID'],
				'OPTIONS' => [],
			];
		}
	} else if (
		Option::get($moduleID, 'SITE_INSTALLED', 'N', $arSite['ID']) == 'Y'
	) {
		$optionsSiteID = $arSite['ID'];

		$arTabs[] = [
			'DIV' => 'edit'.($key + 1),
			'TAB' => Loc::getMessage('MAIN_OPTIONS_SITE_TITLE', ['#SITE_NAME#' => $arSite['NAME'], '#SITE_ID#' => $arSite['ID']]),
			'ICON' => 'settings',
			'PAGE_TYPE' => 'site_settings',
			'SITE_ID' => $arSite['ID'],
			'OPTIONS' => [],
		];
	}
}

$tabControl = new CAdminTabControl('tabControl', $arTabs);

if ($REQUEST_METHOD == 'POST' && $RIGHT >= 'W' && check_bitrix_sessid()) {
	global $APPLICATION, $CACHE_MANAGER;
	if ($_POST['Apply']) {
		foreach ($arTabs as $key => $arTab) {
			$optionsSiteID = $arTab['SITE_ID'];

			$rsResult = CAgent::GetList(['ID' => 'DESC'], ['NAME' => '%::run("'.$optionsSiteID.'"%']);
			while ($arAgent = $rsResult->GetNext()) {
				CAgent::Delete($arAgent['ID']);
			}

			$rsResult = CAgent::GetList(['ID' => 'DESC'], ['NAME' => '%::runOne("'.$optionsSiteID.'"%']);
			while ($arAgent = $rsResult->GetNext()) {
				CAgent::Delete($arAgent['ID']);
			}

			if (isset($_POST['USE_AGENT_INTERVAL_SALE_'.$optionsSiteID])) {
				$days = intval($_POST['USE_AGENT_INTERVAL_SALE_'.$optionsSiteID]);
				$days = $days >= 1 ? $days : 1;

				Option::set($moduleID, 'USE_AGENT_INTERVAL_SALE', $days, $optionsSiteID);
			}

			if (isset($_POST['COUNT_GOODS_STEP_SALE_'.$optionsSiteID])) {
				$cnt = intval($_POST['COUNT_GOODS_STEP_SALE_'.$optionsSiteID]);
				$cnt = $cnt >= 1 ? $cnt : 100;

				Option::set($moduleID, 'COUNT_GOODS_STEP_SALE', $cnt, $optionsSiteID);
			}

			if (isset($_POST['STICKER_SALE_'.$optionsSiteID])) {
				Option::set($moduleID, 'STICKER_SALE', $_POST['STICKER_SALE_'.$optionsSiteID], $optionsSiteID);
			}

			if (
				isset($_POST['USE_STICKER_SALE_AUTO_'.$optionsSiteID]) &&
				$_POST['USE_STICKER_SALE_AUTO_'.$optionsSiteID] == 'Y'
			) {
				Stickers\Sale::add($optionsSiteID, Option::get($moduleID, 'USE_AGENT_INTERVAL_SALE', 1, $optionsSiteID));
				Option::set($moduleID, 'USE_STICKER_SALE_AUTO', 'Y', $optionsSiteID);
			}
			else {
				Option::set($moduleID, 'USE_STICKER_SALE_AUTO', 'N', $optionsSiteID);
			}

			if (isset($_POST['USE_AGENT_INTERVAL_NEW_'.$optionsSiteID])) {
				$days = intval($_POST['USE_AGENT_INTERVAL_NEW_'.$optionsSiteID]);
				$days = $days >= 1 ? $days : 1;

				Option::set($moduleID, 'USE_AGENT_INTERVAL_NEW', $days, $optionsSiteID);
			}

			if (isset($_POST['COUNT_GOODS_STEP_NEW_'.$optionsSiteID])) {
				$cnt = intval($_POST['COUNT_GOODS_STEP_NEW_'.$optionsSiteID]);
				$cnt = $cnt >= 1 ? $cnt : 100;

				Option::set($moduleID, 'COUNT_GOODS_STEP_NEW', $cnt, $optionsSiteID);
			}

			if (isset($_POST['STICKER_NEW_'.$optionsSiteID])) {
				Option::set($moduleID, 'STICKER_NEW', $_POST['STICKER_NEW_'.$optionsSiteID], $optionsSiteID);
			}

			if (isset($_POST['STICKER_NEW_TIME_'.$optionsSiteID])) {
				$days = intval($_POST['STICKER_NEW_TIME_'.$optionsSiteID]);
				$days = $days >= 1 ? $days : 30;

				Option::set($moduleID, 'STICKER_NEW_TIME', $days, $optionsSiteID);
			}

			if (
				isset($_POST['USE_STICKER_NEW_AUTO_'.$optionsSiteID]) &&
				$_POST['USE_STICKER_NEW_AUTO_'.$optionsSiteID] == 'Y'
			) {
				Stickers\Novinka::add($optionsSiteID, Option::get($moduleID, 'USE_AGENT_INTERVAL_NEW', 1, $optionsSiteID));
				Option::set($moduleID, 'USE_STICKER_NEW_AUTO', 'Y', $optionsSiteID);
			}
			else {
				Option::set($moduleID, 'USE_STICKER_NEW_AUTO', 'N', $optionsSiteID);
			}
		}

		LocalRedirect($APPLICATION->GetCurPage().'?mid='.urlencode($mid).'&lang='.urlencode(LANGUAGE_ID).'&save=Y&'.$tabControl->ActiveTabParam());
	}
}
?>
<?if (!count($arSites)):?>
	<div class="adm-info-message-wrap adm-info-message-red">
		<div class="adm-info-message">
			<div class="adm-info-message-title"><?=Loc::getMessage('ASPRO_PREMIER_NO_SITE_INSTALLED', ['#SESSION_ID#' => bitrix_sessid_get()])?></div>
			<div class="adm-info-message-icon"></div>
		</div>
	</div>
<?else:?>
	<?
	$context = new CAdminContextMenu(
		[
			[
				'TEXT' => Loc::GetMessage('TABS_SETTINGS'),
				'LINK' => 'aspro/premier/options_tabs.php?lang='.LANGUAGE_ID,
			]
		]
	);
	$context->Show();
	?>

	<div class="adm-info-message"><?=Loc::getMessage('ASPRO_PREMIER_TOP_NOTE')?></div>

	<?if (!empty($_REQUEST['save'])):?>
		<?=CAdminMessage::ShowMessage(['MESSAGE' => Loc::getMessage('ASPRO_PREMIER_MODULE_SAVE_OK'), 'TYPE' => 'OK'])?>
	<?endif;?>

	<form method="post" class="premier_options" enctype="multipart/form-data" action="<?=$APPLICATION->GetCurPage()?>?mid=<?=urlencode($mid)?>&amp;lang=<?=LANGUAGE_ID?>">
		<?=bitrix_sessid_post()?>

		<?$tabControl->Begin();?>

		<?foreach ($arTabs as $key => $arTab):?>
			<?$tabControl->BeginNextTab(['className' => 'tab_site_'.$arTab['SITE_ID']])?>
			<?if ($arTab['SITE_ID']):?>
				<?
				$optionsSiteID = $arTab['SITE_ID'];

				$arHitEnums = [];
				$catalogIblockId = Option::get(Solution::moduleID, 'CATALOG_IBLOCK_ID', Cache::$arIBlocks[$optionsSiteID]['aspro_'.Solution::solutionName.'_catalog']['aspro_'.Solution::solutionName.'_catalog'][0], $optionsSiteID);
				if ($catalogIblockId) {
					$rsResult = \CIBlockProperty::GetPropertyEnum('HIT', [], ['IBLOCK_ID' => $catalogIblockId]);
					while ($arResult = $rsResult->Fetch()) {
						$arHitEnums[$arResult['EXTERNAL_ID']] = $arResult['VALUE'];
					}
				}

				$arParams = [
					'STICKER_SALE' => [
						'TITLE' => Loc::getMessage('STICKER_SALE_TITLE'),
						'TYPE' => 'array',
						'OPTIONS' => [
							'USE_STICKER_SALE_AUTO' => [
								'TITLE' => Loc::getMessage('USE_STICKER_SALE_AUTO_TITLE'),
								'TYPE' => 'checkbox',
								'DEFAULT' => 'N',
							],
							'USE_AGENT_INTERVAL_SALE' => [
								'TITLE' => Loc::getMessage('USE_AGENT_INTERVAL_SALE_TITLE'),
								'TYPE' => 'text',
								'PLACEHOLDER' => 1,
								'DEFAULT' => 1,
							],
							'COUNT_GOODS_STEP_SALE' => [
								'TITLE' => Loc::getMessage('COUNT_GOODS_STEP_SALE_TITLE'),
								'TYPE' => 'text',
								'PLACEHOLDER' => '100',
								'DEFAULT' => '100',
							],
							'STICKER_SALE' => [
								'TITLE' => Loc::getMessage('STICKER_SALE_TITLE'),
								'TYPE' => 'selectbox',
								'LIST' => $arHitEnums,
								'DEFAULT' => 'STOCK',
							],
							'STICKER_SALE_NOTE' => [
								'TITLE' => Loc::getMessage('STICKER_SALE_NOTE_TITLE'),
								'TYPE' => 'note',
							],
						],
					],

					'STICKER_NEW' => [
						'TITLE' => Loc::getMessage('STICKER_NEW_TITLE'),
						'TYPE' => 'array',
						'OPTIONS' => [
							'USE_STICKER_NEW_AUTO' => [
								'TITLE' => Loc::getMessage('USE_STICKER_NEW_AUTO_TITLE'),
								'TYPE' => 'checkbox',
								'DEFAULT' => 'N',
							],
							'USE_AGENT_INTERVAL_NEW' => [
								'TITLE' => Loc::getMessage('USE_AGENT_INTERVAL_NEW_TITLE'),
								'TYPE' => 'text',
								'PLACEHOLDER' => 1,
								'DEFAULT' => 1,
							],
							'COUNT_GOODS_STEP_NEW' => [
								'TITLE' => Loc::getMessage('COUNT_GOODS_STEP_NEW_TITLE'),
								'TYPE' => 'text',
								'PLACEHOLDER' => 100,
								'DEFAULT' => 100,
							],
							'STICKER_NEW' => [
								'TITLE' => Loc::getMessage('STICKER_NEW_TITLE'),
								'TYPE' => 'selectbox',
								'LIST' => $arHitEnums,
								'DEFAULT' => 'NEW',
							],
							'STICKER_NEW_TIME' => [
								'TITLE' => Loc::getMessage('STICKER_NEW_TIME_TITLE'),
								'TYPE' => 'text',
								'PLACEHOLDER' => 30,
								'DEFAULT' => 30,
							],
							'STICKER_NEW_NOTE' => [
								'TITLE' => Loc::getMessage('STICKER_NEW_NOTE_TITLE'),
								'TYPE' => 'note',
							],
						],
					],
				];
				?>
				<?foreach ($arParams as $params):?>
					<tr class="heading">
						<td colspan="2"><?=$params['TITLE']?></td>
					</tr>
					<?foreach ($params['OPTIONS'] as $optionCode => $arOption):?>
						<tr>
							<?
							$arTab['OPTIONS'][$optionCode] = Option::get($moduleID, $optionCode, $arOption['DEFAULT'], $optionsSiteID);
							Solution::ShowAdminRow($optionCode, $arOption, $arTab, [], true);
							?>
						</tr>
					<?endforeach;?>
				<?endforeach;?>
			<?endif;?>
		<?endforeach;?>

		<?$tabControl->Buttons()?>

		<input <?if ($RIGHT < 'W') echo 'disabled'?> type="submit" name="Apply" class="submit-btn adm-btn-save" value="<?=Loc::getMessage('ASPRO_PREMIER_MODULE_SAVE')?>" title="<?=Loc::getMessage('ASPRO_PREMIER_MODULE_SAVE')?>">

		<?$tabControl->End();?>
	</form>
<?endif;?>

<?require($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/epilog_admin.php');?>
