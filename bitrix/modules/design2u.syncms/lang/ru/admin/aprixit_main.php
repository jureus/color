<?
//Товары и основные настройки
$MESS['SYNC_LOG_ON'] = "Включить логирование";
$MESS['SYNC_LOG_OFF'] = "Выключить логирование";
$MESS['SYNC_LOG_CLEAR'] = "Очистить лог";
$MESS['SYNC_LOG_DESCRIPTION'] = "Для обновления логов необходимо обновить страницу.";
$MESS["TITLE_NOT_ACTIVE_START"] = "Необходимо ввести данные от аккаунта МойСклад на вкладке 'Авторизация'";
$MESS['APRIXIT_ADD'] = "Добавить";
$MESS['APRIXIT_REQUIRE_SETTINGS'] = "Обязательные настройки";

$MESS['SYNC_PROD_INTERVAL'] = "Периодичность синхронизации (мин)";
$MESS['SYNC_PROD_INTERVAL_NOTE'] = "Интервал времени в минутах, с которым будет запускатся синхронизация.";
$MESS['H1_SYNC'] = "Синхронизация с МС";
$MESS['AUTH_TAB'] = "Авторизация";
$MESS['AUTH_TAB_TITLE'] = "Авторизация в МойСклад";
$MESS['AUTH_TAB_SUBMIT'] = "Авторизоваться";
$MESS['AUTH_TAB_EXIT'] = "Разлогиниться";
$MESS['AUTH_TAB_LOGIN'] = "Логин";
$MESS['AUTH_TAB_LOGIN_EMPTY'] = "Логин не указан";
$MESS['AUTH_TAB_PASS'] = "Пароль";
$MESS['AUTH_TAB_PASS_EMPTY'] = "Пароль не указан";
$MESS['AUTH_OK_RESULT'] = "Вы успешно авторизовались";
$MESS['SYNC_PROD_TAB'] = "Синхронизация товаров";
$MESS['SYNC_PROD_TAB_START'] = "Включить синхронизацию товаров";
$MESS['SYNC_PROD_TAB_STOP'] = "Выключить синхронизацию товаров";
$MESS['SYNC_PROD_DESCRIPTION'] = "Синхронизировать описание товаров";

$MESS['SYNC_PROD_DEACTIVATE_FOLDERS'] = "Разделы на сайте, которых нет в МС";
$MESS['SYNC_PROD_DEACTIVATE_FOLDERS_NOTE'] = "Опция актуальна, только если выбрана синхронизация по древу разделов";
$MESS['SYNC_PROD_DEACTIVATE_FOLDERS_0'] = "Деактивировать";
$MESS['SYNC_PROD_DEACTIVATE_FOLDERS_1'] = "Не трогать";

$MESS['WEBHOOKS_ORDERS'] = "Вебхуки заказов и контрагентов";
$MESS['WEBHOOKS_PROD'] = "Вебхуки товаров, оприходований и разделов";
$MESS['ON'] = "Включить";
$MESS['WEBHOOKS_PROD_ON'] = "Синхронизация товаров";
$MESS['WEBHOOK_ORDER_CREATE'] = "Создание заказа";
$MESS['WEBHOOK_ORDER_UPDATE'] = "Обновление заказа";


$MESS['WEBHOOK_PAYMENTIN_CREATE'] = "Создание оплаты";
$MESS['WEBHOOK_PAYMENTIN_UPDATE'] = "Обновление оплаты";

$MESS['WEBHOOK_CASHIN_CREATE'] = "Создание приходного ордера";
$MESS['WEBHOOK_CASHIN_UPDATE'] = "Обновление приходного ордера";

// $MESS['WEBHOOK_USER_CREATE'] = "Создание контрагента";
$MESS['WEBHOOK_USER_UPDATE'] = "Обновление контрагента";

$MESS['WEBHOOK_PRODUCT_CREATE'] = "Создание товара";
$MESS['WEBHOOK_PRODUCT_UPDATE'] = "Обновление товара";
$MESS['WEBHOOK_BUNDLE_CREATE'] = "Создание комплекта";
$MESS['WEBHOOK_BUNDLE_UPDATE'] = "Обновление комплекта";
$MESS['WEBHOOK_POSTING_CREATE'] = "Создание оприходования";
$MESS['WEBHOOK_POSTING_UPDATE'] = "Обновление оприходования";
$MESS['WEBHOOK_FOLDER_CREATE'] = "Создание раздела";
$MESS['WEBHOOK_FOLDER_UPDATE'] = "Обновление раздела";

$MESS['WEBHOOK_SUPPLY_CREATE'] = "Создание приемки";
$MESS['WEBHOOK_SUPPLY_UPDATE'] = "Обновление приемки";

$MESS['WEBHOOK_PURCHASE_CREATE'] = "Создание возврата поставщикам";
$MESS['WEBHOOK_PURCHASE_UPDATE'] = "Обновление возврата поставщикам";

$MESS['WEBHOOK_PURCHASE_BUYER_CREATE'] = "Создание возврата покупателей";
$MESS['WEBHOOK_PURCHASE_BUYER_UPDATE'] = "Обновление возврата покупателей";

$MESS['WEBHOOK_LOSS_CREATE'] = "Создание списания";
$MESS['WEBHOOK_LOSS_UPDATE'] = "Обновление списания";

$MESS['WEBHOOK_MOVE_CREATE'] = "Создание перемещения";
$MESS['WEBHOOK_MOVE_UPDATE'] = "Обновление перемещения";


