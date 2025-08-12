<?

namespace Aspro\Premier\Banner;

use CPremier as Solution,
	\Aspro\Functions\CAsproPremier as Functions;

class Transparency
{
	public static function setHeaderClasses($templateData = [])
	{
		global $APPLICATION, $SECTION_BNR_CONTENT, $bodyDopClass;

		$arProperties = [];
		$bodyClassList = '';

		if ($templateData['SECTION_BNR_CONTENT']) {
			$bSectionBannerUnderHeader = $templateData['SECTION_BNR_UNDER_HEADER'] === 'YES';

			$color = $templateData['SECTION_BNR_COLOR'] === 'dark' ? 'theme-light' : 'theme-dark';

			$SECTION_BNR_CONTENT = true;
			$bodyClassList .= ' has-long-banner';
			if ($bSectionBannerUnderHeader) {
				$bodyClassList .= ' header_opacity front_page';

				$arProperties['banner_color_class'] = $color;
			}


			$arOptions = [
				'PREFER_COLOR' => $templateData['SECTION_BNR_COLOR'] ?: 'light',
			];
			if ($logoPosition = $APPLICATION->GetPageProperty('LOGO_POSITION')) {
				$arOptions['LOGO_POSITION'] = $logoPosition;
			}

			static::setLogoColor($arOptions);
			if ($templateData['SECTION_BNR_COLOR'] !== 'dark') {
				$arProperties['HEADER_COLOR'] = 'light';
			}
		}
		// single detail image
		elseif ($templateData['BANNER_TOP_ON_HEAD']) {
			$bodyClassList .= ' has-long-banner header_opacity front_page';
			
			$arProperties['HEADER_COLOR'] = $arProperties['HEADER_LOGO'] = 'light';
			$arProperties['banner_color_class'] = 'theme-dark';
		}

		if ($bodyClassList) {
			$bodyDopClass .= $bodyClassList;
		}

		self::initExtentsions($templateData);
		self::setProperties($arProperties);
	}

	public static function initExtentsions($templateData = [])
	{
		$arExtensions = [];
		if (
			($templateData['SECTION_BNR_CONTENT'] && $templateData['SECTION_BNR_UNDER_HEADER'] === 'YES')
			|| $templateData['BANNER_TOP_ON_HEAD']
		) {
			$arExtensions[] = 'header_opacity';
		}

		if ($arExtensions) {
			\Aspro\Premier\Functions\Extensions::init($arExtensions);
		}
	}

	public static function setProperties($arProperties = [])
	{
		if ($arProperties) {
			global $APPLICATION;

			foreach ($arProperties as $prop => $value) {
				$APPLICATION->SetPageProperty($prop, $value);
			}
		}
	}

	public static function setLogoColor($arOptions = [], $siteID = SITE_ID)
	{
		global $APPLICATION;
		$arTheme = Solution::getFrontParametrsValues($siteID);

		$arDefaultOptions = [
			'LOGO_POSITION' => $arTheme['HEADER_LOGO_POSITION_' . $arTheme['HEADER_TYPE']],
			'HEADER_MARGIN' => $arTheme['HEADER_MARGIN_' . $arTheme['HEADER_TYPE']],

			'PREFER_COLOR' => '',
		];
		$arConfig = array_merge($arDefaultOptions, $arOptions);

		$arConfig['MENU_COLOR'] = isset($arConfig['LOGO_POSITION']) && $arConfig['LOGO_POSITION'] === 'TOP'
			? $arTheme['TOP_MENU_COLOR']
			: $arTheme['MENU_COLOR'];


		if ($handler = Functions::getCustomFunc(__FUNCTION__)) {
			return call_user_func_array($handler, [$arConfig]);
		}

		if ($arConfig['LOGO_POSITION'] === 'LEFT') {
			return;
		}

		$arDarkColor = ['DARK', 'COLORED'];
		$transparentColor = 'LIGHT BG_NONE';

		$isLogoOnTop = $arConfig['LOGO_POSITION'] === 'TOP';
		$menuLogoPermanentLight = in_array($arConfig['MENU_COLOR'], $arDarkColor);

		$isLogoRowTransparent = (
			$arConfig['MENU_COLOR'] === $transparentColor
			|| ($isLogoOnTop && $arConfig['HEADER_MARGIN'] === 'Y')
			|| (!$isLogoOnTop && $arConfig['HEADER_MARGIN'] !== 'Y')
		);

		if ($isLogoRowTransparent) {
			if ($arConfig['PREFER_COLOR']) {
				$APPLICATION->SetPageProperty('HEADER_LOGO', $arConfig['PREFER_COLOR']);
			}
		} elseif ($menuLogoPermanentLight) {
			$APPLICATION->SetPageProperty('HEADER_LOGO', 'light');
		}
	}
}
