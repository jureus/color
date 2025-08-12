<?
if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

global $USER;

$arExtensions = ['validate', 'uniform', 'phone_input', 'phone_mask'];

if (Tsolution::GetFrontParametrValue('USE_INTL_PHONE') === 'Y') {
	$arExtensions[] = 'intl_phone_input';
}

TSolution\Extensions::init($arExtensions);
?>
<?Bitrix\Main\Page\Frame::getInstance()->startDynamicWithID("form-block".$arParams["IBLOCK_ID"]);?>
<?if($USER->IsAuthorized()):?>
	<?
	$dbRes = CUser::GetList(($by = "id"), ($order = "asc"), array("ID" => $USER->GetID()), array("FIELDS" => array("ID", "PERSONAL_PHONE")));
	$arUser = $dbRes->Fetch();

    $fio = $USER->GetFullName();
	$phone = $arUser['PERSONAL_PHONE'];
	$email = $USER->GetEmail();
	?>
	<script type="text/javascript">
	$(document).ready(function() {
		try{
            <?if ($fio):?>
                $('.popup.form input[id=POPUP_CLIENT_NAME], .popup.form input[id=POPUP_FIO], .popup.form input[id=POPUP_NAME]').val(BX.Text.decode('<?=TSolution::formatJsNameEx($fio)?>')).trigger('change');
            <?endif;?>
            <?if ($phone):?>
                $('.popup.form input[id=POPUP_PHONE]').val(BX.Text.decode('<?=TSolution::formatJsNameEx($phone)?>')).trigger('change');
            <?endif;?>
            <?if ($email):?>
                $('.popup.form input[id=POPUP_EMAIL]').val(BX.Text.decode('<?=TSolution::formatJsNameEx($email)?>')).trigger('change');
            <?endif;?>
		}
		catch(e){
		}
	});
	</script>
<?endif;?>
<?Bitrix\Main\Page\Frame::getInstance()->finishDynamicWithID("form-block".$arParams["IBLOCK_ID"], "");?>