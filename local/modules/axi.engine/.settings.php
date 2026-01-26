<?php

return [
	// настройки контроллеров
	'controllers' => [
		'value'    => [
			'defaultNamespace' => '\\Axi\\Engine\\Controller',
		],
		'readonly' => true,
	],

	// основные настройки модуля
	// prodDomain, prodIP, prodDocumentRoot необходимо заполнить для максимально точной работы метода isProd()
	'app'         => [
		'value'    => [
			'prodDomain'       => 'xn--80aeabdl2b2assa8b.xn--p1ai',
			'prodIP'           => '46.149.227.226',
			'prodDocumentRoot' => '/var/www/bx132084/data/www/xn--80aeabdl2b2assa8b.xn--p1ai',
		],
		'readonly' => true,
	],

	// настройки для SEO
	'seo'         => [
		'value'    => [
			'ymec'           => false, // включить электронную коммерцию
			'redirect'       => true, // включить механизм редиректов
			'redirectLog'    => false, // включить запись редиректов в глобальный лог с ротацией
			'redirectParams' => [
				'FILE_CSV'                => __DIR__ . '/lib/Seo/redirects.csv', //Файл с редиректами
				'IGNORE_POST'             => 'Y', // Игнорировать POST запросы
				'IGNORE_AJAX'             => 'Y', // Игнорировать AJAX запросы
				'IGNORE_REQUEST'          => [ // Игнорировать если в запросе есть параметры
				                               'ajax_action',
				                               'is_ajax',
				                               'ajax',
				],
				'IGNORE_REQUEST_BY_VALUE' => [ // Игнорировать если в запросе параметры имеют значения
				                               'ajax_action' => 'Y',
				                               'is_ajax'     => 'Y',
				                               'ajax'        => 'Y',
				],
				'IGNORE_URLS'             => [ // Игнорировать если в урле присуптвуют строчки
				                               '/bitrix',
				                               '/_ajax',
				                               '/ajax',
				],
				'HTTP_HOST'               => '',         // Хост
				'USE_HTTPS'               => 'Y',        // Редирект на https
				'USE_WWW'                 => 'N',        // Редирект на www или убирать www
				'REMOVE_INDEX'            => 'Y',        // Редирект с index.php / html
				'REMOVE_DOUBLE_SLASH'     => 'Y',        // Редирект с адресов с двойными слешами
				'CORRECT_AMP'             => 'Y',        // Заменять $amp; на &
				'ADD_TRAILING_SLASH'      => 'Y',        // Добавлять завершающий слеш
				'REMOVE_GET_PARAMS'       => [],         // Массив удаляемых GET параметров
				'IBLOCKS'                 => [ // Проверка соответствии с настройками инфоблока
				                               // 'часть урла' => 'ID инфоблока',
				                               // 'catalog' => 1,
				                               // 'product' => 1,
				                               // 'news'    => 25,
				],
				'FUNCTIONS'               => [ // Методы класса для дополнительных редиректов
				                               // 'protectTestPhp',  // Пример функции дополнительного редиректа
				                               // 'urlToLower', // после того, как исправили коды элементов
				                               // 'catalogRedirect', // после того, как перенесли детальные каталога в /product/
				],
				// отдельные настройки для тестовых копий
				'TEST_URLS'               => ['axitest'],
				'TEST_PARAMS'             => [
					'USE_HTTPS' => 'N',
					'USE_WWW'   => 'N',
					'HTTP_HOST' => '',
				],
			],
			/* Кастомная генерация sitemap.xml */
			'sitemapXmlSite' => 's1',                     /* ID сайта */
			'sitemapXmlUseHttps' => true,                 /* Использовать https */
			'sitemapXmlParams' => [
				'IBLOCK' => [                             /* Инфоблоки */
					[
						/* Товары */
						'IBLOCK_ID'      => 14,            /* ID инфоблока */
						'SECTION'        => 'Y',          /* Y/N - влючать ли разделы инфоблока */
						'SECTION_FILTER' => [],           /* Фильтр для разделов */
						'DETAIL'         => 'Y',          /* Y/N - влючать ли страницы элементов инфоблока */
						'DETAIL_FILTER'  => [],           /* Фильтр для элементов инфоблока */
					],
					[
						/* Магазины */
						'IBLOCK_ID'      => 11,
						'SECTION'        => 'N',
						'SECTION_FILTER' => [],
						'DETAIL'         => 'Y',
						'DETAIL_FILTER'  => [],
					],
				],
				'MENU' => [                     /* Пути до меню из которых взять ссылки */
					'/.top.menu.php',
					'/.bottom5.menu.php',
					'/company/.left.menu.php',
					'/legal-info/.left.menu.php',
				],
				'URLS' => [                     /* URLs добавить */
					'https://xn--80aeabdl2b2assa8b.xn--p1ai/',
				],
				'IGNORE' => [                   /* Игнорируемые URLs */
					'https://xn--80aeabdl2b2assa8b.xn--p1ai/info/',
				],
				'MAX_URLS_IN_SITEMAP' => 5000  /* Максимальное кол-во ссылок в одном файле */
			],
		],
		'readonly' => true,
	],

	// настройки интеграции с Б24
	'b24rest'     => [
		'value'    => [
			// хуки
			'hook'        => [
				'default' => '',
			],
			// ответственные по сущностям
			'responsible' => [
				'test' => 1, // ??? - применится по умолчания для !isProd() среды для любой сущности
				'lead' => 1, // ???
				'task' => 1, // ???
			],
			'ignoreSSL'   => true,
			'debug'       => false, // запись запросов в глобальные логи. По функциям, с ротацией
		],
		'readonly' => true,
	],

	// Настройки безопасности
	'security'    => [
		'value'    => [
			'CheckRequest'    => 'Y',      // Проверять запросы на попытки внедрения вирусов
			'BlockBadRequest' => 'Y',      // Блокировать подозрительные запросы
			'BlockIP'         => 'N',      // !!!! Прежде чем включить, надо проверить что App::getClientIp() возвращает реальный IP адрес
			'BlockTime'       => '+1 hour', // время блокировки IP адреса
			'whiteIP'         => [
				"46.149.227.2", //AXI офис
				"46.149.225.204", //AXI офис
				"46.149.225.205", //AXI офис
				"127.0.0.1", //Local ip
				"192.168.*", //Local ip
				"10.10.*", //Local ip
				"172.16.*", //Local ip
			],
		],
		'readonly' => true,
	],
];
