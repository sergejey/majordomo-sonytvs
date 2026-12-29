<?php

$dictionary = array(
	'SONYTV_TAB_REMOTE' => 'Пульт',
	'SONYTV_TAB_APPS' => 'Застосунки',
	'SONYTV_SEARCH_MACRO' => 'Макрос пошуку',
	'SONYTV_SEARCH_MACRO_HELP' => 'залиште порожнім для значення за замовчуванням або використовуйте клавіші та {text}',
	'SONYTV_EXAMPLE' => 'Приклад:',
	'SONYTV_TOKEN_REQUEST_SENT' => 'Запит надіслано. Введіть отриманий код у поле «Токен» і натисніть «Зберегти».',
	'SONYTV_SEND_REQUEST' => 'Надіслати запит',
	'SONYTV_MACROS' => 'Макроси',
	'SONYTV_KEYS_AVAILABLE' => 'Доступні клавіші',
	'SONYTV_PRESS' => 'Натиснути',
	'SONYTV_START' => 'ЗАПУСТИТИ',
	'SONYTV_CODE' => 'Код:',
	'SONYTV_NO_DATA' => 'Дані не отримано...',
	'SONYTV_LOG_COMMAND' => 'Запит команди: %s, значення: %s',
	'SONYTV_LOG_REQUEST' => "Запит: %s\n%s",
	'SONYTV_LOG_RESPONSE' => "Відповідь:\n%s",
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
