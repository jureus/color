<?
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Loader;

define("APRIX_MODULE_ID", "design2u.syncms");

$module_id = APRIX_MODULE_ID;
Loader::includeModule(APRIX_MODULE_ID);

global $APPLICATION;

Loc::loadMessages(__FILE__);

$aTabs = [
    [
        'DIV'   => 'edit0',
        'TAB'   => Loc::getMessage("ACCESS_TAB_NAME"),
        'ICON'  => 'fileman_settings',
        'TITLE' => Loc::getMessage("ACCESS_TAB_TITLE_NAME"),
    ],
];

$oTabControl = new CAdmintabControl( 'tabControl', $aTabs);
$oTabControl->Begin();

?>
<form method="POST" enctype="multipart/form-data" action="<?echo $APPLICATION->GetCurPage()?>?mid=<?=htmlspecialchars( $module_id )?>&lang=<?echo LANG?>" name="design2u_syncms_settings">
    <?=bitrix_sessid_post()?>
    <?$oTabControl->BeginNextTab();?>
    <? require_once($_SERVER["DOCUMENT_ROOT"] . '/bitrix/modules/main/admin/group_rights.php'); ?>
    <?$oTabControl->Buttons();?>
    <input type="submit" name="Update" class="adm-btn-save" value="<?=Loc::getMessage("SAVE_BUTTON_NAME");?>" />
    <?$oTabControl->End();?>
</form>

