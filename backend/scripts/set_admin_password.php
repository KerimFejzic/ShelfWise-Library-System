<?php
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require_once __DIR__.'/../dao/UserDao.php';
$email='admin@shelfwise.test';
$dao=new UserDao();$user=$dao->get_by_email($email);
if(!$user){fwrite(STDERR,"Admin account not found. Import database/shelfwise.sql first.\n");exit(1);}
fwrite(STDOUT,"Set password for $email (at least 8 characters, a letter and a number): ");
$password=trim(fgets(STDIN));
if(strlen($password)<8||!preg_match('/[A-Za-z]/',$password)||!preg_match('/[0-9]/',$password)){fwrite(STDERR,"Password does not meet requirements.\n");exit(1);}
$dao->update(['password_hash'=>password_hash($password,PASSWORD_DEFAULT)],(int)$user['id']);
fwrite(STDOUT,"Admin password updated. You can now log in.\n");
