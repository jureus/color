<?
namespace Aspro\Premier\Components;

use Bitrix\Main\Loader,
	Bitrix\Main\Localization\Loc,
	Bitrix\Main\SystemException,
	Bitrix\Sale,
	CPremier as Solution,
	Aspro\Premier\VoteIgnoreTable;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
Loc::loadMessages(__FILE__);

class SalePersonalOrderFilter extends \CBitrixComponent {
	public function onPrepareComponentParams($arParams) {
		if (isset($arParams['CUSTOM_SITE_ID'])) {
			$this->setSiteId($arParams['CUSTOM_SITE_ID']);
		}

		if (isset($arParams['CUSTOM_LANGUAGE_ID'])) {
			$this->setLanguageId($arParams['CUSTOM_LANGUAGE_ID']);
		}

		$arParams['PRODUCTS_PER_PAGE'] = intval($arParams['PRODUCTS_PER_PAGE'] ?? '10');
		if ($arParams['PRODUCTS_PER_PAGE'] > 0) {
			$arParams['PRODUCTS_PER_PAGE'] = 10;
		}

		$arParams['BY_STATUS'] = ($arParams['BY_STATUS'] ?? 'Y') === 'Y' ? 'Y' : 'N';
		$arParams['BY_PAYED'] = ($arParams['BY_PAYED'] ?? 'Y') === 'Y' ? 'Y' : 'N';
		$arParams['BY_YEAR'] = ($arParams['BY_YEAR'] ?? 'Y') === 'Y' ? 'Y' : 'N';
		$arParams['HIDE_STATUSES'] = (array)($arParams['HIDE_STATUSES'] ?? []);

		return $arParams;
	}

	protected function includeModules() {
		if (!Loader::includeModule(Solution::moduleID)) {
			throw new SystemException(Loc::getMessage('SPOF_C_ERROR_MODULE_NOT_INSTALLED'));
		}

		if (!Loader::includeModule('sale')) {
			throw new SystemException(Loc::getMessage('SPOF_C_ERROR_MODULE_SALE_NOT_INSTALLED'));
		}
	}

	public function executeComponent() {
		$this->setFrameMode(false);

		try {
			$this->includeModules();

			$siteId = $this->getSiteId();

			$this->arResult = [
				'RAND' => \Bitrix\Main\Security\Random::getString(5, true),
				'SITE_ID' => $siteId,
				'USER_ID' => $GLOBALS['USER']->GetID(),
				'LIST_URL' => $this->getListUrl(),
				'ACTIVE_FILTER' => false,
			];
			
			if ($this->arParams['BY_STATUS'] === 'Y') {
				$this->collectStatuses();
			}

			if ($this->arParams['BY_PAYED'] === 'Y') {
				$this->collectPayStatuses();
			}

			if ($this->arParams['BY_YEAR'] === 'Y') {
				$this->collectYears();
			}

			$_REQUEST['show_all'] = 'Y';
			unset($_REQUEST['filter_id']);
			unset($_REQUEST['filter_history']);

			$this->includeComponentTemplate();
		}
		catch (SystemException $e) {
			// echo $e->getMessage();
		}

		return $this->arResult;
	}

	protected function getFilterParams() :array {
		$arFilterParams = [];

		if (isset($_REQUEST['filter_date_from']) && strlen(trim($_REQUEST['filter_date_from']))) {
			$arFilterParams['filter_date_from'] = trim($_REQUEST['filter_date_from']);
		}

		if (isset($_REQUEST['filter_date_to']) && strlen(trim($_REQUEST['filter_date_to']))) {
			$arFilterParams['filter_date_to'] = trim($_REQUEST['filter_date_to']);
		}

		if (isset($_REQUEST['filter_status']) && strlen(trim($_REQUEST['filter_status']))) {
			$arFilterParams['filter_status'] = trim($_REQUEST['filter_status']);
		}

		if (isset($_REQUEST['filter_payed']) && strlen(trim($_REQUEST['filter_payed']))) {
			$arFilterParams['filter_payed'] = trim($_REQUEST["filter_payed"]);
		}

		if (isset($_REQUEST['filter_canceled']) && strlen(trim($_REQUEST['filter_canceled']))) {
			$arFilterParams['filter_canceled'] = trim($_REQUEST['filter_canceled']);
		}

		return $arFilterParams;
	}

	protected function getAllFilterKeys() :array {
		return [
			'filter_id',
			'filter_date_from',
			'filter_date_to',
			'filter_status',
			'filter_payed',
			'filter_history',
			'filter_canceled',
			'show_all',
		];
	}

