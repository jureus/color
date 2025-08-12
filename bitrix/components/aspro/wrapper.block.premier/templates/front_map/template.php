<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<?use \Bitrix\Main\Localization\Loc;?>
<?$frame = $this->createFrame()->begin('');?>
	<div class="ajax-container ajax-container--map" hidden></div>
	<div class="maxwidth-theme">
		<div class="block__top d-flex align-items-center justify-content-space-between gap gap--16 mb mb--32">
			<div class="block__title skeleton-item skeleton-item--block skeleton-item--width button-rounded-x" style="--height: 32px;"></div>
		</div>
		<div class="skeleton-item skeleton-item--block outer-rounded-x"></div>
	</div>
	<?TSolution\Extensions::init(['skeleton', 'map.front']);?>
<?$frame->end();?>