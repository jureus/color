<?php

namespace Axi;

use Bitrix\Main\Application;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Data\Cache as BXCache;
use Bitrix\Main\Data\TaggedCache;
use Bitrix\Main\Diag\Helper;
use Bitrix\Main\SystemException;
use Exception;

use const SITE_ID;

class Cache
{
	public const BASE_PATH = "axi_cache/";

	private ?BXCache $currentCache;
	private int $ttl;
	private string $cacheId;
	private string $path;

	private TaggedCache $taggedCache;
	private array $arTag = [];

	/**
	 * $obCache = new \Axi\Cache('1hour', ['some-string']);
	 * if ($obCache->startCache()) {
	 * try {
	 * $cachedData = ['SOME' => 'DATA'];
	 * } catch (Exception $e) {
	 * $obCache->abortCache();
	 * throw $e;
	 * }
	 * $obCache->endCache($cachedData);
	 * } else {
	 * $cachedData = $obCache->getCacheData();
	 * }
	 *
	 * @param string $ttl  strtotime() compatible string
	 * @param array $arCacheId  An optional addition for cache key
	 */
	public function __construct(string $ttl = "1hour", array $arCacheId = [], string $path = "")
	{
		if (!$path) {
			$arTraceLastFile = Helper::getBackTrace(2)[1];
			$classEscaped    = str_replace('\\', '', $arTraceLastFile['class']);
			$path            = Fields::translit(trim("{$classEscaped}-{$arTraceLastFile['function']}"));
		}

		$this->ttl          = strtotime($ttl, 0);
		$this->cacheId      = $this->getCacheKey($arCacheId);
		$this->path         = self::BASE_PATH . $path;
		$this->currentCache = BXCache::createInstance();

		$this->taggedCache = Application::getInstance()->getTaggedCache();
	}

	public function addTag(string $tag): void
	{
		$this->arTag[] = $tag;
	}

	/**
	 * Function leaves the ability to modify cache key in the future.
	 *
	 * @param array $cacheId
	 *
	 * @return string Cache key to be used in CPHPCache()
	 */
	final protected function getCacheKey(array $cacheId = []): string
	{
		if (!is_array($cacheId)) {
			$cacheId = [(string)$cacheId];
		}

		$cacheId['SITE_ID']     = SITE_ID;
		$cacheId['LANGUAGE_ID'] = LANGUAGE_ID;
		// if there are two or more caches with the same id, but with different cache_time, make them separate
		$cacheId['CACHE_TIME'] = $this->ttl;

		if (defined("SITE_TEMPLATE_ID")) {
			$cacheId['SITE_TEMPLATE_ID'] = SITE_TEMPLATE_ID;
		}

		return md5(serialize($cacheId));
	}

	/**
	 * Delete folder in self::BASE_PATH directory
	 *
	 * @param string $path  path in self::BASE_PATH directory (ex: 'axi:personal.order.stats/2')
	 *
	 * @return void
	 */
	public static function clear(string $path): void
	{
		$path = self::BASE_PATH . $path;
		BXCache::clearCache($path);
	}

	/**
	 * Function checks if cacheing is enabled in component parameters
	 *
	 * @return bool
	 */
	final public function isCacheEnabled(): bool
	{
		try {
			return Option::get("main", "component_cache_on", "Y") == "Y";
		} catch (Exception $exception) {
			return false;
		}
	}

	/**
	 * Function perform start of cache process, if needed
	 *
	 * @return bool True, if cache content needs to be generated, false if cache is valid and can be read
	 */
	final public function startCache(): bool
	{
		if (!$this->isCacheEnabled()) {
			return true;
		}

		$needCreateCache = $this->currentCache->startDataCache($this->ttl, $this->cacheId, $this->path);

		if ($needCreateCache && !empty($this->arTag)) {
			$this->taggedCache->startTagCache($this->path);
			foreach ($this->arTag as $tag) {
				$this->taggedCache->registerTag($tag);
			}
		}

		return $needCreateCache;
	}

	/**
	 * Function perform start of cache process, if needed
	 *
	 * @param array $data  Data to be stored in the cache
	 *
	 * @return void
	 * @throws \Bitrix\Main\SystemException
	 */
	final public function endCache(array $data = []): void
	{
		if (!$this->isCacheEnabled()) {
			return;
		}

		if (is_null($this->currentCache)) {
			throw new SystemException('Cache were not started');
		}

		if (!empty($this->arTag)) {
			$this->taggedCache->endTagCache();
		}

		$this->currentCache->endDataCache($data);
		$this->currentCache = null;
	}

	/**
	 * Function discard cache generation
	 *
	 * @return void
	 * @throws SystemException
	 */
	final public function abortCache(): void
	{
		if (!$this->isCacheEnabled()) {
			return;
		}

		if (is_null($this->currentCache)) {
			throw new SystemException('Cache were not started');
		}

		if (!empty($this->arTag)) {
			$this->taggedCache->abortTagCache();
		}

		$this->currentCache->abortDataCache();
		$this->currentCache = null;
	}

	/**
	 * Function return data stored in cache
	 *
	 * @throws SystemException
	 */
	final public function getCacheData(): array
	{
		if (!$this->isCacheEnabled()) {
			return [];
		}

		if (is_null($this->currentCache)) {
			throw new SystemException('Cache were not started');
		}

		return $this->currentCache->getVars();
	}
}
