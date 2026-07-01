<?php
ini_set('display_errors', 1);
require __DIR__ . "/../vendor/autoload.php";

use Framework\Router;
use Framework\Session;

require '../helpers.php';

Session::start();

// ルーティングを作成
$router = new Router();
$routes = require basePath('routes.php');

// 現在のURIとHTTPメソッドを取得
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$router->route($uri);
