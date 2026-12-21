<?php
require_once __DIR__.'/../utils/exceptions.php';
require_once __DIR__.'/../utils/Roles.php';
require_once __DIR__.'/../middleware/AuthMiddleware.php';
require_once __DIR__.'/../middleware/RoleMiddleware.php';
foreach(['User','Category','Book','Loan','Reservation','Fine'] as $entity)require_once __DIR__."/../services/{$entity}Service.php";
require_once __DIR__.'/../services/OpenLibraryService.php';
function request_body():array {
 $raw=file_get_contents('php://input');$decoded=json_decode($raw?:'',true);
 if(!is_array($decoded)||array_is_list($decoded))throw new ValidationException('JSON object required.');
 return $decoded;
}
function send_json(mixed $value, int $status = 200): void {
 http_response_code($status);
 header('Content-Type: application/json; charset=utf-8');
 $json = json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
 if ($json === false) {
  http_response_code(500);
  echo '{"status":500,"error":"JSON encoding failed."}';
 } else {
  echo $json;
 }
 exit;
}
function current_user():array {return Flight::get('user')??[];}
function require_user():array {(new AuthMiddleware())->before();return current_user();}
function require_admin():array {$user=require_user();(new RoleMiddleware([Roles::ADMIN]))->before();return $user;}
function records_for_member(string $entity,array $records,array $user):array {
 if($user['role']===Roles::ADMIN)return $records;
 if($entity==='users')throw new ForbiddenException();
 if($entity==='loans'||$entity==='reservations')return array_values(array_filter($records,fn($r)=>(int)$r['user_id']===(int)$user['id']));
 if($entity==='fines'){
  $myLoans=(new LoanService())->get_all();$ids=array_column(array_filter($myLoans,fn($l)=>(int)$l['user_id']===(int)$user['id']),'id');
  return array_values(array_filter($records,fn($r)=>in_array($r['loan_id'],$ids)));
 }
 return $records;
}
function ensure_read_access(string $entity,array $row,array $user):void {
 if($user['role']===Roles::ADMIN)return;
 if($entity==='users')throw new ForbiddenException();
 if(in_array($entity,['loans','reservations'],true)&&(int)$row['user_id']!==(int)$user['id'])throw new ForbiddenException();
 if($entity==='fines'){$loan=(new LoanService())->get_by_id((int)$row['loan_id']);if((int)$loan['user_id']!==(int)$user['id'])throw new ForbiddenException();}
}
// Catch every API exception in the route itself so clients always get JSON,
// even if the underlying FlightPHP error callback changes between versions.
function safe_route(string $rule,callable $callback):void {
 Flight::route($rule,function(...$args)use($callback){
  try{$callback(...$args);}
  catch(Throwable $e){
   $code=(int)$e->getCode();
   $status=in_array($code,[400,401,403,404,409,502],true)?$code:500;
   if($e instanceof PDOException&&(string)$e->getCode()==='23000')$status=409;
   Logger::error(($_SERVER['REQUEST_METHOD']??'GET').' '.($_SERVER['REQUEST_URI']??'/').' '.$status.' '.get_class($e).' '.$e->getMessage());
   send_json(['status'=>$status,'error'=>$status>=500?'Service unavailable or internal error.':($status===409?'Record conflicts with related data.':$e->getMessage())],$status);
  }
 });
}
function register_api_routes():void {
 safe_route('GET /api/health',fn()=>send_json(['status'=>'ok','project'=>'ShelfWise','milestone'=>4]));
 safe_route('POST /api/auth/register',fn()=>send_json((new AuthService())->register(request_body()),201));
 safe_route('POST /api/auth/login',fn()=>send_json((new AuthService())->login(request_body())));
 safe_route('GET /api/auth/session',fn()=>send_json(['user'=>require_user()]));
 safe_route('GET /api/openlibrary/@isbn:[0-9Xx-]+',function($isbn){require_user();send_json((new OpenLibraryService())->lookup($isbn));});
 $resources=['users'=>new UserService(),'categories'=>new CategoryService(),'books'=>new BookService(),
 'loans'=>new LoanService(),'reservations'=>new ReservationService(),'fines'=>new FineService()];
 foreach($resources as $name=>$service){
  safe_route("GET /api/{$name}",function()use($name,$service){$user=require_user();$list=records_for_member($name,$service->get_all(),$user);
   $search=trim((string)(Flight::request()->query['search']??''));if($search!=='')$list=array_values(array_filter($list,fn($r)=>stripos(json_encode($r),$search)!==false));send_json($list);
  });
  safe_route("GET /api/{$name}/@id:[0-9]+",function($id)use($name,$service){$user=require_user();$row=$service->get_by_id((int)$id);ensure_read_access($name,$row,$user);send_json($row);});
  safe_route("POST /api/{$name}",function()use($name,$service){$user=require_user();$data=request_body();
   if($user['role']!==Roles::ADMIN){
    if($name!=='reservations')throw new ForbiddenException();
    $data['user_id']=$user['id'];$data['reserved_at']=date('Y-m-d');$data['status']='pending';
   }else{(new RoleMiddleware([Roles::ADMIN]))->before();}
   send_json($service->add($data),201);
  });
  safe_route("PUT /api/{$name}/@id:[0-9]+",function($id)use($name,$service){$user=require_user();$data=request_body();
   if($user['role']!==Roles::ADMIN){
    if($name!=='reservations')throw new ForbiddenException();
    $old=$service->get_by_id((int)$id);
    if((int)$old['user_id']!==(int)$user['id'])throw new ForbiddenException();
    if($old['status']!=='pending'||array_diff(array_keys($data),['status'])||($data['status']??'')!=='cancelled')throw new ForbiddenException('Members may only cancel their own pending reservations.');
   }else{(new RoleMiddleware([Roles::ADMIN]))->before();}
   send_json($service->update($data,(int)$id));
  });
  safe_route("DELETE /api/{$name}/@id:[0-9]+",function($id)use($service){require_admin();send_json($service->delete((int)$id));});
 }
}
