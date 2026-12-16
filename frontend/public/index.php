<?php

ini_set('display_errors', getenv('DALT_DISPLAY_ERRORS') === '1' ? '1' : '0');
error_reporting(E_ALL);
session_start();

 
$loader = require(__DIR__ . '/../../vendor/autoload.php');


$config = array_merge(
        require(__DIR__ . '/../config/main.php'),
        require(__DIR__ . '/../../common/config/main.php')
        );

$appication = new \Dalt\Core\Application();
$appication->run($config);
