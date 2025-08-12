<?php

namespace Axi;

class Date
{
	public const AR_MONTH = [
		'January',
		'February',
		'March',
		'April',
		'May',
		'June',
		'July',
		'August',
		'September',
		'October',
		'November',
		'December',
	];

	public static function getRuDay($day): string
	{
		$ar = [
			'Monday'    => 'Понедельник',
			'Tuesday'   => 'Вторник',
			'Wednesday' => 'Среда',
			'Thursday'  => 'Четверг',
			'Friday'    => 'Пятница',
			'Saturday'  => 'Суббота',
			'Sunday'    => 'Воскресенье',
		];

		return $ar[$day];
	}

	public static function getRuDayShort($day): string
	{
		$ar = [
			'Mon' => 'Пн',
			'Tue' => 'Вт',
			'Wed' => 'Ср',
			'Thu' => 'Чт',
			'Fri' => 'Пт',
			'Sat' => 'Сб',
			'Sun' => 'Вс',
		];

		return $ar[$day];
	}

	/**
	 * @param string $month date('F');
	 * @param bool $forDate
	 *
	 * @return string
	 */
	public static function getRuMonth($month, $forDate = false): string
	{
		$ar = [
			'January'   => $forDate ? 'Января' : 'Январь',
			'February'  => $forDate ? 'Февраля' : 'Февраль',
			'March'     => $forDate ? 'Марта' : 'Март',
			'April'     => $forDate ? 'Апреля' : 'Апрель',
			'May'       => $forDate ? 'Мая' : 'Май',
			'June'      => $forDate ? 'Июня' : 'Июнь',
			'July'      => $forDate ? 'Июля' : 'Июль',
			'August'    => $forDate ? 'Августа' : 'Август',
			'September' => $forDate ? 'Сентября' : 'Сентябрь',
			'October'   => $forDate ? 'Октября' : 'Октябрь',
			'November'  => $forDate ? 'Ноября' : 'Ноябрь',
			'December'  => $forDate ? 'Декабря' : 'Декабрь',
		];

		return $ar[$month];
	}

	public static function getRuMonthShort($month): string
	{
		$ar = [
			'Jan' => 'Янв',
			'Feb' => 'Фев',
			'Mar' => 'Март',
			'Apr' => 'Апр',
			'May' => 'Май',
			'Jun' => 'Июнь',
			'Jul' => 'Июль',
			'Aug' => 'Авг',
			'Sep' => 'Сен',
			'Oct' => 'Окт',
			'Nov' => 'Ноя',
			'Dec' => 'Дек',
		];

		return $ar[$month];
	}

	public static function getBxDateTimeFromTString($time): \Bitrix\Main\Type\DateTime
	{
		$phpTime = \DateTime::createFromFormat("Y-m-d\TH:i:s", $time);

		return \Bitrix\Main\Type\DateTime::createFromPhp($phpTime);
	}
}
