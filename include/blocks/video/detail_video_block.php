<?if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();?>

<?//options from \Aspro\Functions\CAsproPremier::showBlockHtml?>
<?
$arOptions = (array)$arConfig['PARAMS'];
if (!isset($arOptions['VIDEO']) || !$arOptions['VIDEO']) return;

$bOneVideo = count((array)$arOptions['VIDEO']) == 1;

$gridClass = [TSolution\Functions::getGridClassByCount(['992', '768'], $bOneVideo ? 1 : 3)];
$skeletonClass = ['ui-card__image skeleton skeleton-item'];
$videoBlockClass = ['video-js ui-card button-rounded-x'];
$videoWrapperClass = ['video-block video-block--inline-video video_body video_from_file'];

if (!$bOneVideo) {
	$gridClass[] = 'mobile-scrolled mobile-offset mobile-scrolled--items-2';
	$skeletonClass[] = 'height-fit-content width-100';
	$videoBlockClass[] = 'ui-card__image height-fit-content';
	$videoWrapperClass[] = 'skeleton skeleton-item';
}

$gridClass = TSolution\Utils::implodeClasses($gridClass);
$skeletonClass = TSolution\Utils::implodeClasses($skeletonClass);
$videoBlockClass = TSolution\Utils::implodeClasses($videoBlockClass);
$videoWrapperClass = TSolution\Utils::implodeClasses($videoWrapperClass);
?>
<div class="hidden_print">
	<div class="video_block appear-block">
		<div class="grid-list <?=$gridClass;?>">
			<?foreach ($arOptions['VIDEO'] as $v => $value):?>
				<div class="grid-list__item item button-rounded-x">
					<?if (is_array($value)):?>
						<?$videoMimeType = TSolution\Functions::getMimeContentType($_SERVER['DOCUMENT_ROOT'].$value['path']);?>
						<div class="<?=$videoWrapperClass;?>">
							<video class="<?=$videoBlockClass;?>" 
								id="js-video_<?=$v;?>"
								width="<?=$bOneVideo ? $value['width'] : 'auto';?>" 
								height="<?=$bOneVideo ? $value['height'] : 'auto';?>" 
								controls="controls" 
								preload="metadata" 
								data-setup="{}"
							>
								<source src="<?=$value['path'];?>" type="<?=$videoMimeType;?>" />
								<p class="vjs-no-js">
									To view this video please enable JavaScript, and consider upgrading to a web browser that supports HTML5 video
								</p>
							</video>
						</div>
					<?elseif (strpos($value, 'iframe')):?>
						<?
						$value = str_replace('src', 'data-src', $value);

						if (strpos($value, 'class=') !== false) {
							$value = str_replace(
								['class="', "class='"],
								['class="'.$skeletonClass ,"class='".$skeletonClass],
								$value
							);
						} else {
							$value = str_replace('data-src', 'class="'.$skeletonClass.'" data-src', $value);
						}
						?>
						<?if ($bOneVideo):?>
							<?=$value;?>
						<?else:?>
							<div class="video_body ui-card">
								<?$value = str_replace(['width=', 'height='], ['data-width=', 'data-height='], $value);?>
								<?=$value;?>
							</div>
						<?endif;?>
					<?else:?>
						<?=$value;?>
					<?endif;?>
				</div>
			<?endforeach;?>
		</div>
	</div>
</div>