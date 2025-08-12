<?
if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true ) die();

// options from TSolution\Functions:showBlockHtml

if (!$arConfig['ITEMS']) return;

$arOptions = $arConfig['PARAMS'];
?>
<div class="slider-solution swiper pb pb--24">
	<div class="swiper-wrapper">
		<?foreach ($arConfig['ITEMS'] as $arPhoto):?>
			<div class="swiper-slide outer-rounded-x">
				<div class="flexbox">
					<img src="<?=$arPhoto['DETAIL']['SRC']?>" 
						class="img-responsive inline lazy outer-rounded-x"  
						title="<?=$arPhoto['TITLE']?>" 
						alt="<?=$arPhoto['ALT']?>" 

						<?if ($arOptions['USE_PHOTOTAGS']):?>
							data-photoid="<?=$arPhoto['DETAIL']['ID']?>" 
							data-field="<?=$arOptions['FIELD_ID'];?>"
						<?endif;?>
					/>
				</div>
			</div>
		<?endforeach;?>
	</div>
	
	<?TSolution\Functions::showBlockHtml([
		'FILE' => 'ui/slider-pagination.php',
		'PARAMS' => [
			'CLASSES' => 'swiper-pagination--dark-light swiper-pagination--short',
		],
	]);?>
</div>

<?TSolution\Functions::showBlockHtml([
	'FILE' => 'ui/slider-navigation.php',
	'PARAMS' => [
		'CLASSES' => 'slider-nav slider-nav--shadow',
	],
]);?>