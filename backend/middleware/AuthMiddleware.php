<?php
require_once __DIR__.'/../utils/exceptions.php';
require_once __DIR__.'/../services/AuthService.php';
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
final class AuthMiddleware {
 public function before($params=[]):void {
  $header=$_SERVER['HTTP_AUTHORIZATION']??$_SERVER['REDIRECT_HTTP_AUTHORIZATION']??'';
  if(!preg_match('/^Bearer\s+(\S+)$/i',$header,$match)) throw new UnauthorizedException('Missing authentication token.');
  try {$payload=JWT::decode($match[1],new Key((new AuthService())->secret(),'HS256'));}
  catch(Throwable $e) {throw new UnauthorizedException('Invalid or expired authentication token.');}
  $user=$payload->user??null;
  if(!is_object($user)||!isset($user->id,$user->role))throw new UnauthorizedException('Invalid authentication token.');
  Flight::set('user',(array)$user);
 }
}
