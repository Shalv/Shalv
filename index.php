<?php
session_start();
define('BASE_PATH', __DIR__);
require BASE_PATH.'/config/config.php'; require BASE_PATH.'/config/database.php';
foreach (glob(BASE_PATH.'/helpers/*.php') as $f) require $f;
foreach (glob(BASE_PATH.'/models/*.php') as $f) require $f;
foreach (glob(BASE_PATH.'/controllers/*.php') as $f) require $f;
$config=require BASE_PATH.'/config/config.php';
if (!empty($_SESSION['last_activity']) && time()-$_SESSION['last_activity']>$config['session_timeout']) { session_destroy(); header('Location: /login'); exit; }
$_SESSION['last_activity']=time(); verify_csrf();
$path=parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH); $method=$_SERVER['REQUEST_METHOD'];
$routes=['GET'=>['/login'=>[AuthController::class,'loginForm'],'/logout'=>[AuthController::class,'logout'],'/'=>[DashboardController::class,'index'],'/customers'=>[CustomerController::class,'index'],'/tickets'=>[TicketController::class,'index'],'/reports'=>[ReportController::class,'index']], 'POST'=>['/login'=>[AuthController::class,'login'],'/customers'=>[CustomerController::class,'store'],'/tickets'=>[TicketController::class,'store'],'/tickets/close'=>[TicketController::class,'close'],'/worklogs'=>[WorklogController::class,'store']], 'GET_API'=>['/api/tickets'=>[ApiController::class,'tickets']]];
$key=str_starts_with($path,'/api/') ? 'GET_API' : $method;
if (isset($routes[$key][$path])) { [$c,$a]=$routes[$key][$path]; (new $c)->$a(); exit; }
http_response_code(404); echo 'Not found';
