<?
namespace Aspro\Premier\Phones;

use Bitrix\Main\Localization\Loc,
	Aspro\Functions\CAsproPremier as SolutionFunctions,
	CPremier as Solution;

class MobileMenu extends Base
{
	function __construct(array $arOptions = [])
	{
		parent::__construct($arOptions);

		$this->viewName = 'mobile_menu_view';
	}

	protected function prepareViewOptions(): void
	{
		$this->setViewOptions();
		$this->setPhones();
	}

	private function setViewOptions(): void
	{
		$this->arViewOptions['MORE_ARROW'] = Solution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/arrows.svg#right', 'down menu-arrow fill-dark-light-block fill-dark-target', ['WIDTH' => 3, 'HEIGHT' => 5]);
		$this->arViewOptions['MENU_TITLE'] = Loc::getMessage('PREMIER_T_MENU_CALLBACK');

		ob_start();
			SolutionFunctions::showBlockHtml(['FILE' => 'menu/mobile/partials/button_prev.php']);
		$this->arViewOptions['BACK_BUTTON'] = trim(ob_get_clean());

		if ($this->arConfig['CALLBACK']) {
			ob_start();
				SolutionFunctions::showBlockHtml([
					'FILE' => 'phones/button_view.php',
					'PARAMS' => [
						'ADDITIONAL_CLASS' => 'btn-wide',
						'DATASET' => [
							'PARAM_ID' => Solution::getFormID(Solution::partnerName.'_'.Solution::solutionName.'_callback'),
							'NAME' => 'callback',
						],
						'TEXT' => Loc::getMessage('CALLBACK'),
					],
				]);
			$this->arViewOptions['CALLBACK'] = trim(ob_get_clean());
		}
	}
}
