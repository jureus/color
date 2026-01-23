<?php

namespace Design2u\Syncms\Agents;

use Design2u\Syncms\Configurations\Main;

class ConcurrencyGuard
{
    private static array $orderLocks = [];
    const WEBHOOKS_MUTEX_SETTING = "webhooksWorkerMutexFlag";
    const PRODUCT_FOLDER_MUTEX_SETTING = "productFolderWorkerMutexFlag";
    const PRODUCT_MUTEX_SETTING = "productWorkerMutexFlag";
    const VARIANT_MUTEX_SETTING = "variantWorkerMutexFlag";
    const BUNDLE_MUTEX_SETTING = "bundleWorkerMutexFlag";
    const QUANTITY_MUTEX_SETTING = "quantityWorkerMutexFlag";
    const IMAGES_MUTEX_SETTING = "imagesWorkerMutexFlag";
    const DISCOUNT_MUTEX_SETTING = "discountWorkerMutexFlag";

    const WEBHOOKS_MUTEX_TIMER_SETTING = "webhooksWorkerMutexTimer";
    const PRODUCT_FOLDER_MUTEX_TIMER_SETTING = "productFolderWorkerMutexTimer";
    const PRODUCT_MUTEX_TIMER_SETTING = "productWorkerMutexTimer";
    const VARIANT_MUTEX_TIMER_SETTING = "variantWorkerMutexTimer";
    const BUNDLE_MUTEX_TIMER_SETTING = "bundleWorkerMutexTimer";
    const QUANTITY_MUTEX_TIMER_SETTING = "quantityWorkerMutexTimer";
    const IMAGES_MUTEX_TIMER_SETTING = "imagesWorkerMutexTimer";
    const DISCOUNT_MUTEX_TIMER_SETTING = "discountWorkerMutexTimer";

    public static function lockByCodeSettings(string $codeMutexSetting, string $codeTimerSetting, int $tryExpiresAt): bool
    {
        $mainSettings = new Main();
        $mutexFlag = $mainSettings->getStringSetting($codeMutexSetting, "N");
        if ($mutexFlag == 'Y') {
            $mutexTimer = $mainSettings->getIntSetting($codeTimerSetting);
            if ($mutexTimer > $tryExpiresAt) {
                $mainSettings->setIntSetting($codeTimerSetting, 0);
                $mainSettings->setStringSetting($codeMutexSetting, "N");

                return false;
            }

            $mainSettings->setIntSetting($codeTimerSetting, ++$mutexTimer);

            return false;
        }
        $mainSettings->setStringSetting($codeMutexSetting, "Y");

        return true;
    }

    public static function unlockByCodeSettings(string $codeMutexSetting, string $codeTimerSetting): void
    {
        $mainSettings = new Main();
        $mainSettings->setIntSetting($codeTimerSetting, 0);
        $mainSettings->setStringSetting($codeMutexSetting, "N");
    }

    public static function lockProductFolderThread(int $tryExpiresAt = 20): bool
    {
        return self::lockByCodeSettings(
            self::PRODUCT_FOLDER_MUTEX_SETTING,
            self::PRODUCT_FOLDER_MUTEX_TIMER_SETTING,
            $tryExpiresAt
        );
    }

    public static function lockProductThread(int $tryExpiresAt = 20): bool
    {
        return self::lockByCodeSettings(
            self::PRODUCT_MUTEX_SETTING,
            self::PRODUCT_MUTEX_TIMER_SETTING,
            $tryExpiresAt
        );
    }

    public static function lockVariantThread(int $tryExpiresAt = 20): bool
    {
        return self::lockByCodeSettings(
            self::VARIANT_MUTEX_SETTING,
            self::VARIANT_MUTEX_TIMER_SETTING,
            $tryExpiresAt
        );
    }

    public static function lockBundleThread(int $tryExpiresAt = 20): bool
    {
        return self::lockByCodeSettings(
            self::BUNDLE_MUTEX_SETTING,
            self::BUNDLE_MUTEX_TIMER_SETTING,
            $tryExpiresAt
        );
    }

