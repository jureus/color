<?
// requires 'rate' extension

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true ) die();

//options from \Aspro\Functions\CAsproPremier::showBlockHtml
$arOptions = $arConfig['PARAMS'];

$maxRating = $arOptions['MAX_RATING'] ?? 5;

// wrapper class
$wrapperClass = ['line-block line-block--justify-end line-block--gap'];
if ($arOptions['WRAPPER_CLASS']) {
	$wrapperClass[] = $arOptions['WRAPPER_CLASS'];
} else {
	$wrapperClass[] = 'line-block--gap-6';
}
$wrapperClass = TSolution\Utils::implodeClasses($wrapperClass);

// progressbar class
$propgressBarClass = ['rate__bar'];
if ($arOptions['STATIC']) {
	$propgressBarClass[] = 'rate__bar--static';
}
if ($arOptions['PROGRESSBAR_CLASS']) {
	$propgressBarClass[] = $arOptions['PROGRESSBAR_CLASS'];
}
$propgressBarClass = TSolution\Utils::implodeClasses($propgressBarClass);

// value class
$valueClass = ['rate__value'];
if ($arOptions['VALUE_CLASS'] !== NULL) {
	$valueClass[] = $arOptions['VALUE_CLASS'];
} else {
	$valueClass[] = 'font_18 color_dark fw-500';
}
$valueClass = TSolution\Utils::implodeClasses($valueClass);

// inline styles
$inlineStyles = [];
if ($arOptions['PROGRESSBAR_SIZE']) {
	if ($arOptions['PROGRESSBAR_SIZE']['WIDTH']) {
		$inlineStyles[] = "width:{$arOptions['PROGRESSBAR_SIZE']['WIDTH']}px";
		$inlineStyles[] = "flex:0 0 {$arOptions['PROGRESSBAR_SIZE']['WIDTH']}px";
	}
	if ($arOptions['PROGRESSBAR_SIZE']['HEIGHT']) {
		$inlineStyles[] = "height:{$arOptions['PROGRESSBAR_SIZE']['HEIGHT']}px";
	}
}
$inlineStyles = TSolution\Utils::implodeClasses($inlineStyles, ';');
?>
<div class="rate <?=$wrapperClass;?>">
  <progress class="<?=$propgressBarClass;?>"
		min="0"
		max="<?=$maxRating;?>"
		value="<?=$arOptions['RATING'];?>"
		<?=$inlineStyles ? "style='{$inlineStyles}'" : '';?>
	></progress>
  <span class="<?=$valueClass;?>"><?=$arOptions['RATING'];?></span>
</div>