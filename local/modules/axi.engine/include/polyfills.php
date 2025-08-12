<?php

if (!function_exists('str_starts_with')) {
	function str_starts_with(string $haystack, string $needle): bool
	{
		return empty($needle) || strpos($haystack, $needle) === 0;
	}
}

/**
 * @see https://www.php.net/manual/en/function.str-contains
 */
if (!function_exists('str_contains')) {
	function str_contains(string $haystack, string $needle): bool
	{
		return empty($needle) || strpos($haystack, $needle) !== false;
	}
}

/**
 * @see https://www.php.net/manual/en/function.str-ends-with
 */
if (!function_exists('str_ends_with')) {
	function str_ends_with(string $haystack, string $needle): bool
	{
		return empty($needle) || substr($haystack, -strlen($needle)) === $needle;
	}
}

if (!function_exists('mb_str_starts_with')) {
	function mb_str_starts_with(string $haystack, string $needle): bool
	{
		return empty($needle) || mb_strpos($haystack, $needle) === 0;
	}
}

if (!function_exists('mb_str_contains')) {
	function mb_str_contains(string $haystack, string $needle): bool
	{
		return empty($needle) || mb_strpos($haystack, $needle) !== false;
	}
}

if (!function_exists('mb_str_ends_with')) {
	function mb_str_ends_with(string $haystack, string $needle): bool
	{
		return empty($needle) || mb_substr($haystack, -mb_strlen($needle)) === $needle;
	}
}

if (!function_exists('json_validate')) {
	function json_validate($json, $depth = 512, $flags = 0)
	{
		if (!is_string($json)) {
			return false;
		}
		try {
			json_decode($json, false, $depth, $flags | JSON_THROW_ON_ERROR);
			return true;
		} catch (\JsonException $e) {
			return false;
		}
	}
}