$MESS['WEBHOOK_PROCESS_ORDER_CREATE'] = "Создание заказа на производство";
$MESS['WEBHOOK_PROCESS_ORDER_UPDATE'] = "Обновление заказа на производство";

$MESS['WEBHOOK_PROCESS_CREATE'] = "Создание тех. операции";
$MESS['WEBHOOK_PROCESS_UPDATE'] = "Обновление тех. операции";

$MESS['WEBHOOK_PURCHASE_ORDER_CREATE'] = "Создание заказа поставщику";
$MESS['WEBHOOK_PURCHASE_ORDER_UPDATE'] = "Обновление заказа поставщику";


$MESS['WEBHOOK_DEMAND_CREATE'] = "Создание отгрузки";
$MESS['WEBHOOK_DEMAND_UPDATE'] = "Обновление отгрузки";

$MESS['WEBHOOK_RETAIL_DEMAND_CREATE'] = "Создание розничной продажи";
$MESS['WEBHOOK_RETAIL_DEMAND_UPDATE'] = "Обновление розничной продажи";

$MESS['WEBHOOK_RETAIL_DEMAND_RETURN_CREATE'] = "Создание розничного возврата";
$MESS['WEBHOOK_RETAIL_DEMAND_RETURN_UPDATE'] = "Обновление розничного возврата";

 
$MESS['REQUIRE_MUST_SET_SETTINGS'] = "<span style='color: red;'>Заполните все опции во вкладке \"<a href='javascript:void(0);' style='color: red;' onclick=\"tabSyncMain.SelectTab('aprixit_require_settings');\">Обязательные настройки</a>\"</span><br><br>";
$MESS['REQUIRE_MUST_SET_PAY_SPOSOB'] = "<span style='color: red;'>Заполните опцию \"Свойство входящего платежа\"</span><br><br>";
$MESS['REQUIRE_MUST_SET_DEMAND_SPOSOB'] = "<span style='color: red;'>Заполните опцию \"Свойство отгрузки в котором хранится служба доставки\"</span><br><br>";
$MESS['REQUIRE_MUST_SET_DEMAND_SUM'] = "<span style='color: red;'>Заполните опцию \"Свойство отгрузки в котором хранится стоимость доставки\"</span><br><br>";

$MESS['LOGS_DETAIL'] = "Детальные логи";

$MESS['LOGS_SETTING_AUTH'] = "Попытка авторизации";
$MESS['LOGS_SETTING_EXIT_AUTH'] = "Разлогинился";

$MESS['PROD_SET_START_PRODUCTS'] = "Создать/обновить базу товаров/торговых предложений";
$MESS['PROD_STOP'] = "Остановить";

$MESS['SEE_LOG_SAVE_SETTINGS'] = "Как посмотреть логи сохранений";
$MESS['LOGS_SETTING_NAME'] = "логи сохранений";
$MESS['LOGS_SETTING_TEXT'] = "Нажмите ссылку что бы скачать ";
$MESS['LOGS_SETTING_SAVE'] = "Сохранили настройки";
$MESS['LOGS_SETTING_START_PROD'] = "Включили синхронизацию товаров";
$MESS['LOGS_SETTING_STOP_PROD'] = "Выключили синхронизацию товаров";
$MESS['LOGS_SETTING_START_ORDER_TO_MS'] = "Включили синхронизацию заказов с сайта в МС";
$MESS['LOGS_SETTING_STOP_ORDER_TO_MS'] = "Выключили синхронизацию заказов с сайта в МС";
$MESS['LOGS_SETTING_START_ORDER_TO_SITE'] = "Включили синхронизацию заказов с МС на сайт";
$MESS['LOGS_SETTING_STOP_ORDER_TO_SITE'] = "Выключили синхронизацию заказов с МС на сайт";
$MESS['LOGS_SETTING_START_STATUS_TO_SITE'] = "Включили синхронизацию статсов с МС на сайт";
$MESS['LOGS_SETTING_STOP_STATUS_TO_SITE'] = "Выключили синхронизацию статсов с МС на сайт";
$MESS['LOGS_SETTING_START_DISC_TO_SITE'] = "Включили синхронизацию скидок с МС на сайт";
$MESS['LOGS_SETTING_STOP_DISC_TO_SITE'] = "Выключили синхронизацию скидок с МС на сайт";

$MESS['AUTH_TAB_NAME_LOGIN'] = "Вы авторизованы под пользователем ";
$MESS['APRIXIT_UPD_SETTINGS'] = "Перезагрузите страницу, если вносились изменения на сайте и они не отобразились тут, или же если нужно увидеть/обновить актуальный прогрес по синхронизации";

$MESS['APRIXIT_MUST_SEL_IBLOCK'] = "<span style='color: red;'>Нужно выбрать инфоблок с товарами и нажать кнопку \"Сохранить\", перед тем как устанавливать эту опцию</span>";

$MESS['SYNC_PROD_SKLADS_KOL'] = "С какого склада передавать остаток в поле \"Доступное количество\"";
$MESS['SYNC_PROD_SKLADS_KOL_NOTE'] = "Если ничего не выбрано, то будет передана сумма всех складов";

