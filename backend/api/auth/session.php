<?php
declare(strict_types=1);
 if($action==='register-customer'&&$method==='POST'){
  $input=json_decode(file_get_contents('php://input'),true);
  if(!is_array($input))respond(['error'=>'Invalid registration data'],422);
  foreach(['name','email','password','password_confirmation'] as $field)if(!isset($input[$field])||!is_string($input[$field]))respond(['error'=>'Complete all registration fields'],422);
  $type=$input['borrower_type']??null;
  if(!in_array($type,['student','faculty'],true))respond(['error'=>'Choose Student or Faculty member.'],422);
  $name=trim($input['name']);$email=strtolower(trim($input['email']));$password=$input['password'];
  if($name===''||strlen($name)>100)respond(['error'=>'Enter a name of up to 100 bytes'],422);
  if(strlen($email)>190||!filter_var($email,FILTER_VALIDATE_EMAIL))respond(['error'=>'Enter a valid email address'],422);
  if(strlen($password)<12||strlen($password)>72)respond(['error'=>'Password must be between 12 and 72 bytes'],422);
  if($password!==$input['password_confirmation'])respond(['error'=>'Passwords do not match'],422);
  $algorithm=defined('PASSWORD_ARGON2ID')?PASSWORD_ARGON2ID:PASSWORD_BCRYPT;
  try{$q=$db->prepare("INSERT INTO users (name,email,password_hash,role,borrower_type) VALUES (?,?,?,'customer',?)");$q->execute([$name,$email,password_hash($password,$algorithm),$type]);}
  catch(PDOException $e){if(($e->errorInfo[1]??null)===1062)respond(['error'=>'An account already uses this email. Please sign in instead.'],409);throw $e;}
  $id=(int)$db->lastInsertId();session_regenerate_id(true);$_SESSION=['user_id'=>$id];respond(['id'=>$id,'name'=>$name,'role'=>'customer','borrower_type'=>$type],201);
 }
 if(in_array($action,['login-admin','login-customer'],true)&&$method==='POST'){
  $input=json_decode(file_get_contents('php://input'),true);$role=$action==='login-admin'?'admin':'customer';
  if(!is_array($input)||!is_string($input['email']??null)||!is_string($input['password']??null))respond(['error'=>'Enter your email address and password'],422);
  $email=strtolower(trim($input['email']));$password=$input['password'];
  if(strlen($email)>190||!filter_var($email,FILTER_VALIDATE_EMAIL)||$password===''||strlen($password)>4096)respond(['error'=>'Invalid email or password for this portal'],401);
  $q=$db->prepare('SELECT id,name,password_hash,role,borrower_type,session_version FROM users WHERE email=? AND role=? AND enabled=1');$q->execute([$email,$role]);$user=$q->fetch();
  if(!$user||!password_verify($password,$user['password_hash']))respond(['error'=>'Invalid email or password for this portal'],401);
  session_regenerate_id(true);$_SESSION=['user_id'=>$user['id'],'version'=>(int)$user['session_version']];respond(['id'=>$user['id'],'name'=>$user['name'],'role'=>$user['role'],'borrower_type'=>$user['borrower_type']]);
 }
 if($action==='logout'&&$method==='POST'){$_SESSION=[];session_destroy();respond(['success'=>true]);}
