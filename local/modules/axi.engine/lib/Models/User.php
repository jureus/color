<?php

namespace Axi\Models;

use Axi\Fields;
use Bitrix\Main\Error;
use Bitrix\Main\Result;
use Bitrix\Main\Sms\Event;
use Bitrix\Main\Type\DateTime;
use Bitrix\Main\UserPhoneAuthTable;
use Bitrix\Main\UserTable;
use CAllUser;
use CFile;
use CUser;

class User
{
	public const GROUP_ADMIN = 1;

	public static function sendCode($arForm): Result
	{
		$obResult = new Result();

		$phone = Fields::formatPhone($arForm['USER_PHONE'], 'e164');
		if (!$phone) {
			$obResult->addError(new Error("Не указан телефон."));

			return $obResult;
		}

		$arUser = User::getByLogin($phone);
		$userId = $arUser['ID'];

		if (!$userId) {
			$obResult->addError(new Error("Пользователь не существует."));
		}
		if (!$obResult->isSuccess()) {
			return $obResult;
		}

		//alowed only once in a minute
		$userPhone = UserPhoneAuthTable::getList([
			"select" => ["USER_ID", "DATE_SENT"],
			"filter" => [
				"=PHONE_NUMBER" => $phone,
			],
		])->fetchObject();
		if ($userPhone->getDateSent()) {
			$currentDateTime = new DateTime();
			$sentDateDiff    = $currentDateTime->getTimestamp() - $userPhone->getDateSent()->getTimestamp();
			if ($sentDateDiff < CAllUser::PHONE_CODE_RESEND_INTERVAL) {
				$obResult->addError(new Error("Срок предыдущего кода еще не истек."));

				return $obResult;
			}
		}

		[$code, $phoneNumber] = CUser::GeneratePhoneCode($userId);

		$sms = new Event(
			"SMS_USER_CONFIRM_NUMBER",
			[
				"USER_PHONE" => $phoneNumber,
				"CODE"       => $code,
			]
		);
		$sms->setSite(SITE_ID);
		$smsResult = $sms->send(true);

		if (!$smsResult->isSuccess()) {
			return $smsResult;
		}

		return $obResult;
	}

	public static function getByLogin($login): array
	{
		return self::getByFilter(['=LOGIN' => $login]);
	}

	public static function getByFilter($arFilter): array
	{
		$arUser = UserTable::getList([
			'filter' => $arFilter,
			'select' => [
				'ID',
				'XML_ID',
				'NAME',
				'LAST_NAME',
				'SECOND_NAME',
				'LOGIN',
				'EMAIL',
				'WORK_POSITION',
				'PERSONAL_PHOTO',
				'PHONE_NUMBER' => 'PHONE_AUTH.PHONE_NUMBER',
			],
			'order'  => ['ID' => 'ASC'],
		])->fetch();

		if ($arUser) {
			$arUser['FULL_NAME']          = trim("{$arUser['NAME']} {$arUser['LAST_NAME']}");
			$arUser['PHONE_NUMBER_PRINT'] = Fields::formatPhone($arUser['PHONE_NUMBER'], 'international');

			$arUser['GROUPS'] = CUser::GetUserGroup($arUser['ID']);

			if ($arUser['PERSONAL_PHOTO']) {
				$arUser['AVATAR'] = CFile::GetPath($arUser['PERSONAL_PHOTO']);
			}
		}

		return $arUser ?: [];
	}

	public static function checkCode($phone, $code): Result
	{
		$obResult = new Result();

		if (!preg_match('/^[0-9]{6}$/', $code)) {
			$obResult->addError(new Error('Не валидный код.'));
		}

		$phone       = Fields::formatPhone($phone, 'e164');
		$phoneRecord = UserPhoneAuthTable::getList([
			'filter' => [
				'=PHONE_NUMBER' => $phone,
			],
			'select' => ['USER_ID', 'PHONE_NUMBER', 'USER.ID', 'USER.ACTIVE'],
		])->fetchObject();

		if (!$phoneRecord) {
			$obResult->addError(new Error("Пользователь не существует."));
		}

		if (!$obResult->isSuccess()) {
			return $obResult;
		}

		if (!CUser::VerifyPhoneCode($phoneRecord->getPhoneNumber(), $code)) {
			$obResult->addError(new Error('Неверный код'));
		} else {
			$user = $phoneRecord->getUser();
			if ($user->getActive() == 'Y') {
				$obResult->setData(User::getById($user->getId()));
			}
		}

		return $obResult;
	}

	public static function getById($userId): array
	{
		return self::getByFilter(['=ID' => $userId]);
	}

	public static function restorePassword($login): Result
	{
		$obResult = new Result();

		if (Fields::isEmail($login)) {
			$obResult->addError(new Error("Логин должен быть номером телефона"));
		} else {
			$login = Fields::formatPhone($login, 'e164');
		}
		if (!$login) {
			$obResult->addError(new Error("Не указан логин"));
		}
		if (!$obResult->isSuccess()) {
			return $obResult;
		}

		$arUser = User::getByLogin($login);
		if (!$arUser) {
			$obResult->addError(new Error("Пользователь не существует."));

			return $obResult;
		}
		if ($_SESSION['SMS_PASSWORD_RESTORE'][$arUser['ID']] > time() - 180) {
			$obResult->addError(new Error("Вы уже запрашивали восстановление пароля менее 3 минут назад"));

			return $obResult;
		}

		$newPassword = CUser::GeneratePasswordByPolicy([2]);
		$obUser      = new CUser();
		$obUser->Update($arUser['ID'], [
			'PASSWORD'                => $newPassword,
			'UF_NEED_CHANGE_PASSWORD' => 1,
		]);
		if ($obUser->LAST_ERROR) {
			$errors = "Ошибка восстановления пароля<br>";
			$errors .= str_replace('<br>', "\n", $obUser->LAST_ERROR);
			$obResult->addError(new Error($errors));
		} else {
			$sms = new Event(
				"SMS_USER_RESTORE_PASSWORD",
				[
					"USER_PHONE" => $arUser['PHONE_NUMBER'],
					"PASSWORD"   => $newPassword,
				]
			);
			$sms->setSite(SITE_ID);
			$smsResult = $sms->send(true);
			$obResult->setData([
				'PASSWORD' => $newPassword,
				'SMS'      => $smsResult->getData(),
			]);

			unset($_SESSION['SMS_PASSWORD_RESTORE'][$arUser['ID']]);
			$_SESSION['SMS_PASSWORD_RESTORE'][$arUser['ID']] = time();
		}

		return $obResult;
	}
}
