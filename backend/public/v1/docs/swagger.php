<?php
require_once __DIR__.'/../../../vendor/autoload.php';
require_once __DIR__.'/doc_setup.php';
foreach(glob(__DIR__.'/paths/*.php') as $file)require_once $file;
header('Content-Type: application/json; charset=utf-8');
try {
 $spec=(new \OpenApi\Generator())->generate([__DIR__.'/doc_setup.php',__DIR__.'/paths']);
 $data=json_decode($spec->toJson(),true,512,JSON_THROW_ON_ERROR);
 $data['servers']=[['url'=>'/','description'=>'ShelfWise API (same origin)']];
 echo json_encode($data,JSON_UNESCAPED_SLASHES|JSON_PRETTY_PRINT|JSON_THROW_ON_ERROR);
} catch(Throwable $e) {http_response_code(500);error_log($e->getMessage());echo json_encode(['error'=>'Swagger documentation unavailable.']);}
