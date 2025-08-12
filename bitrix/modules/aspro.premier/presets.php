<?php
/**
 * Aspro:Premier module params presets
 * @copyright 2024 Aspro
 */

IncludeModuleLangFile(__FILE__);
$moduleClass = 'CPremier';

// initialize module parametrs list and default values
$moduleClass::$arPresetsList = array(
	894 => array(
		'ID' => 894,
		'TITLE' => GetMessage('PRESET_894_TITLE'),
		'DESCRIPTION' => GetMessage('PRESET_894_DESCRIPTION'),
		'PREVIEW_PICTURE' => '/bitrix/images/aspro.premier/themes/preset_894_preview.jpg',
		'DETAIL_PICTURE' => '/bitrix/images/aspro.premier/themes/preset_894_detail.jpg',
		'BANNER_INDEX' => '1',
		'OPTIONS' => array(
			'BASE_COLOR' => '10',
			'BASE_COLOR_CUSTOM' => '365edc',
			'USE_MORE_COLOR' => 'N',
			'PAGE_WIDTH' => '1464px',
			'FONT_STYLE' => '2',
			'TITLE_FONT' => 'N',
			'MAX_DEPTH_MENU' => '5',
			'SIDE_MENU' => 'LEFT',
			'PAGE_TITLE' => '1',
			'STICKY_SIDEBAR' => 'Y',
			'SHOW_LICENCE' => 'Y',
			'INDEX_TYPE' => array(
				'VALUE' => 'index1',
				'SUB_PARAMS' => array(
					'BIG_BANNER_INDEX' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'WIDE_TEXT' => 'Y',
							'CONTENT_NARROW' => 'Y',
							'HEIGHT_BANNER' => 'HIGH',
						),
					),
					'TIZERS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '12',
								'BOTTOM_OFFSET' => '0',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'Y',
							'FON' => 'N',
							'IMAGES_POSITION' => 'TOP',
							'ELEMENTS_COUNT' => '4',
							'LINES_COUNT' => '1',
						),
					),
					'CATALOG_SECTIONS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '0',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_2',
						'ADDITIONAL_OPTIONS' => array(
							'HIGH_ELEMENT' => 'N',
							'ELEMENTS_COUNT' => '5',
							'LINES_COUNT' => '2',
						),
					),
					'CATALOG_TAB' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'SHOW_TABS' => 'Y',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'N',
							'IMG_CORNER' => 'N',
							'ELEMENTS_COUNT' => '5',
							'LINES_COUNT' => '2',
						),
					),
					'FAVORITE_ITEM' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '0',
								'SHOW_TITLE' => 'N',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
					),
					'YOUTUBE' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '0',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '4',
						),
					),
					'MIDDLE_ADV' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '0',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'WIDE' => 'Y',
							'ITEMS_OFFSET' => 'Y',
							'ELEMENTS_COUNT' => '3',
							'LINES_COUNT' => '2',
							'TEXT_POSITION' => 'CENTER',
						),
					),
					'FLOAT_BANNERS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_2',
						'ADDITIONAL_OPTIONS' => array(
							'WIDE' => 'Y',
							'ITEMS_OFFSET' => 'Y',
							'ELEMENTS_COUNT' => '2',
							'LINES_COUNT' => '2',
						),
					),
					'LANDINGS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_2',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '3',
							'LINES_COUNT' => 'SHOW_MORE',
						),
					),
					'LOOKBOOKS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'SHOW_TABS' => 'Y',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_3',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '2',
							'LINES_COUNT' => 'SHOW_MORE',
						),
					),
					'SALE' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_2',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '3',
							'LINES_COUNT' => '1',
						),
					),
					'BOTTOM_BANNERS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '0',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'WIDE' => 'Y',
							'ITEMS_OFFSET' => 'Y',
							'LINES_COUNT' => '1',
						),
					),
					'BLOG' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '0',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'N',
							'ELEMENTS_COUNT' => '4',
							'LINES_COUNT' => '1',
						),
					),
					'NEWS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '4',
							'LINES_COUNT' => '1',
						),
					),
					'COMPANY_TEXT' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '0',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'IMAGE' => 'Y',
							'BORDERED' => 'Y',
							'IMAGE_POSITION' => 'RIGHT',
						),
					),
					'BRANDS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '0',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_3',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'Y',
							'FON' => 'N',
							'ELEMENTS_COUNT' => '6',
							'LINES_COUNT' => '1',
						),
					),
					'VK' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'Y',
							'FON' => 'N',
							'ELEMENTS_COUNT' => '4',
						),
					),
					'SERVICES' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '0',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'Y',
							'FON' => 'N',
							'IMAGES' => 'PICTURES',
							'ELEMENTS_COUNT' => '4',
							'LINES_COUNT' => '1',
						),
					),
					'MAPS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_2',
						'ADDITIONAL_OPTIONS' => array(
							'WIDE' => 'N',
							'OFFSET' => 'N',
						),
					),
					'STORIES' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '0',
								'SHOW_TITLE' => 'N',
								'TITLE_POSITION' => 'CENTERED',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
					),
					'REVIEWS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'Y',
							'FON' => 'N',
						),
					),
					'CUSTOM_TEXT' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'Y',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'text',
					),
					'CUSTOM_CATALOG' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'moda',
					),
					'CUSTOM_CATALOG_3' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'turizm',
					),
					'CUSTOM_CATALOG_2' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'food',
					),
					'VK_VIDEO' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '0',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '4',
						),
					),
					'RUTUBE' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '0',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '4',
						),
					),
					'GALLERY' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'Y',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '4',
							'LINES_COUNT' => '1',
							'ITEMS_TYPE' => 'ALBUM',
						),
					),
				),
				'ORDER' => 'BIG_BANNER_INDEX,STORIES,CATALOG_TAB,MIDDLE_ADV,FAVORITE_ITEM,BRANDS,LOOKBOOKS,REVIEWS,CUSTOM_CATALOG,CATALOG_SECTIONS,LANDINGS,FLOAT_BANNERS,SERVICES,CUSTOM_CATALOG_3,SALE,BLOG,COMPANY_TEXT,TIZERS,NEWS,BOTTOM_BANNERS,YOUTUBE,CUSTOM_CATALOG_2,VK,MAPS,CUSTOM_TEXT,VK_VIDEO,RUTUBE,GALLERY',
			),
			'TOP_MENU_FIXED' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'HEADER_FIXED' => array(
						'VALUE' => '1',
						'TOGGLE_OPTIONS' => array(
						),
					),
				),
			),
			'HEADER_TYPE' => array(
				'VALUE' => '1',
				'ADDITIONAL_OPTIONS' => array(
					'HEADER_NARROW' => 'Y',
					'HEADER_CATALOG' => 'COMBINED_BTN_MIDDLE',
					'TOP_BAR_COLOR' => 'TRANSPARENT',
					'BOTTOM_MENU_COLOR' => 'TRANSPARENT',
				),
				'TOGGLE_OPTIONS' => array(
					'HEADER_TOGGLE_PHONE' => array(
						'VALUE' => 'Y',
						'ADDITIONAL_OPTIONS' => array(
							'HEADER_TOGGLE_CALLBACK' => 'Y',
						),
					),
					'HEADER_TOGGLE_SLOGAN' => 'Y',
					'HEADER_TOGGLE_THEME_SELECTOR' => 'Y',
				),
			),
			'MEGA_MENU_TYPE' => array(
				'VALUE' => '1',
				'DEPENDENT_PARAMS' => array(
					'REPLACE_TYPE' => 'REPLACE',
				),
			),
			'SHOW_RIGHT_SIDE' => 'Y',
			'IMAGES_WIDE_MENU' => 'PICTURES',
			'IMAGES_WIDE_MENU_POSITION' => 'LEFT',
			'ORDER_VIEW' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'SHOW_BASKET_PRINT' => 'Y',
					'SHOW_SHARE_BASKET' => 'Y',
					'SHOW_DOWNLOAD_BASKET' => 'Y',
					'BASKET_FILE_DOWNLOAD_TEMPLATE' => 'pdf',
				),
			),
			'SHOW_ONE_CLICK_BUY' => 'Y',
			'USE_FAST_VIEW_PAGE_DETAIL' => 'fast_view_1',
			'SHOW_CATALOG_GALLERY_IN_LIST' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'MAX_GALLERY_ITEMS' => '4',
				),
			),
			'LEFT_BLOCK_CATALOG_ROOT' => 'N',
			'SECTIONS_TYPE_VIEW_CATALOG' => array(
				'VALUE' => 'sections_1',
				'ADDITIONAL_OPTIONS' => array(
					'SECTIONS_HIGH_ELEMENT' => 'Y',
					'SECTIONS_ELEMENTS_COUNT' => '5',
				),
			),
			'LEFT_BLOCK_CATALOG_SECTIONS' => 'Y',
			'SECTION_TYPE_VIEW_CATALOG' => array(
				'VALUE' => 'section_2',
				'ADDITIONAL_OPTIONS' => array(
					'SECTIONS_HIGH_ELEMENT' => 'Y',
					'SECTIONS_ELEMENTS_COUNT' => '5',
				),
			),
			'ELEMENTS_TABLE_TYPE_VIEW' => array(
				'VALUE' => 'catalog_table',
				'ADDITIONAL_OPTIONS' => array(
					'SECTION_ITEM_LIST_BORDERED' => 'Y',
					'SECTION_ITEM_LIST_IMG_CORNER' => 'N',
				),
			),
			'SHOW_TABLE_PROPS' => 'ROWS',
			'SHOW_SMARTFILTER' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'FILTER_VIEW' => 'COMPACT',
					'AJAX_FILTER' => 'Y',
				),
			),
			'CATALOG_PAGE_DETAIL' => 'element_1',
			'USE_DETAIL_TABS' => 'Y',
			'LEFT_BLOCK_SERVICES_ROOT' => 'Y',
			'SECTIONS_TYPE_VIEW_SERVICES' => array(
				'VALUE' => 'sections_1',
				'ADDITIONAL_OPTIONS' => array(
					'SECTIONS_BORDERED_SERVICES' => 'Y',
					'SECTIONS_FON_SERVICES' => 'N',
					'SECTIONS_IMAGES_SERVICES' => 'PICTURES',
					'SECTIONS_ELEMENTS_COUNT_SERVICES' => '3',
				),
			),
			'LEFT_BLOCK_SERVICES_SECTIONS' => 'Y',
			'SECTION_TYPE_VIEW_SERVICES' => array(
				'VALUE' => 'section_1',
				'ADDITIONAL_OPTIONS' => array(
					'SECTION_BORDERED_SERVICES' => 'Y',
					'SECTION_FON_SERVICES' => 'N',
					'SECTION_IMAGES_SERVICES' => 'PICTURES',
					'SECTION_ELEMENTS_COUNT_SERVICES' => '3',
				),
			),
			'ELEMENTS_PAGE_SERVICES' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_BORDERED_SERVICES' => 'Y',
					'ELEMENTS_FON_SERVICES' => 'N',
					'ELEMENTS_IMAGES_SERVICES' => 'PICTURES',
					'ELEMENTS_COUNT_SERVICES' => '3',
				),
			),
			'LEFT_BLOCK_SERVICES_DETAIL' => 'Y',
			'USE_DETAIL_TABS_SERVICES' => 'Y',
			'SERVICES_PAGE_DETAIL' => 'element_1',
			'PROJECT_PAGE_LEFT_BLOCK' => 'N',
			'SHOW_PROJECTS_MAP' => 'Y',
			'PROJECTS_SHOW_HEAD_BLOCK' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'SHOW_HEAD_BLOCK_TYPE_PROJECTS' => 'sections_mix',
				),
			),
			'PROJECTS_PAGE' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_COUNT_PROJECT' => '1',
				),
			),
			'PROJECT_DETAIL_LEFT_BLOCK' => 'N',
			'SHOW_PROJECTS_MAP_DETAIL' => 'Y',
			'USE_DETAIL_TABS_PROJECTS' => 'Y',
			'PROJECTS_PAGE_DETAIL' => 'element_1',
			'PAGE_CONTACTS' => '2',
			'CONTACTS_USE_FEEDBACK' => 'Y',
			'CONTACTS_USE_MAP' => 'Y',
			'CONTACTS_USE_TABS' => 'N',
			'BLOG_PAGE' => 'list_elements_2',
			'LANDINGS_PAGE' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_COUNT_LANDINGS' => '3',
				),
			),
			'SALE_PAGE' => array(
				'VALUE' => 'list_elements_2',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_COUNT_SALE' => '3',
				),
			),
			'NEWS_PAGE_LEFT_BLOCK' => 'N',
			'NEWS_PAGE' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_COUNT_NEWS' => '3',
				),
			),
			'FOOTER_TYPE' => array(
				'VALUE' => '1',
				'ADDITIONAL_OPTIONS' => array(
					'FOOTER_COLOR' => 'LIGHT',
				),
				'TOGGLE_OPTIONS' => array(
					'FOOTER_TOGGLE_SUBSCRIBE' => 'Y',
					'FOOTER_TOGGLE_PHONE' => array(
						'VALUE' => 'Y',
						'ADDITIONAL_OPTIONS' => array(
						),
					),
					'FOOTER_TOGGLE_EMAIL' => 'Y',
					'FOOTER_TOGGLE_ADDRESS' => 'Y',
					'FOOTER_TOGGLE_SOCIAL' => 'Y',
					'FOOTER_TOGGLE_PAY_SYSTEMS' => 'Y',
					'FOOTER_TOGGLE_THEME_SELECTOR' => 'Y',
					'FOOTER_TOGGLE_DEVELOPER' => array(
						'VALUE' => 'Y',
						'ADDITIONAL_OPTIONS' => array(
							'FOOTER_TOGGLE_DEVELOPER_PARTNER' => 'Y',
						),
					),
					'FOOTER_TOGGLE_TEXT' => 'Y',
				),
			),
			'ADV_TOP_HEADER' => 'N',
			'ADV_TOP_UNDERHEADER' => 'N',
			'ADV_SIDE' => 'Y',
			'ADV_CONTENT_TOP' => 'N',
			'ADV_CONTENT_BOTTOM' => 'N',
			'ADV_FOOTER' => 'N',
			'HEADER_MOBILE_FIXED' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'HEADER_MOBILE_SHOW' => 'ALWAYS',
				),
			),
			'HEADER_MOBILE' => array(
				'VALUE' => '1',
				'TOGGLE_OPTIONS' => array(
					'HEADER_MOBILE_TOGGLE_BURGER' => 'Y',
					'HEADER_MOBILE_TOGGLE_PHONE' => array(
						'VALUE' => 'Y',
						'ADDITIONAL_OPTIONS' => array(
							'HEADER_MOBILE_TOGGLE_CALLBACK' => 'Y',
						),
					),
					'HEADER_MOBILE_TOGGLE_SEARCH' => 'Y',
				),
			),
			'HEADER_MOBILE_MENU' => array(
				'VALUE' => '1',
				'TOGGLE_OPTIONS' => array(
					'MOBILE_MENU_TOGGLE_PHONE' => array(
						'VALUE' => 'Y',
						'ADDITIONAL_OPTIONS' => array(
							'MOBILE_MENU_TOGGLE_CALLBACK' => 'Y',
						),
					),
					'MOBILE_MENU_TOGGLE_EMAIL' => 'Y',
					'MOBILE_MENU_TOGGLE_ADDRESS' => 'Y',
					'MOBILE_MENU_TOGGLE_SCHEDULE' => 'Y',
					'MOBILE_MENU_TOGGLE_SOCIAL' => 'Y',
					'MOBILE_MENU_TOGGLE_THEME_SELECTOR' => 'Y',
				),
			),
			'HEADER_MOBILE_MENU_OPEN' => '1',
			'CABINET' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'PERSONAL_ONEFIO' => 'Y',
					'LOGIN_EQUAL_EMAIL' => 'Y',
				),
			),
			'CLICK_TO_SHOW_4DEPTH' => 'Y',
			'VIEW_LINKED_GOODS' => 'catalog_slider',
			'CATALOG_PAGE_DETAIL_SKU' => 'TYPE_1',
			'BRANDS_DETAIL_PAGE' => 'catalog',
			'BOTTOM_ICONS_PANEL' => 'Y',
			'THEME_VIEW_COLOR' => 'LIGHT',
			'SELF_HOSTED_FONTS' => 'Y',
			'LEFT_BLOCK_BLOG_DETAIL' => 'Y',
			'LEFT_BLOCK_NEWS_DETAIL' => 'Y',
			'MORE_COLOR' => '8',
			'OUTER_BORDER_RADIUS' => '12px',
			'CATALOG_COMPARE' => 'Y',
			'SHOW_FAVORITE' => 'Y',
			'USE_BIG_MENU' => 'N',
			'FONT_TITLE_WEIGHT' => '500',
			'SHOW_OFFER' => 'Y',
			'BTN_COLOR' => 'LIGHT',
			'BUTTON_BORDER_RADIUS' => '6px',
			'STICKER_BORDER_RADIUS' => '4px',
			'IMAGE_BORDER_RADIUS' => '8px',
			'ITEMS_GAP' => '12px',
			'LIST_ELEMENTS_IMG_TYPE' => 'NORMAL',
			'GREY_BG_GOODS' => 'Y',
			'HIDE_NOT_AVAILABLE' => 'L',
			'HIDE_NOT_AVAILABLE_OFFERS' => 'N',
			'CATALOG_PAGE_DETAIL_GALLERY_VIEW' => 'SLIDER',
			'CATALOG_PAGE_DETAIL_GALLERY_SIZE' => 'normal',
			'CATALOG_PAGE_DETAIL_GALLERY_TYPE' => 'normal',
			'CALCULATE_DELIVERY' => 'Y',
			'SHOW_POPUP_PRICE' => 'Y',
			'LOOKBOOKS_PAGE' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_COUNT_LOOKBOOKS' => '2',
				),
			),
			'BRANDS_PAGE' => 'list_elements_with_group',
			'DOCS_PAGE' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'DOCS_PAGE_BORDERED' => 'Y',
					'DOCS_PAGE_FON' => 'N',
				),
			),
			'VACANCY_PAGE' => 'N',
			'BIGBANNER_MOBILE' => '3',
			'MOBILE_SCROLL_LIST_SECTIONS' => 'Y',
		),
	),
	271 => array(
		'ID' => 271,
		'TITLE' => GetMessage('PRESET_271_TITLE'),
		'DESCRIPTION' => GetMessage('PRESET_271_DESCRIPTION'),
		'PREVIEW_PICTURE' => '/bitrix/images/aspro.premier/themes/preset_271_preview.jpg',
		'DETAIL_PICTURE' => '/bitrix/images/aspro.premier/themes/preset_271_detail.jpg',
		'BANNER_INDEX' => '2',
		'OPTIONS' => array(
			'THEME_VIEW_COLOR' => 'LIGHT',
			'BASE_COLOR' => 'CUSTOM',
			'BASE_COLOR_CUSTOM' => '3a3a41',
			'USE_MORE_COLOR' => 'Y',
			'BTN_COLOR' => 'LIGHT',
			'PAGE_WIDTH' => '1464px',
			'FONT_STYLE' => '5',
			'TITLE_FONT' => 'N',
			'SELF_HOSTED_FONTS' => 'Y',
			'BUTTON_BORDER_RADIUS' => '6px',
			'STICKER_BORDER_RADIUS' => '4px',
			'OUTER_BORDER_RADIUS' => '12px',
			'IMAGE_BORDER_RADIUS' => '8px',
			'ITEMS_GAP' => '12px',
			'SIDE_MENU' => 'LEFT',
			'FONT_TITLE_WEIGHT' => '600',
			'STICKY_SIDEBAR' => 'Y',
			'SHOW_LICENCE' => 'Y',
			'SHOW_OFFER' => 'Y',
			'INDEX_TYPE' => array(
				'VALUE' => 'index1',
				'SUB_PARAMS' => array(
					'BIG_BANNER_INDEX' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_2',
						'ADDITIONAL_OPTIONS' => array(
							'WIDE_TEXT' => 'Y',
							'CONTENT_NARROW' => 'Y',
							'NARROW_BANNER' => 'N',
							'NO_OFFSET_BANNER' => 'Y',
							'HEIGHT_BANNER' => 'HIGH',
						),
					),
					'TIZERS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '12',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'Y',
							'FON' => 'N',
							'IMAGES_POSITION' => 'TOP',
							'ELEMENTS_COUNT' => '4',
							'LINES_COUNT' => '1',
						),
					),
					'CATALOG_SECTIONS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'N',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_4',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'N',
							'IMAGE_ON_FON' => 'Y',
							'IMAGES' => 'PICTURES',
							'ELEMENTS_COUNT' => '4',
							'LINES_COUNT' => '2',
						),
					),
					'CATALOG_TAB' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'SHOW_TABS' => 'Y',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'N',
							'IMG_CORNER' => 'N',
							'ELEMENTS_COUNT' => '5',
							'LINES_COUNT' => '2',
						),
					),
					'FAVORITE_ITEM' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '0',
								'SHOW_TITLE' => 'N',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
					),
					'YOUTUBE' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '4',
						),
					),
					'MIDDLE_ADV' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '0',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'WIDE' => 'N',
							'ITEMS_OFFSET' => 'Y',
							'ELEMENTS_COUNT' => '2',
							'LINES_COUNT' => '1',
							'TEXT_POSITION' => 'CENTER',
						),
					),
					'FLOAT_BANNERS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_2',
						'ADDITIONAL_OPTIONS' => array(
							'WIDE' => 'N',
							'ITEMS_OFFSET' => 'Y',
							'ELEMENTS_COUNT' => '2',
							'LINES_COUNT' => '2',
						),
					),
					'LANDINGS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'Y',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_2',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '3',
							'LINES_COUNT' => 'SHOW_MORE',
						),
					),
					'LOOKBOOKS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'Y',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'SHOW_TABS' => 'Y',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_2',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '2',
							'LINES_COUNT' => 'SHOW_MORE',
						),
					),
					'SALE' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'Y',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '3',
							'LINES_COUNT' => '1',
						),
					),
					'BOTTOM_BANNERS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'Y',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'WIDE' => 'N',
							'ITEMS_OFFSET' => 'Y',
							'LINES_COUNT' => '1',
						),
					),
					'BLOG' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_2',
						'ADDITIONAL_OPTIONS' => array(
							'LINES_COUNT' => '1',
						),
					),
					'NEWS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'Y',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '4',
							'LINES_COUNT' => 'SHOW_MORE',
						),
					),
					'COMPANY_TEXT' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '0',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'IMAGE' => 'Y',
							'BORDERED' => 'Y',
							'IMAGE_POSITION' => 'RIGHT',
						),
					),
					'BRANDS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'Y',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_3',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'N',
							'FON' => 'N',
							'ELEMENTS_COUNT' => '4',
							'LINES_COUNT' => '1',
						),
					),
					'VK' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'Y',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'Y',
							'FON' => 'N',
							'ELEMENTS_COUNT' => '4',
						),
					),
					'SERVICES' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'Y',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'Y',
							'FON' => 'N',
							'IMAGES' => 'PICTURES',
							'ELEMENTS_COUNT' => '4',
							'LINES_COUNT' => '1',
						),
					),
					'MAPS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_2',
						'ADDITIONAL_OPTIONS' => array(
							'WIDE' => 'N',
							'OFFSET' => 'N',
						),
					),
					'STORIES' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'Y',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'CENTERED',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
					),
					'REVIEWS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'Y',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'Y',
							'FON' => 'N',
						),
					),
					'CUSTOM_TEXT' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'Y',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'text',
					),
					'CUSTOM_CATALOG' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '0',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'moda',
					),
					'CUSTOM_CATALOG_3' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '0',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'turizm',
					),
					'CUSTOM_CATALOG_2' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'food',
					),
					'VK_VIDEO' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '0',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '4',
						),
					),
					'RUTUBE' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '0',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '4',
						),
					),
					'GALLERY' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'Y',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '4',
							'LINES_COUNT' => '1',
							'ITEMS_TYPE' => 'ALBUM',
						),
					),
				),
				'ORDER' => 'BIG_BANNER_INDEX,CATALOG_SECTIONS,MIDDLE_ADV,FAVORITE_ITEM,CATALOG_TAB,STORIES,BRANDS,REVIEWS,SERVICES,FLOAT_BANNERS,CUSTOM_CATALOG_2,BLOG,LOOKBOOKS,SALE,LANDINGS,NEWS,CUSTOM_CATALOG,BOTTOM_BANNERS,CUSTOM_CATALOG_3,COMPANY_TEXT,TIZERS,YOUTUBE,VK,MAPS,CUSTOM_TEXT,VK_VIDEO,RUTUBE,GALLERY',
			),
			'TOP_MENU_FIXED' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'HEADER_FIXED' => array(
						'VALUE' => '1',
						'TOGGLE_OPTIONS' => array(
						),
					),
				),
			),
			'HEADER_TYPE' => array(
				'VALUE' => '3',
				'ADDITIONAL_OPTIONS' => array(
					'HEADER_NARROW' => 'Y',
					'HEADER_CATALOG' => 'CATALOG_SECTIONS',
					'TOP_BAR_COLOR' => 'DARK',
				),
				'TOGGLE_OPTIONS' => array(
					'HEADER_TOGGLE_PHONE' => array(
						'VALUE' => 'Y',
						'ADDITIONAL_OPTIONS' => array(
							'HEADER_TOGGLE_CALLBACK' => 'Y',
						),
					),
					'HEADER_TOGGLE_SLOGAN' => 'N',
					'HEADER_TOGGLE_THEME_SELECTOR' => 'Y',
				),
			),
			'MEGA_MENU_TYPE' => array(
				'VALUE' => '1',
				'DEPENDENT_PARAMS' => array(
					'REPLACE_TYPE' => 'REPLACE',
				),
			),
			'USE_BIG_MENU' => 'N',
			'SHOW_RIGHT_SIDE' => 'Y',
			'IMAGES_WIDE_MENU' => 'PICTURES',
			'IMAGES_WIDE_MENU_POSITION' => 'LEFT',
			'MAX_DEPTH_MENU' => '5',
			'CLICK_TO_SHOW_4DEPTH' => 'Y',
			'ORDER_VIEW' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'SHOW_BASKET_PRINT' => 'Y',
					'SHOW_SHARE_BASKET' => 'Y',
					'SHOW_DOWNLOAD_BASKET' => 'Y',
					'BASKET_FILE_DOWNLOAD_TEMPLATE' => 'pdf',
				),
			),
			'LIST_ELEMENTS_IMG_TYPE' => 'NORMAL',
			'GREY_BG_GOODS' => 'Y',
			'HIDE_NOT_AVAILABLE' => 'L',
			'HIDE_NOT_AVAILABLE_OFFERS' => 'N',
			'CATALOG_COMPARE' => 'Y',
			'SHOW_ONE_CLICK_BUY' => 'Y',
			'SHOW_FAVORITE' => 'Y',
			'USE_FAST_VIEW_PAGE_DETAIL' => 'fast_view_1',
			'SHOW_CATALOG_GALLERY_IN_LIST' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'MAX_GALLERY_ITEMS' => '4',
				),
			),
			'LEFT_BLOCK_CATALOG_ROOT' => 'N',
			'SECTIONS_TYPE_VIEW_CATALOG' => array(
				'VALUE' => 'sections_1',
				'ADDITIONAL_OPTIONS' => array(
					'SECTIONS_HIGH_ELEMENT' => 'Y',
					'SECTIONS_ELEMENTS_COUNT' => '5',
				),
			),
			'LEFT_BLOCK_CATALOG_SECTIONS' => 'N',
			'SECTION_TYPE_VIEW_CATALOG' => array(
				'VALUE' => 'section_2',
				'ADDITIONAL_OPTIONS' => array(
					'SECTIONS_HIGH_ELEMENT' => 'Y',
					'SECTIONS_ELEMENTS_COUNT' => '5',
				),
			),
			'ELEMENTS_TABLE_TYPE_VIEW' => array(
				'VALUE' => 'catalog_table',
				'ADDITIONAL_OPTIONS' => array(
					'SECTION_ITEM_LIST_BORDERED' => 'Y',
					'SECTION_ITEM_LIST_IMG_CORNER' => 'N',
				),
			),
			'SHOW_TABLE_PROPS' => 'ROWS',
			'VIEW_LINKED_GOODS' => 'catalog_slider',
			'SHOW_SMARTFILTER' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'FILTER_VIEW' => 'COMPACT',
					'AJAX_FILTER' => 'Y',
				),
			),
			'CATALOG_PAGE_DETAIL' => 'element_1',
			'CATALOG_PAGE_DETAIL_GALLERY_VIEW' => 'SLIDER',
			'CATALOG_PAGE_DETAIL_GALLERY_SIZE' => 'medium',
			'CATALOG_PAGE_DETAIL_GALLERY_TYPE' => 'normal',
			'USE_DETAIL_TABS' => 'Y',
			'CATALOG_PAGE_DETAIL_SKU' => 'TYPE_1',
			'CALCULATE_DELIVERY' => 'Y',
			'SHOW_POPUP_PRICE' => 'Y',
			'LEFT_BLOCK_SERVICES_ROOT' => 'Y',
			'SECTIONS_TYPE_VIEW_SERVICES' => array(
				'VALUE' => 'sections_1',
				'ADDITIONAL_OPTIONS' => array(
					'SECTIONS_BORDERED_SERVICES' => 'Y',
					'SECTIONS_FON_SERVICES' => 'N',
					'SECTIONS_IMAGES_SERVICES' => 'PICTURES',
					'SECTIONS_ELEMENTS_COUNT_SERVICES' => '3',
				),
			),
			'LEFT_BLOCK_SERVICES_SECTIONS' => 'Y',
			'SECTION_TYPE_VIEW_SERVICES' => array(
				'VALUE' => 'section_1',
				'ADDITIONAL_OPTIONS' => array(
					'SECTION_BORDERED_SERVICES' => 'Y',
					'SECTION_FON_SERVICES' => 'N',
					'SECTION_IMAGES_SERVICES' => 'PICTURES',
					'SECTION_ELEMENTS_COUNT_SERVICES' => '3',
				),
			),
			'LEFT_BLOCK_SERVICES_DETAIL' => 'Y',
			'ELEMENTS_PAGE_SERVICES' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_BORDERED_SERVICES' => 'Y',
					'ELEMENTS_FON_SERVICES' => 'N',
					'ELEMENTS_IMAGES_SERVICES' => 'PICTURES',
					'ELEMENTS_COUNT_SERVICES' => '3',
				),
			),
			'USE_DETAIL_TABS_SERVICES' => 'Y',
			'PROJECT_PAGE_LEFT_BLOCK' => 'N',
			'SHOW_PROJECTS_MAP' => 'Y',
			'PROJECTS_SHOW_HEAD_BLOCK' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'SHOW_HEAD_BLOCK_TYPE_PROJECTS' => 'sections_mix',
				),
			),
			'PROJECTS_PAGE' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_COUNT_PROJECT' => '1',
				),
			),
			'PROJECT_DETAIL_LEFT_BLOCK' => 'N',
			'SHOW_PROJECTS_MAP_DETAIL' => 'Y',
			'USE_DETAIL_TABS_PROJECTS' => 'Y',
			'PAGE_CONTACTS' => '2',
			'CONTACTS_USE_FEEDBACK' => 'Y',
			'CONTACTS_USE_MAP' => 'Y',
			'CONTACTS_USE_TABS' => 'N',
			'LEFT_BLOCK_BLOG_DETAIL' => 'Y',
			'BLOG_PAGE' => 'list_elements_2',
			'NEWS_PAGE_LEFT_BLOCK' => 'N',
			'LEFT_BLOCK_NEWS_DETAIL' => 'Y',
			'NEWS_PAGE' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_COUNT_NEWS' => '3',
				),
			),
			'LANDINGS_PAGE' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_COUNT_LANDINGS' => '3',
				),
			),
			'SALE_PAGE' => array(
				'VALUE' => 'list_elements_2',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_COUNT_SALE' => '3',
				),
			),
			'LOOKBOOKS_PAGE' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_COUNT_LOOKBOOKS' => '2',
				),
			),
			'BRANDS_PAGE' => 'list_elements_with_group',
			'BRANDS_DETAIL_PAGE' => 'catalog',
			'DOCS_PAGE' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'DOCS_PAGE_BORDERED' => 'Y',
					'DOCS_PAGE_FON' => 'N',
				),
			),
			'VACANCY_PAGE' => 'N',
			'FOOTER_TYPE' => array(
				'VALUE' => '1',
				'ADDITIONAL_OPTIONS' => array(
					'FOOTER_COLOR' => 'DARK',
				),
				'TOGGLE_OPTIONS' => array(
					'FOOTER_TOGGLE_SUBSCRIBE' => 'Y',
					'FOOTER_TOGGLE_PHONE' => array(
						'VALUE' => 'Y',
						'ADDITIONAL_OPTIONS' => array(
						),
					),
					'FOOTER_TOGGLE_EMAIL' => 'Y',
					'FOOTER_TOGGLE_ADDRESS' => 'Y',
					'FOOTER_TOGGLE_SOCIAL' => 'Y',
					'FOOTER_TOGGLE_PAY_SYSTEMS' => 'Y',
					'FOOTER_TOGGLE_THEME_SELECTOR' => 'Y',
					'FOOTER_TOGGLE_DEVELOPER' => array(
						'VALUE' => 'Y',
						'ADDITIONAL_OPTIONS' => array(
							'FOOTER_TOGGLE_DEVELOPER_PARTNER' => 'Y',
						),
					),
					'FOOTER_TOGGLE_TEXT' => 'Y',
				),
			),
			'ADV_TOP_HEADER' => 'N',
			'ADV_TOP_UNDERHEADER' => 'N',
			'ADV_SIDE' => 'Y',
			'ADV_CONTENT_TOP' => 'N',
			'ADV_CONTENT_BOTTOM' => 'N',
			'ADV_FOOTER' => 'N',
			'HEADER_MOBILE_FIXED' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'HEADER_MOBILE_SHOW' => 'ALWAYS',
				),
			),
			'HEADER_MOBILE' => array(
				'VALUE' => '1',
				'TOGGLE_OPTIONS' => array(
					'HEADER_MOBILE_TOGGLE_BURGER' => 'Y',
					'HEADER_MOBILE_TOGGLE_PHONE' => array(
						'VALUE' => 'Y',
						'ADDITIONAL_OPTIONS' => array(
							'HEADER_MOBILE_TOGGLE_CALLBACK' => 'Y',
						),
					),
					'HEADER_MOBILE_TOGGLE_SEARCH' => 'Y',
				),
			),
			'HEADER_MOBILE_MENU' => array(
				'VALUE' => '1',
				'TOGGLE_OPTIONS' => array(
					'MOBILE_MENU_TOGGLE_PHONE' => array(
						'VALUE' => 'Y',
						'ADDITIONAL_OPTIONS' => array(
							'MOBILE_MENU_TOGGLE_CALLBACK' => 'Y',
						),
					),
					'MOBILE_MENU_TOGGLE_EMAIL' => 'Y',
					'MOBILE_MENU_TOGGLE_ADDRESS' => 'Y',
					'MOBILE_MENU_TOGGLE_SCHEDULE' => 'Y',
					'MOBILE_MENU_TOGGLE_SOCIAL' => 'Y',
					'MOBILE_MENU_TOGGLE_THEME_SELECTOR' => 'Y',
				),
			),
			'HEADER_MOBILE_MENU_OPEN' => '1',
			'BIGBANNER_MOBILE' => '3',
			'MOBILE_SCROLL_LIST_SECTIONS' => 'Y',
			'BOTTOM_ICONS_PANEL' => 'Y',
			'CABINET' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'PERSONAL_ONEFIO' => 'Y',
					'LOGIN_EQUAL_EMAIL' => 'Y',
				),
			),
		),
	),
	550 => array(
		'ID' => 550,
		'TITLE' => GetMessage('PRESET_550_TITLE'),
		'DESCRIPTION' => GetMessage('PRESET_550_DESCRIPTION'),
		'PREVIEW_PICTURE' => '/bitrix/images/aspro.premier/themes/preset_550_preview.jpg',
		'DETAIL_PICTURE' => '/bitrix/images/aspro.premier/themes/preset_550_detail.jpg',
		'BANNER_INDEX' => '3',
		'OPTIONS' => array(
			'THEME_VIEW_COLOR' => 'LIGHT',
			'BASE_COLOR' => '17',
			'BASE_COLOR_CUSTOM' => '102770',
			'USE_MORE_COLOR' => 'Y',
			'BTN_COLOR' => 'LIGHT',
			'PAGE_WIDTH' => '1696px',
			'FONT_STYLE' => '11',
			'TITLE_FONT' => 'N',
			'SELF_HOSTED_FONTS' => 'Y',
			'BUTTON_BORDER_RADIUS' => '24px',
			'STICKER_BORDER_RADIUS' => '4px',
			'OUTER_BORDER_RADIUS' => '12px',
			'IMAGE_BORDER_RADIUS' => '8px',
			'ITEMS_GAP' => '20px',
			'SIDE_MENU' => 'LEFT',
			'FONT_TITLE_WEIGHT' => '400',
			'STICKY_SIDEBAR' => 'Y',
			'SHOW_LICENCE' => 'Y',
			'SHOW_OFFER' => 'Y',
			'INDEX_TYPE' => array(
				'VALUE' => 'index1',
				'SUB_PARAMS' => array(
					'BIG_BANNER_INDEX' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'WIDE_TEXT' => 'Y',
							'CONTENT_NARROW' => 'Y',
							'HEIGHT_BANNER' => 'HIGH',
						),
					),
					'TIZERS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '12',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'Y',
							'FON' => 'N',
							'IMAGES_POSITION' => 'TOP',
							'ELEMENTS_COUNT' => '4',
							'LINES_COUNT' => '1',
						),
					),
					'CATALOG_SECTIONS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'N',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_2',
						'ADDITIONAL_OPTIONS' => array(
							'HIGH_ELEMENT' => 'N',
							'ELEMENTS_COUNT' => '5',
							'LINES_COUNT' => '1',
						),
					),
					'CATALOG_TAB' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'SHOW_TABS' => 'Y',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'N',
							'IMG_CORNER' => 'N',
							'ELEMENTS_COUNT' => '5',
							'LINES_COUNT' => '2',
						),
					),
					'FAVORITE_ITEM' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '0',
								'SHOW_TITLE' => 'N',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
					),
					'YOUTUBE' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '4',
						),
					),
					'MIDDLE_ADV' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'WIDE' => 'Y',
							'ITEMS_OFFSET' => 'Y',
							'ELEMENTS_COUNT' => '1',
							'LINES_COUNT' => '3',
							'TEXT_POSITION' => 'CENTER',
						),
					),
					'FLOAT_BANNERS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_2',
						'ADDITIONAL_OPTIONS' => array(
							'WIDE' => 'N',
							'ITEMS_OFFSET' => 'Y',
							'ELEMENTS_COUNT' => '2',
							'LINES_COUNT' => '2',
						),
					),
					'LANDINGS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '2',
							'LINES_COUNT' => '1',
						),
					),
					'LOOKBOOKS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'SHOW_TABS' => 'Y',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_3',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '2',
							'LINES_COUNT' => 'SHOW_MORE',
						),
					),
					'SALE' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'Y',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'N',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_2',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '2',
							'LINES_COUNT' => '1',
						),
					),
					'BOTTOM_BANNERS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'WIDE' => 'N',
							'ITEMS_OFFSET' => 'Y',
							'LINES_COUNT' => '1',
						),
					),
					'BLOG' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_2',
						'ADDITIONAL_OPTIONS' => array(
							'LINES_COUNT' => '1',
						),
					),
					'NEWS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '4',
							'LINES_COUNT' => 'SHOW_MORE',
						),
					),
					'COMPANY_TEXT' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '0',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'IMAGE' => 'Y',
							'BORDERED' => 'Y',
							'IMAGE_POSITION' => 'RIGHT',
						),
					),
					'BRANDS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'Y',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_3',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'N',
							'FON' => 'N',
							'ELEMENTS_COUNT' => '4',
							'LINES_COUNT' => '1',
						),
					),
					'VK' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'Y',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'Y',
							'FON' => 'N',
							'ELEMENTS_COUNT' => '4',
						),
					),
					'SERVICES' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'Y',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'Y',
							'FON' => 'N',
							'IMAGES' => 'PICTURES',
							'ELEMENTS_COUNT' => '4',
							'LINES_COUNT' => '1',
						),
					),
					'MAPS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_2',
						'ADDITIONAL_OPTIONS' => array(
							'WIDE' => 'N',
							'OFFSET' => 'N',
						),
					),
					'STORIES' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'Y',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'CENTERED',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
					),
					'REVIEWS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'Y',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'Y',
							'FON' => 'N',
						),
					),
					'CUSTOM_TEXT' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'Y',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'text',
					),
					'CUSTOM_CATALOG' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'moda',
					),
					'CUSTOM_CATALOG_3' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '0',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'turizm',
					),
					'CUSTOM_CATALOG_2' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'food',
					),
					'VK_VIDEO' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '0',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '4',
						),
					),
					'RUTUBE' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '0',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '4',
						),
					),
					'GALLERY' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'Y',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '4',
							'LINES_COUNT' => '1',
							'ITEMS_TYPE' => 'ALBUM',
						),
					),
				),
				'ORDER' => 'BIG_BANNER_INDEX,CATALOG_TAB,MIDDLE_ADV,CATALOG_SECTIONS,FAVORITE_ITEM,STORIES,BRANDS,REVIEWS,SERVICES,LOOKBOOKS,CUSTOM_CATALOG,FLOAT_BANNERS,CUSTOM_CATALOG_2,LANDINGS,BLOG,SALE,NEWS,BOTTOM_BANNERS,CUSTOM_CATALOG_3,COMPANY_TEXT,TIZERS,YOUTUBE,VK,MAPS,CUSTOM_TEXT,VK_VIDEO,RUTUBE,GALLERY',
			),
			'TOP_MENU_FIXED' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'HEADER_FIXED' => array(
						'VALUE' => '1',
						'TOGGLE_OPTIONS' => array(
						),
					),
				),
			),
			'HEADER_TYPE' => array(
				'VALUE' => '4',
				'ADDITIONAL_OPTIONS' => array(
					'HEADER_NARROW' => 'N',
					'HEADER_CATALOG' => 'CATALOG_SECTIONS',
					'TOP_BAR_COLOR' => 'TRANSPARENT',
				),
				'TOGGLE_OPTIONS' => array(
					'HEADER_TOGGLE_PHONE' => array(
						'VALUE' => 'Y',
						'ADDITIONAL_OPTIONS' => array(
							'HEADER_TOGGLE_CALLBACK' => 'Y',
						),
					),
					'HEADER_TOGGLE_THEME_SELECTOR' => 'Y',
				),
			),
			'MEGA_MENU_TYPE' => array(
				'VALUE' => '1',
				'DEPENDENT_PARAMS' => array(
					'REPLACE_TYPE' => 'REPLACE',
				),
			),
			'USE_BIG_MENU' => 'N',
			'SHOW_RIGHT_SIDE' => 'Y',
			'IMAGES_WIDE_MENU' => 'PICTURES',
			'IMAGES_WIDE_MENU_POSITION' => 'LEFT',
			'MAX_DEPTH_MENU' => '5',
			'CLICK_TO_SHOW_4DEPTH' => 'Y',
			'ORDER_VIEW' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'SHOW_BASKET_PRINT' => 'Y',
					'SHOW_SHARE_BASKET' => 'Y',
					'SHOW_DOWNLOAD_BASKET' => 'Y',
					'BASKET_FILE_DOWNLOAD_TEMPLATE' => 'pdf',
				),
			),
			'LIST_ELEMENTS_IMG_TYPE' => 'NORMAL',
			'GREY_BG_GOODS' => 'Y',
			'HIDE_NOT_AVAILABLE' => 'L',
			'HIDE_NOT_AVAILABLE_OFFERS' => 'N',
			'CATALOG_COMPARE' => 'Y',
			'SHOW_ONE_CLICK_BUY' => 'Y',
			'SHOW_FAVORITE' => 'Y',
			'USE_FAST_VIEW_PAGE_DETAIL' => 'fast_view_1',
			'SHOW_CATALOG_GALLERY_IN_LIST' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'MAX_GALLERY_ITEMS' => '4',
				),
			),
			'LEFT_BLOCK_CATALOG_ROOT' => 'N',
			'SECTIONS_TYPE_VIEW_CATALOG' => array(
				'VALUE' => 'sections_1',
				'ADDITIONAL_OPTIONS' => array(
					'SECTIONS_HIGH_ELEMENT' => 'Y',
					'SECTIONS_ELEMENTS_COUNT' => '5',
				),
			),
			'LEFT_BLOCK_CATALOG_SECTIONS' => 'N',
			'SECTION_TYPE_VIEW_CATALOG' => array(
				'VALUE' => 'section_2',
				'ADDITIONAL_OPTIONS' => array(
					'SECTIONS_HIGH_ELEMENT' => 'Y',
					'SECTIONS_ELEMENTS_COUNT' => '5',
				),
			),
			'ELEMENTS_TABLE_TYPE_VIEW' => array(
				'VALUE' => 'catalog_table',
				'ADDITIONAL_OPTIONS' => array(
					'SECTION_ITEM_LIST_BORDERED' => 'Y',
					'SECTION_ITEM_LIST_IMG_CORNER' => 'N',
				),
			),
			'SHOW_TABLE_PROPS' => 'ROWS',
			'VIEW_LINKED_GOODS' => 'catalog_slider',
			'SHOW_SMARTFILTER' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'FILTER_VIEW' => 'COMPACT',
					'AJAX_FILTER' => 'Y',
				),
			),
			'CATALOG_PAGE_DETAIL' => 'element_1',
			'CATALOG_PAGE_DETAIL_GALLERY_VIEW' => 'BLOCK',
			'CATALOG_PAGE_DETAIL_GALLERY_SIZE' => 'large',
			'CATALOG_PAGE_DETAIL_GALLERY_TYPE' => 'normal',
			'USE_DETAIL_TABS' => 'Y',
			'CATALOG_PAGE_DETAIL_SKU' => 'TYPE_1',
			'CALCULATE_DELIVERY' => 'Y',
			'SHOW_POPUP_PRICE' => 'Y',
			'LEFT_BLOCK_SERVICES_ROOT' => 'Y',
			'SECTIONS_TYPE_VIEW_SERVICES' => array(
				'VALUE' => 'sections_1',
				'ADDITIONAL_OPTIONS' => array(
					'SECTIONS_BORDERED_SERVICES' => 'Y',
					'SECTIONS_FON_SERVICES' => 'N',
					'SECTIONS_IMAGES_SERVICES' => 'PICTURES',
					'SECTIONS_ELEMENTS_COUNT_SERVICES' => '3',
				),
			),
			'LEFT_BLOCK_SERVICES_SECTIONS' => 'Y',
			'SECTION_TYPE_VIEW_SERVICES' => array(
				'VALUE' => 'section_1',
				'ADDITIONAL_OPTIONS' => array(
					'SECTION_BORDERED_SERVICES' => 'Y',
					'SECTION_FON_SERVICES' => 'N',
					'SECTION_IMAGES_SERVICES' => 'PICTURES',
					'SECTION_ELEMENTS_COUNT_SERVICES' => '3',
				),
			),
			'LEFT_BLOCK_SERVICES_DETAIL' => 'Y',
			'ELEMENTS_PAGE_SERVICES' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_BORDERED_SERVICES' => 'Y',
					'ELEMENTS_FON_SERVICES' => 'N',
					'ELEMENTS_IMAGES_SERVICES' => 'PICTURES',
					'ELEMENTS_COUNT_SERVICES' => '3',
				),
			),
			'USE_DETAIL_TABS_SERVICES' => 'Y',
			'PROJECT_PAGE_LEFT_BLOCK' => 'N',
			'SHOW_PROJECTS_MAP' => 'Y',
			'PROJECTS_SHOW_HEAD_BLOCK' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'SHOW_HEAD_BLOCK_TYPE_PROJECTS' => 'sections_mix',
				),
			),
			'PROJECTS_PAGE' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_COUNT_PROJECT' => '1',
				),
			),
			'PROJECT_DETAIL_LEFT_BLOCK' => 'N',
			'SHOW_PROJECTS_MAP_DETAIL' => 'Y',
			'USE_DETAIL_TABS_PROJECTS' => 'Y',
			'PAGE_CONTACTS' => '2',
			'CONTACTS_USE_FEEDBACK' => 'Y',
			'CONTACTS_USE_MAP' => 'Y',
			'CONTACTS_USE_TABS' => 'N',
			'LEFT_BLOCK_BLOG_DETAIL' => 'Y',
			'BLOG_PAGE' => 'list_elements_2',
			'NEWS_PAGE_LEFT_BLOCK' => 'N',
			'LEFT_BLOCK_NEWS_DETAIL' => 'Y',
			'NEWS_PAGE' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_COUNT_NEWS' => '3',
				),
			),
			'LANDINGS_PAGE' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_COUNT_LANDINGS' => '3',
				),
			),
			'SALE_PAGE' => array(
				'VALUE' => 'list_elements_2',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_COUNT_SALE' => '3',
				),
			),
			'LOOKBOOKS_PAGE' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_COUNT_LOOKBOOKS' => '2',
				),
			),
			'BRANDS_PAGE' => 'list_elements_with_group',
			'BRANDS_DETAIL_PAGE' => 'catalog',
			'DOCS_PAGE' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'DOCS_PAGE_BORDERED' => 'Y',
					'DOCS_PAGE_FON' => 'N',
				),
			),
			'VACANCY_PAGE' => 'N',
			'FOOTER_TYPE' => array(
				'VALUE' => '2',
				'ADDITIONAL_OPTIONS' => array(
					'FOOTER_COLOR' => 'LIGHT',
				),
				'TOGGLE_OPTIONS' => array(
					'FOOTER_TOGGLE_SUBSCRIBE' => 'Y',
					'FOOTER_TOGGLE_PHONE' => array(
						'VALUE' => 'Y',
						'ADDITIONAL_OPTIONS' => array(
						),
					),
					'FOOTER_TOGGLE_EMAIL' => 'Y',
					'FOOTER_TOGGLE_ADDRESS' => 'Y',
					'FOOTER_TOGGLE_SOCIAL' => 'Y',
					'FOOTER_TOGGLE_PAY_SYSTEMS' => 'Y',
					'FOOTER_TOGGLE_THEME_SELECTOR' => 'Y',
					'FOOTER_TOGGLE_DEVELOPER' => array(
						'VALUE' => 'Y',
						'ADDITIONAL_OPTIONS' => array(
							'FOOTER_TOGGLE_DEVELOPER_PARTNER' => 'Y',
						),
					),
					'FOOTER_TOGGLE_TEXT' => 'Y',
				),
			),
			'ADV_TOP_HEADER' => 'N',
			'ADV_TOP_UNDERHEADER' => 'N',
			'ADV_SIDE' => 'Y',
			'ADV_CONTENT_TOP' => 'N',
			'ADV_CONTENT_BOTTOM' => 'N',
			'ADV_FOOTER' => 'N',
			'HEADER_MOBILE_FIXED' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'HEADER_MOBILE_SHOW' => 'ALWAYS',
				),
			),
			'HEADER_MOBILE' => array(
				'VALUE' => '1',
				'TOGGLE_OPTIONS' => array(
					'HEADER_MOBILE_TOGGLE_BURGER' => 'Y',
					'HEADER_MOBILE_TOGGLE_PHONE' => array(
						'VALUE' => 'Y',
						'ADDITIONAL_OPTIONS' => array(
							'HEADER_MOBILE_TOGGLE_CALLBACK' => 'Y',
						),
					),
					'HEADER_MOBILE_TOGGLE_SEARCH' => 'Y',
				),
			),
			'HEADER_MOBILE_MENU' => array(
				'VALUE' => '1',
				'TOGGLE_OPTIONS' => array(
					'MOBILE_MENU_TOGGLE_PHONE' => array(
						'VALUE' => 'Y',
						'ADDITIONAL_OPTIONS' => array(
							'MOBILE_MENU_TOGGLE_CALLBACK' => 'Y',
						),
					),
					'MOBILE_MENU_TOGGLE_EMAIL' => 'Y',
					'MOBILE_MENU_TOGGLE_ADDRESS' => 'Y',
					'MOBILE_MENU_TOGGLE_SCHEDULE' => 'Y',
					'MOBILE_MENU_TOGGLE_SOCIAL' => 'Y',
					'MOBILE_MENU_TOGGLE_THEME_SELECTOR' => 'Y',
				),
			),
			'HEADER_MOBILE_MENU_OPEN' => '1',
			'BIGBANNER_MOBILE' => '3',
			'MOBILE_SCROLL_LIST_SECTIONS' => 'Y',
			'BOTTOM_ICONS_PANEL' => 'Y',
			'CABINET' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'PERSONAL_ONEFIO' => 'Y',
					'LOGIN_EQUAL_EMAIL' => 'Y',
				),
			),
		),
	),
	256 => array(
		'ID' => 256,
		'TITLE' => GetMessage('PRESET_256_TITLE'),
		'DESCRIPTION' => GetMessage('PRESET_256_DESCRIPTION'),
		'PREVIEW_PICTURE' => '/bitrix/images/aspro.premier/themes/preset_256_preview.jpg',
		'DETAIL_PICTURE' => '/bitrix/images/aspro.premier/themes/preset_256_detail.jpg',
		'BANNER_INDEX' => '6',
		'OPTIONS' => array(
			'THEME_VIEW_COLOR' => 'LIGHT',
			'BASE_COLOR' => 'CUSTOM',
			'BASE_COLOR_CUSTOM' => 'fbdb8e',
			'USE_MORE_COLOR' => 'N',
			'BTN_COLOR' => 'DARK',
			'PAGE_WIDTH' => '1696px',
			'FONT_STYLE' => '2',
			'TITLE_FONT' => 'N',
			'SELF_HOSTED_FONTS' => 'Y',
			'BUTTON_BORDER_RADIUS' => '6px',
			'STICKER_BORDER_RADIUS' => '4px',
			'OUTER_BORDER_RADIUS' => '12px',
			'IMAGE_BORDER_RADIUS' => '8px',
			'ITEMS_GAP' => '12px',
			'SIDE_MENU' => 'LEFT',
			'FONT_TITLE_WEIGHT' => '500',
			'STICKY_SIDEBAR' => 'Y',
			'SHOW_LICENCE' => 'Y',
			'SHOW_OFFER' => 'Y',
			'INDEX_TYPE' => array(
				'VALUE' => 'index1',
				'SUB_PARAMS' => array(
					'BIG_BANNER_INDEX' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_2',
						'ADDITIONAL_OPTIONS' => array(
							'WIDE_TEXT' => 'N',
							'CONTENT_NARROW' => 'Y',
							'NARROW_BANNER' => 'Y',
							'NO_OFFSET_BANNER' => 'N',
							'HEIGHT_BANNER' => 'NORMAL',
						),
					),
					'TIZERS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '12',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'Y',
							'FON' => 'N',
							'IMAGES_POSITION' => 'TOP',
							'ELEMENTS_COUNT' => '4',
							'LINES_COUNT' => '1',
						),
					),
					'CATALOG_SECTIONS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '40',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'N',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_3',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'N',
							'IMAGE_ON_FON' => 'Y',
							'COMPACT_VIEW' => 'Y',
							'IMAGES' => 'TRANSPARENT_PICTURES',
						),
					),
					'CATALOG_TAB' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'SHOW_TABS' => 'Y',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'N',
							'IMG_CORNER' => 'N',
							'ELEMENTS_COUNT' => '5',
							'LINES_COUNT' => '2',
						),
					),
					'FAVORITE_ITEM' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'N',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
					),
					'YOUTUBE' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '4',
						),
					),
					'MIDDLE_ADV' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '0',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'WIDE' => 'N',
							'ITEMS_OFFSET' => 'Y',
							'ELEMENTS_COUNT' => '2',
							'LINES_COUNT' => '1',
							'TEXT_POSITION' => 'CENTER',
						),
					),
					'FLOAT_BANNERS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_2',
						'ADDITIONAL_OPTIONS' => array(
							'WIDE' => 'N',
							'ITEMS_OFFSET' => 'Y',
							'ELEMENTS_COUNT' => '1',
							'LINES_COUNT' => '1',
						),
					),
					'LANDINGS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_2',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '2',
							'LINES_COUNT' => '1',
						),
					),
					'LOOKBOOKS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'Y',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'SHOW_TABS' => 'Y',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_2',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '2',
							'LINES_COUNT' => 'SHOW_MORE',
						),
					),
					'SALE' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'Y',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '0',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '3',
							'LINES_COUNT' => '1',
						),
					),
					'BOTTOM_BANNERS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '0',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_3',
						'ADDITIONAL_OPTIONS' => array(
							'WIDE' => 'N',
							'ITEMS_OFFSET' => 'Y',
							'LINES_COUNT' => '1',
						),
					),
					'BLOG' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_2',
						'ADDITIONAL_OPTIONS' => array(
							'LINES_COUNT' => '1',
						),
					),
					'NEWS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '0',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '4',
							'LINES_COUNT' => '1',
						),
					),
					'COMPANY_TEXT' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '0',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'IMAGE' => 'Y',
							'BORDERED' => 'Y',
							'IMAGE_POSITION' => 'RIGHT',
						),
					),
					'BRANDS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'N',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'Y',
							'FON' => 'N',
							'LINES_COUNT' => '1',
						),
					),
					'VK' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'Y',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'Y',
							'FON' => 'N',
							'ELEMENTS_COUNT' => '4',
						),
					),
					'SERVICES' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'Y',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'Y',
							'FON' => 'N',
							'IMAGES' => 'PICTURES',
							'ELEMENTS_COUNT' => '4',
							'LINES_COUNT' => '1',
						),
					),
					'MAPS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
					),
					'STORIES' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'Y',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'CENTERED',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
					),
					'REVIEWS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'Y',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'Y',
							'FON' => 'N',
						),
					),
					'CUSTOM_TEXT' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'Y',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'text',
					),
					'CUSTOM_CATALOG' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'moda',
					),
					'CUSTOM_CATALOG_3' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '0',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'turizm',
					),
					'CUSTOM_CATALOG_2' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'Y',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'food',
					),
					'VK_VIDEO' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '0',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '4',
						),
					),
					'RUTUBE' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '0',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '4',
						),
					),
					'GALLERY' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'Y',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '4',
							'LINES_COUNT' => '1',
							'ITEMS_TYPE' => 'ALBUM',
						),
					),
				),
				'ORDER' => 'BIG_BANNER_INDEX,CATALOG_SECTIONS,FAVORITE_ITEM,BRANDS,FLOAT_BANNERS,MIDDLE_ADV,CATALOG_TAB,STORIES,REVIEWS,SERVICES,SALE,CUSTOM_CATALOG_2,BLOG,LOOKBOOKS,LANDINGS,CUSTOM_CATALOG,BOTTOM_BANNERS,CUSTOM_CATALOG_3,COMPANY_TEXT,NEWS,TIZERS,YOUTUBE,VK,MAPS,CUSTOM_TEXT,VK_VIDEO,RUTUBE,GALLERY',
			),
			'TOP_MENU_FIXED' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'HEADER_FIXED' => array(
						'VALUE' => '1',
						'TOGGLE_OPTIONS' => array(
						),
					),
				),
			),
			'HEADER_TYPE' => array(
				'VALUE' => '1',
				'ADDITIONAL_OPTIONS' => array(
					'HEADER_NARROW' => 'Y',
					'HEADER_CATALOG' => 'COMBINED_BTN_BOTTOM',
					'TOP_BAR_COLOR' => 'TRANSPARENT',
					'BOTTOM_MENU_COLOR' => 'THEME',
				),
				'TOGGLE_OPTIONS' => array(
					'HEADER_TOGGLE_PHONE' => array(
						'VALUE' => 'Y',
						'ADDITIONAL_OPTIONS' => array(
							'HEADER_TOGGLE_CALLBACK' => 'Y',
						),
					),
					'HEADER_TOGGLE_SLOGAN' => 'Y',
					'HEADER_TOGGLE_THEME_SELECTOR' => 'Y',
				),
			),
			'MEGA_MENU_TYPE' => array(
				'VALUE' => '1',
				'DEPENDENT_PARAMS' => array(
					'REPLACE_TYPE' => 'REPLACE',
				),
			),
			'USE_BIG_MENU' => 'N',
			'SHOW_RIGHT_SIDE' => 'Y',
			'IMAGES_WIDE_MENU' => 'PICTURES',
			'IMAGES_WIDE_MENU_POSITION' => 'LEFT',
			'MAX_DEPTH_MENU' => '5',
			'CLICK_TO_SHOW_4DEPTH' => 'Y',
			'ORDER_VIEW' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'SHOW_BASKET_PRINT' => 'Y',
					'SHOW_SHARE_BASKET' => 'Y',
					'SHOW_DOWNLOAD_BASKET' => 'Y',
					'BASKET_FILE_DOWNLOAD_TEMPLATE' => 'pdf',
				),
			),
			'LIST_ELEMENTS_IMG_TYPE' => 'NORMAL',
			'GREY_BG_GOODS' => 'Y',
			'HIDE_NOT_AVAILABLE' => 'L',
			'HIDE_NOT_AVAILABLE_OFFERS' => 'N',
			'CATALOG_COMPARE' => 'Y',
			'SHOW_ONE_CLICK_BUY' => 'Y',
			'SHOW_FAVORITE' => 'Y',
			'USE_FAST_VIEW_PAGE_DETAIL' => 'fast_view_1',
			'SHOW_CATALOG_GALLERY_IN_LIST' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'MAX_GALLERY_ITEMS' => '4',
				),
			),
			'LEFT_BLOCK_CATALOG_ROOT' => 'N',
			'SECTIONS_TYPE_VIEW_CATALOG' => array(
				'VALUE' => 'sections_1',
				'ADDITIONAL_OPTIONS' => array(
					'SECTIONS_HIGH_ELEMENT' => 'Y',
					'SECTIONS_ELEMENTS_COUNT' => '5',
				),
			),
			'LEFT_BLOCK_CATALOG_SECTIONS' => 'Y',
			'SECTION_TYPE_VIEW_CATALOG' => array(
				'VALUE' => 'section_2',
				'ADDITIONAL_OPTIONS' => array(
					'SECTIONS_HIGH_ELEMENT' => 'Y',
					'SECTIONS_ELEMENTS_COUNT' => '5',
				),
			),
			'ELEMENTS_TABLE_TYPE_VIEW' => array(
				'VALUE' => 'catalog_table',
				'ADDITIONAL_OPTIONS' => array(
					'SECTION_ITEM_LIST_BORDERED' => 'Y',
					'SECTION_ITEM_LIST_IMG_CORNER' => 'N',
				),
			),
			'SHOW_TABLE_PROPS' => 'ROWS',
			'VIEW_LINKED_GOODS' => 'catalog_slider',
			'SHOW_SMARTFILTER' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'FILTER_VIEW' => 'COMPACT',
					'AJAX_FILTER' => 'Y',
				),
			),
			'CATALOG_PAGE_DETAIL' => 'element_1',
			'CATALOG_PAGE_DETAIL_GALLERY_VIEW' => 'SLIDER',
			'CATALOG_PAGE_DETAIL_GALLERY_SIZE' => 'normal',
			'CATALOG_PAGE_DETAIL_GALLERY_TYPE' => 'normal',
			'USE_DETAIL_TABS' => 'Y',
			'CATALOG_PAGE_DETAIL_SKU' => 'TYPE_1',
			'CALCULATE_DELIVERY' => 'Y',
			'SHOW_POPUP_PRICE' => 'Y',
			'LEFT_BLOCK_SERVICES_ROOT' => 'Y',
			'SECTIONS_TYPE_VIEW_SERVICES' => array(
				'VALUE' => 'sections_1',
				'ADDITIONAL_OPTIONS' => array(
					'SECTIONS_BORDERED_SERVICES' => 'Y',
					'SECTIONS_FON_SERVICES' => 'N',
					'SECTIONS_IMAGES_SERVICES' => 'PICTURES',
					'SECTIONS_ELEMENTS_COUNT_SERVICES' => '3',
				),
			),
			'LEFT_BLOCK_SERVICES_SECTIONS' => 'Y',
			'SECTION_TYPE_VIEW_SERVICES' => array(
				'VALUE' => 'section_1',
				'ADDITIONAL_OPTIONS' => array(
					'SECTION_BORDERED_SERVICES' => 'Y',
					'SECTION_FON_SERVICES' => 'N',
					'SECTION_IMAGES_SERVICES' => 'PICTURES',
					'SECTION_ELEMENTS_COUNT_SERVICES' => '3',
				),
			),
			'LEFT_BLOCK_SERVICES_DETAIL' => 'Y',
			'ELEMENTS_PAGE_SERVICES' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_BORDERED_SERVICES' => 'Y',
					'ELEMENTS_FON_SERVICES' => 'N',
					'ELEMENTS_IMAGES_SERVICES' => 'PICTURES',
					'ELEMENTS_COUNT_SERVICES' => '3',
				),
			),
			'USE_DETAIL_TABS_SERVICES' => 'Y',
			'PROJECT_PAGE_LEFT_BLOCK' => 'N',
			'SHOW_PROJECTS_MAP' => 'Y',
			'PROJECTS_SHOW_HEAD_BLOCK' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'SHOW_HEAD_BLOCK_TYPE_PROJECTS' => 'sections_mix',
				),
			),
			'PROJECTS_PAGE' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_COUNT_PROJECT' => '1',
				),
			),
			'PROJECT_DETAIL_LEFT_BLOCK' => 'N',
			'SHOW_PROJECTS_MAP_DETAIL' => 'Y',
			'USE_DETAIL_TABS_PROJECTS' => 'Y',
			'PAGE_CONTACTS' => '2',
			'CONTACTS_USE_FEEDBACK' => 'Y',
			'CONTACTS_USE_MAP' => 'Y',
			'CONTACTS_USE_TABS' => 'N',
			'LEFT_BLOCK_BLOG_DETAIL' => 'Y',
			'BLOG_PAGE' => 'list_elements_2',
			'NEWS_PAGE_LEFT_BLOCK' => 'N',
			'LEFT_BLOCK_NEWS_DETAIL' => 'Y',
			'NEWS_PAGE' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_COUNT_NEWS' => '3',
				),
			),
			'LANDINGS_PAGE' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_COUNT_LANDINGS' => '3',
				),
			),
			'SALE_PAGE' => array(
				'VALUE' => 'list_elements_2',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_COUNT_SALE' => '3',
				),
			),
			'LOOKBOOKS_PAGE' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_COUNT_LOOKBOOKS' => '2',
				),
			),
			'BRANDS_PAGE' => 'list_elements_with_group',
			'BRANDS_DETAIL_PAGE' => 'catalog',
			'DOCS_PAGE' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'DOCS_PAGE_BORDERED' => 'Y',
					'DOCS_PAGE_FON' => 'N',
				),
			),
			'VACANCY_PAGE' => 'N',
			'FOOTER_TYPE' => array(
				'VALUE' => '1',
				'ADDITIONAL_OPTIONS' => array(
					'FOOTER_COLOR' => 'GREY',
				),
				'TOGGLE_OPTIONS' => array(
					'FOOTER_TOGGLE_SUBSCRIBE' => 'Y',
					'FOOTER_TOGGLE_PHONE' => array(
						'VALUE' => 'Y',
						'ADDITIONAL_OPTIONS' => array(
						),
					),
					'FOOTER_TOGGLE_EMAIL' => 'Y',
					'FOOTER_TOGGLE_ADDRESS' => 'Y',
					'FOOTER_TOGGLE_SOCIAL' => 'Y',
					'FOOTER_TOGGLE_PAY_SYSTEMS' => 'Y',
					'FOOTER_TOGGLE_THEME_SELECTOR' => 'Y',
					'FOOTER_TOGGLE_DEVELOPER' => array(
						'VALUE' => 'Y',
						'ADDITIONAL_OPTIONS' => array(
							'FOOTER_TOGGLE_DEVELOPER_PARTNER' => 'Y',
						),
					),
					'FOOTER_TOGGLE_TEXT' => 'Y',
				),
			),
			'ADV_TOP_HEADER' => 'N',
			'ADV_TOP_UNDERHEADER' => 'N',
			'ADV_SIDE' => 'Y',
			'ADV_CONTENT_TOP' => 'N',
			'ADV_CONTENT_BOTTOM' => 'N',
			'ADV_FOOTER' => 'N',
			'HEADER_MOBILE_FIXED' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'HEADER_MOBILE_SHOW' => 'ALWAYS',
				),
			),
			'HEADER_MOBILE' => array(
				'VALUE' => '1',
				'TOGGLE_OPTIONS' => array(
					'HEADER_MOBILE_TOGGLE_BURGER' => 'Y',
					'HEADER_MOBILE_TOGGLE_PHONE' => array(
						'VALUE' => 'Y',
						'ADDITIONAL_OPTIONS' => array(
							'HEADER_MOBILE_TOGGLE_CALLBACK' => 'Y',
						),
					),
					'HEADER_MOBILE_TOGGLE_SEARCH' => 'Y',
				),
			),
			'HEADER_MOBILE_MENU' => array(
				'VALUE' => '1',
				'TOGGLE_OPTIONS' => array(
					'MOBILE_MENU_TOGGLE_PHONE' => array(
						'VALUE' => 'Y',
						'ADDITIONAL_OPTIONS' => array(
							'MOBILE_MENU_TOGGLE_CALLBACK' => 'Y',
						),
					),
					'MOBILE_MENU_TOGGLE_EMAIL' => 'Y',
					'MOBILE_MENU_TOGGLE_ADDRESS' => 'Y',
					'MOBILE_MENU_TOGGLE_SCHEDULE' => 'Y',
					'MOBILE_MENU_TOGGLE_SOCIAL' => 'Y',
					'MOBILE_MENU_TOGGLE_THEME_SELECTOR' => 'Y',
				),
			),
			'HEADER_MOBILE_MENU_OPEN' => '1',
			'BIGBANNER_MOBILE' => '3',
			'MOBILE_SCROLL_LIST_SECTIONS' => 'Y',
			'BOTTOM_ICONS_PANEL' => 'Y',
			'CABINET' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'PERSONAL_ONEFIO' => 'Y',
					'LOGIN_EQUAL_EMAIL' => 'Y',
				),
			),
		),
	),
	802 => array(
		'ID' => 802,
		'TITLE' => GetMessage('PRESET_802_TITLE'),
		'DESCRIPTION' => GetMessage('PRESET_802_DESCRIPTION'),
		'PREVIEW_PICTURE' => '/bitrix/images/aspro.premier/themes/preset_802_preview.jpg',
		'DETAIL_PICTURE' => '/bitrix/images/aspro.premier/themes/preset_802_detail.jpg',
		'BANNER_INDEX' => '5',
		'OPTIONS' => array(
			'THEME_VIEW_COLOR' => 'LIGHT',
			'BASE_COLOR' => '7',
			'BASE_COLOR_CUSTOM' => 'fbef85',
			'USE_MORE_COLOR' => 'N',
			'BTN_COLOR' => 'LIGHT',
			'PAGE_WIDTH' => '1464px',
			'FONT_STYLE' => '2',
			'TITLE_FONT' => 'N',
			'SELF_HOSTED_FONTS' => 'Y',
			'BUTTON_BORDER_RADIUS' => '6px',
			'STICKER_BORDER_RADIUS' => '4px',
			'OUTER_BORDER_RADIUS' => '12px',
			'IMAGE_BORDER_RADIUS' => '8px',
			'ITEMS_GAP' => '12px',
			'SIDE_MENU' => 'LEFT',
			'FONT_TITLE_WEIGHT' => '500',
			'STICKY_SIDEBAR' => 'Y',
			'SHOW_LICENCE' => 'Y',
			'SHOW_OFFER' => 'Y',
			'INDEX_TYPE' => array(
				'VALUE' => 'index1',
				'SUB_PARAMS' => array(
					'BIG_BANNER_INDEX' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'Y',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_3',
						'ADDITIONAL_OPTIONS' => array(
							'WIDE_TEXT' => 'Y',
							'NARROW_BANNER' => 'N',
							'NO_OFFSET_BANNER' => 'Y',
							'HEIGHT_BANNER' => 'HIGH',
						),
					),
					'TIZERS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'Y',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'N',
							'FON' => 'N',
							'IMAGES_POSITION' => 'TOP',
							'ELEMENTS_COUNT' => '4',
							'LINES_COUNT' => '1',
						),
					),
					'CATALOG_SECTIONS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'N',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_4',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'N',
							'IMAGE_ON_FON' => 'Y',
							'IMAGES' => 'PICTURES',
							'ELEMENTS_COUNT' => '4',
							'LINES_COUNT' => '2',
						),
					),
					'CATALOG_TAB' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'Y',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'SHOW_TABS' => 'Y',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'N',
							'IMG_CORNER' => 'N',
							'ELEMENTS_COUNT' => '5',
							'LINES_COUNT' => '2',
						),
					),
					'FAVORITE_ITEM' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '40',
								'BOTTOM_OFFSET' => '0',
								'SHOW_TITLE' => 'N',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
					),
					'YOUTUBE' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '4',
						),
					),
					'MIDDLE_ADV' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '0',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'WIDE' => 'N',
							'ITEMS_OFFSET' => 'Y',
							'ELEMENTS_COUNT' => '2',
							'LINES_COUNT' => '1',
							'TEXT_POSITION' => 'CENTER',
						),
					),
					'FLOAT_BANNERS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_2',
						'ADDITIONAL_OPTIONS' => array(
							'WIDE' => 'N',
							'ITEMS_OFFSET' => 'Y',
							'ELEMENTS_COUNT' => '2',
							'LINES_COUNT' => '1',
						),
					),
					'LANDINGS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_2',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '3',
							'LINES_COUNT' => 'SHOW_MORE',
						),
					),
					'LOOKBOOKS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'Y',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'SHOW_TABS' => 'Y',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_2',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '2',
							'LINES_COUNT' => 'SHOW_MORE',
						),
					),
					'SALE' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'Y',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_2',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '2',
							'LINES_COUNT' => '1',
						),
					),
					'BOTTOM_BANNERS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '0',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_3',
						'ADDITIONAL_OPTIONS' => array(
							'WIDE' => 'N',
							'ITEMS_OFFSET' => 'Y',
							'LINES_COUNT' => '1',
						),
					),
					'BLOG' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_2',
						'ADDITIONAL_OPTIONS' => array(
							'LINES_COUNT' => '1',
						),
					),
					'NEWS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_2',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'Y',
							'FON' => 'N',
							'ELEMENTS_COUNT' => '3',
							'LINES_COUNT' => '1',
						),
					),
					'COMPANY_TEXT' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_2',
						'ADDITIONAL_OPTIONS' => array(
							'IMAGE' => 'Y',
							'IS_CENTERED' => 'N',
						),
					),
					'BRANDS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'Y',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'N',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_3',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'N',
							'FON' => 'N',
							'ELEMENTS_COUNT' => '5',
							'LINES_COUNT' => '1',
						),
					),
					'VK' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'Y',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'Y',
							'FON' => 'N',
							'ELEMENTS_COUNT' => '4',
						),
					),
					'SERVICES' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'Y',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'Y',
							'FON' => 'N',
							'IMAGES' => 'PICTURES',
							'ELEMENTS_COUNT' => '4',
							'LINES_COUNT' => '1',
						),
					),
					'MAPS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_2',
						'ADDITIONAL_OPTIONS' => array(
							'WIDE' => 'N',
							'OFFSET' => 'N',
						),
					),
					'STORIES' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'Y',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'CENTERED',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
					),
					'REVIEWS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'Y',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '0',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'N',
							'FON' => 'N',
						),
					),
					'CUSTOM_TEXT' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'Y',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'text',
					),
					'CUSTOM_CATALOG' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '0',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'moda',
					),
					'CUSTOM_CATALOG_3' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'turizm',
					),
					'CUSTOM_CATALOG_2' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'Y',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'food',
					),
					'VK_VIDEO' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '0',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '4',
						),
					),
					'RUTUBE' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '0',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '4',
						),
					),
					'GALLERY' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'Y',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '4',
							'LINES_COUNT' => '1',
							'ITEMS_TYPE' => 'ALBUM',
						),
					),
				),
				'ORDER' => 'BIG_BANNER_INDEX,TIZERS,FAVORITE_ITEM,CATALOG_SECTIONS,MIDDLE_ADV,CATALOG_TAB,BRANDS,STORIES,REVIEWS,SERVICES,SALE,CUSTOM_CATALOG_3,CUSTOM_CATALOG_2,BLOG,LOOKBOOKS,LANDINGS,CUSTOM_CATALOG,BOTTOM_BANNERS,FLOAT_BANNERS,COMPANY_TEXT,NEWS,YOUTUBE,VK,MAPS,CUSTOM_TEXT,VK_VIDEO,RUTUBE,GALLERY',
			),
			'TOP_MENU_FIXED' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'HEADER_FIXED' => array(
						'VALUE' => '1',
						'TOGGLE_OPTIONS' => array(
						),
					),
				),
			),
			'HEADER_TYPE' => array(
				'VALUE' => '1',
				'ADDITIONAL_OPTIONS' => array(
					'HEADER_NARROW' => 'N',
					'HEADER_CATALOG' => 'BTN_MIDDLE',
					'TOP_BAR_COLOR' => 'TRANSPARENT',
					'BOTTOM_MENU_COLOR' => 'TRANSPARENT',
				),
				'TOGGLE_OPTIONS' => array(
					'HEADER_TOGGLE_PHONE' => array(
						'VALUE' => 'Y',
						'ADDITIONAL_OPTIONS' => array(
							'HEADER_TOGGLE_CALLBACK' => 'Y',
						),
					),
					'HEADER_TOGGLE_SLOGAN' => 'Y',
					'HEADER_TOGGLE_THEME_SELECTOR' => 'Y',
				),
			),
			'MEGA_MENU_TYPE' => array(
				'VALUE' => '1',
				'DEPENDENT_PARAMS' => array(
					'REPLACE_TYPE' => 'REPLACE',
				),
			),
			'USE_BIG_MENU' => 'N',
			'SHOW_RIGHT_SIDE' => 'Y',
			'IMAGES_WIDE_MENU' => 'PICTURES',
			'IMAGES_WIDE_MENU_POSITION' => 'LEFT',
			'MAX_DEPTH_MENU' => '5',
			'CLICK_TO_SHOW_4DEPTH' => 'Y',
			'ORDER_VIEW' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'SHOW_BASKET_PRINT' => 'Y',
					'SHOW_SHARE_BASKET' => 'Y',
					'SHOW_DOWNLOAD_BASKET' => 'Y',
					'BASKET_FILE_DOWNLOAD_TEMPLATE' => 'pdf',
				),
			),
			'LIST_ELEMENTS_IMG_TYPE' => 'NORMAL',
			'GREY_BG_GOODS' => 'N',
			'HIDE_NOT_AVAILABLE' => 'L',
			'HIDE_NOT_AVAILABLE_OFFERS' => 'N',
			'CATALOG_COMPARE' => 'Y',
			'SHOW_ONE_CLICK_BUY' => 'Y',
			'SHOW_FAVORITE' => 'Y',
			'USE_FAST_VIEW_PAGE_DETAIL' => 'fast_view_1',
			'SHOW_CATALOG_GALLERY_IN_LIST' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'MAX_GALLERY_ITEMS' => '4',
				),
			),
			'LEFT_BLOCK_CATALOG_ROOT' => 'N',
			'SECTIONS_TYPE_VIEW_CATALOG' => array(
				'VALUE' => 'sections_1',
				'ADDITIONAL_OPTIONS' => array(
					'SECTIONS_HIGH_ELEMENT' => 'Y',
					'SECTIONS_ELEMENTS_COUNT' => '5',
				),
			),
			'LEFT_BLOCK_CATALOG_SECTIONS' => 'N',
			'SECTION_TYPE_VIEW_CATALOG' => array(
				'VALUE' => 'section_2',
				'ADDITIONAL_OPTIONS' => array(
					'SECTIONS_HIGH_ELEMENT' => 'Y',
					'SECTIONS_ELEMENTS_COUNT' => '5',
				),
			),
			'ELEMENTS_TABLE_TYPE_VIEW' => array(
				'VALUE' => 'catalog_table',
				'ADDITIONAL_OPTIONS' => array(
					'SECTION_ITEM_LIST_BORDERED' => 'Y',
					'SECTION_ITEM_LIST_IMG_CORNER' => 'N',
				),
			),
			'SHOW_TABLE_PROPS' => 'ROWS',
			'VIEW_LINKED_GOODS' => 'catalog_slider',
			'SHOW_SMARTFILTER' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'FILTER_VIEW' => 'COMPACT',
					'AJAX_FILTER' => 'Y',
				),
			),
			'CATALOG_PAGE_DETAIL' => 'element_1',
			'CATALOG_PAGE_DETAIL_GALLERY_VIEW' => 'SLIDER',
			'CATALOG_PAGE_DETAIL_GALLERY_SIZE' => 'normal',
			'CATALOG_PAGE_DETAIL_GALLERY_TYPE' => 'normal',
			'USE_DETAIL_TABS' => 'Y',
			'CATALOG_PAGE_DETAIL_SKU' => 'TYPE_1',
			'CALCULATE_DELIVERY' => 'Y',
			'SHOW_POPUP_PRICE' => 'Y',
			'LEFT_BLOCK_SERVICES_ROOT' => 'Y',
			'SECTIONS_TYPE_VIEW_SERVICES' => array(
				'VALUE' => 'sections_1',
				'ADDITIONAL_OPTIONS' => array(
					'SECTIONS_BORDERED_SERVICES' => 'Y',
					'SECTIONS_FON_SERVICES' => 'N',
					'SECTIONS_IMAGES_SERVICES' => 'PICTURES',
					'SECTIONS_ELEMENTS_COUNT_SERVICES' => '3',
				),
			),
			'LEFT_BLOCK_SERVICES_SECTIONS' => 'Y',
			'SECTION_TYPE_VIEW_SERVICES' => array(
				'VALUE' => 'section_1',
				'ADDITIONAL_OPTIONS' => array(
					'SECTION_BORDERED_SERVICES' => 'Y',
					'SECTION_FON_SERVICES' => 'N',
					'SECTION_IMAGES_SERVICES' => 'PICTURES',
					'SECTION_ELEMENTS_COUNT_SERVICES' => '3',
				),
			),
			'LEFT_BLOCK_SERVICES_DETAIL' => 'Y',
			'ELEMENTS_PAGE_SERVICES' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_BORDERED_SERVICES' => 'Y',
					'ELEMENTS_FON_SERVICES' => 'N',
					'ELEMENTS_IMAGES_SERVICES' => 'PICTURES',
					'ELEMENTS_COUNT_SERVICES' => '3',
				),
			),
			'USE_DETAIL_TABS_SERVICES' => 'Y',
			'PROJECT_PAGE_LEFT_BLOCK' => 'N',
			'SHOW_PROJECTS_MAP' => 'Y',
			'PROJECTS_SHOW_HEAD_BLOCK' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'SHOW_HEAD_BLOCK_TYPE_PROJECTS' => 'sections_mix',
				),
			),
			'PROJECTS_PAGE' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_COUNT_PROJECT' => '1',
				),
			),
			'PROJECT_DETAIL_LEFT_BLOCK' => 'N',
			'SHOW_PROJECTS_MAP_DETAIL' => 'Y',
			'USE_DETAIL_TABS_PROJECTS' => 'Y',
			'PAGE_CONTACTS' => '2',
			'CONTACTS_USE_FEEDBACK' => 'Y',
			'CONTACTS_USE_MAP' => 'Y',
			'CONTACTS_USE_TABS' => 'N',
			'LEFT_BLOCK_BLOG_DETAIL' => 'Y',
			'BLOG_PAGE' => 'list_elements_2',
			'NEWS_PAGE_LEFT_BLOCK' => 'N',
			'LEFT_BLOCK_NEWS_DETAIL' => 'Y',
			'NEWS_PAGE' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_COUNT_NEWS' => '3',
				),
			),
			'LANDINGS_PAGE' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_COUNT_LANDINGS' => '3',
				),
			),
			'SALE_PAGE' => array(
				'VALUE' => 'list_elements_2',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_COUNT_SALE' => '3',
				),
			),
			'LOOKBOOKS_PAGE' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_COUNT_LOOKBOOKS' => '2',
				),
			),
			'BRANDS_PAGE' => 'list_elements_with_group',
			'BRANDS_DETAIL_PAGE' => 'catalog',
			'DOCS_PAGE' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'DOCS_PAGE_BORDERED' => 'Y',
					'DOCS_PAGE_FON' => 'N',
				),
			),
			'VACANCY_PAGE' => 'N',
			'FOOTER_TYPE' => array(
				'VALUE' => '1',
				'ADDITIONAL_OPTIONS' => array(
					'FOOTER_COLOR' => 'GREY',
				),
				'TOGGLE_OPTIONS' => array(
					'FOOTER_TOGGLE_SUBSCRIBE' => 'Y',
					'FOOTER_TOGGLE_PHONE' => array(
						'VALUE' => 'Y',
						'ADDITIONAL_OPTIONS' => array(
						),
					),
					'FOOTER_TOGGLE_EMAIL' => 'Y',
					'FOOTER_TOGGLE_ADDRESS' => 'Y',
					'FOOTER_TOGGLE_SOCIAL' => 'Y',
					'FOOTER_TOGGLE_PAY_SYSTEMS' => 'Y',
					'FOOTER_TOGGLE_THEME_SELECTOR' => 'Y',
					'FOOTER_TOGGLE_DEVELOPER' => array(
						'VALUE' => 'Y',
						'ADDITIONAL_OPTIONS' => array(
							'FOOTER_TOGGLE_DEVELOPER_PARTNER' => 'Y',
						),
					),
					'FOOTER_TOGGLE_TEXT' => 'Y',
				),
			),
			'ADV_TOP_HEADER' => 'N',
			'ADV_TOP_UNDERHEADER' => 'N',
			'ADV_SIDE' => 'Y',
			'ADV_CONTENT_TOP' => 'N',
			'ADV_CONTENT_BOTTOM' => 'N',
			'ADV_FOOTER' => 'N',
			'HEADER_MOBILE_FIXED' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'HEADER_MOBILE_SHOW' => 'ALWAYS',
				),
			),
			'HEADER_MOBILE' => array(
				'VALUE' => '1',
				'TOGGLE_OPTIONS' => array(
					'HEADER_MOBILE_TOGGLE_BURGER' => 'Y',
					'HEADER_MOBILE_TOGGLE_PHONE' => array(
						'VALUE' => 'Y',
						'ADDITIONAL_OPTIONS' => array(
							'HEADER_MOBILE_TOGGLE_CALLBACK' => 'Y',
						),
					),
					'HEADER_MOBILE_TOGGLE_SEARCH' => 'Y',
				),
			),
			'HEADER_MOBILE_MENU' => array(
				'VALUE' => '1',
				'TOGGLE_OPTIONS' => array(
					'MOBILE_MENU_TOGGLE_PHONE' => array(
						'VALUE' => 'Y',
						'ADDITIONAL_OPTIONS' => array(
							'MOBILE_MENU_TOGGLE_CALLBACK' => 'Y',
						),
					),
					'MOBILE_MENU_TOGGLE_EMAIL' => 'Y',
					'MOBILE_MENU_TOGGLE_ADDRESS' => 'Y',
					'MOBILE_MENU_TOGGLE_SCHEDULE' => 'Y',
					'MOBILE_MENU_TOGGLE_SOCIAL' => 'Y',
					'MOBILE_MENU_TOGGLE_THEME_SELECTOR' => 'Y',
				),
			),
			'HEADER_MOBILE_MENU_OPEN' => '1',
			'BIGBANNER_MOBILE' => '3',
			'MOBILE_SCROLL_LIST_SECTIONS' => 'Y',
			'BOTTOM_ICONS_PANEL' => 'Y',
			'CABINET' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'PERSONAL_ONEFIO' => 'Y',
					'LOGIN_EQUAL_EMAIL' => 'Y',
				),
			),
		),
	),
	944 => array(
		'ID' => 944,
		'TITLE' => GetMessage('PRESET_944_TITLE'),
		'DESCRIPTION' => GetMessage('PRESET_944_DESCRIPTION'),
		'PREVIEW_PICTURE' => '/bitrix/images/aspro.premier/themes/preset_944_preview.jpg',
		'DETAIL_PICTURE' => '/bitrix/images/aspro.premier/themes/preset_944_detail.jpg',
		'BANNER_INDEX' => '4',
		'OPTIONS' => array(
			'THEME_VIEW_COLOR' => 'LIGHT',
			'BASE_COLOR' => 'CUSTOM',
			'BASE_COLOR_CUSTOM' => '4d8aea',
			'USE_MORE_COLOR' => 'N',
			'BTN_COLOR' => 'LIGHT',
			'PAGE_WIDTH' => '1464px',
			'FONT_STYLE' => '5',
			'TITLE_FONT' => 'N',
			'SELF_HOSTED_FONTS' => 'Y',
			'BUTTON_BORDER_RADIUS' => '6px',
			'STICKER_BORDER_RADIUS' => '4px',
			'OUTER_BORDER_RADIUS' => '12px',
			'IMAGE_BORDER_RADIUS' => '8px',
			'ITEMS_GAP' => '16px',
			'SIDE_MENU' => 'LEFT',
			'FONT_TITLE_WEIGHT' => '600',
			'STICKY_SIDEBAR' => 'Y',
			'SHOW_LICENCE' => 'Y',
			'SHOW_OFFER' => 'Y',
			'INDEX_TYPE' => array(
				'VALUE' => 'index1',
				'SUB_PARAMS' => array(
					'BIG_BANNER_INDEX' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_2',
						'ADDITIONAL_OPTIONS' => array(
							'WIDE_TEXT' => 'Y',
							'CONTENT_NARROW' => 'Y',
							'NARROW_BANNER' => 'Y',
							'NO_OFFSET_BANNER' => 'N',
							'HEIGHT_BANNER' => 'NORMAL',
						),
					),
					'TIZERS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'Y',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '12',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_3',
						'ADDITIONAL_OPTIONS' => array(
							'TEXT_POSITION' => 'BG',
							'ELEMENTS_COUNT' => '4',
							'LINES_COUNT' => '1',
						),
					),
					'CATALOG_SECTIONS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '40',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'N',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_4',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'Y',
							'IMAGE_ON_FON' => 'N',
							'IMAGES' => 'PICTURES',
							'ELEMENTS_COUNT' => '6',
							'LINES_COUNT' => '2',
						),
					),
					'CATALOG_TAB' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'SHOW_TABS' => 'Y',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'N',
							'IMG_CORNER' => 'N',
							'ELEMENTS_COUNT' => '5',
							'LINES_COUNT' => '2',
						),
					),
					'FAVORITE_ITEM' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '0',
								'SHOW_TITLE' => 'N',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
					),
					'YOUTUBE' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '4',
						),
					),
					'MIDDLE_ADV' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_3',
						'ADDITIONAL_OPTIONS' => array(
							'WIDE' => 'N',
							'ITEMS_OFFSET' => 'Y',
							'LINES_COUNT' => '2',
							'TEXT_POSITION' => 'LEFT',
						),
					),
					'FLOAT_BANNERS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_2',
						'ADDITIONAL_OPTIONS' => array(
							'WIDE' => 'N',
							'ITEMS_OFFSET' => 'Y',
							'ELEMENTS_COUNT' => '2',
							'LINES_COUNT' => '2',
						),
					),
					'LANDINGS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'Y',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_2',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '3',
							'LINES_COUNT' => 'SHOW_MORE',
						),
					),
					'LOOKBOOKS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'SHOW_TABS' => 'Y',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
					),
					'SALE' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_3',
						'ADDITIONAL_OPTIONS' => array(
							'LINES_COUNT' => '1',
						),
					),
					'BOTTOM_BANNERS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '12',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_3',
						'ADDITIONAL_OPTIONS' => array(
							'WIDE' => 'N',
							'ITEMS_OFFSET' => 'Y',
							'LINES_COUNT' => '1',
						),
					),
					'BLOG' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'Y',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_2',
						'ADDITIONAL_OPTIONS' => array(
							'LINES_COUNT' => '1',
						),
					),
					'NEWS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'Y',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '4',
							'LINES_COUNT' => 'SHOW_MORE',
						),
					),
					'COMPANY_TEXT' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'Y',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'IMAGE' => 'Y',
							'BORDERED' => 'N',
							'IMAGE_POSITION' => 'RIGHT',
						),
					),
					'BRANDS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_3',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'Y',
							'FON' => 'N',
							'ELEMENTS_COUNT' => '5',
							'LINES_COUNT' => '1',
						),
					),
					'VK' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'Y',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'Y',
							'FON' => 'N',
							'ELEMENTS_COUNT' => '4',
						),
					),
					'SERVICES' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'Y',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'Y',
							'FON' => 'N',
							'IMAGES' => 'PICTURES',
							'ELEMENTS_COUNT' => '4',
							'LINES_COUNT' => '1',
						),
					),
					'MAPS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_2',
						'ADDITIONAL_OPTIONS' => array(
							'WIDE' => 'N',
							'OFFSET' => 'N',
						),
					),
					'STORIES' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'Y',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'CENTERED',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
					),
					'REVIEWS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'Y',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'Y',
							'FON' => 'N',
						),
					),
					'CUSTOM_TEXT' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'Y',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'text',
					),
					'CUSTOM_CATALOG' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '0',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'moda',
					),
					'CUSTOM_CATALOG_3' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '0',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'turizm',
					),
					'CUSTOM_CATALOG_2' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'Y',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'food',
					),
					'VK_VIDEO' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '0',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '4',
						),
					),
					'RUTUBE' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '0',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '4',
						),
					),
					'GALLERY' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'Y',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '4',
							'LINES_COUNT' => '1',
							'ITEMS_TYPE' => 'ALBUM',
						),
					),
				),
				'ORDER' => 'BIG_BANNER_INDEX,CATALOG_SECTIONS,BOTTOM_BANNERS,CATALOG_TAB,MIDDLE_ADV,LOOKBOOKS,FLOAT_BANNERS,SALE,BRANDS,FAVORITE_ITEM,STORIES,REVIEWS,CUSTOM_CATALOG_2,SERVICES,BLOG,LANDINGS,NEWS,CUSTOM_CATALOG,CUSTOM_CATALOG_3,COMPANY_TEXT,TIZERS,YOUTUBE,VK,MAPS,CUSTOM_TEXT,VK_VIDEO,RUTUBE,GALLERY',
			),
			'TOP_MENU_FIXED' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'HEADER_FIXED' => array(
						'VALUE' => '1',
						'TOGGLE_OPTIONS' => array(
						),
					),
				),
			),
			'HEADER_TYPE' => array(
				'VALUE' => '1',
				'ADDITIONAL_OPTIONS' => array(
					'HEADER_NARROW' => 'Y',
					'HEADER_CATALOG' => 'COMBINED_BTN_BOTTOM',
					'TOP_BAR_COLOR' => 'TRANSPARENT',
					'BOTTOM_MENU_COLOR' => 'TRANSPARENT',
				),
				'TOGGLE_OPTIONS' => array(
					'HEADER_TOGGLE_PHONE' => array(
						'VALUE' => 'Y',
						'ADDITIONAL_OPTIONS' => array(
							'HEADER_TOGGLE_CALLBACK' => 'Y',
						),
					),
					'HEADER_TOGGLE_SLOGAN' => 'Y',
					'HEADER_TOGGLE_THEME_SELECTOR' => 'Y',
				),
			),
			'MEGA_MENU_TYPE' => array(
				'VALUE' => '1',
				'DEPENDENT_PARAMS' => array(
					'REPLACE_TYPE' => 'REPLACE',
				),
			),
			'USE_BIG_MENU' => 'N',
			'SHOW_RIGHT_SIDE' => 'Y',
			'IMAGES_WIDE_MENU' => 'PICTURES',
			'IMAGES_WIDE_MENU_POSITION' => 'LEFT',
			'MAX_DEPTH_MENU' => '5',
			'CLICK_TO_SHOW_4DEPTH' => 'Y',
			'ORDER_VIEW' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'SHOW_BASKET_PRINT' => 'Y',
					'SHOW_SHARE_BASKET' => 'Y',
					'SHOW_DOWNLOAD_BASKET' => 'Y',
					'BASKET_FILE_DOWNLOAD_TEMPLATE' => 'pdf',
				),
			),
			'LIST_ELEMENTS_IMG_TYPE' => 'NORMAL',
			'GREY_BG_GOODS' => 'N',
			'HIDE_NOT_AVAILABLE' => 'L',
			'HIDE_NOT_AVAILABLE_OFFERS' => 'N',
			'CATALOG_COMPARE' => 'Y',
			'SHOW_ONE_CLICK_BUY' => 'Y',
			'SHOW_FAVORITE' => 'Y',
			'USE_FAST_VIEW_PAGE_DETAIL' => 'fast_view_1',
			'SHOW_CATALOG_GALLERY_IN_LIST' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'MAX_GALLERY_ITEMS' => '4',
				),
			),
			'LEFT_BLOCK_CATALOG_ROOT' => 'N',
			'SECTIONS_TYPE_VIEW_CATALOG' => array(
				'VALUE' => 'sections_1',
				'ADDITIONAL_OPTIONS' => array(
					'SECTIONS_HIGH_ELEMENT' => 'Y',
					'SECTIONS_ELEMENTS_COUNT' => '5',
				),
			),
			'LEFT_BLOCK_CATALOG_SECTIONS' => 'Y',
			'SECTION_TYPE_VIEW_CATALOG' => array(
				'VALUE' => 'section_2',
				'ADDITIONAL_OPTIONS' => array(
					'SECTIONS_HIGH_ELEMENT' => 'Y',
					'SECTIONS_ELEMENTS_COUNT' => '5',
				),
			),
			'ELEMENTS_TABLE_TYPE_VIEW' => array(
				'VALUE' => 'catalog_table',
				'ADDITIONAL_OPTIONS' => array(
					'SECTION_ITEM_LIST_BORDERED' => 'Y',
					'SECTION_ITEM_LIST_IMG_CORNER' => 'N',
				),
			),
			'SHOW_TABLE_PROPS' => 'ROWS',
			'VIEW_LINKED_GOODS' => 'catalog_slider',
			'SHOW_SMARTFILTER' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'FILTER_VIEW' => 'COMPACT',
					'AJAX_FILTER' => 'Y',
				),
			),
			'CATALOG_PAGE_DETAIL' => 'element_1',
			'CATALOG_PAGE_DETAIL_GALLERY_VIEW' => 'SLIDER',
			'CATALOG_PAGE_DETAIL_GALLERY_SIZE' => 'medium',
			'CATALOG_PAGE_DETAIL_GALLERY_TYPE' => 'normal',
			'USE_DETAIL_TABS' => 'Y',
			'CATALOG_PAGE_DETAIL_SKU' => 'TYPE_1',
			'CALCULATE_DELIVERY' => 'Y',
			'SHOW_POPUP_PRICE' => 'Y',
			'LEFT_BLOCK_SERVICES_ROOT' => 'Y',
			'SECTIONS_TYPE_VIEW_SERVICES' => array(
				'VALUE' => 'sections_1',
				'ADDITIONAL_OPTIONS' => array(
					'SECTIONS_BORDERED_SERVICES' => 'Y',
					'SECTIONS_FON_SERVICES' => 'N',
					'SECTIONS_IMAGES_SERVICES' => 'PICTURES',
					'SECTIONS_ELEMENTS_COUNT_SERVICES' => '3',
				),
			),
			'LEFT_BLOCK_SERVICES_SECTIONS' => 'Y',
			'SECTION_TYPE_VIEW_SERVICES' => array(
				'VALUE' => 'section_1',
				'ADDITIONAL_OPTIONS' => array(
					'SECTION_BORDERED_SERVICES' => 'Y',
					'SECTION_FON_SERVICES' => 'N',
					'SECTION_IMAGES_SERVICES' => 'PICTURES',
					'SECTION_ELEMENTS_COUNT_SERVICES' => '3',
				),
			),
			'LEFT_BLOCK_SERVICES_DETAIL' => 'Y',
			'ELEMENTS_PAGE_SERVICES' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_BORDERED_SERVICES' => 'Y',
					'ELEMENTS_FON_SERVICES' => 'N',
					'ELEMENTS_IMAGES_SERVICES' => 'PICTURES',
					'ELEMENTS_COUNT_SERVICES' => '3',
				),
			),
			'USE_DETAIL_TABS_SERVICES' => 'Y',
			'PROJECT_PAGE_LEFT_BLOCK' => 'N',
			'SHOW_PROJECTS_MAP' => 'Y',
			'PROJECTS_SHOW_HEAD_BLOCK' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'SHOW_HEAD_BLOCK_TYPE_PROJECTS' => 'sections_mix',
				),
			),
			'PROJECTS_PAGE' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_COUNT_PROJECT' => '1',
				),
			),
			'PROJECT_DETAIL_LEFT_BLOCK' => 'N',
			'SHOW_PROJECTS_MAP_DETAIL' => 'Y',
			'USE_DETAIL_TABS_PROJECTS' => 'Y',
			'PAGE_CONTACTS' => '2',
			'CONTACTS_USE_FEEDBACK' => 'Y',
			'CONTACTS_USE_MAP' => 'Y',
			'CONTACTS_USE_TABS' => 'N',
			'LEFT_BLOCK_BLOG_DETAIL' => 'Y',
			'BLOG_PAGE' => 'list_elements_2',
			'NEWS_PAGE_LEFT_BLOCK' => 'N',
			'LEFT_BLOCK_NEWS_DETAIL' => 'Y',
			'NEWS_PAGE' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_COUNT_NEWS' => '3',
				),
			),
			'LANDINGS_PAGE' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_COUNT_LANDINGS' => '3',
				),
			),
			'SALE_PAGE' => array(
				'VALUE' => 'list_elements_2',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_COUNT_SALE' => '3',
				),
			),
			'LOOKBOOKS_PAGE' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_COUNT_LOOKBOOKS' => '2',
				),
			),
			'BRANDS_PAGE' => 'list_elements_with_group',
			'BRANDS_DETAIL_PAGE' => 'catalog',
			'DOCS_PAGE' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'DOCS_PAGE_BORDERED' => 'Y',
					'DOCS_PAGE_FON' => 'N',
				),
			),
			'VACANCY_PAGE' => 'N',
			'FOOTER_TYPE' => array(
				'VALUE' => '2',
				'ADDITIONAL_OPTIONS' => array(
					'FOOTER_COLOR' => 'DARK',
				),
				'TOGGLE_OPTIONS' => array(
					'FOOTER_TOGGLE_SUBSCRIBE' => 'Y',
					'FOOTER_TOGGLE_PHONE' => array(
						'VALUE' => 'Y',
						'ADDITIONAL_OPTIONS' => array(
						),
					),
					'FOOTER_TOGGLE_EMAIL' => 'Y',
					'FOOTER_TOGGLE_ADDRESS' => 'Y',
					'FOOTER_TOGGLE_SOCIAL' => 'Y',
					'FOOTER_TOGGLE_PAY_SYSTEMS' => 'Y',
					'FOOTER_TOGGLE_THEME_SELECTOR' => 'Y',
					'FOOTER_TOGGLE_DEVELOPER' => array(
						'VALUE' => 'Y',
						'ADDITIONAL_OPTIONS' => array(
							'FOOTER_TOGGLE_DEVELOPER_PARTNER' => 'Y',
						),
					),
					'FOOTER_TOGGLE_TEXT' => 'Y',
				),
			),
			'ADV_TOP_HEADER' => 'N',
			'ADV_TOP_UNDERHEADER' => 'N',
			'ADV_SIDE' => 'Y',
			'ADV_CONTENT_TOP' => 'N',
			'ADV_CONTENT_BOTTOM' => 'N',
			'ADV_FOOTER' => 'N',
			'HEADER_MOBILE_FIXED' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'HEADER_MOBILE_SHOW' => 'ALWAYS',
				),
			),
			'HEADER_MOBILE' => array(
				'VALUE' => '1',
				'TOGGLE_OPTIONS' => array(
					'HEADER_MOBILE_TOGGLE_BURGER' => 'Y',
					'HEADER_MOBILE_TOGGLE_PHONE' => array(
						'VALUE' => 'Y',
						'ADDITIONAL_OPTIONS' => array(
							'HEADER_MOBILE_TOGGLE_CALLBACK' => 'Y',
						),
					),
					'HEADER_MOBILE_TOGGLE_SEARCH' => 'Y',
				),
			),
			'HEADER_MOBILE_MENU' => array(
				'VALUE' => '1',
				'TOGGLE_OPTIONS' => array(
					'MOBILE_MENU_TOGGLE_PHONE' => array(
						'VALUE' => 'Y',
						'ADDITIONAL_OPTIONS' => array(
							'MOBILE_MENU_TOGGLE_CALLBACK' => 'Y',
						),
					),
					'MOBILE_MENU_TOGGLE_EMAIL' => 'Y',
					'MOBILE_MENU_TOGGLE_ADDRESS' => 'Y',
					'MOBILE_MENU_TOGGLE_SCHEDULE' => 'Y',
					'MOBILE_MENU_TOGGLE_SOCIAL' => 'Y',
					'MOBILE_MENU_TOGGLE_THEME_SELECTOR' => 'Y',
				),
			),
			'HEADER_MOBILE_MENU_OPEN' => '1',
			'BIGBANNER_MOBILE' => '3',
			'MOBILE_SCROLL_LIST_SECTIONS' => 'Y',
			'BOTTOM_ICONS_PANEL' => 'Y',
			'CABINET' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'PERSONAL_ONEFIO' => 'Y',
					'LOGIN_EQUAL_EMAIL' => 'Y',
				),
			),
		),
	),
	654 => array(
		'ID' => 654,
		'TITLE' => GetMessage('PRESET_654_TITLE'),
		'DESCRIPTION' => GetMessage('PRESET_654_DESCRIPTION'),
		'PREVIEW_PICTURE' => '/bitrix/images/aspro.premier/themes/preset_654_preview.jpg',
		'DETAIL_PICTURE' => '/bitrix/images/aspro.premier/themes/preset_654_detail.jpg',
		'BANNER_INDEX' => '',
		'OPTIONS' => array(
			'THEME_VIEW_COLOR' => 'LIGHT',
			'BASE_COLOR' => '3',
			'BASE_COLOR_CUSTOM' => '4d8aea',
			'USE_MORE_COLOR' => 'N',
			'BTN_COLOR' => 'LIGHT',
			'PAGE_WIDTH' => '1464px',
			'FONT_STYLE' => '2',
			'TITLE_FONT' => 'N',
			'SELF_HOSTED_FONTS' => 'Y',
			'BUTTON_BORDER_RADIUS' => '6px',
			'STICKER_BORDER_RADIUS' => '4px',
			'OUTER_BORDER_RADIUS' => '12px',
			'IMAGE_BORDER_RADIUS' => '8px',
			'ITEMS_GAP' => '20px',
			'SIDE_MENU' => 'LEFT',
			'FONT_TITLE_WEIGHT' => '600',
			'STICKY_SIDEBAR' => 'Y',
			'SHOW_LICENCE' => 'Y',
			'SHOW_OFFER' => 'Y',
			'INDEX_TYPE' => array(
				'VALUE' => 'index1',
				'SUB_PARAMS' => array(
					'BIG_BANNER_INDEX' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_2',
						'ADDITIONAL_OPTIONS' => array(
							'WIDE_TEXT' => 'Y',
							'CONTENT_NARROW' => 'Y',
							'NARROW_BANNER' => 'Y',
							'NO_OFFSET_BANNER' => 'N',
							'HEIGHT_BANNER' => 'LOW',
						),
					),
					'TIZERS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '12',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'Y',
							'FON' => 'N',
							'IMAGES_POSITION' => 'TOP',
							'ELEMENTS_COUNT' => '4',
							'LINES_COUNT' => '1',
						),
					),
					'CATALOG_SECTIONS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_2',
						'ADDITIONAL_OPTIONS' => array(
							'HIGH_ELEMENT' => 'N',
							'ELEMENTS_COUNT' => '4',
							'LINES_COUNT' => '2',
						),
					),
					'CATALOG_TAB' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'SHOW_TABS' => 'Y',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'Y',
							'IMG_CORNER' => 'N',
							'ELEMENTS_COUNT' => '5',
							'LINES_COUNT' => '2',
						),
					),
					'FAVORITE_ITEM' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '0',
								'SHOW_TITLE' => 'N',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
					),
					'YOUTUBE' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '4',
						),
					),
					'MIDDLE_ADV' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '24',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'WIDE' => 'Y',
							'ITEMS_OFFSET' => 'Y',
							'ELEMENTS_COUNT' => '2',
							'LINES_COUNT' => '1',
							'TEXT_POSITION' => 'CENTER',
						),
					),
					'FLOAT_BANNERS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '24',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'WIDE' => 'N',
							'ITEMS_OFFSET' => 'Y',
							'ELEMENTS_COUNT' => '3',
							'LINES_COUNT' => '1',
							'TEXT_POSITION' => 'LEFT',
							'TAGS_POSITION' => 'TOP',
						),
					),
					'LANDINGS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'N',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '1',
							'LINES_COUNT' => '1',
						),
					),
					'LOOKBOOKS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'Y',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'SHOW_TABS' => 'Y',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_3',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '4',
							'LINES_COUNT' => 'SHOW_MORE',
						),
					),
					'SALE' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_2',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '4',
							'LINES_COUNT' => '1',
						),
					),
					'BOTTOM_BANNERS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_2',
						'ADDITIONAL_OPTIONS' => array(
							'WIDE' => 'N',
							'ITEMS_OFFSET' => 'Y',
							'LINES_COUNT' => '1',
						),
					),
					'BLOG' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_2',
						'ADDITIONAL_OPTIONS' => array(
							'LINES_COUNT' => '1',
						),
					),
					'NEWS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'Y',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '4',
							'LINES_COUNT' => 'SHOW_MORE',
						),
					),
					'COMPANY_TEXT' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'IMAGE' => 'N',
							'BORDERED' => 'Y',
							'IMAGE_POSITION' => 'RIGHT',
						),
					),
					'BRANDS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'N',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'Y',
							'FON' => 'N',
							'LINES_COUNT' => '1',
						),
					),
					'VK' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'Y',
							'FON' => 'N',
							'ELEMENTS_COUNT' => '4',
						),
					),
					'SERVICES' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'Y',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'Y',
							'FON' => 'N',
							'IMAGES' => 'PICTURES',
							'ELEMENTS_COUNT' => '4',
							'LINES_COUNT' => '1',
						),
					),
					'MAPS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_2',
						'ADDITIONAL_OPTIONS' => array(
							'WIDE' => 'N',
							'OFFSET' => 'N',
						),
					),
					'STORIES' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'Y',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'N',
								'TITLE_POSITION' => 'CENTERED',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
					),
					'REVIEWS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'Y',
							'FON' => 'N',
						),
					),
					'CUSTOM_TEXT' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'Y',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'text',
					),
					'CUSTOM_CATALOG' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'moda',
					),
					'CUSTOM_CATALOG_3' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '0',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'turizm',
					),
					'CUSTOM_CATALOG_2' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'Y',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'food',
					),
					'VK_VIDEO' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '0',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '4',
						),
					),
					'RUTUBE' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '0',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '4',
						),
					),
					'GALLERY' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'Y',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '4',
							'LINES_COUNT' => '1',
							'ITEMS_TYPE' => 'ALBUM',
						),
					),
				),
				'ORDER' => 'BIG_BANNER_INDEX,MIDDLE_ADV,BRANDS,LANDINGS,FLOAT_BANNERS,CATALOG_TAB,TIZERS,CATALOG_SECTIONS,FAVORITE_ITEM,LOOKBOOKS,SALE,STORIES,REVIEWS,CUSTOM_CATALOG_2,SERVICES,BLOG,NEWS,CUSTOM_CATALOG,BOTTOM_BANNERS,CUSTOM_CATALOG_3,VK,COMPANY_TEXT,YOUTUBE,MAPS,CUSTOM_TEXT,VK_VIDEO,RUTUBE,GALLERY',
			),
			'TOP_MENU_FIXED' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'HEADER_FIXED' => array(
						'VALUE' => '1',
						'TOGGLE_OPTIONS' => array(
						),
					),
				),
			),
			'HEADER_TYPE' => array(
				'VALUE' => '3',
				'ADDITIONAL_OPTIONS' => array(
					'HEADER_NARROW' => 'N',
					'HEADER_CATALOG' => 'CATALOG_SECTIONS',
					'TOP_BAR_COLOR' => 'TRANSPARENT',
				),
				'TOGGLE_OPTIONS' => array(
					'HEADER_TOGGLE_PHONE' => array(
						'VALUE' => 'Y',
						'ADDITIONAL_OPTIONS' => array(
							'HEADER_TOGGLE_CALLBACK' => 'Y',
						),
					),
					'HEADER_TOGGLE_SLOGAN' => 'Y',
					'HEADER_TOGGLE_THEME_SELECTOR' => 'Y',
				),
			),
			'MEGA_MENU_TYPE' => array(
				'VALUE' => '1',
				'DEPENDENT_PARAMS' => array(
					'REPLACE_TYPE' => 'REPLACE',
				),
			),
			'USE_BIG_MENU' => 'N',
			'SHOW_RIGHT_SIDE' => 'Y',
			'IMAGES_WIDE_MENU' => 'PICTURES',
			'IMAGES_WIDE_MENU_POSITION' => 'LEFT',
			'MAX_DEPTH_MENU' => '5',
			'CLICK_TO_SHOW_4DEPTH' => 'Y',
			'ORDER_VIEW' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'SHOW_BASKET_PRINT' => 'Y',
					'SHOW_SHARE_BASKET' => 'Y',
					'SHOW_DOWNLOAD_BASKET' => 'Y',
					'BASKET_FILE_DOWNLOAD_TEMPLATE' => 'pdf',
				),
			),
			'LIST_ELEMENTS_IMG_TYPE' => 'NORMAL',
			'GREY_BG_GOODS' => 'Y',
			'HIDE_NOT_AVAILABLE' => 'L',
			'HIDE_NOT_AVAILABLE_OFFERS' => 'N',
			'CATALOG_COMPARE' => 'Y',
			'SHOW_ONE_CLICK_BUY' => 'Y',
			'SHOW_FAVORITE' => 'Y',
			'USE_FAST_VIEW_PAGE_DETAIL' => 'fast_view_1',
			'SHOW_CATALOG_GALLERY_IN_LIST' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'MAX_GALLERY_ITEMS' => '4',
				),
			),
			'LEFT_BLOCK_CATALOG_ROOT' => 'N',
			'SECTIONS_TYPE_VIEW_CATALOG' => array(
				'VALUE' => 'sections_1',
				'ADDITIONAL_OPTIONS' => array(
					'SECTIONS_HIGH_ELEMENT' => 'Y',
					'SECTIONS_ELEMENTS_COUNT' => '5',
				),
			),
			'LEFT_BLOCK_CATALOG_SECTIONS' => 'Y',
			'SECTION_TYPE_VIEW_CATALOG' => array(
				'VALUE' => 'section_2',
				'ADDITIONAL_OPTIONS' => array(
					'SECTIONS_HIGH_ELEMENT' => 'Y',
					'SECTIONS_ELEMENTS_COUNT' => '5',
				),
			),
			'ELEMENTS_TABLE_TYPE_VIEW' => array(
				'VALUE' => 'catalog_table',
				'ADDITIONAL_OPTIONS' => array(
					'SECTION_ITEM_LIST_BORDERED' => 'Y',
					'SECTION_ITEM_LIST_IMG_CORNER' => 'N',
				),
			),
			'SHOW_TABLE_PROPS' => 'ROWS',
			'VIEW_LINKED_GOODS' => 'catalog_slider',
			'SHOW_SMARTFILTER' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'FILTER_VIEW' => 'COMPACT',
					'AJAX_FILTER' => 'Y',
				),
			),
			'CATALOG_PAGE_DETAIL' => 'element_1',
			'CATALOG_PAGE_DETAIL_GALLERY_VIEW' => 'SLIDER',
			'CATALOG_PAGE_DETAIL_GALLERY_SIZE' => 'medium',
			'CATALOG_PAGE_DETAIL_GALLERY_TYPE' => 'normal',
			'USE_DETAIL_TABS' => 'Y',
			'CATALOG_PAGE_DETAIL_SKU' => 'TYPE_1',
			'CALCULATE_DELIVERY' => 'Y',
			'SHOW_POPUP_PRICE' => 'Y',
			'LEFT_BLOCK_SERVICES_ROOT' => 'Y',
			'SECTIONS_TYPE_VIEW_SERVICES' => array(
				'VALUE' => 'sections_1',
				'ADDITIONAL_OPTIONS' => array(
					'SECTIONS_BORDERED_SERVICES' => 'Y',
					'SECTIONS_FON_SERVICES' => 'N',
					'SECTIONS_IMAGES_SERVICES' => 'PICTURES',
					'SECTIONS_ELEMENTS_COUNT_SERVICES' => '3',
				),
			),
			'LEFT_BLOCK_SERVICES_SECTIONS' => 'Y',
			'SECTION_TYPE_VIEW_SERVICES' => array(
				'VALUE' => 'section_1',
				'ADDITIONAL_OPTIONS' => array(
					'SECTION_BORDERED_SERVICES' => 'Y',
					'SECTION_FON_SERVICES' => 'N',
					'SECTION_IMAGES_SERVICES' => 'PICTURES',
					'SECTION_ELEMENTS_COUNT_SERVICES' => '3',
				),
			),
			'LEFT_BLOCK_SERVICES_DETAIL' => 'Y',
			'ELEMENTS_PAGE_SERVICES' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_BORDERED_SERVICES' => 'Y',
					'ELEMENTS_FON_SERVICES' => 'N',
					'ELEMENTS_IMAGES_SERVICES' => 'PICTURES',
					'ELEMENTS_COUNT_SERVICES' => '3',
				),
			),
			'USE_DETAIL_TABS_SERVICES' => 'Y',
			'PROJECT_PAGE_LEFT_BLOCK' => 'N',
			'SHOW_PROJECTS_MAP' => 'Y',
			'PROJECTS_SHOW_HEAD_BLOCK' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'SHOW_HEAD_BLOCK_TYPE_PROJECTS' => 'sections_mix',
				),
			),
			'PROJECTS_PAGE' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_COUNT_PROJECT' => '1',
				),
			),
			'PROJECT_DETAIL_LEFT_BLOCK' => 'N',
			'SHOW_PROJECTS_MAP_DETAIL' => 'Y',
			'USE_DETAIL_TABS_PROJECTS' => 'Y',
			'PAGE_CONTACTS' => '2',
			'CONTACTS_USE_FEEDBACK' => 'Y',
			'CONTACTS_USE_MAP' => 'Y',
			'CONTACTS_USE_TABS' => 'N',
			'LEFT_BLOCK_BLOG_DETAIL' => 'Y',
			'BLOG_PAGE' => 'list_elements_2',
			'NEWS_PAGE_LEFT_BLOCK' => 'N',
			'LEFT_BLOCK_NEWS_DETAIL' => 'Y',
			'NEWS_PAGE' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_COUNT_NEWS' => '3',
				),
			),
			'LANDINGS_PAGE' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_COUNT_LANDINGS' => '3',
				),
			),
			'SALE_PAGE' => array(
				'VALUE' => 'list_elements_2',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_COUNT_SALE' => '3',
				),
			),
			'LOOKBOOKS_PAGE' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_COUNT_LOOKBOOKS' => '2',
				),
			),
			'BRANDS_PAGE' => 'list_elements_with_group',
			'BRANDS_DETAIL_PAGE' => 'catalog',
			'DOCS_PAGE' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'DOCS_PAGE_BORDERED' => 'Y',
					'DOCS_PAGE_FON' => 'N',
				),
			),
			'VACANCY_PAGE' => 'N',
			'FOOTER_TYPE' => array(
				'VALUE' => '2',
				'ADDITIONAL_OPTIONS' => array(
					'FOOTER_COLOR' => 'GREY',
				),
				'TOGGLE_OPTIONS' => array(
					'FOOTER_TOGGLE_SUBSCRIBE' => 'Y',
					'FOOTER_TOGGLE_PHONE' => array(
						'VALUE' => 'Y',
						'ADDITIONAL_OPTIONS' => array(
						),
					),
					'FOOTER_TOGGLE_EMAIL' => 'Y',
					'FOOTER_TOGGLE_ADDRESS' => 'Y',
					'FOOTER_TOGGLE_SOCIAL' => 'Y',
					'FOOTER_TOGGLE_PAY_SYSTEMS' => 'Y',
					'FOOTER_TOGGLE_THEME_SELECTOR' => 'Y',
					'FOOTER_TOGGLE_DEVELOPER' => array(
						'VALUE' => 'Y',
						'ADDITIONAL_OPTIONS' => array(
							'FOOTER_TOGGLE_DEVELOPER_PARTNER' => 'Y',
						),
					),
					'FOOTER_TOGGLE_TEXT' => 'Y',
				),
			),
			'ADV_TOP_HEADER' => 'N',
			'ADV_TOP_UNDERHEADER' => 'N',
			'ADV_SIDE' => 'Y',
			'ADV_CONTENT_TOP' => 'N',
			'ADV_CONTENT_BOTTOM' => 'N',
			'ADV_FOOTER' => 'N',
			'HEADER_MOBILE_FIXED' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'HEADER_MOBILE_SHOW' => 'ALWAYS',
				),
			),
			'HEADER_MOBILE' => array(
				'VALUE' => '1',
				'TOGGLE_OPTIONS' => array(
					'HEADER_MOBILE_TOGGLE_BURGER' => 'Y',
					'HEADER_MOBILE_TOGGLE_PHONE' => array(
						'VALUE' => 'Y',
						'ADDITIONAL_OPTIONS' => array(
							'HEADER_MOBILE_TOGGLE_CALLBACK' => 'Y',
						),
					),
					'HEADER_MOBILE_TOGGLE_SEARCH' => 'Y',
				),
			),
			'HEADER_MOBILE_MENU' => array(
				'VALUE' => '1',
				'TOGGLE_OPTIONS' => array(
					'MOBILE_MENU_TOGGLE_PHONE' => array(
						'VALUE' => 'Y',
						'ADDITIONAL_OPTIONS' => array(
							'MOBILE_MENU_TOGGLE_CALLBACK' => 'Y',
						),
					),
					'MOBILE_MENU_TOGGLE_EMAIL' => 'Y',
					'MOBILE_MENU_TOGGLE_ADDRESS' => 'Y',
					'MOBILE_MENU_TOGGLE_SCHEDULE' => 'Y',
					'MOBILE_MENU_TOGGLE_SOCIAL' => 'Y',
					'MOBILE_MENU_TOGGLE_THEME_SELECTOR' => 'Y',
				),
			),
			'HEADER_MOBILE_MENU_OPEN' => '1',
			'BIGBANNER_MOBILE' => '3',
			'MOBILE_SCROLL_LIST_SECTIONS' => 'Y',
			'BOTTOM_ICONS_PANEL' => 'Y',
			'CABINET' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'PERSONAL_ONEFIO' => 'Y',
					'LOGIN_EQUAL_EMAIL' => 'Y',
				),
			),
		),
	),
	892 => array(
		'ID' => 892,
		'TITLE' => GetMessage('PRESET_892_TITLE'),
		'DESCRIPTION' => GetMessage('PRESET_892_DESCRIPTION'),
		'PREVIEW_PICTURE' => '/bitrix/images/aspro.premier/themes/preset_892_preview.jpg',
		'DETAIL_PICTURE' => '/bitrix/images/aspro.premier/themes/preset_892_detail.jpg',
		'BANNER_INDEX' => '2',
		'OPTIONS' => array(
			'THEME_VIEW_COLOR' => 'DARK',
			'BASE_COLOR' => '15',
			'BASE_COLOR_CUSTOM' => '4d8aea',
			'USE_MORE_COLOR' => 'N',
			'BTN_COLOR' => 'LIGHT',
			'PAGE_WIDTH' => '1464px',
			'FONT_STYLE' => '8',
			'TITLE_FONT' => 'N',
			'SELF_HOSTED_FONTS' => 'Y',
			'BUTTON_BORDER_RADIUS' => '6px',
			'STICKER_BORDER_RADIUS' => '4px',
			'OUTER_BORDER_RADIUS' => '12px',
			'IMAGE_BORDER_RADIUS' => '8px',
			'ITEMS_GAP' => '12px',
			'SIDE_MENU' => 'LEFT',
			'FONT_TITLE_WEIGHT' => '500',
			'STICKY_SIDEBAR' => 'Y',
			'SHOW_LICENCE' => 'Y',
			'SHOW_OFFER' => 'Y',
			'INDEX_TYPE' => array(
				'VALUE' => 'index1',
				'SUB_PARAMS' => array(
					'BIG_BANNER_INDEX' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'WIDE_TEXT' => 'Y',
							'CONTENT_NARROW' => 'Y',
							'HEIGHT_BANNER' => 'NORMAL',
						),
					),
					'TIZERS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'N',
							'FON' => 'N',
							'IMAGES_POSITION' => 'TOP',
							'ELEMENTS_COUNT' => '4',
							'LINES_COUNT' => '1',
						),
					),
					'CATALOG_SECTIONS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'N',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'N',
							'IMAGE_ON_FON' => 'N',
							'IMAGES' => 'PICTURES',
						),
					),
					'CATALOG_TAB' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'SHOW_TABS' => 'Y',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'Y',
							'IMG_CORNER' => 'N',
							'ELEMENTS_COUNT' => '5',
							'LINES_COUNT' => '2',
						),
					),
					'FAVORITE_ITEM' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'N',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
					),
					'YOUTUBE' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '4',
						),
					),
					'MIDDLE_ADV' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'WIDE' => 'Y',
							'ITEMS_OFFSET' => 'Y',
							'ELEMENTS_COUNT' => '1',
							'LINES_COUNT' => '1',
							'TEXT_POSITION' => 'CENTER',
						),
					),
					'FLOAT_BANNERS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '24',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'WIDE' => 'N',
							'ITEMS_OFFSET' => 'Y',
							'ELEMENTS_COUNT' => '3',
							'LINES_COUNT' => '1',
							'TEXT_POSITION' => 'LEFT',
							'TAGS_POSITION' => 'TOP',
						),
					),
					'LANDINGS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'N',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '1',
							'LINES_COUNT' => '1',
						),
					),
					'LOOKBOOKS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'Y',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'SHOW_TABS' => 'Y',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_3',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '4',
							'LINES_COUNT' => 'SHOW_MORE',
						),
					),
					'SALE' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_2',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '4',
							'LINES_COUNT' => '1',
						),
					),
					'BOTTOM_BANNERS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_4',
						'ADDITIONAL_OPTIONS' => array(
							'WIDE' => 'N',
							'ITEMS_OFFSET' => 'Y',
							'LINES_COUNT' => '1',
						),
					),
					'BLOG' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_2',
						'ADDITIONAL_OPTIONS' => array(
							'LINES_COUNT' => '1',
						),
					),
					'NEWS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'Y',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '4',
							'LINES_COUNT' => 'SHOW_MORE',
						),
					),
					'COMPANY_TEXT' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'IMAGE' => 'Y',
							'BORDERED' => 'N',
							'IMAGE_POSITION' => 'RIGHT',
						),
					),
					'BRANDS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'N',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'Y',
							'FON' => 'N',
							'LINES_COUNT' => '1',
						),
					),
					'VK' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'Y',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'Y',
							'FON' => 'N',
							'ELEMENTS_COUNT' => '4',
						),
					),
					'SERVICES' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'Y',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'Y',
							'FON' => 'N',
							'IMAGES' => 'PICTURES',
							'ELEMENTS_COUNT' => '4',
							'LINES_COUNT' => '1',
						),
					),
					'MAPS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_2',
						'ADDITIONAL_OPTIONS' => array(
							'WIDE' => 'N',
							'OFFSET' => 'N',
						),
					),
					'STORIES' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'Y',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'N',
								'TITLE_POSITION' => 'CENTERED',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
					),
					'REVIEWS' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_2',
						'ADDITIONAL_OPTIONS' => array(
							'BORDERED' => 'N',
							'FON' => 'Y',
							'ELEMENTS_COUNT' => '2',
						),
					),
					'CUSTOM_TEXT' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'Y',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'text',
					),
					'CUSTOM_CATALOG' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'moda',
					),
					'CUSTOM_CATALOG_3' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'turizm',
					),
					'CUSTOM_CATALOG_2' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '0',
								'BOTTOM_OFFSET' => '80',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'food',
					),
					'VK_VIDEO' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '0',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '4',
						),
					),
					'RUTUBE' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'N',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '0',
								'SHOW_TITLE' => 'Y',
								'TITLE_POSITION' => 'NORMAL',
							),
						),
						'VALUE' => 'N',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '4',
						),
					),
					'GALLERY' => array(
						'INDEX_BLOCK_OPTIONS' => array(
							'TOP' => array(
								'DELIMITER' => 'Y',
								'FON' => 'N',
							),
							'BOTTOM' => array(
								'TOP_OFFSET' => '80',
								'BOTTOM_OFFSET' => '80',
								'SHOW_TITLE' => 'Y',
							),
						),
						'VALUE' => 'Y',
						'TEMPLATE' => 'type_1',
						'ADDITIONAL_OPTIONS' => array(
							'ELEMENTS_COUNT' => '4',
							'LINES_COUNT' => '1',
							'ITEMS_TYPE' => 'ALBUM',
						),
					),
				),
				'ORDER' => 'BIG_BANNER_INDEX,MIDDLE_ADV,TIZERS,CATALOG_TAB,BRANDS,LANDINGS,FLOAT_BANNERS,CATALOG_SECTIONS,FAVORITE_ITEM,LOOKBOOKS,SALE,STORIES,BOTTOM_BANNERS,REVIEWS,CUSTOM_CATALOG_2,SERVICES,BLOG,NEWS,CUSTOM_CATALOG,COMPANY_TEXT,CUSTOM_CATALOG_3,YOUTUBE,VK,MAPS,CUSTOM_TEXT,VK_VIDEO,RUTUBE,GALLERY',
			),
			'TOP_MENU_FIXED' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'HEADER_FIXED' => array(
						'VALUE' => '1',
						'TOGGLE_OPTIONS' => array(
						),
					),
				),
			),
			'HEADER_TYPE' => array(
				'VALUE' => '6',
				'ADDITIONAL_OPTIONS' => array(
					'HEADER_CATALOG_TOP_SECTIONS' => 'Y',
				),
				'TOGGLE_OPTIONS' => array(
					'HEADER_TOGGLE_PHONE' => array(
						'VALUE' => 'Y',
						'ADDITIONAL_OPTIONS' => array(
							'HEADER_TOGGLE_CALLBACK' => 'Y',
						),
					),
					'HEADER_TOGGLE_SLOGAN' => 'Y',
					'HEADER_TOGGLE_THEME_SELECTOR' => 'Y',
				),
			),
			'MEGA_MENU_TYPE' => array(
				'VALUE' => '1',
				'DEPENDENT_PARAMS' => array(
					'REPLACE_TYPE' => 'REPLACE',
				),
			),
			'USE_BIG_MENU' => 'N',
			'SHOW_RIGHT_SIDE' => 'Y',
			'IMAGES_WIDE_MENU' => 'PICTURES',
			'IMAGES_WIDE_MENU_POSITION' => 'LEFT',
			'MAX_DEPTH_MENU' => '5',
			'CLICK_TO_SHOW_4DEPTH' => 'Y',
			'ORDER_VIEW' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'SHOW_BASKET_PRINT' => 'Y',
					'SHOW_SHARE_BASKET' => 'Y',
					'SHOW_DOWNLOAD_BASKET' => 'Y',
					'BASKET_FILE_DOWNLOAD_TEMPLATE' => 'pdf',
				),
			),
			'LIST_ELEMENTS_IMG_TYPE' => 'NORMAL',
			'GREY_BG_GOODS' => 'Y',
			'HIDE_NOT_AVAILABLE' => 'L',
			'HIDE_NOT_AVAILABLE_OFFERS' => 'N',
			'CATALOG_COMPARE' => 'Y',
			'SHOW_ONE_CLICK_BUY' => 'Y',
			'SHOW_FAVORITE' => 'Y',
			'USE_FAST_VIEW_PAGE_DETAIL' => 'fast_view_1',
			'SHOW_CATALOG_GALLERY_IN_LIST' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'MAX_GALLERY_ITEMS' => '4',
				),
			),
			'LEFT_BLOCK_CATALOG_ROOT' => 'N',
			'SECTIONS_TYPE_VIEW_CATALOG' => array(
				'VALUE' => 'sections_1',
				'ADDITIONAL_OPTIONS' => array(
					'SECTIONS_HIGH_ELEMENT' => 'Y',
					'SECTIONS_ELEMENTS_COUNT' => '5',
				),
			),
			'LEFT_BLOCK_CATALOG_SECTIONS' => 'Y',
			'SECTION_TYPE_VIEW_CATALOG' => array(
				'VALUE' => 'section_2',
				'ADDITIONAL_OPTIONS' => array(
					'SECTIONS_HIGH_ELEMENT' => 'Y',
					'SECTIONS_ELEMENTS_COUNT' => '5',
				),
			),
			'ELEMENTS_TABLE_TYPE_VIEW' => array(
				'VALUE' => 'catalog_table',
				'ADDITIONAL_OPTIONS' => array(
					'SECTION_ITEM_LIST_BORDERED' => 'Y',
					'SECTION_ITEM_LIST_IMG_CORNER' => 'N',
				),
			),
			'SHOW_TABLE_PROPS' => 'ROWS',
			'VIEW_LINKED_GOODS' => 'catalog_slider',
			'SHOW_SMARTFILTER' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'FILTER_VIEW' => 'COMPACT',
					'AJAX_FILTER' => 'Y',
				),
			),
			'CATALOG_PAGE_DETAIL' => 'element_1',
			'CATALOG_PAGE_DETAIL_GALLERY_VIEW' => 'SLIDER',
			'CATALOG_PAGE_DETAIL_GALLERY_SIZE' => 'medium',
			'CATALOG_PAGE_DETAIL_GALLERY_TYPE' => 'normal',
			'USE_DETAIL_TABS' => 'Y',
			'CATALOG_PAGE_DETAIL_SKU' => 'TYPE_1',
			'CALCULATE_DELIVERY' => 'Y',
			'SHOW_POPUP_PRICE' => 'Y',
			'LEFT_BLOCK_SERVICES_ROOT' => 'Y',
			'SECTIONS_TYPE_VIEW_SERVICES' => array(
				'VALUE' => 'sections_1',
				'ADDITIONAL_OPTIONS' => array(
					'SECTIONS_BORDERED_SERVICES' => 'Y',
					'SECTIONS_FON_SERVICES' => 'N',
					'SECTIONS_IMAGES_SERVICES' => 'PICTURES',
					'SECTIONS_ELEMENTS_COUNT_SERVICES' => '3',
				),
			),
			'LEFT_BLOCK_SERVICES_SECTIONS' => 'Y',
			'SECTION_TYPE_VIEW_SERVICES' => array(
				'VALUE' => 'section_1',
				'ADDITIONAL_OPTIONS' => array(
					'SECTION_BORDERED_SERVICES' => 'Y',
					'SECTION_FON_SERVICES' => 'N',
					'SECTION_IMAGES_SERVICES' => 'PICTURES',
					'SECTION_ELEMENTS_COUNT_SERVICES' => '3',
				),
			),
			'LEFT_BLOCK_SERVICES_DETAIL' => 'Y',
			'ELEMENTS_PAGE_SERVICES' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_BORDERED_SERVICES' => 'Y',
					'ELEMENTS_FON_SERVICES' => 'N',
					'ELEMENTS_IMAGES_SERVICES' => 'PICTURES',
					'ELEMENTS_COUNT_SERVICES' => '3',
				),
			),
			'USE_DETAIL_TABS_SERVICES' => 'Y',
			'PROJECT_PAGE_LEFT_BLOCK' => 'N',
			'SHOW_PROJECTS_MAP' => 'Y',
			'PROJECTS_SHOW_HEAD_BLOCK' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'SHOW_HEAD_BLOCK_TYPE_PROJECTS' => 'sections_mix',
				),
			),
			'PROJECTS_PAGE' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_COUNT_PROJECT' => '1',
				),
			),
			'PROJECT_DETAIL_LEFT_BLOCK' => 'N',
			'SHOW_PROJECTS_MAP_DETAIL' => 'Y',
			'USE_DETAIL_TABS_PROJECTS' => 'Y',
			'PAGE_CONTACTS' => '2',
			'CONTACTS_USE_FEEDBACK' => 'Y',
			'CONTACTS_USE_MAP' => 'Y',
			'CONTACTS_USE_TABS' => 'N',
			'LEFT_BLOCK_BLOG_DETAIL' => 'Y',
			'BLOG_PAGE' => 'list_elements_2',
			'NEWS_PAGE_LEFT_BLOCK' => 'N',
			'LEFT_BLOCK_NEWS_DETAIL' => 'Y',
			'NEWS_PAGE' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_COUNT_NEWS' => '3',
				),
			),
			'LANDINGS_PAGE' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_COUNT_LANDINGS' => '3',
				),
			),
			'SALE_PAGE' => array(
				'VALUE' => 'list_elements_2',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_COUNT_SALE' => '3',
				),
			),
			'LOOKBOOKS_PAGE' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'ELEMENTS_COUNT_LOOKBOOKS' => '2',
				),
			),
			'BRANDS_PAGE' => 'list_elements_with_group',
			'BRANDS_DETAIL_PAGE' => 'catalog',
			'DOCS_PAGE' => array(
				'VALUE' => 'list_elements_1',
				'ADDITIONAL_OPTIONS' => array(
					'DOCS_PAGE_BORDERED' => 'Y',
					'DOCS_PAGE_FON' => 'N',
				),
			),
			'VACANCY_PAGE' => 'N',
			'FOOTER_TYPE' => array(
				'VALUE' => '3',
				'ADDITIONAL_OPTIONS' => array(
					'FOOTER_COLOR' => 'DARK',
				),
				'TOGGLE_OPTIONS' => array(
					'FOOTER_TOGGLE_SUBSCRIBE' => 'Y',
					'FOOTER_TOGGLE_PHONE' => array(
						'VALUE' => 'Y',
						'ADDITIONAL_OPTIONS' => array(
						),
					),
					'FOOTER_TOGGLE_EMAIL' => 'Y',
					'FOOTER_TOGGLE_ADDRESS' => 'Y',
					'FOOTER_TOGGLE_SOCIAL' => 'Y',
					'FOOTER_TOGGLE_PAY_SYSTEMS' => 'Y',
					'FOOTER_TOGGLE_THEME_SELECTOR' => 'Y',
					'FOOTER_TOGGLE_DEVELOPER' => array(
						'VALUE' => 'Y',
						'ADDITIONAL_OPTIONS' => array(
							'FOOTER_TOGGLE_DEVELOPER_PARTNER' => 'Y',
						),
					),
					'FOOTER_TOGGLE_TEXT' => 'Y',
				),
			),
			'ADV_TOP_HEADER' => 'N',
			'ADV_TOP_UNDERHEADER' => 'N',
			'ADV_SIDE' => 'Y',
			'ADV_CONTENT_TOP' => 'N',
			'ADV_CONTENT_BOTTOM' => 'N',
			'ADV_FOOTER' => 'N',
			'HEADER_MOBILE_FIXED' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'HEADER_MOBILE_SHOW' => 'ALWAYS',
				),
			),
			'HEADER_MOBILE' => array(
				'VALUE' => '1',
				'TOGGLE_OPTIONS' => array(
					'HEADER_MOBILE_TOGGLE_BURGER' => 'Y',
					'HEADER_MOBILE_TOGGLE_PHONE' => array(
						'VALUE' => 'Y',
						'ADDITIONAL_OPTIONS' => array(
							'HEADER_MOBILE_TOGGLE_CALLBACK' => 'Y',
						),
					),
					'HEADER_MOBILE_TOGGLE_SEARCH' => 'Y',
				),
			),
			'HEADER_MOBILE_MENU' => array(
				'VALUE' => '1',
				'TOGGLE_OPTIONS' => array(
					'MOBILE_MENU_TOGGLE_PHONE' => array(
						'VALUE' => 'Y',
						'ADDITIONAL_OPTIONS' => array(
							'MOBILE_MENU_TOGGLE_CALLBACK' => 'Y',
						),
					),
					'MOBILE_MENU_TOGGLE_EMAIL' => 'Y',
					'MOBILE_MENU_TOGGLE_ADDRESS' => 'Y',
					'MOBILE_MENU_TOGGLE_SCHEDULE' => 'Y',
					'MOBILE_MENU_TOGGLE_SOCIAL' => 'Y',
					'MOBILE_MENU_TOGGLE_THEME_SELECTOR' => 'Y',
				),
			),
			'HEADER_MOBILE_MENU_OPEN' => '1',
			'BIGBANNER_MOBILE' => '3',
			'MOBILE_SCROLL_LIST_SECTIONS' => 'Y',
			'BOTTOM_ICONS_PANEL' => 'Y',
			'CABINET' => array(
				'VALUE' => 'Y',
				'DEPENDENT_PARAMS' => array(
					'PERSONAL_ONEFIO' => 'Y',
					'LOGIN_EQUAL_EMAIL' => 'Y',
				),
			),
		),
	),
);