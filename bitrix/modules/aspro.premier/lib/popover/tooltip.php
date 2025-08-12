<?
namespace Aspro\Premier\Popover;

use CPremier as Solution,
	Aspro\Premier\Functions\Extensions;

class Tooltip extends Base {
	protected static function getContentClass() :string {
		return 'xpopover-content--mobile-center';
	}
	
	public function __construct() {
		return parent::__construct(
			[
				'offset' => ['-15px', '-5px'],
				'trigger' => 'click',
			],
			function ($text) {
				?>
				<?=$text?>
				<?
			}
		);
	}
}