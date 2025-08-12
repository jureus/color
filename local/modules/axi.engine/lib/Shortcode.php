<?php

namespace Axi;

use Axi\Traits\Singleton;

class Shortcode
{
	use Singleton;

	private $shortcodeList = [];

	public function addShortCode($shortCode, $function)
	{
		$this->shortcodeList[$shortCode] = $function;
	}

	public function do($content)
	{
		$shortcodeList = array_keys($this->shortcodeList);

		if (false === mb_strpos($content, '[')) {
			return $content;
		}

		preg_match_all('@\[([^<>&/\[\]\x00-\x20=]++)@', $content, $matches);
		$tagnames = array_intersect($shortcodeList, $matches[1]);

		if (empty($tagnames)) {
			return $content;
		}

		$pattern = self::getRegex($tagnames);
		$content = preg_replace_callback(
			"/$pattern/",
			function ($matches) {
				return $this->doTag($matches);
			},
			$content
		);
		return self::unescapeInvalidShortcodes($content);
	}

	private static function getRegex($tagnames = null)
	{
		$tagregexp = implode('|', array_map('preg_quote', $tagnames));

		return '\\['						   // Opening bracket.
			. '(\\[?)'						 // 1: Optional second opening bracket for escaping shortcodes: [[tag]].
			. "($tagregexp)"				   // 2: Shortcode name.
			. '(?![\\w-])'					 // Not followed by word character or hyphen.
			. '('							  // 3: Unroll the loop: Inside the opening shortcode tag.
			. '[^\\]\\/]*'					 // Not a closing bracket or forward slash.
			. '(?:'
			. '\\/(?!\\])'					 // A forward slash not followed by a closing bracket.
			. '[^\\]\\/]*'					 // Not a closing bracket or forward slash.
			. ')*?'
			. ')'
			. '(?:'
			. '(\\/)'						   // 4: Self closing tag...
			. '\\]'							 // ...and closing bracket.
			. '|'
			. '\\]'							 // Closing bracket.
			. '(?:'
			. '('							   // 5: Unroll the loop: Optionally, anything between the opening and closing shortcode tags.
			. '[^\\[]*+'						// Not an opening bracket.
			. '(?:'
			. '\\[(?!\\/\\2\\])'				// An opening bracket not followed by the closing shortcode tag.
			. '[^\\[]*+'						// Not an opening bracket.
			. ')*+'
			. ')'
			. '\\[\\/\\2\\]'					// Closing shortcode tag.
			. ')?'
			. ')'
			. '(\\]?)';						  // 6: Optional second closing brocket for escaping shortcodes: [[tag]].
	}

	private static function getAttributesRegex()
	{
		return '/([\w-]+)\s*=\s*"([^"]*)"(?:\s|$)|([\w-]+)\s*=\s*\'([^\']*)\'(?:\s|$)|([\w-]+)\s*=\s*([^\s\'"]+)(?:\s|$)|"([^"]*)"(?:\s|$)|\'([^\']*)\'(?:\s|$)|(\S+)(?:\s|$)/';
	}

	private static function parseAttributes($text)
	{
		$atts = array();
		$pattern = self::getAttributesRegex();
		$text = preg_replace("/[\x{00a0}\x{200b}]+/u", ' ', $text);
		if (preg_match_all($pattern, $text, $match, PREG_SET_ORDER)) {
			foreach ($match as $m) {
				if (!empty($m[1])) {
					$atts[strtolower($m[1])] = stripcslashes($m[2]);
				} elseif (!empty($m[3])) {
					$atts[strtolower($m[3])] = stripcslashes($m[4]);
				} elseif (!empty($m[5])) {
					$atts[strtolower($m[5])] = stripcslashes($m[6]);
				} elseif (isset($m[7]) && strlen($m[7])) {
					$atts[] = stripcslashes($m[7]);
				} elseif (isset($m[8]) && strlen($m[8])) {
					$atts[] = stripcslashes($m[8]);
				} elseif (isset($m[9])) {
					$atts[] = stripcslashes($m[9]);
				}
			}

			// Reject any unclosed HTML elements.
			foreach ($atts as &$value) {
				if (false !== strpos($value, '<')) {
					if (1 !== preg_match('/^[^<]*+(?:<[^>]*+>[^<]*+)*+$/', $value)) {
						$value = '';
					}
				}
			}
		} else {
			$atts = ltrim($text);
		}

		return $atts;
	}

	private static function unescapeInvalidShortcodes($content)
	{
		$trans = array(
			'&#91;' => '[',
			'&#93;' => ']',
		);

		return strtr($content, $trans);
	}


	private function doTag($m)
	{
		// Allow [[foo]] syntax for escaping a tag.
		if ('[' === $m[1] && ']' === $m[6]) {
			return substr($m[0], 1, -1);
		}

		$tag = $m[2];

		$arAttr = self::parseAttributes($m[3]);

		if (!isset($this->shortcodeList[$tag])) {
			return "";
		}

		$result = "";

		try {
			ob_start();
			dtfc('shortcode', ['shortcode' . __LINE__ => 'try RUN '. $this->shortcodeList[$tag] ]);
			$this->shortcodeList[$tag]($arAttr);
			$result = ob_get_contents();
			ob_end_clean();

		} catch (Exception $e) {
			return "";
		}

		return $result;
	}
}
