<?

use Axi\App;
use Axi\Regionality;
use Axi\Handler\Sale;
use Bitrix\Main\Web\Json,
	Bitrix\Main\SystemException,
	Bitrix\Main\Loader,
	TSolution\Itemaction\Basket,
	TSolution\Itemaction\Compare,
	TSolution\Itemaction\Favorite,
	TSolution\Itemaction\Subscribe,
	TSolution\Itemaction\Service;

include_once('const.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php');

$arResult = [
	'success' => true,
	'error' => '',
	'items' => [],
	'count' => 0,
];

$shopIdCookie = App::getCookie(Regionality::COOKIE_SELECTED_SHOP_ID);

if (empty($shopIdCookie)) {
	$arResult = [
		'success'        => false,
		'error'          => 'Выберите магазин перед добавлением товара в корзину',
		'needSelectShop' => true,
	];

	die(Json::encode($arResult));
}

if (!Sale::isSelectedShopActive()) {
	$arResult = [
		'success'        => false,
		'error'          => 'Данный магазин сейчас не принимает заказы, выберите другой',
		'needSelectShop' => true,
	];

	die(Json::encode($arResult));
}

// change item state
try {
	$request = Bitrix\Main\Application::getInstance()->getContext()->getRequest();
	$request->addFilter(new \Bitrix\Main\Web\PostDecodeFilter);

	$action = $request->get('action');
	$state = $request->get('state');
	$type = $request->get('type');

	if (!check_bitrix_sessid()) {
		throw new SystemException('Invalid bitrix sessid');
	}

	// need for solution class and variables
	if (!include_once($_SERVER['DOCUMENT_ROOT'].SITE_TEMPLATE_PATH.'/vendor/php/solution.php')) {
		throw new SystemException('Error include solution constants');
	}

	if (!Loader::includeModule(VENDOR_MODULE_ID)) {
		throw new SystemException('Error include module '.VENDOR_MODULE_ID);
	}

	$bNeedItems = $action !== 'basket_clear';
	if ($bNeedItems) {
		if ($action === 'basket') {
			$arItems = [];
			if ($type === 'multiple') {
				foreach ((array)$request->get('items') as $arItem) {
					$arItems[] = [
						intval(is_array($arItem) ? $arItem['ID'] : $arItem),
						floatval(is_array($arItem) ? $arItem['quantity'] : 1),
					];
				}
			}
			else {
				$id = intval($request->get('ID'));
				$quantity = floatval($request->get('quantity'));

				$arItems[] = [
					$id,
					$quantity,
				];
			}
		}
		elseif ($action === 'service') {
			$arItems = [];
			if ($type === 'multiple') {
				foreach ((array)$request->get('items') as $arItem) {
					$arItems[] = [
						intval(is_array($arItem) ? $arItem['ID'] : $arItem),
						intval(is_array($arItem) ? $arItem['product_id'] : 0),
						floatval(is_array($arItem) ? $arItem['quantity'] : 1),
					];
				}
			}
			else {
				$id = intval($request->get('ID'));
				$quantity = floatval($request->get('quantity'));
				$productId = intval($request->get('product_id'));

				$arItems[] = [
					$id,
					$productId,
					$quantity,
				];
			}
		}
		else {
			if ($type === 'multiple') {
				$arItems = [];
				foreach ((array)$request->get('items') as $arItem) {
					$arItems[] = intval(is_array($arItem) ? $arItem['ID'] : $arItem);
				}
			}
			else {
				$id = intval($request->get('ID'));
				$arItems = [$id];
			}
		}

		if (
			!is_array($arItems) ||
			!$arItems
		) {
			throw new SystemException('Invalid items');
		}
	}

	switch ($action) {
		case 'compare':
			foreach ($arItems as $id) {
				if ($state) {
					Compare::addItem($id);
				}
				else {
					Compare::removeItem($id);
				}
			}

			$arResult['items'] = Compare::getItems();
			$arResult['count'] = Compare::getCount();
			$arResult['title'] = Compare::getTitle();

			break;
		case 'favorite':
			foreach ($arItems as $id) {
				if ($state) {
					Favorite::addItem($id);
				}
				else {
					Favorite::removeItem($id);
				}
			}

			$arResult['items'] = Favorite::getItems();
			$arResult['count'] = Favorite::getCount();
			$arResult['title'] = Favorite::getTitle();

			break;
		case 'subscribe':	
			foreach ($arItems as $id) {
				if ($state) {
					Subscribe::addItem($id);
				}
				else {
					Subscribe::removeItem($id);
				}
			}

			$arResult['items'] = Subscribe::getItems();
			$arResult['count'] = Subscribe::getCount();
			$arResult['title'] = Subscribe::getTitle();

			break;
		case 'basket':
		case 'basket_clear':
			if ($action === 'basket_clear') {
				Basket::clear();
			}
			else {
				$arChangedServices = [];

				foreach ($arItems as $arItem) {
					[$id, $quantity] = $arItem;

					if ($state) {
						$arPropsOptions = [
							'bAddProps' => $request->get('add_props') === 'Y',
							'bPartProps' => $request->get('part_props') === 'Y',
							'propsList' => $request->get('props') ? json_decode($request->get('props')) : [],
							'skuTreeProps' => $request->get('basket_props') ? $request->get('basket_props') : '',
							'propsValues' => $request->get('prop') ? $request->get('prop') : [],
						];
	
						$actionResult = Basket::addItem($id, $quantity, $arPropsOptions);
					}
					else {
						$actionResult = Basket::removeItem($id);
					}

					// return changed services
					if ($actionResult) {
						$arChangedServices = array_merge($arChangedServices, $actionResult['changed_services'] ?? []);
					}
				}
			}

			$arResult['items'] = Basket::getItems()['BASKET'];
			$arResult['count'] = Service::getCount() + Basket::getCount();
			$arResult['title'] = Basket::getTitle();

			if ($arChangedServices) {
				$arResult['changed_services'] = array_unique($arChangedServices);

				$arResult['reload'] = [
					'service' => [
						'items' => Service::getItems(),
						'count' => Service::getCount(),
						'title' => Service::getTitle(),
					],
				];
			}

			break;
		case 'service':
			foreach ($arItems as $arItem) {
				[$id, $productId, $quantity] = $arItem;

				if ($state) {
					$arPropsOptions = [
						'bAddProps' => $request->get('add_props') === 'Y',
						'bPartProps' => $request->get('part_props') === 'Y',
						'propsList' => $request->get('props') ? json_decode($request->get('props')) : [],
						'skuTreeProps' => $request->get('basket_props') ? $request->get('basket_props') : '',
						'propsValues' => $request->get('prop') ? $request->get('prop') : [],
					];

					Service::addItem($id, $productId, $quantity, $arPropsOptions);
				}
				else {
					Service::removeItem($id, $productId);
				}
			}

			$arResult['items'] = Service::getItems();
			$arResult['count'] = Service::getCount();
			$arResult['title'] = Service::getTitle();

			$arResult['reload'] = [
				'basket' => [
					'items' => Basket::getItems()['BASKET'],
					'count' => Service::getCount() + Basket::getCount(),
					'title' => Basket::getTitle(),
				],
			];

			break;
		default: 
			throw new SystemException('Invalid action "'.htmlspecialcharsbx($action).'"');
	}
}
catch (SystemException $e) {
	$arResult['error'] = $e->getMessage();
	$arResult['success'] = false;
}

die(Json::encode($arResult));