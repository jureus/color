<?
namespace Aspro\Functions;

use Bitrix\Main\Application,
	Bitrix\Main\Web\DOM\Document,
	Bitrix\Main\Localization\Loc,
	Bitrix\Main\Web\DOM\CssParser,
	Bitrix\Main\Text\HtmlFilter,
	Bitrix\Main\IO\File,
	Bitrix\Main\IO\Directory,
	CPremier as Solution;

Loc::loadMessages(__FILE__);

//user custom functions

if(!class_exists("CAsproPremierCustom"))
{
	class CAsproPremierCustom{
		
	}
}?>