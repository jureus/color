<?php

function dtf($var, $filename = ""): void
{
	$arOptions = [
		'BACKTRACE_LEVEL' => 1,
	];

	Axi\Debug::dtf($var, $filename, $arOptions);
}

function dtfc($cookie, $var, $filename = ""): void
{
	$arOptions = [
		'BACKTRACE_LEVEL' => 1,
		'WITH_COOKIE'     => $cookie,
	];

	Axi\Debug::dtf($var, $filename, $arOptions);
}

function logtf($data, $fileName = "", $withTrace = false): void
{
	Axi\Debug::logtf($data, $fileName, $withTrace);
}