$MESS['SYNC_ORDER_TAB'] = "Синхронизация заказов и контрагентов";
$MESS['SYNC_ORDER_TAB_INNER'] = "Синхронизация заказов и контрагентов";
$MESS['SYNC_PROD_TAB_INNER'] = "Синхронизация товаров с МС на сайт";
$MESS['SYNC_ZAG_WEBHOOKS'] = "Вебхуки";
$MESS['SYNC_COUNT_WORKED_WEBHOOKS'] = "Количество одновременно обрабатываемых вебхуков";
$MESS['MULTIPLE_WEBHOOKS'] = "Синхронизировать множественные вебхуки (не рекомендуем)";
$MESS['MULTIPLE_WEBHOOKS_NOTE'] = "Когда в МоёмСкладе будет массовое редактирование товаров/заказов или же импорт товаров, они по вебхукам будут прилетать на сайт. Данный режим очень ресурсозатратный.";

$MESS['HIDE_SHOW_STEPS'] = "Количество позиций проходимых за шаг";
$MESS['STEP_BY_FOLDERS'] = "Для разделов";
$MESS['STEP_BY_PRODUCT'] = "Для товаров";
$MESS['STEP_BY_BUNDLE'] = "Для комплектов";
$MESS['STEP_BY_VARIANT'] = "Для модификаций";
$MESS['STEP_BY_QUANTITY'] = "Для остатков";
$MESS['STEP_BY_IMAGES'] = "Для изображений";


$MESS['SYNC_PROD_DESCRIPTION_1'] = "не синхронизировать";
$MESS['SYNC_PROD_DESCRIPTION_2'] = "синхронизировать в детальное описание";
$MESS['SYNC_PROD_DESCRIPTION_3'] = "синхронизировать в анонсовое описание";

$MESS['NAME_COL_SITE'] = "<span>Сайт</span>";
$MESS['NAME_COL_MS'] = "<span>Мой Склад</span>";

$MESS['H1_SYNC_ACTIVE'] = ". Статус: <span style='color: green;'>включена</span>";
$MESS['H1_SYNC_NOT_ACTIVE'] = ". Статус: <span style='color: red;'>выключена</span>";
$MESS['SYNC_PROD_COL'] = "Количество проходимых товаров за шаг";
$MESS['SYNC_PROD_COL_NOTE'] = "Синхронизация работает пошагово. Нужно указать, сколько должно обрабатываться товаров за один шаг. То есть если примером в каталоге 200 товаров, а в этом поле будет стоять число 50, то полный обход товаров будет состоять из 4 шагов синхронизации. Максимальное значение - 100.";
$MESS['SYNC_PROD_ID_IBLOCK'] = "ID инфоблока с товарами";
$MESS['SYNC_PROD_ACTIVE'] = "Признак активности товаров на сайте";
$MESS['SYNC_PROD_ACTIVE_NOTE'] = "Для торговых предложений(модификаций) работает всегда только по архивности в МС";
$MESS['SYNC_PROD_REGIM'] = "Режим синхронизации";
$MESS['SYNC_PROD_REGIM_NOTE'] = "<b>Синхронизация по древу разделов:</b> будет синхронизирована структура разделов из МС на сайт и привязка товаров к разделам. Также в этом режиме возможна синхронизация активности товаров, если это потребуется.<br />
<b>Синхронизация в раздел:</b> синхронизации разделов не будет, товары будут попадать в раздел, который выбран в настройке \"Раздел, в который будут сохраняться новые товары\".";
$MESS['SYNC_PROD_REGIM_STRUCT'] = "Синхронизация по древу разделов";
$MESS['SYNC_PROD_REGIM_RAZD'] = "Синхронизация в раздел";
$MESS['SYNC_KORN_RAZD'] = "Корневой раздел";
$MESS['SYNC_PROD_SAVE_RAZD'] = "Раздел, в который будут сохраняться новые товары";
$MESS['SYNC_PROD_ARTN'] = "Свойство, которое на сайте работает как артикул (для главного товара)";
$MESS['SYNC_PROD_UPDATE_FlAG'] = "Обновлять товары";
$MESS['SYNC_PROD_UPDATE_NOTE'] = "Товары будут не только добавляться, но и обновляться";
$MESS['SYNC_PROD_DUBL_PROPS'] = "Добавлять характеристики ТП в названия ТП";
$MESS['SYNC_PROD_DUBL_PROPS_NOTE'] = "Характеристики торговых предложений будут добавляться в их названия";
$MESS['SYNC_PROD_DEL_OFFERS'] = "Удалять ТП на сайте, если таковых нет в МС";
$MESS['SYNC_PROD_DEL_OFFERS_NOTE'] = "При обновлении товара  в нём будут удаляться все торговые предложения, которых нет в МС у аналогичного товара (сверка по внешнему коду)";
$MESS['SYNC_PROD_VES_KG'] = "Вес в МС указан в килограммах";
$MESS['SYNC_PROD_NDS'] = "Синхронизировать НДС";
$MESS['SYNC_PROD_NDS_NOTE'] = "Будут обновлятся значения НДС у товаров на сайте";
$MESS['SYNC_PROD_DUBL_NDS'] = "Дублировать НДС также с главного товара в его ТП";
$MESS['SYNC_PROD_OFFER_PROPS'] = "Взаимосвязи свойств ТП и модификаций";
$MESS['SYNC_PROD_OFFER_PROPS_NOTE'] = 'Взаимосвязи свойств торговых предложений на сайте и свойств модификаций МС. Слева свойства ТП на сайте, справа свойства модификаций на Моём Складе. Работает только со свойствами типа "Строка" и "Список". Создание модификаций в МС возможно только при платном тарифе';
$MESS['SYNC_PROD_UPLOAD_PICT_ANONS'] = "Загружать картинку в превью";
$MESS['SYNC_PROD_UPLOAD_PICT_ANONS_NOTE'] = "Только для простых товаров. Для торговых предложений картинки не загружаются.";
$MESS['SYNC_PROD_UPLOAD_PICT_DET'] = "Загружать картинку в детальное описание";
$MESS['SYNC_PROD_SKLAD'] = "Синхронизировать склады и остатки по ним.";
$MESS['SYNC_PROD_SKLAD_NOTE'] = "Будут синхронизированы сами склады по внешним кодам, а также значения остатков на этих складах у товаров.";
$MESS['SYNC_SELECT_PROP'] = "< выберите свойство >";
$MESS['SYNC_SELECT_STATUS'] = "< выберите статус >";
$MESS['SYNC_SELECT_ORGANIZATION'] = "< выберите организацию >";
$MESS['SYNC_SELECT_SKLAD'] = "< выберите склад >";
$MESS['SYNC_SELECT_GROUP'] = "< выберите отдел >";
$MESS['SYNC_SELECT_IBLOCK'] = "< выберите инфоблок >";
$MESS['SYNC_WARNING_AUTH_PROP'] = "<span style='color: red;'>Для выбора опции нужно сначала авторизоваться на вкладке \"Авторизация\"</span>";
$MESS['SYNC_PROD_QUANT'] = "Синхронизировать остатки";
$MESS['SYNC_PROD_QUANT_NOTE'] = "Синхронизировать ли остатки товаров из МС на сайт в поле \"Доступное количество\"";
$MESS['SYNC_PROD_PRICES'] = 'Привязка цен';
$MESS['SYNC_PROD_PROPS'] = 'Привязка полей товаров';
$MESS['SYNC_FOLDER_MS_SELECT'] = '< выберите раздел >';
$MESS['SYNC_PROD_FOLDER_MS'] = 'Раздел в МС из которого загружаются товары';
$MESS['SYNC_PROD_FOLDER_MS_NOTE'] = 'Если не выбран, тогда товары будут загружатся со всех разделов';

