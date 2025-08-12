<?
namespace Aspro\Premier\Agents;

use Bitrix\Main\Localization\Loc,
	Bitrix\Main\Loader;

use CPremier as Solution;

Loc::loadMessages(__FILE__);

class Common{
	public static function update($ID, $arFields = []){
		\CAgent::Update($ID, $arFields);
	}
}
