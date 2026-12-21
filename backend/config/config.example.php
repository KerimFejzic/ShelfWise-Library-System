<?php
// Make your OWN untracked config.php from this template. Never publish secrets.
return [
 'db_host'=>'127.0.0.1','db_port'=>3306,'db_name'=>'shelfwise',
 'db_user'=>'root','db_password'=>'',
 'jwt_secret'=>'CHANGE_THIS_TO_A_RANDOM_64_CHARACTER_SECRET_BEFORE_USING',
 'jwt_expiration'=>3600,
];
