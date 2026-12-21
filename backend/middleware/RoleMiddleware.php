<?php
require_once __DIR__.'/../utils/exceptions.php';
final class RoleMiddleware {
 public function __construct(private array $allowed){}
 public function before($params=[]):void {
  $user=Flight::get('user')??[];
  if(!in_array($user['role']??null,$this->allowed,true)) throw new ForbiddenException();
 }
}
