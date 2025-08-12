<?
if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

global $USER;

$arExtensions = ['validate', 'phone_input', 'phone_mask'];

if (Tsolution::GetFrontParametrValue('USE_INTL_PHONE') === 'Y') {
	$arExtensions[] = 'intl_phone_input';
}

TSolution\Extensions::init($arExtensions);
?>
<?Bitrix\Main\Page\Frame::getInstance()->startDynamicWithID("form-block_ocb".$arParams["IBLOCK_ID"]);?>
<?if($USER->IsAuthorized()):?>
	<?
	$dbRes = CUser::GetList(($by = "id"), ($order = "asc"), array("ID" => $USER->GetID()), array("FIELDS" => array("ID", "PERSONAL_PHONE")));
	$arUser = $dbRes->Fetch();

    $fio = $USER->GetFullName();
	$phone = $arUser['PERSONAL_PHONE'];
	$email = $USER->GetEmail();
	?>
	<script>
	$(document).ready(function() {
		try{
            <?if ($fio):?>
				$('input[name="ONE_CLICK_BUY[FIO]"]').val(BX.Text.decode('<?=TSolution::formatJsNameEx($fio)?>')).trigger('change');
			<?endif;?>
			<?if ($phone):?>
				$('input[name="ONE_CLICK_BUY[PHONE]"]').val(BX.Text.decode('<?=TSolution::formatJsNameEx($phone)?>')).trigger('change');
            <?endif;?>
            <?if ($email):?>
                $('input[name="ONE_CLICK_BUY[EMAIL]"]').val(BX.Text.decode('<?=TSolution::formatJsNameEx($email)?>')).trigger('change');
            <?endif;?>
		}
		catch(e){
		}
	});
	</script>
<?endif;?>
<?Bitrix\Main\Page\Frame::getInstance()->finishDynamicWithID("form-block_ocb".$arParams["IBLOCK_ID"], "");?>