<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
$base = dirname(__DIR__) . '/data/rooms';
if (!is_dir($base) && !mkdir($base, 0775, true) && !is_dir($base)) { http_response_code(500); echo json_encode(['ok'=>false,'error'=>'Storage unavailable']); exit; }
function code_ok(string $s): bool { return (bool)preg_match('/^[a-z0-9]{3}-[a-z0-9]{4}-[a-z0-9]{3}$/', $s); }
function read_room(string $path): array { $fp=fopen($path,'c+'); if(!$fp) return []; flock($fp,LOCK_EX); $raw=stream_get_contents($fp); $data=json_decode($raw ?: '{}',true) ?: []; flock($fp,LOCK_UN); fclose($fp); return $data; }
function write_room(string $path,array $data): bool { $fp=fopen($path,'c+'); if(!$fp)return false; flock($fp,LOCK_EX); ftruncate($fp,0); rewind($fp); fwrite($fp,json_encode($data,JSON_UNESCAPED_SLASHES)); fflush($fp); flock($fp,LOCK_UN); fclose($fp); return true; }
$input=json_decode(file_get_contents('php://input'),true) ?: $_POST;
$action=(string)($input['action'] ?? $_GET['action'] ?? '');
if($action==='create'){
  do{$code=substr(bin2hex(random_bytes(2)),0,3).'-'.substr(bin2hex(random_bytes(3)),0,4).'-'.substr(bin2hex(random_bytes(2)),0,3);$path="$base/$code.json";}while(file_exists($path));
  $room=['code'=>$code,'created'=>time(),'participants'=>[],'signals'=>[],'events'=>[],'nextEvent'=>1];
  if(!write_room($path,$room)){http_response_code(500);echo json_encode(['ok'=>false,'error'=>'Could not create room']);exit;}
  $url='../room.php?code='.rawurlencode($code);
  echo json_encode(['ok'=>true,'code'=>$code,'url'=>$url,'absoluteUrl'=> (isset($_SERVER['HTTPS'])?'https':'http').'://'.($_SERVER['HTTP_HOST']??'localhost').rtrim(dirname(dirname($_SERVER['SCRIPT_NAME']??'/')),'/').'/room.php?code='.$code]); exit;
}
if($action==='validate'){
  $code=strtolower(preg_replace('/[^a-z0-9]/','',(string)($input['code']??'')));
  if(strlen($code)!==10){http_response_code(400);echo json_encode(['ok'=>false,'error'=>'Invalid meeting code']);exit;}
  $code=substr($code,0,3).'-'.substr($code,3,4).'-'.substr($code,7,3);
  if(!code_ok($code)){http_response_code(400);echo json_encode(['ok'=>false,'error'=>'Invalid meeting code']);exit;}
  $path="$base/$code.json"; if(!file_exists($path)) write_room($path,['code'=>$code,'created'=>time(),'participants'=>[],'signals'=>[],'events'=>[],'nextEvent'=>1]);
  echo json_encode(['ok'=>true,'code'=>$code,'url'=>'../room.php?code='.$code]);exit;
}
http_response_code(400);echo json_encode(['ok'=>false,'error'=>'Unknown action']);