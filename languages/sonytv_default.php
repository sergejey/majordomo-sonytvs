<?php

$dictionary = array(
	'SONYTV_TAB_REMOTE' => 'Remote',
	'SONYTV_TAB_APPS' => 'Apps',
	'SONYTV_SEARCH_MACRO' => 'Search macro',
	'SONYTV_SEARCH_MACRO_HELP' => 'leave blank for default or use keys and {text}',
	'SONYTV_EXAMPLE' => 'Ex.:',
	'SONYTV_TOKEN_REQUEST_SENT' => 'Request sent. Please fill out Token field with the code and hit save button.',
	'SONYTV_SEND_REQUEST' => 'Send request',
	'SONYTV_MACROS' => 'Macros',
	'SONYTV_KEYS_AVAILABLE' => 'Keys available',
	'SONYTV_PRESS' => 'Press',
	'SONYTV_START' => 'START',
	'SONYTV_CODE' => 'Code:',
	'SONYTV_NO_DATA' => 'No data retrieved...',
	'SONYTV_LOG_COMMAND' => 'Command request: %s value: %s',
	'SONYTV_LOG_REQUEST' => "Request: %s\n%s",
	'SONYTV_LOG_RESPONSE' => "Response:\n%s",
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
