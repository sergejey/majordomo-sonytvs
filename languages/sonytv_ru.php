<?php

$dictionary = array(
	'SONYTV_TAB_REMOTE' => 'Пульт',
	'SONYTV_TAB_APPS' => 'Приложения',
	'SONYTV_SEARCH_MACRO' => 'Макрос поиска',
	'SONYTV_SEARCH_MACRO_HELP' => 'оставьте пустым для значения по умолчанию или используйте клавиши и {text}',
	'SONYTV_EXAMPLE' => 'Пример:',
	'SONYTV_TOKEN_REQUEST_SENT' => 'Запрос отправлен. Введите полученный код в поле «Токен» и нажмите «Сохранить».',
	'SONYTV_SEND_REQUEST' => 'Отправить запрос',
	'SONYTV_MACROS' => 'Макросы',
	'SONYTV_KEYS_AVAILABLE' => 'Доступные клавиши',
	'SONYTV_PRESS' => 'Нажать',
	'SONYTV_START' => 'ЗАПУСТИТЬ',
	'SONYTV_CODE' => 'Код:',
	'SONYTV_NO_DATA' => 'Данные не получены...',
	'SONYTV_LOG_COMMAND' => 'Запрос команды: %s, значение: %s',
	'SONYTV_LOG_REQUEST' => "Запрос: %s\n%s",
	'SONYTV_LOG_RESPONSE' => "Ответ:\n%s",
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
