<?php

define('DB_HOST', 'xxxxx');
define('DB_NAME', 'xxxx'); 
define('DB_USER', 'xxx');
define('DB_PASS', 'xxx');

$script_name = $_SERVER['SCRIPT_NAME'];

$base_path = dirname($script_name);

if ($base_path === '/') {
    $base_path = '';
}
define('BASE_PATH', $base_path);

?>
