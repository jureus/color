<?
if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true ) die();

//options from \Aspro\Functions\CAsproPremier::showBlockHtml
$arOptions = $arConfig['PARAMS'];
?>

<?
$gallerySetting = [
	'direction' => 'horizontal',
	'keyboard' => [
		'enabled' => true,
	],
	'spaceBetween' => 8,
	'loop' => false,
	'slidesPerView' => 1,
	'type' => 'detail_top_side_gallery',
];
?>

<div class="big-side-slider slider-solution swiper js-detail-img navigation_on_hover height-100 overflow-block swipeignore" data-plugin-options='<?= \Bitrix\Main\Web\Json::encode($gallerySetting); ?>'>
	<div class="big-side-slider__wrapper swiper-wrapper height-100">
		<?foreach($arOptions['ITEMS'] as $arPhoto):?>
			<div class="big-side-slider__item swiper-slide ui-card height-100">
				<a href="<?=$arPhoto['DETAIL']['SRC'];?>" class="ui-card__image ui-card__image--banner-ratio-full-width-rectangle fancy big-side-slider__item-link relative d-block height-100 width-100" data-fancybox="big-gallery" target="_blank" title="<?=$arPhoto['TITLE'];?>">
					<img data-src="<?=$arPhoto['PREVIEW']['src'];?>" src="<?=$arPhoto['PREVIEW']['src'];?>" class="img-responsive absolute-link big-side-slider__item-img lazy object-fit-cover width-100 height-100" title="<?=$arPhoto['TITLE'];?>" alt="<?=$arPhoto['ALT'];?>" />
				</a>
			</div>
		<?endforeach;?>
	</div>
	
	<?if (count($arOptions['ITEMS']) > 1):?>
		<?TSolution\Functions::showBlockHtml([
			'FILE' => 'ui/slider-pagination.php',
			'PARAMS' => [
				'CLASSES' => 'theme-dark swiper-pagination--short mb mb--12 swiper-pagination--active-bullet-white absolute',
			],
		]);?>

		<?TSolution\Functions::showBlockHtml([
			'FILE' => 'ui/slider-navigation.php',
			'PARAMS' => [
				'CLASSES' => 'slider-nav--blur absolute',
				'SVG_CLASSES' => 'stroke-use-svg-fff',
			],
		]);?>
	<?endif;?>
</div>