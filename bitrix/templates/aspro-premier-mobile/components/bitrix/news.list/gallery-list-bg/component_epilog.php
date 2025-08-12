<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

$arScripts = ['swiper', 'fancybox', 'gallery', 'ui-card', 'ui-card.ratio'];
\Aspro\Premier\Functions\Extensions::init($arScripts);

if ($arParams['USE_FILTER'] != 'N') {
    \Aspro\Premier\Functions\Extensions::init('section_filter');
}
?>