$MESS['SYNC_PROD_PROPS_SET_EMPTY'] = 'Затирание свойства и цены из МС на сайте пустыми значениями';
$MESS['SYNC_PROD_PROPS_SET_EMPTY_NOTE'] = 'Если свойство товара, модификации в МС пустое или цена равна нулю, а на сайте заполнено, то при синхронизации оно из МС на сайт затрётся на пустое значение.';

//Заказы
$MESS['SYNC_ORDER_PREDUP'] = "Синхронизация заказов не будет работать, если в МС не включена стандартная синхронизация.";
$MESS['SYNC_ORDER_PROPS'] = "Взаимосвязи свойств заказов на сайте и МС";
$MESS['SYNC_AGENT_PROPS'] = "Передача свойств заказа с сайта в поля контрагента МС";
$MESS['SYNC_ORDER_DELIV'] = "Привязка доставки к свойству в МС (устаревшая опция, возможно в будущем не будет поддерживатся)";
$MESS['SYNC_ORDER_DELIV_DATE'] = "Привязка даты доставки к свойству в МС";
$MESS['SYNC_ORDER_DELIV_DATE_NOTE'] = "Записывать в заказ в МС дату доставки из отгрузки заказа на сайте";
$MESS['SYNC_ORDER_LOCATION'] = "Привязка местоположения";
$MESS['SYNC_ORDER_PLAT_DOC'] = "Синхронизация оплаты";
$MESS['SYNC_ORDER_PLAT_DOC_NOTE'] = "Создавать ли в МС документ \"Входящий платеж\", если на сайте заказ оплачен?";
$MESS["SYNC_ORDER_CLEAR_DELIV"] = "Передавать доставку в заказе";
$MESS["SYNC_ORDER_CLEAR_DELIV_NOTE"] = "В МС в составе заказа будет передаваться доставка (в виде услуги)";
$MESS["SYNC_ORDER_DESCRIPTION"] = "Синхронизация комментария покупателя к заказу";
$MESS["SYNC_ORDER_TYPE_PAY"] = "Привязка оплаты к свойству в МС (устаревшая опция, возможно в будущем не будет поддерживатся)";
$MESS["SYNC_ORDER_TYPE_PAY_NOTE"] = "Свойство в МС куда будет записываться название типа оплаты";
$MESS["SYNC_ORDER_KONTRAGENTS"] = "Включить синхронизацию контрагентов";
$MESS["SYNC_ORDER_KONTRAGENTS_NOTE"] = "Данные для контрагента берутся из карточки самого пользователя а не поля заказа.";
$MESS["SYNC_ORDER_KONTRAGENTS_METKA"] = "Метка, с которой должен создаватся новый контрагент";
$MESS["SYNC_ORDER_LAST_MINUTE"] = "Промежуток времени, за который изменялись или создавались заказы (мин)";
$MESS["SYNC_ORDER_LAST_MINUTE_NOTE"] = "В синхронизации будут учавствовать только те заказы, которые были изменены/созданы за последние n минут назад, на момент старта синхронизации заказов";
$MESS["SYNC_ORDER_STATUS"] = "Привязки статусов заказов";

