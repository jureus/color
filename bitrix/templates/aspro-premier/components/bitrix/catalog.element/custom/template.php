<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
	exit;
}

$this->setFrameMode(true);

global $arTheme;

use Axi\Models\Catalog;
use Axi\App;
use Axi\Regionality;
use Bitrix\Main\Localization\Loc;

$bUseSchema            = !(isset($arParams['NO_USE_SHCEMA_ORG']) && $arParams['NO_USE_SHCEMA_ORG'] == 'Y');
$bOrderViewBasket      = $arParams['ORDER_VIEW'];
$basketURL             = TSolution::GetFrontParametrValue('BASKET_PAGE_URL');
$dataItem              = TSolution::getDataItem($arResult);
$bOrderButton          = $arResult['PROPERTIES']['FORM_ORDER']['VALUE_XML_ID'] == 'YES';
$bAskButton            = $arResult['PROPERTIES']['FORM_QUESTION']['VALUE_XML_ID'] == 'YES';
$bOcbButton            = $arParams['SHOW_ONE_CLICK_BUY'] != 'N';
$bGallerythumbVertical = $arParams['GALLERY_THUMB_POSITION'] === 'vertical';
$cntVisibleChars       = $arParams['VISIBLE_PROP_COUNT'];

$bShowRating            = $arParams['SHOW_RATING'] == 'Y';
$bShowCompare           = $arParams['DISPLAY_COMPARE'] == 'Y';
$bShowFavorit           = $arParams['SHOW_FAVORITE'] == 'Y';
$bUseShare              = $arParams['USE_SHARE'] == 'Y';
$bShowSendGift          = $arParams['SHOW_SEND_GIFT'] === 'Y' && !$arResult['PRODUCT_ANALOG'];
$bShowCheaperForm       = $arParams['SHOW_CHEAPER_FORM'] === 'Y' && !$arResult['PRODUCT_ANALOG'];
$bShowReview            = $arParams['SHOW_REVIEW'] !== 'N';
$hasPopupVideo          = (bool)$arResult['POPUP_VIDEO'];
$bShowCalculateDelivery = $arParams['CALCULATE_DELIVERY'] === 'Y' && !$arResult['PRODUCT_ANALOG'];
$bShowSKUDescription    = $arParams['SHOW_SKU_DESCRIPTION'] === 'Y';

$templateData['USE_OFFERS_SELECT'] = false;

$arSkuTemplateData = [];
$bSKU2             = $arParams['TYPE_SKU'] === 'TYPE_2';
$bShowSkuProps     = !$bSKU2;

$arSKUSetsData = [];
if ($arResult['SKU']['SKU_GROUP']) {
	$arSKUSetsData = [
		'IBLOCK_ID'  => $arResult['SKU']['CURRENT']['IBLOCK_ID'],
		'ITEMS'      => $arResult['SKU']['SKU_GROUP_VALUES'],
		'CURRENT_ID' => $arResult['SKU']['CURRENT']['ID'],
	];
}

$bCrossAssociated  = isset($arParams['CROSS_LINK_ITEMS']['ASSOCIATED']['VALUE']) && !empty($arParams['CROSS_LINK_ITEMS']['ASSOCIATED']['VALUE']);
$bCrossExpandables = isset($arParams['CROSS_LINK_ITEMS']['EXPANDABLES']['VALUE']) && !empty($arParams['CROSS_LINK_ITEMS']['EXPANDABLES']['VALUE']);

/* set array props for component_epilog */
$templateData = [
	'DETAIL_PAGE_URL'      => $arResult['DETAIL_PAGE_URL'],
	'IBLOCK_SECTION_ID'    => $arResult['IBLOCK_SECTION_ID'],
	'INCLUDE_FOLDER_PATH'  => $arResult['INCLUDE_FOLDER_PATH'],
	'ORDER'                => $bOrderViewBasket,
	'TIZERS'               => [
		'IBLOCK_ID' => $arParams['IBLOCK_TIZERS_ID'],
		'VALUE'     => $arResult['TIZERS'],
	],
	'SALE'                 => TSolution\Functions::getCrossLinkedItems(
		$arResult,
		['LINK_SALE'],
		['LINK_GOODS', 'LINK_GOODS_FILTER'],
		$arParams
	),
	'ARTICLES'             => TSolution\Functions::getCrossLinkedItems(
		$arResult,
		['LINK_ARTICLES'],
		['LINK_GOODS', 'LINK_GOODS_FILTER'],
		$arParams
	),
	'SERVICES'             => TSolution\Functions::getCrossLinkedItems(
		$arResult,
		['SERVICES'],
		['LINK_GOODS', 'LINK_GOODS_FILTER'],
		$arParams
	),
	'FAQ'                  => TSolution\Functions::getCrossLinkedItems($arResult, ['LINK_FAQ']),
	'ASSOCIATED'           => $arParams['USE_ASSOCIATED_CROSS'] ? [] : TSolution\Functions::getCrossLinkedItems(
		$arResult,
		['ASSOCIATED', 'ASSOCIATED_FILTER']
	),
	'EXPANDABLES'          => $arParams['USE_EXPANDABLES_CROSS'] ? [] : TSolution\Functions::getCrossLinkedItems(
		$arResult,
		['EXPANDABLES', 'EXPANDABLES_FILTER']
	),
	'CATALOG_SETS'         => [
		'SET_ITEMS' => $arResult['SET_ITEMS'],
		'SKU_SETS'  => $arSKUSetsData,
	],
	'POPUP_VIDEO'          => $hasPopupVideo,
	'RATING'               => floatval(
		$arResult['PROPERTIES']['EXTENDED_REVIEWS_RAITING'] ? $arResult['PROPERTIES']['EXTENDED_REVIEWS_RAITING']['VALUE'] : 0
	),
	'REVIEWS_COUNT'        => intval(
		$arResult['PROPERTIES']['EXTENDED_REVIEWS_COUNT'] ? $arResult['PROPERTIES']['EXTENDED_REVIEWS_COUNT']['VALUE'] : 0
	),
	'USE_SHARE'            => $arParams['USE_SHARE'] === 'Y',
	'SHOW_REVIEW'          => $bShowReview,
	'CALCULATE_DELIVERY'   => $bShowCalculateDelivery,
	'BRAND'                => $arResult['BRAND_ITEM'],
	'CUSTOM_BLOCKS_DATA'   => [
		'PROPERTIES' => TSolution\Product\Blocks::getPropertiesByParams(
			$arParams['CUSTOM_PROPERTY_DATA'],
			$arResult["PROPERTIES"]
		),
	],
	'SHOW_CHARACTERISTICS' => false,
	'PRODUCT_ANALOG'       => $arResult['PRODUCT_ANALOG'] ?? false
];
?>

<?php if (TSolution::isSaleMode()): ?>
	<div class="basket_props_block" id="bx_basket_div_<?= $arResult['ID']; ?>" style="display: none;">
		<?php if (!empty($arResult['PRODUCT_PROPERTIES_FILL'])): ?>
			<?php foreach ($arResult['PRODUCT_PROPERTIES_FILL'] as $propID => $propInfo): ?>
				<input type="hidden" name="<?= $arParams['PRODUCT_PROPS_VARIABLE']; ?>[<?= $propID; ?>]"
				       value="<?= htmlspecialcharsbx($propInfo['ID']); ?>">
				<?php
				if (isset($arResult['PRODUCT_PROPERTIES'][$propID])) {
					unset($arResult['PRODUCT_PROPERTIES'][$propID]);
				}
				?>
			<?php endforeach; ?>
		<?php endif; ?>
		<?php if ($arResult['PRODUCT_PROPERTIES']): ?>
			<div class="wrapper">
				<?php foreach ($arResult['PRODUCT_PROPERTIES'] as $propID => $propInfo): ?>
					<div class="row">
						<div class="col-md-12">
							<div class="form-group fill-animate">
								<?php if (
									$arResult['PROPERTIES'][$propID]['PROPERTY_TYPE'] == 'L'
									&& $arResult['PROPERTIES'][$propID]['LIST_TYPE'] == 'C'
								): ?>
									<label class="font_14"><span><?= $arResult['PROPERTIES'][$propID]['NAME']; ?></span></label>
									<?php foreach ($propInfo['VALUES'] as $valueID => $value): ?>
										<div class="form-radiobox">
											<label class="form-radiobox__label">
												<input class="form-radiobox__input" type="radio"
												       name="<?= $arParams['PRODUCT_PROPS_VARIABLE']; ?>[<?= $propID; ?>]"
												       value="<?= $valueID; ?>">
												<span class="bx_filter_input_checkbox">
                                                    <span><?= $value; ?></span>
                                                </span>
												<span class="form-radiobox__box"></span>
											</label>
										</div>
									<?php endforeach; ?>
								<?php else: ?>
									<label class="font_14"><span><?= $arResult['PROPERTIES'][$propID]['NAME']; ?></span></label>
									<div class="input">
										<select class="form-control"
										        name="<?= $arParams['PRODUCT_PROPS_VARIABLE']; ?>[<?= $propID; ?>]">
											<?php foreach ($propInfo['VALUES'] as $valueID => $value): ?>
												<option value="<?= $valueID; ?>" <?= $valueID == $propInfo['SELECTED'] ? '"selected"' : ''; ?>><?= $value; ?></option>
											<?php endforeach; ?>
										</select>
									</div>
								<?php endif; ?>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
<?php endif; ?>

