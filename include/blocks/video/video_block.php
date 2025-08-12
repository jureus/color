<?
if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true ) die();

//options from \Aspro\Functions\CAsproPremier::showBlockHtml
$arOptions = $arConfig['PARAMS'];

$blockClassList = ['video-block vide-block--fancy'];
if ($arOptions['BLOCK_CLASS']) {
  $blockClassList[] = $arOptions['BLOCK_CLASS'];
}

$buttonClassList = ['video-block__play'];
if ($arOptions['BUTTON_CLASS']) {
  $buttonClassList[] = $arOptions['BUTTON_CLASS'];
}

$buttonClassList = TSolution\Utils::implodeClasses($buttonClassList);
$blockClassList = TSolution\Utils::implodeClasses($blockClassList);
?>
<div class="<?=$blockClassList;?> pointer">
  <div class="<?=$buttonClassList;?>"></div>
  <div class="video-block__fancy fancy btn--no-btn-appearance" role="button" tabindex="0" aria-label="play">
    <?if ($arOptions['PLAYER'] === 'HTML5'):?>
      <video class="company-item__video" muted playsinline controls loop>
        <source  class="video-content" src="#" data-src="<?=$arOptions['SRC'];?>" type='video/mp4; codecs="avc1.42E01E, mp4a.40.2"' />
      </video>
    <?else:?>
      <iframe class="company-item__video-iframe" data-src="<?=$arOptions['SRC'];?>"></iframe>
    <?endif;?>
  </div>
</div>