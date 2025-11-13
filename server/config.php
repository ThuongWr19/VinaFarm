<?php

define('DB_HOST', 'onehost-wphn032504.000nethost.com:3306');
define('DB_NAME', 'yszljgwehosting_VinaFarm'); 
define('DB_USER', 'yszljgwehosting_root');
define('DB_PASS', 'Abc123@@');

$script_name = $_SERVER['SCRIPT_NAME'];

$base_path = dirname($script_name);

if ($base_path === '/') {
    $base_path = '';
}
define('BASE_PATH', $base_path);

?>