<?php // top banner?>
<?php $templateData['SECTION_BNR_CONTENT'] = isset($arResult['PROPERTIES']['BNR_TOP']) && $arResult['PROPERTIES']['BNR_TOP']['VALUE_XML_ID'] == 'YES'; ?>
<?php if ($templateData['SECTION_BNR_CONTENT']): ?>
	<?php
	$templateData['SECTION_BNR_UNDER_HEADER'] = $arResult['PROPERTIES']['BNR_TOP_UNDER_HEADER']['VALUE_XML_ID'];
	$templateData['SECTION_BNR_COLOR']        = $arResult['PROPERTIES']['BNR_TOP_COLOR']['VALUE_XML_ID'];
	$atrTitle                                 = $arResult['PROPERTIES']['BNR_TOP_BG']['DESCRIPTION'] ?: $arResult['PROPERTIES']['BNR_TOP_BG']['TITLE'] ?: $arResult['NAME'];
	$atrAlt                                   = $arResult['PROPERTIES']['BNR_TOP_BG']['DESCRIPTION'] ?: $arResult['PROPERTIES']['BNR_TOP_BG']['ALT'] ?: $arResult['NAME'];

	// buttons
	$bannerButtons = [
		[
			'TITLE' => $arResult['PROPERTIES']['BUTTON1TEXT']['VALUE'] ?? '',
			'CLASS' => 'btn choise ' . ($arResult['PROPERTIES']['BUTTON1CLASS']['VALUE_XML_ID'] ?? 'btn-default') . ' ' . ($arResult['PROPERTIES']['BUTTON1COLOR']['VALUE_XML_ID'] ?? ''),
			'ATTR'  => [
				$arResult['PROPERTIES']['BUTTON1TARGET']['VALUE_XML_ID'] === 'scroll' || !$arResult['PROPERTIES']['BUTTON1TARGET']['VALUE_XML_ID']
					? 'data-block=".right_block .detail"'
					: 'target="' . $arResult['PROPERTIES']['BUTTON1TARGET']['VALUE_XML_ID'] . '"',
			],
			'LINK'  => $arResult['PROPERTIES']['BUTTON1LINK']['VALUE'],
			'TYPE'  => $arResult['PROPERTIES']['BUTTON1TARGET']['VALUE_XML_ID'] === 'scroll' || !$arResult['PROPERTIES']['BUTTON1TARGET']['VALUE_XML_ID']
				? 'anchor'
				: 'link',
		],
	];

	if ($arResult['PROPERTIES']['BUTTON2TEXT']['VALUE'] && $arResult['PROPERTIES']['BUTTON2LINK']['VALUE']) {
		$bannerButtons[] = [
			'TITLE' => $arResult['PROPERTIES']['BUTTON2TEXT']['VALUE'],
			'CLASS' => 'btn choise ' . ($arResult['PROPERTIES']['BUTTON2CLASS']['VALUE_XML_ID'] ?? 'btn-default') . ' ' . ($arResult['PROPERTIES']['BUTTON2COLOR']['VALUE_XML_ID'] ?? ''),
			'ATTR'  => [
				$arResult['PROPERTIES']['BUTTON2TARGET']['VALUE_XML_ID'] ? 'target="' . $arResult['PROPERTIES']['BUTTON2TARGET']['VALUE_XML_ID'] . '"' : '',
			],
			'LINK'  => $arResult['PROPERTIES']['BUTTON2LINK']['VALUE'],
			'TYPE'  => 'link',
		];
	}
	?>
	<?php $this->SetViewTarget('section_bnr_content'); ?>
	<?php TSolution\Functions::showBlockHtml([
		'FILE'   => '/images/detail_banner.php',
		'PARAMS' => [
			'TITLE'    => $arResult['NAME'],
			'COLOR'    => $templateData['SECTION_BNR_COLOR'],
			'TEXT'     => [
				'TOP'     => $arResult['SECTION'] ? reset($arResult['SECTION']['PATH'])['NAME'] : '',
				'PREVIEW' => [
					'TYPE'  => $arResult['PREVIEW_TEXT_TYPE'],
					'VALUE' => $arResult['PREVIEW_TEXT'],
				],
			],
			'PICTURES' => [
				'BG'  => CFile::GetFileArray($arResult['PROPERTIES']['BNR_TOP_BG']['VALUE']),
				'IMG' => CFile::GetFileArray($arResult['PROPERTIES']['BNR_TOP_IMG']['VALUE']),
			],
			'BUTTONS'  => $bannerButtons,
			'ATTR'     => [
				'ALT'   => $atrAlt,
				'TITLE' => $atrTitle,
			],
			'TOP_IMG'  => $bTopImg,
		],
	]); ?>
	<?php $this->EndViewTarget(); ?>
<?php endif; ?>

<?php
$article = $arResult['DISPLAY_PROPERTIES']['CML2_ARTICLE']['VALUE'];

$shopIdCookie = App::getCookie(Regionality::COOKIE_SELECTED_SHOP_ID);
$quantityParams = $arParams;

if (!empty($shopIdCookie)) {
	$quantityParams['USE_REGION'] = 'Y';
	$quantityParams['STORES'] = [$shopIdCookie];
}
$totalCount = TSolution\Product\Quantity::getTotalCount([
	'ITEM'   => $arResult,
	'PARAMS' => $quantityParams,
]);
$arStatus   = Catalog::getStatus([
	'ITEM'        => $arResult,
	'PARAMS'      => $arResult['HAS_SKU2'] ? array_merge($arParams, ['CATALOG_SHOW_AMOUNT_STORES' => 'N']) : $arParams,
	'TOTAL_COUNT' => $totalCount,
	'IS_DETAIL'   => true,
]);

/* sku replace start */
$arCurrentOffer                   = $arResult['SKU']['CURRENT'];
$elementName                      = !empty($arResult['IPROPERTY_VALUES']['ELEMENT_PAGE_TITLE']) ? $arResult['IPROPERTY_VALUES']['ELEMENT_PAGE_TITLE'] : $arResult['NAME'];
$bShowSelectOffer                 = $arCurrentOffer && $bShowSkuProps;
$templateData['CURRENT_OFFER_ID'] = $bShowSelectOffer ? $arCurrentOffer['ID'] : null;

if ($bShowSelectOffer) {
	$arResult['PARENT_IMG'] = '';
	if ($arResult['PREVIEW_PICTURE']) {
		$arResult['PARENT_IMG'] = $arResult['PREVIEW_PICTURE'];
	} elseif ($arResult['DETAIL_PICTURE']) {
		$arResult['PARENT_IMG'] = $arResult['DETAIL_PICTURE'];
	}

	$arResult['DETAIL_PAGE_URL'] = $arCurrentOffer['DETAIL_PAGE_URL'];

	if ($arParams['SHOW_GALLERY'] === 'Y') {
		if (!$arCurrentOffer['DETAIL_PICTURE'] && $arCurrentOffer['PREVIEW_PICTURE']) {
			$arCurrentOffer['DETAIL_PICTURE'] = $arCurrentOffer['PREVIEW_PICTURE'];
		}

		$arOfferGallery = TSolution\Functions::getSliderForItem([
			'TYPE'      => 'catalog_block',
			'PROP_CODE' => $arParams['OFFER_ADD_PICT_PROP'],
			// 'ADD_DETAIL_SLIDER' => false,
			'ITEM'      => $arCurrentOffer,
			'PARAMS'    => $arParams,
		]);
		if ($arOfferGallery) {
			$arResult['GALLERY'] = array_merge($arOfferGallery, $arResult['GALLERY']);
		}
	} else {
		if ($arCurrentOffer['PREVIEW_PICTURE'] || $arCurrentOffer['DETAIL_PICTURE']) {
			if ($arCurrentOffer['PREVIEW_PICTURE']) {
				$arResult['PREVIEW_PICTURE'] = $arCurrentOffer['PREVIEW_PICTURE'];
			} elseif ($arCurrentOffer['DETAIL_PICTURE']) {
				$arResult['PREVIEW_PICTURE'] = $arCurrentOffer['DETAIL_PICTURE'];
			}
		}
	}
	if (!$arCurrentOffer['PREVIEW_PICTURE'] && !$arCurrentOffer['DETAIL_PICTURE']) {
		if ($arResult['PREVIEW_PICTURE']) {
			$arCurrentOffer['PREVIEW_PICTURE'] = $arResult['PREVIEW_PICTURE'];
		} elseif ($arResult['DETAIL_PICTURE']) {
			$arCurrentOffer['PREVIEW_PICTURE'] = $arResult['DETAIL_PICTURE'];
		}
	}

	if ($arCurrentOffer['DISPLAY_PROPERTIES']['CML2_ARTICLE']['VALUE'] || $arCurrentOffer['DISPLAY_PROPERTIES']['ARTICLE']['VALUE']) {
		$article = $arCurrentOffer['DISPLAY_PROPERTIES']['CML2_ARTICLE']['VALUE'] ?? $arCurrentOffer['DISPLAY_PROPERTIES']['ARTICLE']['VALUE'];
	}

	$arResult['DISPLAY_PROPERTIES']['FORM_ORDER'] = $arCurrentOffer['DISPLAY_PROPERTIES']['FORM_ORDER'];
	$arResult['DISPLAY_PROPERTIES']['PRICE']      = $arCurrentOffer['DISPLAY_PROPERTIES']['PRICE'];

	if ($arParams['SET_SKU_TITLE'] !== 'N') {
		$arResult['NAME'] = $arCurrentOffer['NAME'];
		$elementName      = $arCurrentOffer['NAME'];
	}

	$arResult['OFFER_PROP'] = TSolution::PrepareItemProps($arCurrentOffer['DISPLAY_PROPERTIES']);
	TSolution\LinkableProperty::resolve(
		$arResult['OFFER_PROP'],
		$arCurrentOffer['IBLOCK_ID'],
		$arResult['IBLOCK_SECTION_ID']
	);

	$dataItem = TSolution::getDataItem($arCurrentOffer);

	$totalCount = TSolution\Product\Quantity::getTotalCount([
		'ITEM'   => $arCurrentOffer,
		'PARAMS' => $quantityParams,
	]);
	$arStatus                = TSolution\Product\Quantity::getStatus([
		'ITEM'        => $arCurrentOffer,
		'PARAMS'      => $arParams,
		'TOTAL_COUNT' => $totalCount,
		'IS_DETAIL'   => true,
	]);
}

