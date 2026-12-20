<?php
require_once __DIR__.'/../utils/exceptions.php';
require_once __DIR__.'/../utils/Logger.php';
class OpenLibraryService {
 public function lookup(string $isbn):array {
  $isbn=str_replace('-','',trim($isbn));
  if(!preg_match('/^(?:[0-9]{13}|[0-9]{9}[0-9Xx])$/',$isbn))throw new ValidationException('ISBN must have 10 or 13 characters.');
  $url='https://openlibrary.org/isbn/'.rawurlencode($isbn).'.json';
  $context=stream_context_create(['http'=>['timeout'=>7,'ignore_errors'=>false]]);
  $result=@file_get_contents($url,false,$context);
  $status=0;foreach(($http_response_header??[]) as $line){if(preg_match('~^HTTP/\S+\s+(\d{3})~i',$line,$m))$status=(int)$m[1];}
  if($status===404)throw new NotFoundException('ISBN not found in Open Library.');
  if($result===false){ Logger::error('OpenLibrary lookup failed isbn='.$isbn.' status='.$status);throw new ExternalApiException('Open Library is temporarily unavailable.');}
  $book=json_decode($result,true);
  if(!is_array($book))throw new ExternalApiException('Invalid response from Open Library.');
  Logger::info('OpenLibrary lookup isbn='.$isbn);
  return ['isbn'=>$isbn,'title'=>$book['title']??null,'publish_date'=>$book['publish_date']??null,'publishers'=>$book['publishers']??[],
  'cover_url'=>'https://covers.openlibrary.org/b/isbn/'.rawurlencode($isbn).'-M.jpg','source'=>'Open Library'];
 }
}
