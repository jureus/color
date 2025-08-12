<?php

namespace Aspro\Premier\Video;

use Aspro\Functions\CAsproPremier as SolutionFunctions;

/**
 * videoSrc available values
 * YOTUBE:
 * https://youtu.be/WxUOLN933Ko
 * <iframe width="560" height="315" src="https://www.youtube.com/embed/WxUOLN933Ko" frameborder="0" allowfullscreen></iframe>
 * VIMEO:
 * https://vimeo.com/211336204
 * <iframe src="https://player.vimeo.com/video/211336204?title=0&byline=0&portrait=0" width="640" height="360" frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
 * RUTUBE:
 * <iframe width="720" height="405" src="//rutube.ru/play/embed/10314281" frameborder="0" webkitAllowFullScreen mozallowfullscreen allowfullscreen></iframe>
 */
class Block
{
	protected $src = '';
	protected $player = '';
	public bool $isExists = false;

	public function __construct(string $videoSource = '', string $videoSrc = '', string $videoFileID = '')
	{
		if ($videoFileID) {
			$videoFileSrc = \CFile::GetPath($videoFileID);
		}

		if ($videoSource === 'LINK' && strlen($videoSrc)) {
			$this->player = 'YOUTUBE';
			$videoSrc = htmlspecialchars_decode($videoSrc);
			if (strpos($videoSrc, 'iframe') !== false) {
				$re = '/<iframe.*src=\"(.*)\".*><\/iframe>/isU';
				preg_match_all($re, $videoSrc, $arMatch);
				$videoSrc = $arMatch[1][0];
			}
			$this->src = $videoSrc;

			switch ($videoSrc) {
				case (($v = strpos($videoSrc, 'vimeo.com/')) !== false):
					$this->player = 'VIMEO';
					if (strpos($videoSrc, 'player.vimeo.com/') === false) {
						$this->src = str_replace('vimeo.com/', 'player.vimeo.com/', $this->src);
					}

					if (strpos($videoSrc, 'vimeo.com/video/') === false) {
						$this->src = str_replace('vimeo.com/', 'vimeo.com/video/', $this->src);
					}

					break;
				case (($v = strpos($videoSrc, 'rutube.ru/')) !== false):
					$this->player = 'RUTUBE';
					break;
				case (strpos($videoSrc, 'watch?') !== false && ($v = strpos($videoSrc, 'v=')) !== false):
					$this->src = 'https://www.youtube.com/embed/' . substr($videoSrc, $v + 2, 11);
					break;
				case (strpos($videoSrc, 'youtu.be/') !== false && $v = strpos($videoSrc, 'youtu.be/')):
					$this->src = 'https://www.youtube.com/embed/' . substr($videoSrc, $v + 9, 11);
					break;
				case (strpos($videoSrc, 'embed/') !== false && $v = strpos($videoSrc, 'embed/')):
					$this->src = 'https://www.youtube.com/embed/' . substr($videoSrc, $v + 6, 11);
					break;
			}

			$bVideoPlayerYoutube = $this->player === 'YOUTUBE';
			$bVideoPlayerVimeo = $this->player === 'VIMEO';
			$bVideoPlayerRutube = $this->player === 'RUTUBE';

			if (strlen($this->src)) {
				$this->src = trim(
					$this->src .
						($bVideoPlayerYoutube ? '?autoplay=1&enablejsapi=1&controls=0&showinfo=0&rel=0&disablekb=1&iv_load_policy=3' : 
						($bVideoPlayerVimeo ? '?autoplay=1&badge=0&byline=0&portrait=0&title=0' : 
						($bVideoPlayerRutube ? '?quality=1&autoStart=0&sTitle=false&sAuthor=false&platform=someplatform' : '')))
				);
			}
		} elseif ($videoSource === 'PROPERTY' && strlen($videoFileSrc)) {
			$this->player = 'HTML5';
			$this->src = $videoFileSrc;
		}

		if ($this->src) {
			$this->isExists = true;
		}
	}

	public function show(array $arOptions = []): string
	{
		$arDefaultOptions = [
			'BLOCK_CLASS' => '',
			'BUTTON_CLASS' => '',
			'FILE' => 'video/video_block.php',
			'PLAYER' => $this->player,
			'SRC' => $this->src,
		];
		$arConfig = array_merge($arDefaultOptions, $arOptions);

		if (!$arConfig['PLAYER'] || !$arConfig['SRC']) return "No video available";
		if (!$arConfig['FILE']) return "No view available";

		$file = $arConfig['FILE'];
		unset($arConfig['FILE']);

		ob_start();
			SolutionFunctions::showBlockHtml([
				'FILE' => $file,
				'PARAMS' => $arConfig,
			]);
		$html = trim(ob_get_clean());

		return $html;
	}
}
