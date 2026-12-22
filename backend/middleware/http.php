<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store, private');
session_start(['cookie_httponly'=>true,'cookie_secure'=>!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off','cookie_samesite'=>'Strict','use_strict_mode'=>true,'use_only_cookies'=>true]);
function respond(mixed $data,int $status=200): never {
 global $db,$method,$actor,$action,$event,$input;
 if($status<300&&$method==='POST'&&isset($actor)&&$action!=='logout'){
  $label=$event??($action==='review-request'?($input['decision'].' request'):$action);
  $label=['save-category'=>'Policy saved','equipment'=>'Asset added','update-asset'=>'Asset updated','equipment-photo'=>'Equipment photo saved','rentals'=>'Loan issued','request-rental'=>'Loan requested','return-rental'=>'Loan returned','delete-equipment'=>'Asset deleted','link-rental'=>'Loan linked'][$label]??$label;
  $target=$data['id']??$_POST['equipment_id']??'';
  try{
   $log=$db->prepare('INSERT INTO activity_log(actor_id,action,target) VALUES(?,?,?)');
   $log->execute([$actor['id'],$label,(string)$target]);
  }catch(Throwable $error){error_log($error->getMessage());}
 }
 http_response_code($status);echo json_encode($data);exit;}
