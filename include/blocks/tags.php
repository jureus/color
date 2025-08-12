<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

global $arTheme, $APPLICATION;

$arParams = $arConfig['PARAMS'];

$template = $arConfig['COMPONENT_TEMPLATE'] ?? '';
$parentComponent = $arConfig['PARENT_COMPONENT'] ?? false;
if (
	is_string($arConfig['PARENT_COMPONENT']) &&
	strlen($arConfig['PARENT_COMPONENT'] ?? '') &&
	strlen($arConfig['PARENT_COMPONENT_TEMPLATE'] ?? '') &&
	strlen($arConfig['PARENT_COMPONENT_PAGE'] ?? '')
) {
	$parentComponent = new \CBitrixComponent();
	if ($parentComponent->InitComponent($arConfig['PARENT_COMPONENT'])) {
		$parentComponent->setTemplateName($arConfig['PARENT_COMPONENT_TEMPLATE']);
		$parentComponent->initComponentTemplate($arConfig['PARENT_COMPONENT_PAGE'], SITE_ID);
	}
}
?>
<?$APPLICATION->IncludeComponent(
	'aspro:phototags.item',
	$template,
	$arParams,
	$parentComponent,
	['HIDE_ICONS' => 'Y']
);?>