	protected function getCurrentFilterKeys() :array {
		$arFilterParams = $this->getFilterParams();

		return array_keys($arFilterParams);
	}

	protected function getListUrl() :string {
		return $GLOBALS['APPLICATION']->GetCurPageParam(
			'show_all=Y',
			array_merge(
				$this->getAllFilterKeys(),
				$this->getPagenParam(),
			),
			null
		);
	}

	protected function getFilterUrl(string $addParams = '', array $removeParams = []) :string {
		return $GLOBALS['APPLICATION']->GetCurPageParam(
			'show_all=Y'.(strlen($addParams) ? '&' : '').$addParams,
			array_merge(
				array_diff(
					$this->getAllFilterKeys(),
					$this->getCurrentFilterKeys()
				),
				$removeParams,
				$this->getPagenParam(),
			),
			null
		);
	}

	protected function getPagenParam() :array {	
		$navNum = intval($GLOBALS['NavNum'] ?? 0);

		return ['PAGEN_'.($navNum + 1)];
	}

	protected function collectStatuses() {
		$this->arResult['BY_STATUS'] = [];

		$arFilterParams = $this->getFilterParams();
		$selectedId = false;

		// any status item
		$statusId = 'ANY';
		$url = $this->getFilterUrl('', ['filter_status', 'filter_canceled']);
		$bSelected = (!isset($arFilterParams['filter_status']) || !strlen($arFilterParams['filter_status'])) && (!isset($arFilterParams['filter_canceled']) || !strlen($arFilterParams['filter_canceled']));
		if ($bSelected) {
			$selectedId = $statusId;
		}

		$this->arResult['BY_STATUS'][$statusId] = [
			'ID' => $statusId,
			'NAME' => Loc::getMessage('SPOF_C_ANY_ORDER_STATUS'),
			'URL' => $url,
			'SELECTED' => $bSelected,
		];

		// other statuses
		$arStatusesNames = \Bitrix\Sale\OrderStatus::getAllStatusesNames(LANGUAGE_ID);
		if ($arStatusesNames) {			
			foreach ($arStatusesNames as $statusId => $statusName) {
				if (!in_array($statusId, $this->arParams['HIDE_STATUSES'])) {
					$url = $this->getFilterUrl('filter_status='.$statusId.'&filter_canceled=N', ['filter_status', 'filter_canceled']);
					$bSelected = isset($arFilterParams['filter_status']) && $arFilterParams['filter_status'] === $statusId && isset($arFilterParams['filter_canceled']) && $arFilterParams['filter_canceled'] === 'N';
					if ($bSelected) {
						$selectedId = $statusId;
						$this->arResult['ACTIVE_FILTER'] |= true;
					}
		
					$this->arResult['BY_STATUS'][$statusId] = [
						'ID' => $statusId,
						'NAME' => $statusName,
						'URL' => $url,
						'SELECTED' => $bSelected,
					];
				}
			}
		}

		// canceled status item
		$statusId = 'CANCELED';
		$url = $this->getFilterUrl('filter_canceled=Y', ['filter_status', 'filter_canceled']);
		$bSelected = (isset($arFilterParams['filter_canceled']) && strlen($arFilterParams['filter_canceled'])) && (!isset($arFilterParams['filter_status']) || !strlen($arFilterParams['filter_status']));
		if ($bSelected) {
			$selectedId = $statusId;
			$this->arResult['ACTIVE_FILTER'] |= true;
		}

		$this->arResult['BY_STATUS'][$statusId] = [
			'ID' => $statusId,
			'NAME' => Loc::getMessage('SPOF_C_CANCELED_ORDER_STATUS'),
			'URL' => $url,
			'SELECTED' => $bSelected,
		];

		// select first item
		if (
			!$selectedId && 
			$this->arResult['BY_STATUS']
		) {
			$this->arResult['BY_STATUS']['ANY']['SELECTED'] = true;
			unset($_REQUEST['filter_status']);
			unset($_REQUEST['filter_canceled']);
		}
	}

