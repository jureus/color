<?php
use Bitrix\Main\Config\Option;
use Bitrix\Main\Localization\Loc;

require_once $_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_admin_before.php';
require $_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_admin_after.php';

global $APPLICATION;
IncludeModuleLangFile(__FILE__);
$APPLICATION->AddHeadString('<base href="/bitrix/admin/">', true);

$moduleClass = 'CPremier';
$moduleAdminClass = "\Aspro\Functions\CAsproPremierAdmin";
$moduleID = 'aspro.premier';
Bitrix\Main\Loader::includeModule($moduleID);

$RIGHT = $APPLICATION->GetGroupRight($moduleID);
if ($RIGHT >= 'R') {
    $GLOBALS['APPLICATION']->SetAdditionalCss('/bitrix/css/'.$moduleID.'/style.css');

    $by = 'id';
    $sort = 'asc';

    $arSites = [];
    $db_res = CSite::GetList($by, $sort, ['ACTIVE' => 'Y']);
    while($res = $db_res->Fetch()) {
        $arSites[] = $res;
    }

    $arTabsForView = COption::GetOptionString($moduleID, 'TABS_FOR_VIEW_ASPRO_PREMIER', '');
    if ($arTabsForView) {
        $arTabsForView = explode(',', $arTabsForView);
    }

    $arParametrsList = [
        'CUSTOMIZE' => [
            'THEME' => 'N',
            'OPTIONS' => [
                'TEMPLATE_CUSTOM_CSS' => [
                    'TITLE' => GetMessage('TEMPLATE_CUSTOM_CSS_TITLE'),
                    'TYPE' => 'includefile',
                    'INCLUDEFILE' => '#TEMPLATE_DIR#css/custom.css',
                    'NO_EDITOR' => 'Y',
                ],
                'TEMPLATE_CUSTOM_JS' => [
                    'TITLE' => GetMessage('TEMPLATE_CUSTOM_JS_TITLE'),
                    'TYPE' => 'includefile',
                    'INCLUDEFILE' => '#TEMPLATE_DIR#js/custom.js',
                    'NO_EDITOR' => 'Y',
                ],
            ],
        ],
    ];

    $arTabs = [];
    foreach ($arSites as $key => $arSite) {
        if ($arTabsForView) {
            if (in_array($arSite['ID'], $arTabsForView)) {
                $arTabs[] = [
                    'DIV' => 'edit'.($key + 1),
                    'TAB' => GetMessage('MAIN_OPTIONS_SITE_TITLE', ['#SITE_NAME#' => $arSite['NAME'], '#SITE_ID#' => $arSite['ID']]),
                    'ICON' => 'settings',
                    'PAGE_TYPE' => 'site_settings',
                    'SITE_ID' => $arSite['ID'],
                    'SITE_DIR' => $arSite['DIR'],
                    'OPTIONS' => [],
                    'TEMPLATES' => $moduleAdminClass::getTemplatesList($arSite['ID']),
                ];
            }
        } elseif (Option::get($moduleID, 'SITE_INSTALLED', 'N', $arSite['ID']) == 'Y') {
            $arTabs[] = [
                'DIV' => 'edit'.($key + 1),
                'TAB' => GetMessage('MAIN_OPTIONS_SITE_TITLE', ['#SITE_NAME#' => $arSite['NAME'], '#SITE_ID#' => $arSite['ID']]),
                'ICON' => 'settings',
                'PAGE_TYPE' => 'site_settings',
                'SITE_ID' => $arSite['ID'],
                'SITE_DIR' => $arSite['DIR'],
                'OPTIONS' => [],
                'TEMPLATES' => $moduleAdminClass::getTemplatesList($arSite['ID']),
            ];
        }
    }

    $tabControl = new CAdminTabControl('tabControl', $arTabs);

    if ($REQUEST_METHOD == 'POST' && strlen($Update.$Apply.$RestoreDefaults) > 0 && $RIGHT >= 'W' && check_bitrix_sessid()) {
        global $APPLICATION, $CACHE_MANAGER;

        // clear composite cache
        if ($compositeMode = $moduleClass::IsCompositeEnabled()) {
            $arHTMLCacheOptions = $moduleClass::GetCompositeOptions();
            $obCache = new CPHPCache();
            $obCache->CleanDir('', 'html_pages');
            $moduleClass::EnableComposite($compositeMode === 'AUTO_COMPOSITE', $arHTMLCacheOptions);
        }

        $APPLICATION->RestartBuffer();
    }

    CJSCore::Init(['jquery3']);
    ?>
    <?if (!count($arTabs)):?>
        <div class="adm-info-message-wrap adm-info-message-red">
            <div class="adm-info-message">
                <div class="adm-info-message-title"><?=GetMessage('ASPRO_PREMIER_NO_SITE_INSTALLED', ['#SESSION_ID#' => bitrix_sessid_get()]);?></div>
                <div class="adm-info-message-icon"></div>
            </div>
            <a href="aspro/premier/options_tabs.php" id="tabs_settings" target="_blank">
                <span>
                    <?=GetMessage('TABS_SETTINGS');?>
                </span>
            </a>
        </div>
    <?else:?>
        <?php
        $context = new CAdminContextMenu(
            [
                [
                    'TEXT' => Loc::GetMessage('TABS_SETTINGS'),
                    'LINK' => 'aspro/premier/options_tabs.php?lang='.LANGUAGE_ID,
                ],
            ]
        );
        $context->Show();
        ?>
        <form method="post" class="light" enctype="multipart/form-data" action="<?=$APPLICATION->GetCurPage();?>?mid=<?=urlencode($mid);?>&amp;lang=<?=LANGUAGE_ID;?>">
            <?=bitrix_sessid_post();?>
            <?$tabControl->Begin();?>
            <?php
            foreach ($arTabs as $key => $arTab) {
                $tabControl->BeginNextTab();

                if ($arTab['SITE_ID']) {
                    $optionsSiteID = $arTab['SITE_ID'];
                    ?>
                    <tr class="heading">
                        <td colspan="2">
                            <?=GetMessage('CUSTOMIZE_OPTIONS');?>
                            <select class="custom-files-template" data-tab-id="<?=$arTab['DIV'];?>">
                                <?foreach ($arTab['TEMPLATES'] as $template):?>
                                    <option value="<?=$template['ID'];?>"><?=$template['TEMPLATE'];?></option>
                                <?endforeach;?>
                            </select>
                        </td>
                    </tr>
                    <?php
                    $firstTemplate = key($arTab['TEMPLATES']);
                    foreach ($arTab['TEMPLATES'] as $key => $template) {
                        $arTab['TEMPLATE'] = $template;

                        foreach ($arParametrsList as $blockCode => $arBlock) {
                            foreach ($arBlock['OPTIONS'] as $optionCode => $arOption) {
                                ?>
                                <tr data-template-id="<?=$template['ID'];?>" data-optioncode="<?=$optionCode;?>" <?=$key === $firstTemplate ? 'class="active"' : '';?>>
                                    <?=$moduleClass::ShowAdminRow($optionCode, $arOption, $arTab, CControllerClient::GetInstalledOptions($module_id), true);?>
                                </tr>
                                <?php
                            }
                        }
                    }
                }
            }
            ?>
            <script>
                // show options for active template
                const obNodeFilesOptions = {};
                BX.bindDelegate(document, 'change', {class: 'custom-files-template'}, function() {
                    const id = this.dataset.tabId;
                    if (!obNodeFilesOptions[id]) {
                        obNodeFilesOptions[id] = this.closest('.adm-detail-content-table').querySelectorAll('[data-template-id]');
                    }

                    obNodeFilesOptions[id].forEach(nodeOption => {
                        const isActive = nodeOption?.dataset?.templateId == event.target.value;
                        nodeOption.classList.toggle('active', isActive);
                    });
                });
            </script>
            <?php
            if ($REQUEST_METHOD == 'POST' && strlen($Update.$Apply.$RestoreDefaults) && check_bitrix_sessid()) {
                if (strlen($Update) && strlen($_REQUEST['back_url_settings'])) {
                    LocalRedirect($_REQUEST['back_url_settings']);
                } else {
                    LocalRedirect($APPLICATION->GetCurPage().'?mid='.urlencode($mid).'&lang='.urlencode(LANGUAGE_ID).'&back_url_settings='.urlencode($_REQUEST['back_url_settings']).'&'.$tabControl->ActiveTabParam());
                }
            }
            ?>
            <?$tabControl->Buttons();?>
            <?if (strlen($_REQUEST['back_url_settings']) > 0): ?>
                <input type="button" name="Cancel" value="<?=GetMessage('MAIN_OPT_CANCEL');?>" title="<?=GetMessage('MAIN_OPT_CANCEL_TITLE');?>" onclick="window.location='<?=htmlspecialcharsbx(CUtil::addslashes($_REQUEST['back_url_settings']));?>'">
                <input type="hidden" name="back_url_settings" value="<?=htmlspecialcharsbx($_REQUEST['back_url_settings']);?>">
            <?endif;?>
            <?$tabControl->End();?>
        </form>
    <?endif;?>
<?php
} else {
    echo CAdminMessage::ShowMessage(GetMessage('NO_RIGHTS_FOR_VIEWING'));
}

require $_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/epilog_admin.php';
?>