$status     = $arStatus['NAME'];
$statusCode = $arStatus['CODE'];
/* sku replace end */
?>

<?php // detail description?>
<?php $bSKUDescription = $bShowSKUDescription && strlen($arResult['SKU']['CURRENT']['DETAIL_TEXT']); ?>
<?php $templateData['DETAIL_TEXT'] = boolval(strlen($arResult['DETAIL_TEXT']) || $bSKUDescription); ?>
<?php if ($templateData['DETAIL_TEXT']): ?>
	<?php $this->SetViewTarget('PRODUCT_DETAIL_TEXT_INFO'); ?>
	<div class="content content--max-width js-detail-description" itemprop="description">
		<?php if ($bSKUDescription): ?>
			<?= $arResult['SKU']['CURRENT']['DETAIL_TEXT']; ?>
		<?php else: ?>
			<?= $arResult['DETAIL_TEXT']; ?>
		<?php endif; ?>
	</div>
	<?php $this->EndViewTarget(); ?>
<?php endif; ?>

<?php // files?>
<?php $templateData['DOCUMENTS'] = boolval($arResult['DOCUMENTS']); ?>
<?php if ($templateData['DOCUMENTS']): ?>
	<?php $this->SetViewTarget('PRODUCT_FILES_INFO'); ?>
	<?php TSolution\Functions::showBlockHtml([
		'FILE'   => '/documents.php',
		'PARAMS' => [
			'ITEMS' => $arResult['DOCUMENTS'],
		],
	]); ?>
	<?php $this->EndViewTarget(); ?>
<?php endif; ?>

<?php // big gallery?>
<?php $templateData['BIG_GALLERY'] = boolval($arResult['BIG_GALLERY']); ?>
<?php if ($arResult['BIG_GALLERY']): ?>
	<?php $this->SetViewTarget('PRODUCT_BIG_GALLERY_INFO'); ?>
	<?php TSolution\Functions::showGallery($arResult['BIG_GALLERY'], [
		'CONTAINER_CLASS' => 'gallery-detail font_13',
	]); ?>
	<?php $this->EndViewTarget(); ?>
<?php endif; ?>

<?php // video?>
<?php $templateData['VIDEO'] = boolval($arResult['VIDEO']);
$bOneVideo                   = count((array)$arResult['VIDEO']) == 1;
?>
<?php if ($arResult['VIDEO']): ?>
	<?php $this->SetViewTarget('PRODUCT_VIDEO_INFO'); ?>
	<?php TSolution\Functions::showBlockHtml([
		'FILE'   => 'video/detail_video_block.php',
		'PARAMS' => [
			'VIDEO' => $arResult['VIDEO'],
		],
	]); ?>
	<?php $this->EndViewTarget(); ?>
<?php endif; ?>

<?php // ask question?>
<?php if ($bAskButton): ?>
	<?php if ($arParams['LEFT_BLOCK_CATALOG_DETAIL'] === 'N'): ?>
		<?php $this->SetViewTarget('PRODUCT_SIDE_INFO'); ?>
	<?php else: ?>
		<?php $this->SetViewTarget('under_sidebar_content'); ?>
	<?php endif; ?>
	<div class="ask-block bordered rounded-4">
		<div class="ask-block__container">
			<div class="ask-block__icon">
				<?= TSolution::showIconSvg('ask colored', SITE_TEMPLATE_PATH . '/images/svg/Question_lg.svg'); ?>
			</div>
			<div class="ask-block__text text-block color_666 font_14">
				<?= $arResult['INCLUDE_ASK']; ?>
			</div>
			<div class="ask-block__button">
				<div class="btn btn-default btn-transparent-bg animate-load" data-event="jqm"
				     data-param-id="<?= TSolution::getFormID(
					     VENDOR_PARTNER_NAME . '_' . VENDOR_SOLUTION_NAME . '_question'
				     ); ?>" data-autoload-need_product="<?= TSolution::formatJsName($arResult['NAME']); ?>"
				     data-name="question">
					<span><?= htmlspecialcharsbx(
							TSolution::GetFrontParametrValue('EXPRESSION_FOR_ASK_QUESTION')
						); ?></span>
				</div>
			</div>
		</div>
	</div>
	<?php $this->EndViewTarget(); ?>
<?php endif; ?>

