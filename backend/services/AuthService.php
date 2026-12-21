<?php
require_once __DIR__.'/../dao/UserDao.php';
require_once __DIR__.'/../utils/exceptions.php';
require_once __DIR__.'/../utils/Logger.php';
use Firebase\JWT\JWT;
class AuthService {
 private array $config;
 public function __construct(){ $this->config=require __DIR__.'/../config/config.php'; }
 public function register(array $input):array {
  $name=trim((string)($input['full_name']??''));
  $email=strtolower(trim((string)($input['email']??'')));
  $password=$input['password']??'';
  if(strlen($name)<2||strlen($name)>120) throw new ValidationException('Name must be 2 to 120 characters.');
  if(!filter_var($email,FILTER_VALIDATE_EMAIL)) throw new ValidationException('Valid email is required.');
  if(!is_string($password)||strlen($password)<8||!preg_match('/[A-Za-z]/',$password)||!preg_match('/[0-9]/',$password)) throw new ValidationException('Password needs 8 characters, a letter and a number.');
  $dao=new UserDao(); if($dao->get_by_email($email)) throw new ValidationException('Email already registered.');
  $created=$dao->add(['full_name'=>$name,'email'=>$email,'password_hash'=>password_hash($password,PASSWORD_DEFAULT),'role'=>'member']);
  Logger::info('Registration user='.(int)$created['id']);
  return ['id'=>(int)$created['id'],'full_name'=>$name,'email'=>$email,'role'=>'member'];
 }
 public function login(array $input):array {
  $email=strtolower(trim((string)($input['email']??'')));
  $password=$input['password']??'';
  $record=filter_var($email,FILTER_VALIDATE_EMAIL)?(new UserDao())->get_by_email($email):null;
  if(!$record||!is_string($password)||!password_verify($password,$record['password_hash'])) {
   Logger::error('Rejected login'); throw new UnauthorizedException('Invalid email or password.');
  }
  $user=['id'=>(int)$record['id'],'full_name'=>$record['full_name'],'email'=>$record['email'],'role'=>$record['role']];
  $now=time();$expiration=(int)($this->config['jwt_expiration']??3600);
  $token=JWT::encode(['iat'=>$now,'exp'=>$now+$expiration,'user'=>$user],$this->secret(),'HS256');
  Logger::info('Login user='.$user['id'].' role='.$user['role']);
  return ['token'=>$token,'user'=>$user,'expires_in'=>$expiration];
 }
 public function secret():string {
  $secret=(string)($this->config['jwt_secret']??'');
  if(strlen($secret)<32||str_starts_with($secret,'CHANGE_THIS')) throw new RuntimeException('JWT secret is not configured.');
  return $secret;
 }
}
