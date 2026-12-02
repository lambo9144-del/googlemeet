<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8'); header('Cache-Control: no-store');
$base=dirname(__DIR__).'/data/rooms'; $in=json_decode(file_get_contents('php://input'),true) ?: $_POST;
$action=(string)($in['action']??''); $code=strtolower((string)($in['code']??'')); $pid=(string)($in['participantId']??'');
if(!preg_match('/^[a-z0-9]{3}-[a-z0-9]{4}-[a-z0-9]{3}$/',$code) || !preg_match('/^[a-f0-9-]{16,64}$/',$pid)){http_response_code(400);echo json_encode(['ok'=>false,'error'=>'Invalid request']);exit;}
$path="$base/$code.json"; if(!is_file($path)){http_response_code(404);echo json_encode(['ok'=>false,'error'=>'Room not found']);exit;}
$fp=fopen($path,'c+'); if(!$fp){http_response_code(500);echo json_encode(['ok'=>false,'error'=>'Storage error']);exit;} flock($fp,LOCK_EX); $room=json_decode(stream_get_contents($fp) ?: '{}',true) ?: [];
$now=time(); $room['participants']=$room['participants']??[]; $room['signals']=$room['signals']??[]; $room['events']=$room['events']??[];
foreach($room['participants'] as $id=>$p) if(($p['lastSeen']??0)<$now-15){unset($room['participants'][$id]);}
$event=function($type,$data=[])use(&$room,$pid,$now){$room['events'][]=['id'=>$room['nextEvent']??1,'type'=>$type,'from'=>$pid,'data'=>$data,'time'=>$now];$room['nextEvent']=($room['nextEvent']??1)+1;if(count($room['events'])>250)$room['events']=array_slice($room['events'],-250);};
$out=['ok'=>true];
if($action==='join'){
 $room['participants'][$pid]=['id'=>$pid,'name'=>mb_substr(strip_tags((string)($in['name']??'Google User')),0,40),'mic'=>!empty($in['mic']),'cam'=>!empty($in['cam']),'screen'=>false,'hand'=>false,'lastSeen'=>$now];
 $event('user_joined',['participant'=>$room['participants'][$pid]]);
}elseif($action==='heartbeat'){
 if(isset($room['participants'][$pid])){$p=&$room['participants'][$pid];$p['lastSeen']=$now;foreach(['mic','cam','screen','hand'] as $k)if(array_key_exists($k,$in))$p[$k]=(bool)$in[$k];unset($p);}
 $out['participants']=array_values($room['participants']);$out['signals']=$room['signals'][$pid]??[];unset($room['signals'][$pid]);$since=(int)($in['since']??0);$out['events']=array_values(array_filter($room['events'],fn($e)=>$e['id']>$since && $e['from']!==$pid));
}elseif($action==='signal'){
 $to=(string)($in['to']??''); if(!isset($room['participants'][$to])){$out=['ok'=>false,'error'=>'Recipient unavailable'];}else{$room['signals'][$to][]=['from'=>$pid,'payload'=>$in['payload']??[],'time'=>$now];if(count($room['signals'][$to])>100)$room['signals'][$to]=array_slice($room['signals'][$to],-100);}
}elseif($action==='event'){
 $event((string)($in['type']??'message'),$in['data']??[]);
}elseif($action==='leave'){
 unset($room['participants'][$pid],$room['signals'][$pid]);$event('user_left',[]);
}else{$out=['ok'=>false,'error'=>'Unknown action'];}
rewind($fp);ftruncate($fp,0);fwrite($fp,json_encode($room,JSON_UNESCAPED_SLASHES));fflush($fp);flock($fp,LOCK_UN);fclose($fp);echo json_encode($out,JSON_UNESCAPED_SLASHES);