<?php
/* gifts */
if ($arParams['USE_GIFTS_DETAIL'] === 'Y') {
	$templateData['GIFTS'] = [
		'ADD_URL_TEMPLATE'         => $arResult['~ADD_URL_TEMPLATE'],
		'BUY_URL_TEMPLATE'         => $arResult['~BUY_URL_TEMPLATE'],
		'SUBSCRIBE_URL_TEMPLATE'   => $arResult['~SUBSCRIBE_URL_TEMPLATE'],
		'POTENTIAL_PRODUCT_TO_BUY' => [
			'ID'                     => $arResult['ID'],
			'MODULE'                 => $arResult['MODULE'] ?? 'catalog',
			'PRODUCT_PROVIDER_CLASS' => $arResult['PRODUCT_PROVIDER_CLASS'] ?? 'CCatalogProductProvider',
			'QUANTITY'               => $arResult['QUANTITY'] ?? '',
			'IBLOCK_ID'              => $arResult['IBLOCK_ID'],

			'PRIMARY_OFFER_ID' => $arResult['OFFERS'][0]['ID'] ?? '',
			'SECTION'          => [
				'ID'           => $arResult['SECTION']['ID'] ?? '',
				'IBLOCK_ID'    => $arResult['SECTION']['IBLOCK_ID'] ?? '',
				'LEFT_MARGIN'  => $arResult['SECTION']['LEFT_MARGIN'] ?? '',
				'RIGHT_MARGIN' => $arResult['SECTION']['RIGHT_MARGIN'] ?? '',
			],
		],
	];
}
?>


	<div class="catalog-detail__top-info flexbox flexbox--direction-row flexbox--wrap-nowrap gap gap--40">
		<?php
		// add to viewed
		TSolution\Product\Common::addViewed([
			'ITEM' => $arCurrentOffer ?: $arResult,
		]);
		?>

		<?php if ($arResult['SKU_CONFIG']): ?>
			<div class="js-sku-config hidden"data-value='<?= str_replace(
				'\'',
				'"',
				CUtil::PhpToJSObject($arResult['SKU_CONFIG'], false, true)
			); ?>'></div><?php endif; ?>
		<?php if ($arResult['SKU']['PROPS']): ?>
			<template class="offers-template-json">
				<?= TSolution\SKU::getOfferTreeJson($arResult['SKU']['OFFERS']); ?>
			</template>
			<?php $templateData['USE_OFFERS_SELECT'] = true; ?>
		<?php endif; ?>


		<?php $topGalleryClassList = '';
		if ($hasPopupVideo) {
			$topGalleryClassList .= ' detail-gallery-big--with-video';
		} ?>
		<div class="detail-gallery-big <?= $topGalleryClassList; ?> swipeignore image-list__link">
			<div class="sticky-block">
				<div class="detail-gallery-big-wrapper">
					<?php
					$countPhoto         = count($arResult['GALLERY']);
					$isMoreThanOnePhoto = ($countPhoto > 1);

					$arFirstPhoto  = reset($arResult['GALLERY']);
					$urlFirstPhoto = $arFirstPhoto['BIG']['src'] ? $arFirstPhoto['BIG']['src'] : $arFirstPhoto['SRC'];
					?>

					<link href="<?= $urlFirstPhoto; ?>" itemprop="image"/>

					<?php
					$gallerySetting = [
						'MAIN'   => [
							'SLIDE_CLASS_LIST' => 'detail-gallery-big__item detail-gallery-big__item--big swiper-slide',
							'PLUGIN_OPTIONS'   => [
								'direction'     => 'horizontal',
								'init'          => false,
								'keyboard'      => [
									'enabled' => true,
								],
								'loop'          => false,
								'pagination'    => [
									'enabled' => true,
									'el'      => '.detail-gallery-big-slider-main .swiper-pagination',
								],
								'navigation'    => [
									'nextEl' => '.detail-gallery-big-slider-main .swiper-button-next',
									'prevEl' => '.detail-gallery-big-slider-main .swiper-button-prev',
								],
								'slidesPerView' => 1,
								'thumbs'        => [
									'swiper' => '.gallery-slider-thumb',
								],
								'type'          => 'detail_gallery_main',
								'preloadImages' => false,
							],
						],
						'THUMBS' => [
							'SLIDE_CLASS_LIST' => 'gallery__item gallery__item--thumb swiper-slide rounded-x pointer',
							'PLUGIN_OPTIONS'   => [
								'direction'           => ($bGallerythumbVertical ? 'vertical' : 'horizontal'),
								'init'                => false,
								'spaceBetween'        => 4,
								'loop'                => false,
								'navigation'          => [
									'nextEl' => '.gallery-slider-thumb-button--next',
									'prevEl' => '.gallery-slider-thumb-button--prev',
								],
								'pagination'          => false,
								'slidesPerView'       => 'auto',
								'type'                => 'detail_gallery_thumb',
								'watchSlidesProgress' => true,
								'preloadImages'       => false,
							],
						],
					];
					?>

					<?php TSolution\Functions::showBlockHtml([
						'FILE'   => '/catalog/images/detail_top_gallery.php',
						'ITEM'   => $arResult,
						'PARAMS' => [
							'arParams'           => $arParams,
							'gallerySetting'     => $gallerySetting,
							'countPhoto'         => $countPhoto,
							'isMoreThanOnePhoto' => $isMoreThanOnePhoto,
							'bShowSelectOffer'   => $bShowSelectOffer,
							'hasPopupVideo'      => $hasPopupVideo,
						],
					]); ?>
				</div>
			</div>
		</div>

		<div class="catalog-detail__main">
			<?php // discount counter?>
			<?php ob_start(); ?>
			<?php if ($arParams['SHOW_DISCOUNT_TIME'] === 'Y' && $arParams['SHOW_DISCOUNT_TIME_IN_LIST'] !== 'N'): ?>
				<?php
				$discountDateTo = '';
				if (TSolution::isSaleMode()) {
					$arDiscount     = TSolution\Product\Price::getDiscountByItemID($arResult['ID']);
					$discountDateTo = $arDiscount ? $arDiscount['ACTIVE_TO'] : '';
				} else {
					$discountDateTo = $arResult['DISPLAY_PROPERTIES']['DATE_COUNTER']['VALUE'];
				}

				if ($discountDateTo) {
					$templateData['USE_COUNTDOWN'] = true;

					TSolution\Functions::showDiscountCounter([
						'ICONS' => true,
						'DATE'  => $discountDateTo,
						'ITEM'  => $arResult,
					]);
				}
				?>
			<?php endif; ?>
			<?php $itemDiscount = ob_get_clean(); ?>

			<div class="catalog-detail__main-parts line-block line-block--gap line-block--gap-40"
			     data-id="<?= $arResult['ID']; ?>" data-item="<?= $dataItem; ?>">
				<div class="catalog-detail__main-part catalog-detail__main-part--left flex-1 width-100 line-block__item">
					<div class="grid-list grid-list--items gap gap--24">
						<div class="grid-list grid-list--items gap gap--16">
							<div>
								<?php TSolution\Product\Common::showStickers([
									'TYPE'      => '',
									'ITEM'      => $arResult,
									'PARAMS'    => $arParams,
									'DOP_CLASS' => 'sticker--static mb mb--8',
									'CONTENT'   => $itemDiscount,
								]); ?>
								<h1 class="font_24 switcher-title js-popup-title mb mb--0"><?= $elementName; ?></h1>
								<?php TSolution\Product\Common::showSubTitle($arResult, 'font_14 mt mt--8'); ?>

								<?php
								$arPriceConfig = [
									'PRICE_CODE'    => $arParams['PRICE_CODE'],
									'PRICE_FONT'    => 16,
									'PRICEOLD_FONT' => 14,
								];

								$prices = new TSolution\Product\Prices(
									$arCurrentOffer ? $arCurrentOffer : $arResult,
									$arParams,
									[
										'PRICE_FONT'    => 16,
										'PRICEOLD_FONT' => 14,
										'SHOW_SCHEMA'   => false,
										'SHOW_MEASURE'  => empty($arResult['HIDE_MEASURE']),
									]
								);
								?>

								<?php if (!$arResult['PRODUCT_ANALOG']): ?>
									<div class="catalog-detail__price catalog-detail__info--margined js-popup-price"
									     data-price-config='<?= str_replace(
										     '\'',
										     '"',
										     CUtil::PhpToJSObject($arPriceConfig, false, true)
									     ); ?>'>
										<?php $prices->show(); ?>
									</div>
								<?php endif; ?>
							</div>

							<?php
							$isShowProductStatsByLeft  = (strlen($article) || $bShowRating);
							$isShowProductStatsByRight = $bShowCompare || $bShowFavorit || $bUseShare;
							$isShowProductStats        = $isShowProductStatsByLeft || $isShowProductStatsByRight;
							?>
							<?php if ($isShowProductStats): ?>
								<div class="catalog-detail__info-tc">
									<div class="line-block line-block--gap line-block--gap-20 line-block--align-normal flexbox--justify-between">
										<div class="line-block__item">
											<?php if ($isShowProductStatsByLeft): ?>
												<div class="catalog-detail__info-tech">
													<div class="line-block line-block--gap line-block--gap-16 line-block--row-gap line-block--row-gap-8 flexbox--wrap js-popup-info">
														<?php if ($bShowRating): ?>
															<div class="line-block__item font_13">
																<?= TSolution\Product\Common::getRatingHtml([
																	'ITEM'              => $arResult,
																	'PARAMS'            => $arParams,
																	'SHOW_REVIEW_COUNT' => $bShowReview,
																	'SVG_SIZE'          => [
																		'WIDTH'  => 12,
																		'HEIGHT' => 12,
																	],
																]); ?>
															</div>
														<?php endif; ?>

														<?php if (strlen($article)): ?>
															<div class="line-block__item font_13 secondary-color">
                                                            <span class="article"><?= GetMessage(
		                                                            'S_ARTICLE'
	                                                            ); ?>&nbsp;<span
			                                                            class="js-replace-article"
			                                                            data-value="<?= $arResult['DISPLAY_PROPERTIES']['CML2_ARTICLE']['VALUE']; ?>"
	                                                            ><?= $article; ?></span></span>
															</div>
														<?php endif; ?>
													</div>
												</div>
											<?php endif; ?>
										</div>

										<?php if ($isShowProductStatsByRight): ?>
											<div class="line-block__item no-shrinked">
												<div class="flexbox flexbox--row gap gap--16">
													<?php if (!$arResult['HAS_SKU2']): ?>
														<?= TSolution\Product\Common::getActionIcons([
															'ITEM'          => $arCurrentOffer ?: $arResult,
															'PARAMS'        => $arParams,
															'SHOW_FAVORITE' => $arParams['SHOW_FAVORITE'],
															'SHOW_COMPARE'  => $arParams['DISPLAY_COMPARE'],
														]); ?>
													<?php endif; ?>

													<?php if ($bUseShare): ?>
														<?php TSolution\Functions::showShareBlock([
															'INNER_CLASS' => 'item-action__inner',
															'CLASS'       => 'item-action item-action--horizontal',
															'SVG_SIZE'    => ['WIDTH' => 20, 'HEIGHT' => 20],
														]); ?>
													<?php endif; ?>
												</div>
											</div>
										<?php endif; ?>
									</div>
								</div>
							<?php endif; ?>

							<div class="border-bottom"></div>
						</div>

						<?php if ($templateData['PRODUCT_ANALOG']): ?>
							<div class="visible-by-container-rule visible-by-container-rule--ignore-hidden">
								#<?= $templateData['PRODUCT_ANALOG']['MARKER']; ?>#
							</div>
						<?php endif; ?>

						<?php
						$arPriceConfig = [
							'PRICE_CODE'    => $arParams['PRICE_CODE'],
							'PRICE_FONT'    => 24,
							'PRICEOLD_FONT' => 16,
						];

						$prices = new TSolution\Product\Prices(
							$arCurrentOffer ? $arCurrentOffer : $arResult,
							$arParams,
							[
								'PRICE_FONT'    => 24,
								'PRICEOLD_FONT' => 15,
								'SHOW_SCHEMA'   => false,
								'SHOW_MEASURE'  => empty($arResult['HIDE_MEASURE']),
							]
						);
						?>
						<div class="visible-by-container-rule">
							<div class="line-block__item catalog-detail__price catalog-detail__info--margined js-popup-price"
							     data-price-config='<?= str_replace(
								     '\'',
								     '"',
								     CUtil::PhpToJSObject($arPriceConfig, false, true)
							     ); ?>'>
								<?php $prices->show(); ?>
							</div>
						</div>

						<?php if ($bShowSkuProps && $arResult['SKU']['PROPS']): ?>
							<div class="grid-list__item catalog-detail__offers">
								<div
										class="sku-props sku-props--detail sku-props--reset-margin-top grid-list grid-list--items gap gap--24"
										data-site-id="<?= SITE_ID; ?>"
										data-item-id="<?= $arResult['ID']; ?>"
										data-iblockid="<?= $arResult['IBLOCK_ID']; ?>"
										data-offer-id="<?= $arCurrentOffer['ID']; ?>"
										data-offer-iblockid="<?= $arCurrentOffer['IBLOCK_ID']; ?>"
										data-offers-id='<?= str_replace(
											'\'',
											'"',
											CUtil::PhpToJSObject(
												$GLOBALS[$arParams['FILTER_NAME']]['OFFERS_ID'],
												false,
												true
											)
										); ?>'
								>
									<?= TSolution\SKU\Template::showSkuPropsHtml($arResult['SKU']['PROPS']); ?>
								</div>
								<?php // table sizes?>
								<?php if ($arResult['SIZE_PATH']): ?>
									<div class="catalog-detail__pseudo-link catalog-detail__pseudo-link--with-gap table-sizes mt mt--8">
										<button type="button"
										        class="btn--no-btn-appearance font_13 link-opacity-color link-opacity-color--hover"
										        data-event="jqm"
										        data-param-form_id="include_block"
										        data-param-url="<?= $arResult['SIZE_PATH']; ?>"
										        data-param-block_title="<?= urlencode(
											        TSolution::formatJsName(GetMessage('TABLE_SIZES'))
										        ); ?>"
										        data-name="include_block"
										>
											<span class="dotted"><?= GetMessage('TABLES_SIZE'); ?></span>
										</button>
									</div>
								<?php endif; ?>
							</div>
						<?php endif; ?>

						<?php ob_start(); ?>
						<?php if ($arResult['HAS_SKU2']): ?>
							<div class="catalog-detail__cart border-bottom pb pb--24">
								<?= TSolution\Product\Basket::getAnchorButton([
									'BTN_NAME'       => TSolution::GetFrontParametrValue(
										'EXPRESSION_READ_MORE_OFFERS_DEFAULT'
									),
									'BTN_CLASS_MORE' => 'btn-elg btn-wide',
									'BLOCK'          => 'sku',
								]); ?>
							</div>
						<?php else: ?>
							<?php
							$arBtnConfig = [
								'BASKET_URL'                  => $basketURL,
								'BASKET'                      => $bOrderViewBasket,
								'DETAIL_PAGE'                 => true,
								'ORDER_BTN'                   => $bOrderButton,
								'BTN_CLASS'                   => 'btn-elg btn-wide',
								'BTN_CLASS_MORE'              => 'btn-elg btn-wide',
								'BTN_CLASS_SUBSCRIBE'         => 'btn-elg btn-wide btn-transparent',
								'BTN_IN_CART_CLASS'           => 'btn-elg btn-wide',
								'BTN_CALLBACK_CLASS'          => 'btn-transparent-border',
								'BTN_OCB_CLASS'               => 'btn-wide btn-transparent-bg btn-lg btn-ocb',
								'BTN_OCB_WRAPPER_HIDE_MOBILE' => 'N',
								'BTN_ORDER_CLASS'             => 'btn-wide btn-transparent-bg btn-elg',
								'SHOW_COUNTER'                => false,
								'ONE_CLICK_BUY'               => $bOcbButton,
								'QUESTION_BTN'                => $bAskButton,
								'DISPLAY_COMPARE'             => $arParams['DISPLAY_COMPARE'],
								'CATALOG_IBLOCK_ID'           => $arResult['IBLOCK_ID'],
								'ITEM_ID'                     => $arResult['ID'],
							];

							$arBasketConfig = TSolution\Product\Basket::getOptions(
								array_merge(
									$arBtnConfig,
									[
										'ITEM'        => ($arCurrentOffer ? $arCurrentOffer : $arResult),
										'PARAMS'      => $arParams,
										'TOTAL_COUNT' => $totalCount,
										'HAS_PRICE'   => $prices->isGreaterThanZero(),
										'EMPTY_PRICE' => $prices->isEmpty(),
										'IS_OFFER'    => (bool)$arCurrentOffer,
									]
								)
							);
							?>

							<div class="catalog-detail__cart js-replace-btns js-config-btns<?= $arBasketConfig['HTML'] ? '' : ' hidden'; ?>"
							     data-btn-config='<?= str_replace(
								     '\'',
								     '"',
								     CUtil::PhpToJSObject($arBtnConfig, false, true)
							     ); ?>'>
								<?= $arBasketConfig['HTML']; ?>
							</div>
						<?php endif; ?>
						<?php
						$btnHtml = trim(ob_get_contents());
						ob_end_clean();
						?>

						<?php ob_start(); ?>
						<div class="grid-list__item">
							<div class="catalog-detail__forms grid-list grid-list--items font_13">
								<?php
								$ratio = Catalog::getProductRatio($arResult['PROPERTIES'][Catalog::CATALOG_RATIO_PROPERTY]['VALUE']);
								$measure = $prices->getCurrentPrice()['MEASURE'];
								if ($ratio != 1): ?>
									<div class="grid-list__item">
										<div class="font_13 secondary-color">
											Минимум <?= $ratio; ?> <?= $measure ?> (1 упаковка)
										</div>
									</div>
								<?php endif; ?>

								<?php // status?>
								<?php if (strlen($status)): ?>
									<div class="grid-list__item">
										<?php TSolution\Product\Quantity::show(
											$statusCode,
											$status,
											[
												'USE_SHEMA_ORG' => false,
												'IS_DETAIL'     => true,
											]
										); ?>
									</div>
								<?php endif; ?>

								<?php if ($bShowCalculateDelivery && !$arResult['HAS_SKU2']): ?>
									<div class="grid-list__item">
										<?php
										$arConfig = [
											'NAME'       => $arParams['EXPRESSION_FOR_CALCULATE_DELIVERY'],
											'SVG_NAME'   => 'delivery',
											'SVG_SIZE'   => ['WIDTH' => 16, 'HEIGHT' => 15],
											'SVG_PATH'   => '/catalog/item_order_icons.svg#delivery',
											'WRAPPER'    => 'stroke-dark-light-block dark_link animate-load',
											'DATA_ATTRS' => [
												'event'            => 'jqm',
												'param-form_id'    => 'delivery',
												'name'             => 'delivery',
												'param-product_id' => $arCurrentSKU ? $arCurrentSKU['ID'] : $arResult['ID'],
											],
										];

										if ($arParams['USE_REGION'] === 'Y' && $arParams['STORES'] && is_array(
												$arParams['STORES']
											)) {
											$arConfig['DATA_ATTRS']['param-region_stores_id'] = implode(
												',',
												$arParams['STORES']
											);
										}
										?>
										<?= TSolution\Product\Common::showModalBlock($arConfig); ?>
										<?php unset($arConfig); ?>
									</div>
								<?php endif; ?>

								<?php if ($bShowCheaperForm): ?>
									<div class="grid-list__item">
										<?= TSolution\Product\Common::showModalBlock([
											'NAME'       => $arParams['CHEAPER_FORM_NAME'],
											'SVG_NAME'   => 'valet',
											'SVG_PATH'   => '/catalog/item_order_icons.svg#valet',
											'SVG_SIZE'   => ['WIDTH' => 16, 'HEIGHT' => 16],
											'WRAPPER'    => 'stroke-dark-light-block dark_link animate-load',
											'DATA_ATTRS' => [
												'event'                 => 'jqm',
												'param-id'              => TSolution::partnerName . '_' . TSolution::solutionName . '_cheaper',
												'name'                  => 'cheaper',
												'autoload-product_name' => TSolution::formatJsName(
													$arCurrentSKU ? $arCurrentSKU['NAME'] : $arResult['NAME']
												),
												'autoload-product_id'   => $arCurrentSKU ? $arCurrentSKU['ID'] : $arResult['ID'],
											],
										]); ?>
									</div>
								<?php endif; ?>

								<?php if ($bShowSendGift): ?>
									<div class="grid-list__item">
										<?= TSolution\Product\Common::showModalBlock([
											'NAME'       => $arParams['SEND_GIFT_FORM_NAME'],
											'SVG_NAME'   => 'gift',
											'WRAPPER'    => 'stroke-dark-light-block dark_link animate-load',
											'SVG_SIZE'   => ['WIDTH' => 16, 'HEIGHT' => 17],
											'SVG_PATH'   => '/catalog/item_order_icons.svg#gift',
											'DATA_ATTRS' => [
												'event'                 => 'jqm',
												'param-id'              => TSolution::partnerName . '_' . TSolution::solutionName . '_send_gift',
												'name'                  => 'send_gift',
												'autoload-product_name' => TSolution::formatJsName($arResult['NAME']),
												'autoload-product_link' => (CMain::IsHTTPS(
													) ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . $APPLICATION->GetCurPage(
													),
												'autoload-product_id'   => $arResult['ID'],
											],
										]); ?>
									</div>
								<?php endif; ?>

								<?php if (trim(strip_tags($arResult['INCLUDE_CONTENT']))): ?>
									<div class="grid-list__item">
										<?= TSolution\Product\Common::showModalBlock([
											'SVG_NAME'         => 'gift',
											'SVG_PATH'         => '/catalog/item_order_icons.svg#attention-16-16',
											'USE_SIZE_IN_PATH' => false,
											'SVG_SIZE'         => ['WIDTH' => 17, 'HEIGHT' => 16],
											'TEXT'             => $arResult['INCLUDE_CONTENT'],
											'WRAPPER'          => 'fill-dark-light color_555',
										]); ?>
									</div>
								<?php endif; ?>
							</div>
						</div>
						<?php
						$formsHtml = trim(ob_get_contents());
						ob_end_clean();
						?>

						<div class="visible-by-container-rule">
							<?= $btnHtml; ?>
						</div>
						<div class="visible-by-container-rule">
							<?= $formsHtml; ?>
						</div>
						<?php
						$cntChars                             = count($arResult['CHARACTERISTICS']) + count(
								(array)$arResult['OFFER_PROP']
							);
						$templateData['SHOW_CHARACTERISTICS'] = true;
						$templateData['VISIBLE_PROPS_BLOCK']  = $cntChars > $cntVisibleChars;
						?>
						<?php TSolution\Functions::showBlockHtml([
							'FILE'   => '/catalog/props_in_section.php',
							'ITEM'   => $arResult,
							'PARAMS' => [
								'SHOW_HINTS'         => $arParams['SHOW_HINTS'] === 'Y',
								'TITLE'              => ($arParams["T_CHARACTERISTICS"] ?: Loc::getMessage(
									"T_CHARACTERISTICS"
								)),
								'VISIBLE_PROP_COUNT' => $cntVisibleChars,
								'WRAPPER_CLASSES'    => ($cntChars ? 'mt mt--8' : 'hidden'),
								'SHOW_TAB_LINK'      => $templateData['VISIBLE_PROPS_BLOCK'],
								'FONT_CLASSES'       => 'font_13',
								'HIDE_MOBILE'        => false,
								'GAP_SIZE'           => '6',
								'TEXT_CLASSES'       => 'secondary-color',
								'IS_DETAIL'          => true,
							],
						]); ?>
						<?php $bSKUPreviewDescription = $bShowSKUDescription && strlen(
								$arResult['SKU']['CURRENT']['PREVIEW_TEXT']
							); ?>
						<?php $showPreviewText = boolval(strlen($arResult['PREVIEW_TEXT']) || $bSKUPreviewDescription); ?>
						<?php if ($showPreviewText): ?>
							<div class="grid-list__item catalog-detail__previewtext" itemprop="description">
								<div class="fw-500 font_14 color_222"><?= $arParams['T_DESC']; ?></div>

								<div class="text-block font_13 no-margin-p mt mt--8 js-preview-description">
									<?php if ($bSKUPreviewDescription): ?>
										<?= $arResult['SKU']['CURRENT']['PREVIEW_TEXT']; ?>
									<?php else: ?>
										<?= $arResult['PREVIEW_TEXT']; ?>
									<?php endif; ?>
								</div>

								<?php $isShowMoreLinkForPreviewText = strlen($arResult['DETAIL_TEXT']); ?>
								<?php if ($isShowMoreLinkForPreviewText): ?>
									<span class="catalog-detail__pseudo-link link-opacity-color link-opacity-color--hover pointer font_13 mt mt--8">
                                    <span class="choise dotted" data-block="desc"><?= Loc::getMessage(
		                                    'MORE_TEXT_BOTTOM'
	                                    ); ?></span>
                                </span>
								<?php endif; ?>
							</div>
						<?php endif; ?>

					</div>
				</div>

				<div class="catalog-detail__main-part catalog-detail__main-part--right sticky-block flex-1 line-block__item grid-list--fill-bg">
					<div class="grid-list grid-list--items gap gap--24">
						<?php if ($templateData['PRODUCT_ANALOG']): ?>
							<div class="grid-list__item hidden-by-container-rule">
								#<?= $templateData['PRODUCT_ANALOG']['MARKER']; ?>#
							</div>
						<?php endif; ?>

						<div class="grid-list__item<?= ($btnHtml || $prices->isFilled(
							)) ? '' : ' hidden'; ?> hidden-by-container-rule">
							<div class="catalog-detail__buy-block catalog-detail__cell-block outer-rounded-x bordered p p--20 pt pt--24">
								<div class="js-popup-block-adaptive grid-list grid-list--items gap gap--24">
									<?php if (!$arResult['PRODUCT_ANALOG']): ?>
										<div class="catalog-detail__price catalog-detail__info--margined js-popup-price"
										     data-price-config='<?= str_replace(
											     '\'',
											     '"',
											     CUtil::PhpToJSObject($arPriceConfig, false, true)
										     ); ?>'>
											<?php
											$printRatioPrice = Catalog::getPrintRatioPrice($prices, $arResult);
											$printRatioPriceOld = Catalog::getPrintRatioPriceOld($prices, $arResult);
											?>

											<?php if ($printRatioPrice): ?>
												<div class="price color_dark">
													<div class="price__new fw-500">
													<span class="price__new-val font_<?= $arPriceConfig['PRICE_FONT'] ?>">
														<?= $printRatioPrice; ?>
													</span>
													</div>
													<?php if ($printRatioPriceOld): ?>
														<div class="price__old fw-500">
															<del class="price__old-val font_<?= $arPriceConfig['PRICEOLD_FONT'] ?> secondary-color"><?= $printRatioPriceOld ?></del>
														</div>
													<?php endif; ?>
												</div>
											<?php else: ?>
												<?php $prices->show(); ?>
											<?php endif; ?>
										</div>
									<?php endif; ?>

									<?= $btnHtml; ?>

									<?= $formsHtml; ?>
								</div>
							</div>
						</div>

						<?php $isShowSalesBlock = ($templateData['SALE']['VALUE'] && $templateData['SALE']['IBLOCK_ID']); ?>
						<?php if ($isShowSalesBlock): ?>
							<?php $GLOBALS['arSalesFilter'] = ['ID' => $templateData['SALE']['VALUE']]; ?>
							<?php $GLOBALS['arSalesFilter'] = TSolution\Regionality::mergeFilterWithRegionFilter(
								$GLOBALS['arSalesFilter']
							); ?>
							<?php ob_start(); ?>
							<?php $APPLICATION->IncludeComponent(
								'bitrix:news.list',
								'sale-linked',
								[
									'IBLOCK_ID'            => $templateData['SALE']['IBLOCK_ID'],
									'CACHE_TYPE'           => $arParams['CACHE_TYPE'],
									'CACHE_TIME'           => $arParams['CACHE_TIME'],
									'CACHE_GROUPS'         => $arParams['CACHE_GROUPS'],
									'CACHE_FILTER'         => 'Y',
									'FILTER_NAME'          => 'arSalesFilter',
									'PAGE_ELEMENT_COUNT'   => '999',
									'PROPERTIES'           => [],
									'SET_TITLE'            => 'N',
									'SET_BROWSER_TITLE'    => 'N',
									'SET_META_KEYWORDS'    => 'N',
									'SET_META_DESCRIPTION' => 'N',
									'SET_LAST_MODIFIED'    => 'N',
									'SHOW_ALL_WO_SECTION'  => 'Y',
									'FIELD_CODE'           => [
										'NAME',
									],
									'COMPONENT_TEMPLATE'   => 'sale_linked',

									'ELEMENTS_IN_ROW'     => '1',
									'SHOW_PICTURE'        => 'N',
									'IMAGES'              => 'N',
									'SHOW_TITLE_IN_BLOCK' => 'N',
									'SHOW_PREVIEW_TEXT'   => 'N',

									'SET_STATUS_404'            => 'N',
									'INCLUDE_IBLOCK_INTO_CHAIN' => 'N',
									'ADD_SECTIONS_CHAIN'        => 'N',

									'USE_REGION' => $arParams['USE_REGION'],
								],
								false, ['HIDE_ICONS' => 'Y']
							); ?>
							<?php $html_sales_announce = trim(ob_get_clean()); ?>
							<?php if ($html_sales_announce && strpos($html_sales_announce, 'error') === false): ?>
								<div class="grid-list__item">
									<?= $html_sales_announce; ?>
								</div>
							<?php endif; ?>
						<?php endif; ?>

						<?php $isShowServicesBlock = (
							$templateData['ORDER']
							&& $templateData['SERVICES']['VALUE']
							&& $templateData['SERVICES']['IBLOCK_ID']
							&& intval($arParams['COUNT_SERVICES_IN_ANNOUNCE']) > 0
						); ?>
						<?php if ($isShowServicesBlock): ?>
							<?php $GLOBALS['arBuyServicesFilter'] = [
								'ID'                => $templateData['SERVICES']['VALUE'],
								'CATALOG_AVAILABLE' => 'Y'
							]; ?>
							<?php $GLOBALS['arBuyServicesFilter'] = TSolution\Regionality::mergeFilterWithRegionFilter(
								$GLOBALS['arBuyServicesFilter']
							); ?>
							<?php ob_start(); ?>
							<?php $APPLICATION->IncludeComponent(
								'bitrix:catalog.section',
								'services_buy_announce',
								[
									'IBLOCK_ID'            => $templateData['SERVICES']['IBLOCK_ID'],
									'CACHE_TYPE'           => $arParams['CACHE_TYPE'],
									'CACHE_TIME'           => $arParams['CACHE_TIME'],
									'CACHE_GROUPS'         => $arParams['CACHE_GROUPS'],
									'CACHE_FILTER'         => 'Y',
									'FILTER_NAME'          => 'arBuyServicesFilter',
									'PAGE_ELEMENT_COUNT'   => '999',
									'PROPERTIES'           => [],
									'SET_TITLE'            => 'N',
									'SET_BROWSER_TITLE'    => 'N',
									'SET_META_KEYWORDS'    => 'N',
									'SET_META_DESCRIPTION' => 'N',
									'SET_LAST_MODIFIED'    => 'N',
									'SHOW_ALL_WO_SECTION'  => 'Y',
									'FIELD_CODE'           => [
										'NAME',
										'PREVIEW_PICTURE',
									],
									'COMPONENT_TEMPLATE'   => 'services_buy_announce',

									'VISIBLE_COUNT'       => $arParams['COUNT_SERVICES_IN_ANNOUNCE'] ?? 2,
									'ELEMENTS_IN_ROW'     => '1',
									'SHOW_PICTURE'        => 'N',
									'IMAGES'              => 'N',
									'SHOW_TITLE_IN_BLOCK' => 'N',
									'SHOW_PREVIEW_TEXT'   => 'N',

									'ORDER_VIEW'                      => $arParams['ORDER_VIEW'],
									'PRICE_CODE'                      => $arParams['PRICE_CODE'],
									'STORES'                          => $arParams['STORES'],
									'EXPRESSION_SERVICE_ORDER_BUTTON' => $arParams['EXPRESSION_SERVICE_ORDER_BUTTON'],
									'EXPRESSION_SERVICE_ADD_BUTTON'   => $arParams['EXPRESSION_SERVICE_ADD_BUTTON'],
									'USE_PRICE_COUNT'                 => $arParams['USE_PRICE_COUNT'],
									'SHOW_PRICE_COUNT'                => $arParams['SHOW_PRICE_COUNT'],
									'COMPATIBLE_MODE'                 => $arParams['COMPATIBLE_MODE'],
									'CONVERT_CURRENCY'                => $arParams['CONVERT_CURRENCY'],
									'CURRENCY_ID'                     => $arParams['CURRENCY_ID'],
									'PRICE_VAT_INCLUDE'               => $arParams['PRICE_VAT_INCLUDE'],
									'BASKET_URL'                      => $arParams['BASKET_URL'],
									'SHOW_POPUP_PRICE'                => $arParams['SHOW_POPUP_PRICE'],
									'SHOW_DISCOUNT_TIME'              => $arParams['SHOW_DISCOUNT_TIME'],
									'SHOW_DISCOUNT_PERCENT'           => $arParams['SHOW_DISCOUNT_PERCENT'],
									'SHOW_MEASURE'                    => $arParams['SHOW_MEASURE'],
									'DISCOUNT_PRICE'                  => $arParams['DISCOUNT_PRICE'],
									'SHOW_OLD_PRICE'                  => $arParams['SHOW_OLD_PRICE'],
									'USE_REGION'                      => $arParams['USE_REGION'],
								],
								false, ['HIDE_ICONS' => 'Y']
							); ?>
							<?php $html_buy_services_announce = trim(ob_get_clean()); ?>

							<?php if ($html_buy_services_announce && strpos(
									$html_buy_services_announce,
									'error'
								) === false): ?>
								<div class="grid-list__item">
									<div class="services-buy-wrapper in_announce"
									     data-product_id="<?= $templateData['CURRENT_OFFER_ID'] ?? $arResult['ID']; ?>">
										<?= $html_buy_services_announce; ?>
									</div>
								</div>
							<?php endif; ?>
						<?php endif; ?>

						<?php $isShowBrandBlock = ($arResult['BRAND_ITEM'] && $arResult['BRAND_ITEM']['IMAGE']); ?>
						<?php if ($isShowBrandBlock): ?>
							<div class="grid-list__item">
								<div class="brand-detail flexbox line-block--gap line-block--gap-12">
									<div class="brand-detail-info">
										<meta itemprop="name" content="<?= $arResult['BRAND_ITEM']['NAME']; ?>"/>
										<div class="brand-detail-info__image rounded-x">
											<a href="<?= $arResult['BRAND_ITEM']['DETAIL_PAGE_URL']; ?>">
												<img src="<?= $arResult['BRAND_ITEM']['IMAGE']['src']; ?>"
												     alt="<?= $arResult['BRAND_ITEM']['NAME']; ?>"
												     title="<?= $arResult['BRAND_ITEM']['NAME']; ?>">
											</a>
										</div>
									</div>

									<div class="brand-detail-info__preview line-block line-block--gap line-block--gap-8 flexbox--wrap font_14">
										<div class="line-block__item">
											<a class="chip chip--transparent bordered"
											   href="<?= $arResult['BRAND_ITEM']['DETAIL_PAGE_URL']; ?>"
											   target="_blank">
												<span class="chip__label"><?= GetMessage(
														'ITEMS_BY_BRAND',
														['#BRAND#' => $arResult['BRAND_ITEM']['NAME']]
													); ?></span>
											</a>
										</div>
										<?php if ($arResult['SECTION']): ?>
											<div class="line-block__item">
												<a class="chip chip--transparent bordered"
												   href="<?= $arResult['BRAND_ITEM']['CATALOG_PAGE_URL']; ?>"
												   target="_blank">
													<span class="chip__label"><?= GetMessage(
															'ITEMS_BY_SECTION'
														); ?></span>
												</a>
											</div>
										<?php endif; ?>
									</div>
								</div>
							</div>
						<?php endif; ?>

						<?php $isShowTizersBlock = ($templateData['TIZERS']['VALUE'] && $templateData['TIZERS']['IBLOCK_ID']); ?>
						<?php if ($isShowTizersBlock): ?>
							<?php $GLOBALS['arTizersFilter'] = ['ID' => $templateData['TIZERS']['VALUE']]; ?>
							<?php ob_start(); ?>
							<?php $APPLICATION->IncludeComponent(
								'bitrix:news.list',
								'tizers-linked',
								[
									'IBLOCK_ID'            => $templateData['TIZERS']['IBLOCK_ID'],
									'CACHE_TYPE'           => $arParams['CACHE_TYPE'],
									'CACHE_TIME'           => $arParams['CACHE_TIME'],
									'CACHE_GROUPS'         => $arParams['CACHE_GROUPS'],
									'CACHE_FILTER'         => 'Y',
									'FILTER_NAME'          => 'arTizersFilter',
									'SORT_BY1'             => 'SORT',
									'SORT_ORDER1'          => 'ASC',
									'SORT_BY2'             => 'ID',
									'SORT_ORDER2'          => 'ASC',
									'NEWS_COUNT'           => '999',
									'PROPERTY_CODE'        => [
										'NOT_INLINE_SVG',
										'TIZER_ICON',
									],
									'SET_TITLE'            => 'N',
									'SET_BROWSER_TITLE'    => 'N',
									'SET_META_KEYWORDS'    => 'N',
									'SET_META_DESCRIPTION' => 'N',
									'SET_LAST_MODIFIED'    => 'N',
									'SHOW_ALL_WO_SECTION'  => 'Y',
									'FIELD_CODE'           => [
										0 => 'NAME',
										1 => 'PREVIEW_TEXT',
										2 => 'PREVIEW_PICTURE',
										3 => 'DATE_ACTIVE_FROM',
										4 => '',
									],
									'COMPONENT_TEMPLATE'   => 'sale_linked',

									'ELEMENTS_IN_ROW'     => '1',
									'SHOW_PICTURE'        => 'N',
									'IMAGES'              => 'N',
									'SHOW_TITLE_IN_BLOCK' => 'N',
									'SHOW_PREVIEW_TEXT'   => 'N',

									'SET_STATUS_404'            => 'N',
									'INCLUDE_IBLOCK_INTO_CHAIN' => 'N',
									'ADD_SECTIONS_CHAIN'        => 'N',

									'USE_REGION' => $arParams['USE_REGION'],
								],
								false, ['HIDE_ICONS' => 'Y']
							); ?>
							<?php $html_tizers_announce = trim(ob_get_clean()); ?>
							<?php if ($html_tizers_announce && strpos($html_tizers_announce, 'error') === false): ?>
								<div class="grid-list__item">
									<?= $html_tizers_announce; ?>
								</div>
							<?php endif; ?>
						<?php endif; ?>

						<?php if (strlen($arResult['INCLUDE_PRICE'])): ?>
							<div class="price_txt font_13 secondary-color">
								<?= $arResult['INCLUDE_PRICE']; ?>
							</div>
						<?php endif; ?>
						<?php if ($ratio != 1): ?>
							<div class="price_txt font_13 secondary-color">
								Данный цветок продается упаковками
							</div>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
	</div>
