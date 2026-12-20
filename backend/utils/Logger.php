<?php
final class Logger {
 public static function write(string $file,string $message):void {
  $dir=__DIR__.'/../logs'; if (!is_dir($dir)) mkdir($dir,0775,true);
  $safe=str_replace(["\r","\n"],' ', $message);
  error_log('['.date('Y-m-d H:i:s').'] '.$safe."\n",3,$dir.'/'.$file.'.log');
 }
 public static function info(string $message):void {self::write('info','INFO '.$message);}
 public static function error(string $message):void {self::write('error','ERROR '.$message);}
}
