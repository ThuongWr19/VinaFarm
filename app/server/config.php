<?php

define('DB_HOST', 'localhost');
define('DB_NAME', 'vinafarm'); 
define('DB_USER', 'root');
define('DB_PASS', '');

$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https://" : "http://";

$host = $_SERVER['HTTP_HOST'];

$scriptName = dirname($_SERVER['SCRIPT_NAME']);
$path = ($scriptName === '/' || $scriptName === '\\') ? '' : $scriptName . '';

define('BASE_PATH', $path);

?>
