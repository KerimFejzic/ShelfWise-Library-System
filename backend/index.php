<?php
require_once __DIR__.'/vendor/autoload.php';
require_once __DIR__.'/utils/exceptions.php';
require_once __DIR__.'/utils/Logger.php';
require_once __DIR__.'/middleware/SecurityHeadersMiddleware.php';
require_once __DIR__.'/routes/ApiRoutes.php';
(new SecurityHeadersMiddleware())->before();
header('Content-Type: application/json; charset=utf-8');
$started=microtime(true);
register_api_routes();
Flight::map('error',function(Throwable $e){
 $code=(int)$e->getCode();
 $status=in_array($code,[400,401,403,404,409,502],true)?$code:500;
 if($e instanceof PDOException && (string)$e->getCode()==='23000')$status=409;
 Logger::error($_SERVER['REQUEST_METHOD'].' '.parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH).' '.$status.' '.get_class($e).' '.$e->getMessage());
 Flight::json(['status'=>$status,'error'=>$status>=500?'An internal service error occurred.':$e->getMessage()],$status);
});
Flight::map('notFound',function(){Flight::json(['status'=>404,'error'=>'Endpoint not found.'],404);});
register_shutdown_function(function()use($started){
 $u=Flight::get('user')??[];
 $path=parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH);
 $status=http_response_code();
 Logger::info(($_SERVER['REQUEST_METHOD']??'GET').' '.$path.' '.$status.' user='.($u['id']??'-').' role='.($u['role']??'-').' '.round((microtime(true)-$started)*1000).'ms');
});
Flight::start();
