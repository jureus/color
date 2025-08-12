<?
namespace Aspro\Premier\Phones;

use Bitrix\Main\Localization\Loc,
	CPremier as Solution,
	Aspro\Functions\CAsproPremier as SolutionFunctions;

class Mobile extends Base
{
	protected $arViewOptions = [
		'PHONES' => [],
		'TOTAL_COUNT' => '',
		'PHONE' => '',
		'CLOSE' => '',
		'CLOSE_TITLE' => '',
		'TITLE' => '',
		'ADDITIONAL_BLOCKS' => [],
		'ADDITIONAL_DROPDOWNS' => [],
	];

	function __construct(array $arOptions = [])
	{
		parent::__construct($arOptions);

		$this->viewName = 'mobile_view';
	}

	protected function prepareViewOptions(): void
	{
		$this->setViewOptions();
		$this->setPhones();
	}
	
	private function setViewOptions(): void
	{
		$this->arViewOptions['TITLE'] = Loc::getMessage('PREMIER_T_MENU_CALLBACK');
		$this->arViewOptions['CLOSE_TITLE'] = Loc::getMessage('CLOSE_BLOCK');
		$this->arViewOptions['PHONE'] = Solution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/header_icons.svg#phone-14-18', 'header__icon', ['WIDTH' => 14, 'HEIGHT' => 18]);
		$this->arViewOptions['CLOSE'] = Solution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/header_icons.svg#close-16-16', '', ['WIDTH' => 16, 'HEIGHT' => 16]);
		
		$this->setAdditionalBlocks();
	}

	private function setAdditionalBlocks(): void
	{
		global $APPLICATION;

		if ($this->arConfig['CALLBACK']) {
			ob_start();
			SolutionFunctions::showBlockHtml([
				'FILE' => 'phones/button_view.php',
				'PARAMS' => [
					'DATASET' => [
						'NAME' => 'callback',
						'PARAM_ID' => Solution::getFormID('callback'),
					],
					'TEXT' => Loc::getMessage('CALLBACK'),
					'WRAPPER_CLASS' => 'mobilephones__menu-item mobilephones__menu-item--callback',
					'ADDITIONAL_CLASS' => 'btn-wide',
				],
			]);
			$this->arViewOptions['ADDITIONAL_BLOCKS']['CALLBACK'] = ob_get_clean();
		}
		
		if ($this->arConfig['IS_DROPDOWN_EMAIL']) {
			ob_start();
			Solution::showEmail([
				'CLASS' => 'phones__dropdown-value color_dark',
				'SHOW_SVG' => false,
				'TITLE' => Loc::getMessage('EMAIL'),
				'TITLE_CLASS' => 'phones__dropdown-title font_13 secondary-color',
				'LINK_CLASS' => 'dark_link',
				'WRAPPER' => 'mobilephones__menu-item mobilephones__menu-item--with-padding',
				'FONT_SIZE' => '14',
			]);
			$this->arViewOptions['ADDITIONAL_DROPDOWNS']['EMAIL'] = trim(ob_get_clean());
		}
		
		if ($this->arConfig['IS_DROPDOWN_ADDRESS']) {
			ob_start();
			Solution::showAddress([
				'CLASS' => 'phones__dropdown-value color_dark',
				'SHOW_SVG' => false,
				'TITLE' => Loc::getMessage('ADDRESS'),
				'TITLE_CLASS' => 'phones__dropdown-title font_13 secondary-color',
				'WRAPPER' => 'mobilephones__menu-item mobilephones__menu-item--with-padding',
				'FONT_SIZE' => '14',
			]);
			$this->arViewOptions['ADDITIONAL_DROPDOWNS']['ADDRESS'] = trim(ob_get_clean());
		}

		if ($this->arConfig['IS_DROPDOWN_SCHEDULE']) {
			ob_start();
			Solution::showSchedule([
				'CLASS' => 'phones__dropdown-value color_dark',
				'SHOW_SVG' => false,
				'TITLE' => Loc::getMessage('SCHEDULE'),
				'TITLE_CLASS' => 'phones__dropdown-title font_13 secondary-color',
				'WRAPPER' => 'mobilephones__menu-item mobilephones__menu-item--with-padding',
				'FONT_SIZE' => '14',
			]);
			$this->arViewOptions['ADDITIONAL_DROPDOWNS']['SCHEDULE'] = trim(ob_get_clean());
		}

		if ($this->arConfig['IS_DROPDOWN_SOCIAL']) {
			ob_start();
			include $_SERVER['DOCUMENT_ROOT'] . SITE_DIR . 'include/header/phones-social.info.php';
			$this->arViewOptions['ADDITIONAL_DROPDOWNS']['SOCIAL'] = trim(ob_get_clean());
		}
	}
}