	protected function collectPayStatuses() {
		$this->arResult['BY_PAYED'] = [];
		
		$arFilterParams = $this->getFilterParams();
		$selectedId = false;

		// any status item
		$statusId = 'ANY';
		$url = $this->getFilterUrl('', ['filter_payed']);
		$bSelected = !isset($arFilterParams['filter_payed']) || !strlen($arFilterParams['filter_payed']);
		if ($bSelected) {
			$selectedId = $statusId;
		}

		$this->arResult['BY_PAYED'][$statusId] = [
			'ID' => $statusId,
			'NAME' => Loc::getMessage('SPOF_C_ANY_PAY_STATUS'),
			'URL' => $url,
			'SELECTED' => $bSelected,
		];

		// not payed status item
		$statusId = 'NOT_PAYED';
		$url = $this->getFilterUrl('filter_payed=N', ['filter_payed']);
		$bSelected = isset($arFilterParams['filter_payed']) && $arFilterParams['filter_payed'] === 'N';
		if ($bSelected) {
			$selectedId = $statusId;
			$this->arResult['ACTIVE_FILTER'] |= true;
		}

		$this->arResult['BY_PAYED'][$statusId] = [
			'ID' => $statusId,
			'NAME' => Loc::getMessage('SPOF_C_NOT_PAYED_PAY_STATUS'),
			'URL' => $url,
			'SELECTED' => $bSelected,
		];

		// payed status item
		$statusId = 'PAYED';
		$url = $this->getFilterUrl('filter_payed=Y', ['filter_payed']);
		$bSelected = isset($arFilterParams['filter_payed']) && $arFilterParams['filter_payed'] === 'Y';
		if ($bSelected) {
			$selectedId = $statusId;
			$this->arResult['ACTIVE_FILTER'] |= true;
		}

		$this->arResult['BY_PAYED'][$statusId] = [
			'ID' => $statusId,
			'NAME' => Loc::getMessage('SPOF_C_PAYED_PAY_STATUS'),
			'URL' => $url,
			'SELECTED' => $bSelected,
		];

		// select first item
		if (
			!$selectedId && 
			$this->arResult['BY_PAYED']
		) {
			$this->arResult['BY_PAYED']['ANY']['SELECTED'] = true;
			unset($_REQUEST['filter_payed']);
		}
	}

	protected function collectYears() {
		$this->arResult['BY_YEAR'] = [];

		$arFilterParams = $this->getFilterParams();
		$selectedId = false;

		// any year item
		$statusId = 'ANY';
		$url = $this->getFilterUrl('', ['filter_date_from', 'filter_date_to']);
		$bSelected = (!isset($arFilterParams['filter_date_from']) || !strlen($arFilterParams['filter_date_from'])) && (!isset($arFilterParams['filter_date_to']) || !strlen($arFilterParams['filter_date_to']));
		if ($bSelected) {
			$selectedId = $statusId;
		}

		$this->arResult['BY_YEAR'][$statusId] = [
			'ID' => $statusId,
			'NAME' => Loc::getMessage('SPOF_C_ANY_YEAR'),
			'URL' => $url,
			'SELECTED' => $bSelected,
		];

		// other years
		$registry = Sale\Registry::getInstance(Sale\Registry::REGISTRY_TYPE_ORDER);
		$orderClassName = $registry->getOrderClassName();

		$getListParams = [
			'order' => [
				'ID' => 'desc'
			],
			'filter' => [
				'LID' => $this->arResult['SITE_ID'],
				'USER_ID' => $this->arResult['USER_ID'],
			],
			'select' => [
				'ID',
				'DATE_INSERT',
			],
		];

		$res = new \CDBResult($orderClassName::getList($getListParams));
		while ($arOrder = $res->Fetch()) {
			$year = $arOrder['DATE_INSERT']->format('Y');

			if (!isset($this->arResult['BY_YEAR'][$year])) {
				$yearStart = ConvertTimeStamp((new \Bitrix\Main\Type\DateTime('01.01.'.$year.' 00:00:00'))->getTimestamp());
				$yearEnd = ConvertTimeStamp((new \Bitrix\Main\Type\DateTime('31.12.'.$year.' 23:59:59'))->getTimestamp());

				$statusId = $year;
				$url = $this->getFilterUrl('filter_date_from='.$yearStart.'&filter_date_to='.$yearEnd, ['filter_date_from', 'filter_date_to']);
				$bSelected = (isset($arFilterParams['filter_date_from']) && $arFilterParams['filter_date_from'] === $yearStart) && (isset($arFilterParams['filter_date_to']) && $arFilterParams['filter_date_to'] === $yearEnd);
				if ($bSelected) {
					$selectedId = $statusId;
					$this->arResult['ACTIVE_FILTER'] |= true;
				}
		
				$this->arResult['BY_YEAR'][$statusId] = [
					'ID' => $statusId,
					'NAME' => $year,
					'URL' => $url,
					'SELECTED' => $bSelected,
				];
			}
		}

		// select first item
		if (
			!$selectedId && 
			$this->arResult['BY_YEAR']
		) {
			$this->arResult['BY_YEAR']['ANY']['SELECTED'] = true;
			unset($_REQUEST['filter_date_from']);
			unset($_REQUEST['filter_date_to']);
		}
	}
}