<?php // props content?>
<?php if ($templateData['SHOW_CHARACTERISTICS']): ?>
	<?php $this->SetViewTarget('PRODUCT_PROPS_INFO'); ?>
	<?php TSolution\Functions::showBlockHtml([
		'FILE'             => '/chars.php',
		'PARENT_COMPONENT' => $this->getComponent(),
		'PARAMS'           => [
			'GRUPPER_PROPS'           => $arParams['GRUPPER_PROPS'],
			'IBLOCK_ID'               => $arResult['IBLOCK_ID'],
			'IBLOCK_TYPE'             => $arResult['IBLOCK_TYPE'],
			'CHARACTERISTICS'         => $arResult['CHARACTERISTICS'],
			'SKU_IBLOCK_ID'           => $arParams['SKU_IBLOCK_ID'],
			'OFFER_PROP'              => $arResult['OFFER_PROP'],
			'SHOW_HINTS'              => $arParams['SHOW_HINTS'],
			'PROPERTIES_DISPLAY_TYPE' => $arParams['PROPERTIES_DISPLAY_TYPE'],
			'USE_SCHEMA'              => 'N',
		],
	]); ?>
	<?php $this->EndViewTarget(); ?>
<?php endif; ?>

<?php
if ($bUseSchema) {
	$schema = new TSolution\Scheme\Product(
		result: $arResult,
		prices: $prices,
		props: [
			'SKU'               => $article,
			'STATUS'            => $statusCode,
			'PRICE_VALID_UNTIL' => $discountDateTo,
		],
		options: [
			'SHOW_BRAND' => (bool)$isShowBrandBlock
		],
	);

	$templateData['SCHEMA_ORG'] = $schema->getArraySchema();
}

