<?php
include_once __DIR__ . '/../config.php';
    $connect = mysqli_connect($host, $dbuser, $password, $dbname);
    mysqli_set_charset($connect,"utf8");

    function is_user_exist(){
        
    }
?>