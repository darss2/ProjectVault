<?php
declare(strict_types=1);
 if(empty($_SESSION['user_id']))respond(['error'=>'Sign in to access database records'],401);
 $q=$db->prepare('SELECT id,name,role,email,borrower_type FROM users WHERE id=? AND enabled=1 AND session_version=?');$q->execute([$_SESSION['user_id'],$_SESSION['version']??0]);$actor=$q->fetch();
 if(!$actor){$_SESSION=[];respond(['error'=>'Session expired'],401);}
 if($action==='session'&&$method==='GET')respond($actor);