$MESS["SYNC_ORDER_ORGANIZATION"] = "Организация";
$MESS["SYNC_ORDER_ORGANIZATION_NOTE"] = "Организация, от имени которой будут создаваться заказы.";
$MESS["SYNC_ORDER_SKLAD"] = "Склад";
$MESS["SYNC_ORDER_SKLAD_NOTE"] = "Склад, подставляемый в заказ покупателя в МС.";
$MESS["SYNC_ORDER_GROUP"] = "Отдел";
$MESS["SYNC_ORDER_GROUP_NOTE"] = "Отдел, в который происходит загрузка заказов в МойСклад.";

$MESS["SYNC_ORDER_START_STATUSES"] = "С какими статусами отправлять/обновлять заказы в МС";
$MESS["SYNC_ORDER_START_STATUSES_NOTE"] = "Если не выбрано ни одного статуса, то синхронизация будет работать со всеми статусами";

$MESS["SYNC_ORDER_PROP_TO_SITE"] = "По какому свойству передавать заказ с МС на сайт";
$MESS["SYNC_ORDER_PROP_TO_SITE_NOTE"] = "Если свойство заказа выбрано (только тип галочка), то с МС на сайт будут передаваться только те заказы, которые отмечены данной галочкой, а с сайта в МС заказы будут передаваться по умолчанию с включенной галочкой. Если в этой опции не выбрано ничего, то будут передаваться все заказы";

$MESS["SYNC_ORDER_FROM_DATE"] = "Дата начиная с какой будут синхронизироватся заказы";

$MESS["SYNC_ORDER_TAB_START"] = "Включить синхронизацию заказов";
$MESS["SYNC_ORDER_TAB_STOP"] = "Выключить синхронизацию заказов";
 
//Статусы заказов
$MESS['SYNC_ORDER_STATUSES'] = "Взаимосвязи статусов заказов на сайте и МС";

$MESS['SYNC_ORDER_USER_ADD_GROUPS'] = "Группы пользователя";
$MESS['SYNC_ORDER_USER_ADD_GROUPS_NOTE'] = "Группы, в которые будет добавлен пользователь при синхронизации вместе с заказом с МС на сайт";
$MESS['SYNC_ORDER_TYPE_USER'] = "Привязки типов плательщиков";
$MESS['SYNC_ORDER_TYPE_USER_NOTE'] = "Выберите тип плательщика, с которым будет создаваться заказ с МС на сайт. Радиобатоном выбирается связка типа плательщика по умолчанию (радиобатон актуален,  только если во всех трёх связках выбран один и тот же тип плательщика).";
$MESS['SYNC_ORDER_NOT_SELECTED'] = "<не выбрано>";

$MESS['SYNC_ORDER_ON_TO_SITE'] = "Синхронизация позиций и свойств заказа на сайт";
$MESS['SYNC_ORDER_ON_TO_SITE_NOTE'] = "Синхронизировать позиции и свойства заказа из МС на сайт";
 
//$MESS['SYNC_DUBLE_NOM_ZAK'] = "Копировать номера заказов";
//$MESS['SYNC_DUBLE_NOM_ZAK_NOTE'] = "Номера заказов будут передаваться из магазина, иначе будет использована собственная нумерация.";
$MESS['SYNC_ORDER_REZERV'] = "Резервировать товары при создании заказа";
$MESS['SYNC_ORDER_REZERV_NOTE'] = "Товары, содержащиеся в заказе, будут автоматически поставлены в резерв (в МойСклад).";

$MESS['SYNC_ORDER_PREFIX'] = "Добавлять к номеру префикс";
$MESS['SYNC_ORDER_PREFIX_NOTE'] = "Добавлять к номеру заказа в МойСклад префикс";

$MESS['SYNC_ORDER_NUMBER'] = "Номер заказа в свойство МС";

//Скидки
$MESS["SYNC_DISCOUNT_TAB"] = "Синхронизация скидок";
$MESS["SYNC_DISCOUNT_TAB_INNER"] = "Синхронизация скидок с МС на сайт";
$MESS["SYNC_DISC_TAB_START"] = "Включить синхронизацию скидок";
$MESS["SYNC_DISC_TAB_STOP"] = "Выключить синхронизацию скидок";
$MESS["APRIXIT_SYNC_DISC_INSTRUCTION"] = "Синхронизация скидок работает по следующему принципу: в МС выбираются все скидки типа \"Специальная цена\", у которых выбрана фиксированная скидка и выбраны отдельные товары. Далее эти скидки синхронизируются на сайт. Скидки на МС нельзя удалять, так как на сайте они останутся. Надо только деактивировать их если нужно.";

//Внутрение табы
$MESS["SYNC_UNIVERSAL_TAB_SETTING"] = "Настройки";
$MESS["SYNC_UNIVERSAL_TAB_LOG"] = "Лог";

$MESS["SYNC_PROD_TAB_LOG"] = "Лог товаров";
$MESS["SYNC_BUNDLE_TAB_LOG"] = "Лог комплектов";
$MESS["SYNC_RAZD_TAB_LOG"] = "Лог разделов";
$MESS["SYNC_VARIANT_TAB_LOG"] = "Лог модификаций";
$MESS["SYNC_QUANT_TAB_LOG"] = "Лог остатков";
$MESS["SYNC_IMG_TAB_LOG"] = "Лог изображений";

