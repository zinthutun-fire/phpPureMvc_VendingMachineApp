<?php
// Front controller for the app
session_start();

// load autoloader
require_once __DIR__ . '/../vendor/autoload.php';
use App\Core\App as AppCore;

$config = require __DIR__ . '/../config/config.php';

// enable error reporting when debug flag is on
if (!empty($config['debug'])) {
	ini_set('display_errors', '1');
	ini_set('display_startup_errors', '1');
	error_reporting(E_ALL);
}

$app = new AppCore($config);
$app->run();
