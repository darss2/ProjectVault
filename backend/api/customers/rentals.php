<?php
declare(strict_types=1);
 if($action==='my-rentals'&&$method==='GET'){
  if($actor['role']!=='customer')respond(['error'=>'Borrower access required'],403);
  $q=$db->prepare('SELECT id,equipment,start,end,total,status FROM rentals WHERE customer_user_id=? ORDER BY created_at DESC');$q->execute([$actor['id']]);respond(['rentals'=>$q->fetchAll()]);
 }
