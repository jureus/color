<?
namespace Aspro\Phootags\Components;

use Bitrix\Main\Loader,
	Bitrix\Main\Localization\Loc,
	Bitrix\Main\Web\Json,
	Bitrix\Main\SystemException,
	Aspro\Phototags\General,
	Aspro\Phototags\ORM\TagsTable;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

define('NO_KEEP_STATISTIC', true);
define('NOT_CHECK_PERMISSIONS', true);
define('DisableEventsCheck', true);

$lang = isset($_REQUEST['lang']) ? trim($_REQUEST['lang']) : LANGUAGE_ID;
Loc::setCurrentLang($lang);
Loc::loadMessages(__FILE__);

class ItemController extends \Bitrix\Main\Engine\Controller {
	const moduleId = 'aspro.phototags';

	public function configureActions() {
		return [
			'getTagsContent' => [
				'prefilters' => [],
			],
		];
	}

	public function getTagsContentAction($ids, $sessid, $lang) {
		$tmp = $this->action();

        return $tmp['content'];
	}

	protected function prepare() {
        $this->includeModules();

        $componentName = 'aspro:phototags.item';

        $request = \Bitrix\Main\Application::getInstance()->getContext()->getRequest();
        $request->addFilter(new \Bitrix\Main\Web\PostDecodeFilter);

        $sessid = $request->get('sessid');
        $lang = $request->get('lang');
        $siteId = $request->get('siteId');
        $signedParameters = $request->get('signedParams');
		
        $this->checkSession($sessid);
        $this->checkSite($siteId);
		
        $signer = new \Bitrix\Main\Component\ParameterSigner;
        $arParams = $signer->unsignParameters(str_replace(':', '.', $componentName), $signedParameters);
		
        $arParams['CUSTOM_LANGUAGE_ID'] = $lang;
        $arParams['CUSTOM_SITE_ID'] = $siteId;
		
        $template = $arParams['COMPONENT_TEMPLATE'] ?: '';

		$parentComponent = false;
		if (
			strlen($arParams['PARENT_COMPONENT'] ?? '') &&
			strlen($arParams['PARENT_COMPONENT_TEMPLATE'] ?? '') &&
			strlen($arParams['PARENT_COMPONENT_PAGE'] ?? '')
		) {
			$parentComponent = new \CBitrixComponent();
			if ($parentComponent->InitComponent($arParams['PARENT_COMPONENT'])) {
				$parentComponent->setTemplateName($arParams['PARENT_COMPONENT_TEMPLATE']);
				$parentComponent->initComponentTemplate($arParams['PARENT_COMPONENT_PAGE'], SITE_ID);
			}
		}

        return [
            'parentComponent' => $parentComponent,
			'componentName' => $componentName,
            'template' => $template,
            'arParams' => $arParams,
        ];
    }

	protected function action() {
        $tmp = $this->prepare();

        $GLOBALS['APPLICATION']->RestartBuffer();
        $result = $GLOBALS['APPLICATION']->IncludeComponent(
			$tmp['componentName'],
			$tmp['template'],
			$tmp['arParams'],
			$tmp['parentComponent'],
			['HIDE_ICONS' => 'Y']
		);
		$content = ob_get_contents();
		$content = $GLOBALS['APPLICATION']->EndBufferContent($content);
		
        return [
            'result' => $result,
            'content' => $content,
        ];
    }

	protected function includeModules() {
		if (!Loader::includeModule(static::moduleId)) {
			throw new SystemException(Loc::getMessage('ASPRO_PHOTOTAGS_ITEM_ERROR_MODULE_NOT_INSTALLED'));
		}

		Loader::includeModule('iblock');
	}

	protected function checkSession($sessid) {
		if ($sessid !== bitrix_sessid()) {
			throw new SystemException(Loc::getMessage('ASPRO_PHOTOTAGS_ITEM_ERROR_BAD_SESSID'));
		}
	}

	protected function checkSite($siteId) {
        if (!$siteId) {
            throw new SystemException(Loc::getMessage('ASPRO_PHOTOTAGS_ITEM_ERROR_BAD_SITE'));
        }
		else {
            $arSite = \CSite::GetByID($siteId)->Fetch();
            if (!$arSite) {
                throw new SystemException(Loc::getMessage('ASPRO_PHOTOTAGS_ITEM_ERROR_BAD_SITE'));
            }
        }
    }
}