//FAQ
$MESS["FAQ"] = "Частые вопросы";
$MESS["FAQ_VP1"] = "Телефон/email в заказе МС отличается от того, что был указан при оформлении заказа";
$MESS["FAQ_VP3"] = "Зачем настраивать связи статусы заказов во вкладке «Синхронизация заказов», если такой функционал есть в стандартной синхронизации?";
$MESS["FAQ_VP5"] = "За сколько времени проходит полная синхронизация товаров?";
$MESS["FAQ_VP7"] = "Товары не появляются в публичной части сайта";
$MESS["FAQ_VP8"] = "Какие цены синхронизируются в товарах?";
$MESS["FAQ_VP9"] = "Какие поля синхронизируются для торговых предложений?";
$MESS["FAQ_VP10"] = "Не создаются новые товары на сайте. Почему?";
$MESS["FAQ_OT1"] = "Телефон, email и остальные данные для контрагента берутся из карточки самого пользователя а не покупателя - <a href=\"http://mpintegrair.ru/img/phone.png\" target=\"_blank\">Скриншот</a>";
$MESS["FAQ_OT3"] = "Стандартная синхронизация добавляет код статуса к названию, а данная настройка синхронизирует статусы как вам угодно, по привязке и без кода в названии.";
$MESS["FAQ_OT5"] = "Время полной синхронизации товаров зависит от настройки 'Периодичность синхронизации' и 'Количество проходимых товаров за шаг'. То есть если для примера Периодичность синхронизации: 2 мин, Количество проходимых товаров за шаг: 50, а всего в каталоге 200 товаров, то полная синхронизация займет 8-12 мин. (200/50 = 4 шага. 1 шаг = 2 мин. 4 * 2 = 8 мин. Плюс время на исполнение скрипта около 1 мин на шаг.)";
$MESS["FAQ_OT7"] = "Товары всегда добавляются на сайт неактивными при синхронизации в выбраный вами раздел - <a href=\"http://mpintegrair.ru/img/razd.png\" target=\"_blank\">Скриншот</a> если выбран вариант 'Синхронизация в раздел', или же если выбран вариант 'Синхронизация по древу разделов' - то товар будет находится в соответствующем месте по древу разделов, но в любом случае создаваться будет не активным. Если товар вручную сделать активным, то эта активность не затрется при следующем обновлении товара.";	
$MESS["FAQ_OT8"] = "Синхронизироваться будут те цены, которые указаны в привязках модуля";
$MESS["FAQ_OT9"] = "Синхронизируются следующие поля: <br />
		1. Название<br />
		2. НДС (если включена опция)<br />
		3. Цена<br />
		4. Количество<br />
		5. Свойства указанные в настройке 'Взаимосвязи свойств ТП и модификаций'";
$MESS["FAQ_OT10"] = "В случае если вами выбран именно корневой раздел куда должны добавлятся новые товары - <a href=\"http://mpintegrair.ru/img/vp101.png\" target=\"_blank\">Скриншот</a>, тогда нужно ещё проверить опции в инфоблоке товаров по привязке разделов, они должны быть как на <a href=\"http://mpintegrair.ru/img/vp102.png\" target=\"_blank\">скриншоте</a>";
		
$MESS["SAVE_ALL"] = "Сохранить";	

//rzz
$MESS["SYNC_TYPE_TO_MS"] = "Тип синхронизации с МС на сайт";
$MESS["SYNC_TYPE_TO_MS_1"] = "Заказы, статусы заказов, контрагенты";
$MESS["SYNC_TYPE_TO_MS_2"] = "Только заказы и контрагенты кроме статусов";
$MESS["SYNC_TYPE_TO_MS_3"] = "Только статусы заказов";
$MESS["SYNC_TYPE_TO_MS_4"] = "Ничего не синхронизировать";

$MESS["SYNC_ORDER_BY_AGENT_OR_EVENT"] = "Тип синхронизации для создания новых заказов с Сайта в МС";
$MESS["SYNC_ORDER_BY_AGENT_OR_EVENT_NOTE"] = "Синхронизация на событии моментально передаёт заказы с сайта в МойСклад, но оформление заказа будет занимать чуть больше времени. Синхронизация на агенте не влияет на время оформления заказа, но созданный заказ переходит с сайта в мой склад не моментально."; 
$MESS["SYNC_ORDER_BY_EVENT"] = "На событии";
$MESS["SYNC_ORDER_BY_AGENT"] = "На агенте";

$MESS["SYNC_PROD_REGIM_TEMP"] = "Режим обновления товаров";
$MESS["SYNC_PROD_REGIM_TEMP_ONE"] = "Однократное обновление с последующим обновлением через вебхуки";
$MESS["SYNC_PROD_REGIM_TEMP_TSIKL"] = "Циклическое обновление с последующим обновлением через вебхуки";


$MESS["SYNC_PROD_FORMAT"] = "Формат работы с товарами";
$MESS["SYNC_PROD_FORMAT_V1"] = "Добавлять товары, обновлять товары";
$MESS["SYNC_PROD_FORMAT_V2"] = "Добавлять товары, не обновлять товары";
$MESS["SYNC_PROD_FORMAT_V3"] = "Не добавлять товары, обновлять товары";
$MESS["SYNC_PROD_FORMAT_V4"] = "Не добавлять товары, не обновлять товары";
$MESS["SYNC_QUANT_FORMAT"] = "Формат работы с остатками";
$MESS["SYNC_QUANT_FORMAT_V1"] = "Обновлять доступное количество, обновлять остатки по складам";
$MESS["SYNC_QUANT_FORMAT_V2"] = "Обновлять доступное количество, не обновлять остатки по складам";
$MESS["SYNC_QUANT_FORMAT_V3"] = "Не обновлять доступное количество, обновлять остатки по складам";
$MESS["SYNC_QUANT_FORMAT_V4"] = "Не обновлять доступное количество, не обновлять остатки по складам";



