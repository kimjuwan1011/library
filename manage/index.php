<?php
session_start();
require_once dirname(__DIR__) . '/config/DBConnection.php';
require_once dirname(__DIR__) . '/config/functions.php';

$route = resolve_route(true);
if ($route['redirect'] !== '') {
    redirect_to($route['redirect']);
}

$_GET['page'] = $route['page'];
$_GET['action'] = $route['action'];

include dirname(__DIR__) . '/config/router.php';