TSolution\Template\Page::showCountdown($templateData['USE_COUNTDOWN']);
?>
<script>
	(function () {
		var buyBlock = document.querySelector('.catalog-detail__buy-block');
		if (!buyBlock) {
			return;
		}

		var priceElement = null;
		var oldPriceElement = null;
		var toCartElement = null;
		var qtyInputEl = null;
		var baseStepPrice = NaN;
		var baseStepPriceOld = NaN;
		var updateTimer = null;
		var animRaf = null;
		var syncMaxAttempts = 10;
		var syncRetryMs = 100;
		var syncAttempts = 0;
		var observer = null;

		function refreshControls() {
			toCartElement = buyBlock.querySelector('.item-action .to_cart');
			qtyInputEl = buyBlock.querySelector('.counter__count');
		}

		function storeTemplate(template) {
			if (!buyBlock.getAttribute('data-pack-price-template')) {
				buyBlock.setAttribute('data-pack-price-template', template);
			}
		}

		function getTemplate() {
			return buyBlock.getAttribute('data-pack-price-template');
		}

		function setPriceElement(newElement) {
			if (!newElement) {
				priceElement = null;
				oldPriceElement = null;
				return false;
			}
			priceElement = newElement;
			if (priceElement.classList) {
				priceElement.classList.add('font_24');
				priceElement.classList.remove('font_16');
			}

			var template = getTemplate() || priceElement.getAttribute('data-price-template');
			if (!template) {
				var textContent = priceElement.textContent.trim();
				if (textContent && /[\d\s.,]+₽/.test(textContent)) {
					template = textContent;
				}
			}
			if (template) {
				storeTemplate(template);
				priceElement.setAttribute('data-price-template', template);
			}

			oldPriceElement = buyBlock.querySelector('.catalog-detail__price .price__old-val');
			if (oldPriceElement) {
				var templateOld = oldPriceElement.getAttribute('data-price-template');
				if (!templateOld) {
					var textOld = oldPriceElement.textContent.trim();
					if (textOld && /[\d\s.,]+₽/.test(textOld)) {
						oldPriceElement.setAttribute('data-price-template', textOld);
					}
				}
			}

			refreshControls();
			baseStepPrice = NaN;
			baseStepPriceOld = NaN;
			captureBaseStepPriceOnce(true);
			updatePrice();
			return true;
		}

		function initPriceElement() {
			var newElement = buyBlock.querySelector('.catalog-detail__price .price__new-val');
			if (!newElement) {
				return false;
			}
			var initialized = setPriceElement(newElement);
			if (initialized) {
				syncAttempts = 0;
				trySyncFromBasket();
			}
			return initialized;
		}

		function parseNumber(text) {
			if (!text) {
				return NaN;
			}
			var cleaned = String(text).replace(/[^\d.,\s]/g, '').replace(/\s/g, '');
			var match = cleaned.match(/[\d.,]+/);
			return match ? parseFloat(match[0].replace(',', '.')) : NaN;
		}

		function getRatio() {
			if (!toCartElement) {
				toCartElement = buyBlock.querySelector('.item-action .to_cart');
			}
			if (!toCartElement) {
				return 1;
			}
			var isFloat = !!toCartElement.getAttribute('data-float_ratio');
			var dataRatio = toCartElement.getAttribute('data-ratio');
			var ratio = isFloat ? parseFloat(dataRatio) : parseInt(dataRatio || '1', 10);
			if (!ratio || isNaN(ratio) || ratio <= 0) {
				ratio = 1;
			}
			return ratio;
		}

		function getQty() {
			if (!toCartElement) {
				toCartElement = buyBlock.querySelector('.item-action .to_cart');
			}
			var fromAttr = toCartElement ? parseFloat(toCartElement.getAttribute('data-quantity')) : NaN;
			if (fromAttr && fromAttr > 0) {
				return fromAttr;
			}
			if (!qtyInputEl) {
				qtyInputEl = buyBlock.querySelector('.counter__count');
			}
			var value = qtyInputEl && qtyInputEl.value ? parseFloat(qtyInputEl.value) : 1;
			if (!value || value <= 0) {
				value = 1;
			}
			return value;
		}

		function getSteps(qty, ratio) {
			var steps = qty / ratio;
			if (!isFinite(steps) || steps <= 0) {
				return 1;
			}
			return Math.round(steps * 100000) / 100000;
		}

		function formatFromTemplate(value, el) {
			var targetEl = el || priceElement;
			var template = targetEl ? targetEl.getAttribute('data-price-template') : null;
			if (!template) {
				return (value || 0).toLocaleString('ru-RU', { minimumFractionDigits: 0, maximumFractionDigits: 2 });
			}
			var formatted = (value || 0)
				.toLocaleString('ru-RU', {
					minimumFractionDigits: 0,
					maximumFractionDigits: 2
				})
				.replace(',', '.');

			var result = template.replace(/[\d\u00A0\s.,]+(?=[\u00A0\s]*[₽$€])/g, formatted);
			
			result = result.replace(/([\d\s.]+)([₽$€])/g, function(match, numberPart, currency) {
				var trimmed = numberPart.replace(/\s+$/, '');
				return trimmed + ' ' + currency;
			});
			
			return result;
		}

		function isUnitPricePresentation() {
			if (!priceElement) {
				return false;
			}
			return priceElement.innerHTML.indexOf('/') !== -1;
		}

		function captureBaseStepPriceOnce(force) {
			if (!priceElement) {
				return;
			}
			var currentTotal = parseNumber(priceElement.textContent);
			var ratio = getRatio();
			if (isUnitPricePresentation() && ratio) {
				currentTotal = currentTotal * ratio;
			}
			var steps = getSteps(getQty(), ratio);
			if (!currentTotal || !isFinite(currentTotal) || steps <= 0) {
				return;
			}
			if (force || !isFinite(baseStepPrice) || baseStepPrice <= 0) {
				baseStepPrice = currentTotal / steps;
			}
			if (oldPriceElement && steps > 0) {
				var currentTotalOld = parseNumber(oldPriceElement.textContent);
				if (currentTotalOld && isFinite(currentTotalOld)) {
					if (force || !isFinite(baseStepPriceOld) || baseStepPriceOld <= 0) {
						baseStepPriceOld = currentTotalOld / steps;
					}
				}
			}
		}

		function animatePrice(fromNew, toNew, fromOld, toOld, animateOld) {
			if (animRaf) {
				cancelAnimationFrame(animRaf);
			}
			var startTs = 0;
			var DURATION = 300;

			function frame(ts) {
				if (!startTs) {
					startTs = ts;
				}
				var p = Math.min(1, (ts - startTs) / DURATION);
				var valNew = fromNew + (toNew - fromNew) * p;
				priceElement.textContent = formatFromTemplate(valNew);
				if (animateOld && oldPriceElement) {
					var valOld = fromOld + (toOld - fromOld) * p;
					oldPriceElement.textContent = formatFromTemplate(valOld, oldPriceElement);
				}
				if (p < 1) {
					animRaf = requestAnimationFrame(frame);
				}
			}

			animRaf = requestAnimationFrame(frame);
		}

		function updatePrice() {
			if (!priceElement) {
				return;
			}
			captureBaseStepPriceOnce(false);
			if (!isFinite(baseStepPrice) || baseStepPrice <= 0) {
				return;
			}
			var ratio = getRatio();
			var qty = getQty();
			var steps = getSteps(qty, ratio);
			var newTotal = baseStepPrice * steps;
			var oldTotal = parseNumber(priceElement.textContent);

			var newTotalOld;
			var oldTotalOld;
			if (oldPriceElement && isFinite(baseStepPriceOld) && baseStepPriceOld > 0) {
				newTotalOld = baseStepPriceOld * steps;
				oldTotalOld = parseNumber(oldPriceElement.textContent);
			}

			var needAnimateNew = !isNaN(oldTotal) && oldTotal !== newTotal;
			var needAnimateOld = oldPriceElement && typeof newTotalOld === 'number' && !isNaN(oldTotalOld) && oldTotalOld !== newTotalOld;

			if (needAnimateNew || needAnimateOld) {
				animatePrice(
					needAnimateNew ? oldTotal : newTotal,
					newTotal,
					needAnimateOld ? oldTotalOld : newTotalOld,
					newTotalOld,
					needAnimateOld
				);
			} else {
				priceElement.textContent = formatFromTemplate(newTotal);
				if (oldPriceElement && typeof newTotalOld === 'number') {
					oldPriceElement.textContent = formatFromTemplate(newTotalOld, oldPriceElement);
				}
			}
		}

		function trySyncFromBasket() {
			var parts = document.querySelector('.catalog-detail__main-parts');
			if (!parts) {
				return;
			}
			var idAttr = parts.getAttribute('data-id');
			var productId = idAttr ? parseInt(idAttr, 10) : 0;
			if (!productId) {
				return;
			}
			try {
				if (typeof arAsproCounters === 'object' && arAsproCounters && arAsproCounters.BASKET && arAsproCounters.BASKET.ITEMS) {
					var items = arAsproCounters.BASKET.ITEMS;
					var qtyInBasket = items[productId] ? parseFloat(items[productId]) : NaN;
					if (qtyInBasket && qtyInBasket > 0) {
						refreshControls();
						if (qtyInputEl) {
							qtyInputEl.value = qtyInBasket;
						}
						if (toCartElement) {
							toCartElement.setAttribute('data-quantity', String(qtyInBasket));
						}
						updatePrice();
						return;
					}
				}
			} catch (e) {
			}

			if (syncAttempts++ < syncMaxAttempts) {
				return setTimeout(trySyncFromBasket, syncRetryMs);
			}
		}

		function onCounterClick(e) {
			if (!e.target || !e.target.classList) {
				return;
			}
			if (e.target.classList.contains('counter__action--plus') || e.target.classList.contains('counter__action--minus')) {
				if (updateTimer) {
					clearTimeout(updateTimer);
				}
				updateTimer = setTimeout(updatePrice, 0);
			}
		}

		function onCounterChange(e) {
			if (!e.target || !e.target.classList) {
				return;
			}
			if (e.target.classList.contains('counter__count')) {
				if (updateTimer) {
					clearTimeout(updateTimer);
				}
				updateTimer = setTimeout(updatePrice, 0);
			}
		}

		function onCounterProductAction() {
			setTimeout(updatePrice, 0);
		}

		document.addEventListener('click', onCounterClick);
		document.addEventListener('change', onCounterChange);

		if (window.BX && BX.addCustomEvent) {
			BX.addCustomEvent('onCounterProductAction', onCounterProductAction);
			BX.addCustomEvent('onCatalogOfferChange', function () {
				requestAnimationFrame(initPriceElement);
			});
		}

		if (window.MutationObserver) {
			observer = new MutationObserver(function (mutations) {
				var needInit = !priceElement || !priceElement.isConnected;
				if (!needInit) {
					needInit = mutations.some(function (mutation) {
						if (mutation.type !== 'childList') {
							return false;
						}
						return Array.prototype.some.call(mutation.addedNodes, function (node) {
							if (!node || node.nodeType !== 1) {
								return false;
							}
							if (node.matches && node.matches('.catalog-detail__price')) {
								return true;
							}
							return !!(node.querySelector && node.querySelector('.catalog-detail__price'));
						});
					});
				}
				if (needInit) {
					requestAnimationFrame(initPriceElement);
				}
			});
			observer.observe(buyBlock, {childList: true, subtree: true});
		}

		initPriceElement();
	})();
</script>