    public static function lockQuantityThread(int $tryExpiresAt = 20): bool
    {
        return self::lockByCodeSettings(
            self::QUANTITY_MUTEX_SETTING,
            self::QUANTITY_MUTEX_TIMER_SETTING,
            $tryExpiresAt
        );
    }

    public static function lockImagesThread(int $tryExpiresAt = 20): bool
    {
        return self::lockByCodeSettings(
            self::IMAGES_MUTEX_SETTING,
            self::IMAGES_MUTEX_TIMER_SETTING,
            $tryExpiresAt
        );
    }

    public static function lockDiscountThread(int $tryExpiresAt = 20): bool
    {
        return self::lockByCodeSettings(
            self::DISCOUNT_MUTEX_SETTING,
            self::DISCOUNT_MUTEX_TIMER_SETTING,
            $tryExpiresAt
        );
    }

    public static function lockWebhookThread(int $tryExpiresAt = 20): bool
    {
        return self::lockByCodeSettings(
            self::WEBHOOKS_MUTEX_SETTING,
            self::WEBHOOKS_MUTEX_TIMER_SETTING,
            $tryExpiresAt
        );
    }

    public static function unlockProductFolderThread(): void
    {
        self::unlockByCodeSettings(
            self::PRODUCT_FOLDER_MUTEX_SETTING,
            self::PRODUCT_FOLDER_MUTEX_TIMER_SETTING
        );
    }

    public static function unlockProductThread(): void
    {
        self::unlockByCodeSettings(
            self::PRODUCT_MUTEX_SETTING,
            self::PRODUCT_MUTEX_TIMER_SETTING
        );
    }

    public static function unLockVariantThread(): void
    {
        self::unlockByCodeSettings(
            self::VARIANT_MUTEX_SETTING,
            self::VARIANT_MUTEX_TIMER_SETTING
        );
    }

    public static function unlockBundleThread(): void
    {
        self::unlockByCodeSettings(
            self::BUNDLE_MUTEX_SETTING,
            self::BUNDLE_MUTEX_TIMER_SETTING
        );
    }

    public static function unlockQuantityThread(): void
    {
        self::unlockByCodeSettings(
            self::QUANTITY_MUTEX_SETTING,
            self::QUANTITY_MUTEX_TIMER_SETTING
        );
    }

    public static function unlockImagesThread(): void
    {
        self::unlockByCodeSettings(
            self::IMAGES_MUTEX_SETTING,
            self::IMAGES_MUTEX_TIMER_SETTING
        );
    }

    public static function unlockDiscountThread(): void
    {
        self::unlockByCodeSettings(
            self::DISCOUNT_MUTEX_SETTING,
            self::DISCOUNT_MUTEX_TIMER_SETTING
        );
    }

    public static function unlockWebhookThread(): void
    {
        self::unlockByCodeSettings(
            self::WEBHOOKS_MUTEX_SETTING,
            self::WEBHOOKS_MUTEX_TIMER_SETTING
        );
    }

	public static function lockOrderThread(int $orderId): bool
	{
		if ($orderId <= 0) {
			return false;
		}

		if (isset(self::$orderLocks[$orderId])) {
			return true;
		}

		$root = rtrim((string)($_SERVER['DOCUMENT_ROOT'] ?? ''), '/');
		if ($root === '') {
			return false;
		}

		$dir = $root . '/upload/design2u.syncms/locks/orders';
		if (!is_dir($dir)) {
			@mkdir($dir, 0775, true);
		}

		$path = $dir . '/' . $orderId . '.lock';
		$fh   = @fopen($path, 'c+');
		if (!$fh) {
			return false;
		}

		if (!@flock($fh, LOCK_EX | LOCK_NB)) {
			@fclose($fh);
			return false;
		}

		self::$orderLocks[$orderId] = $fh;
		return true;
	}

	public static function unlockOrderThread(int $orderId): void
	{
		if ($orderId <= 0) {
			return;
		}
		if (!isset(self::$orderLocks[$orderId])) {
			return;
		}
		$fh = self::$orderLocks[$orderId];
		unset(self::$orderLocks[$orderId]);
		try {
			@flock($fh, LOCK_UN);
		} catch (\Throwable) {
		}
		@fclose($fh);
	}
}