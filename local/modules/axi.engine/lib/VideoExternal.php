<?php

namespace Axi;

class VideoExternal
{
	public static function getPoster($link): string
	{
		$posterSrc = PATH_NO_PRODUCT_IMAGE;

		if (mb_substr_count($link, 'youtube') > 0) {
			preg_match("#([\/|\?|&]vi?[\/|=]|youtu\.be\/|embed\/)([a-zA-Z0-9_-]+)#", $link, $matches);
			$youtubeCode = end($matches);
			$posterSrc   = "https://img.youtube.com/vi/{$youtubeCode}/hqdefault.jpg";
		}

		return $posterSrc;
	}
}