$MESS["SYNC_PAY_ZAG"] = "Синхронизация оплат";
$MESS["SYNC_KONT_ZAG"] = "Синхронизация контрагентов";
$MESS["SYNC_DEMAND_ZAG"] = "Синхронизация отгрузок";


$MESS["SYNC_PAY_SPOSOB"] = "Свойство входящего платежа в котором хранится способ оплаты";
$MESS["SYNC_DEMAND_SPOSOB"] = "Свойство отгрузки в котором хранится служба доставки";
$MESS["SYNC_DEMAND_SUM"] = "Свойство отгрузки в котором хранится стоимость доставки";
$MESS["SYNC_DEMAND_TRECK"] = "Свойство отгрузки в котором хранится идентификатор отправления";
$MESS["SYNC_DEMAND_RAZ_DELIV"] = "Свойство отгрузки в котором хранится разрешение доставки";
$MESS["SYNC_DEMAND_STATUSES"] = "Статусы отгрузок";

$MESS["SYNC_PAY_SPOSOB_PO"] = "Свойство приходного ордера в котором хранится способ оплаты";
$MESS["SYNC_PAY_SPOSOB_PO_NOTE"] = "Свойство приходного ордера в котором хранится способ оплаты";


$MESS["SYNC_PAY_NAP"] = "Направление обмена оплатами/входящими платежами";
$MESS["SYNC_DEMAND_NAP"] = "Направление обмена отгузками";
$MESS["SYNC_PAY_NAP_V1"] = "Не синхронизировать";
$MESS["SYNC_PAY_NAP_V2"] = "С МС на сайт";
$MESS["SYNC_PAY_NAP_V3"] = "С сайта в МС";
$MESS["SYNC_PAY_NAP_V4"] = "В обе стороны";

$MESS["SYNC_SET_INCLUDE_NDS"] = "Проставлять товарам галочку \"НДС включен в цену\"";
$MESS["SYNC_SET_INCLUDE_NDS_NOTE"] = "Опция работает как для простых товаров, так и для торговых предложений";

$MESS["SYNC_BARCODES"] = "Синхронизировать штрихкоды";
$MESS["SYNC_BARCODES_NOTE"] = "Снхронизироваться будут только штрихкоды ean13";

$MESS["SYNC_PAY_ADD_ADP_DEL"] = "Формат синхронизации оплат";
$MESS["SYNC_DEMAND_ADD_ADP_DEL"] = "Формат синхронизации отгрузок";
$MESS["SYNC_PAY_ADD_ADP_DEL_V1"] = "создавать/обновлять/не удалять";
$MESS["SYNC_PAY_ADD_ADP_DEL_V2"] = "не создавать/обновлять/удалять";
$MESS["SYNC_PAY_ADD_ADP_DEL_V3"] = "не создавать/обновлять/не удалять";
$MESS["SYNC_PAY_ADD_ADP_DEL_V4"] = "создавать/не обновлять/не удалять";
$MESS["SYNC_PAY_ADD_ADP_DEL_V5"] = "создавать/не обновлять/удалять";
$MESS["SYNC_PAY_ADD_ADP_DEL_V6"] = "создавать/обновлять/удалять";
$MESS["SYNC_PAY_ADD_ADP_DEL_V7"] = "не создавать/не обновлять/удалять";

$MESS["SYNC_PROD_PROP_PICT"] = "Свойство с картинками товара";
$MESS["SYNC_OFFER_PROP_PICT"] = "Свойство с картинками торг.пред";
$MESS["SYNC_PROP_PICT_ANONS"] = "Будет происходить обновление всех изображений в этом поле в случае изменения изображений в доп полях в МоёмСкладе";
$MESS["SYNC_DEMAND_OPIS"] = "Ввиду специфики 1С-Битрикс, в отрузки нельзя передать большее количество товара нежели есть в заказе";
$MESS["SYNC_DEMAND_STORE_ACTIVATED"] = "<span style='color: red;'><b>На сайте включен складской учет! Если количество товара в отгрузке больше чем есть в каталоге, то отгрузку нельзя будет отгрузить.</b></span>";

$MESS["SYNC_OBSCH_TAB"] = "Общие настройки";
$MESS["SYNC_SHOW_ERROR_ADMIN"] = "Выводить строку с ошибками в обмене";

$MESS["SYNC_DUBL_VES_GAB_YO_MOD"] = "Дублировать вес и габариты в ТП";
$MESS["SYNC_DUBL_VES_GAB_YO_MOD_NOTE"] = "Работает, только если настроена передача веса и габаритов главного товара";
$MESS["SYNC_SET_NAME"] = "Передавать название товара";
$MESS["SYNC_SET_NAME_NOTE"] = "Опция влияет только на обновление товара. При создании название передаётся всегда";

$MESS["SYNC_CREATE_PLAT_BY_PAY"] = "Создавать платеж в МС только если он был оплачен";

