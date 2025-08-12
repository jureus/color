<?php

namespace Axi\Traits;

trait Singleton
{
	private static $instance;

	private function __construct()
	{
	}

	public static function getInstance(): static
	{
		if (empty(self::$instance)) {
			self::$instance = new static();
		}

		return self::$instance;
	}

	private function __clone()
	{
	}

	private function __wakeup()
	{
	}
}