$MESS["SYNC_REGIM_ORDERS_TO_MS"] = "Режим синхронизации заказов с МС на сайт";
$MESS["SYNC_REGIM_ORDERS_TO_MS_ALL"] = "Создавать и обновлять";
$MESS["SYNC_REGIM_ORDERS_TO_MS_CREATE"] = "Только создавать";
$MESS["SYNC_REGIM_ORDERS_TO_MS_UPDATE"] = "Только обновлять";

$MESS["APRIX_SOME_MODULE_NOT_INSTALED"] = "Для нормальной работы модуля синхронизации нужно установить следующие модули:<br>";
$MESS["APRIX_CATALOG_MODULE_NOT_INSTALED"] = "Торговый каталог<br>";
$MESS["APRIX_SALE_MODULE_NOT_INSTALED"] = "Интернет-магазин<br>";
$MESS["APRIX_IBLOCK_MODULE_NOT_INSTALED"] = "Информационные блоки<br>";
$MESS["APRIX_CURRENCY_MODULE_NOT_INSTALED"] = "Валюты<br>";

$MESS["SYNC_TYPE_START"] = "Способ запуска пошаговой синхронизации";
$MESS["SYNC_TYPE_START_NOTE"] = "Если выбрано на агентах - рекомендуем агенты поставить на крон. Если же выбрано на кроне - обязательно поставте файл <адрес сайта>/bitrix/services/design2u.syncms/cron_aprix.php на крон с выполнением каждую минуту";
$MESS["SYNC_TYPE_START_AGENT"] = "На агентах";
$MESS["SYNC_TYPE_START_CRON"] = "На кроне (не рекомендуем)";

$MESS["SYNC_TYPE_START_CRON_NOTE"] = "Способ запуска пошаговой синхронизации настроен на работу по крону.<br/>
				<b>Обязательно поставьте на крон файл, который расположен по пути <корень сайта>/bitrix/services/design2u.syncms/cron_aprix.php  с периодичностью запуска - каждую минуту.</b>";
$MESS["SYNC_SET_PRODUCTS_FULL"] = "Принудительно добавлять товары в заказ";
$MESS["SYNC_SET_PRODUCTS_FULL_NOTE"] = "Даже если включен колличественный учет в битриксе и товаров нет в наличии, с МС на сайт такие товары всё равно будут добавляться в заказ на сайте.";
// user6000
$MESS["SYNC_BINDS_LIST_MEASURES_TITLE"] = "Единицы измерения";
$MESS["SYNC_BINDS_LIST_MEASURES_NOTE"] = "Поле для привязки единицы измерения в МойСклад и на сайте";
$MESS['SYNC_MEASURES_COMPONENT_LEFT_TITLE'] = "Сайт";
$MESS['SYNC_MEASURES_COMPONENT_RIGHT_TITLE'] = "МойСклад";
$MESS['SYNC_MEASURES_COMPONENT_BOTTOM_TITLE'] = "Добавить привязку";

$MESS["SYNC_BINDS_BARCODES_TITLE"] = "Штрихкоды для товаров";
$MESS["SYNC_BINDS_SKU_BARCODES_TITLE"] = "Штрихкоды для модификаций";
$MESS["SYNC_BINDS_BARCODES_NOTE"] = "Поле для привязки штрихкодов при выгрузке товаров из МойСклад на сайт";
$MESS["SYNC_BINDS_SKU_BARCODES_NOTE"] = "Поле для привязки штрихкодов при выгрузке модификаций из МойСклад на сайт";

$MESS["VUE_COMPONENT_BARCODES_TITLE_RIGHT_COLUMN"] = 'Поле на сайте';
$MESS["VUE_COMPONENT_BARCODES_TITLE_LEFT_COLUMN"] = 'Тип колонки на сайте';
$MESS["VUE_COMPONENT_BARCODES_SWITCH_RIGHT_BUTTON"] = 'По типу';
$MESS["VUE_COMPONENT_BARCODES_SWITCH_LEFT_BUTTON"] = 'По расположению';
$MESS["VUE_COMPONENT_BARCODES_EMPTY_ITEM_SELECT"] = 'Не указано';
$MESS["VUE_COMPONENT_BARCODES_TITLE_ADD_BUTTON"] = 'Добавить привязку';

// order type name upload
$MESS["SYNC_ORDER_TYPE_NAME_UPL_TITLE"] = "Поле для номера заказа в МС";
$MESS["SYNC_ORDER_TYPE_NAME_UPL_NOTE"] = "Какое поле с сайта записывать в номер заказа на стороне МС и нужно ли менять номер при обновлении уже созданных заказов";
$MESS["SYNC_ORDER_TYPE_NAME_UPL_SELF_TYPE"] = "Собственная нумерация";
$MESS["SYNC_ORDER_TYPE_NAME_UPL_ID_TYPE"] = "ID заказа, без обновления";
$MESS["SYNC_ORDER_TYPE_NAME_UPL_ID_UPDATE_TYPE"] = "ID заказа, с обновлением";
$MESS["SYNC_ORDER_TYPE_NAME_UPL_NUMBER_UPDATE_TYPE"] = "Номер заказа, с обновлением";
$MESS["SYNC_ORDER_TYPE_NAME_UPL_NUMBER_TYPE"] = "Номер заказа, без обновления";
$MESS["BUTTON_USE_NEW_PANEL"] = "Попробовать новую панель (beta)";
$MESS["PAGE_TITLE"] = "Настройки для модуля синхронизации с МойСклад";

$MESS["ACCESS_DENIED_AUTH"] = "Доступ запрещен. Недостаточно прав."
?>