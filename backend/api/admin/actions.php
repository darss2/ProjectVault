<?php
declare(strict_types=1);
 if($action==='delete-equipment'){
  $id=filter_var($input['id']??null,FILTER_VALIDATE_INT);
  if(!$id||$id<1)respond(['error'=>'A valid equipment ID is required'],422);
  $db->beginTransaction();$q=$db->prepare('SELECT id,name,status FROM equipment WHERE id=? FOR UPDATE');$q->execute([$id]);$item=$q->fetch();
  if(!$item){$db->rollBack();respond(['error'=>'Equipment not found'],404);}
  $q=$db->prepare('SELECT COUNT(*) FROM rentals WHERE equipment=?');$q->execute([$item['name']]);
  $hasRentals=(bool)$q->fetchColumn();$q=$db->prepare('SELECT COUNT(*) FROM rental_requests WHERE equipment_id=?');$q->execute([$id]);if($hasRentals||$q->fetchColumn()||$item['status']==='Rented'){$db->rollBack();respond(['error'=>'This equipment has loan or request history, or is currently borrowed, and cannot be deleted.'],409);}
  $q=$db->prepare('DELETE FROM equipment WHERE id=?');$q->execute([$id]);$db->commit();respond(['success'=>true,'id'=>$id]);
 }
 if(in_array($action,['return-rental','link-rental'],true)){
  if(empty($input['id'])||!is_string($input['id']))respond(['error'=>'Loan ID is required'],422);
  $db->beginTransaction();$q=$db->prepare('SELECT * FROM rentals WHERE id=? FOR UPDATE');$q->execute([$input['id']]);$rental=$q->fetch();
  if(!$rental){$db->rollBack();respond(['error'=>'Loan not found'],404);}
  if($action==='return-rental'){
   if($rental['status']==='Returned')respond(['error'=>'Already returned'],409);
   if(isset($input['inspection'])){
    $state=$input['inspection'];
    if(!in_array($state,['Available','Damaged','Under maintenance','Pending inspection'],true))respond(['error'=>'Invalid inspection'],422);
    $q=$db->prepare("UPDATE equipment SET service_state=? WHERE name=? AND service_state NOT IN ('Archived','Lost')");
    $q->execute([$state,$rental['equipment']]);
   }
   $q=$db->prepare("UPDATE rentals SET status='Returned' WHERE id=?");$q->execute([$rental['id']]);
  }else{
   if($rental['rental_rate']>0&&$rental['customer_user_id'])respond(['error'=>'A linked paid rental cannot be reassigned'],409);
   $q=$db->prepare("SELECT id,name FROM users WHERE id=? AND role='customer' AND enabled=1");$q->execute([$input['customer_user_id']??0]);$customer=$q->fetch();
   if(!$customer){$db->rollBack();respond(['error'=>'Select a valid borrower account'],422);}
   $q=$db->prepare('UPDATE rentals SET customer_user_id=?,customer=?,initials=? WHERE id=?');
   $parts=preg_split('/\s+/u',trim($customer['name']));$initials=mb_substr($parts[0],0,1).(isset($parts[1])?mb_substr($parts[1],0,1):'');
   $q->execute([$customer['id'],encryptField($customer['name']),$initials,$rental['id']]);
  }
  $db->commit();respond(['success'=>true,'id'=>$rental['id']]);
 }
 if(in_array($action,['equipment','update-asset'],true))saveAsset($db,$input,$action==='update-asset');
 if($action==='rentals'){$customerId=null;if(!empty($input['customer_user_id'])){$q=$db->prepare("SELECT id,name FROM users WHERE id=? AND role='customer' AND enabled=1");$q->execute([$input['customer_user_id']]);$customer=$q->fetch();if(!$customer)respond(['error'=>'Borrower account not found'],422);$customerId=$customer['id'];$input['customer']=$customer['name'];}requestDates($input);if(!schoolField($input,'customer'))respond(['error'=>'Enter a borrower'],422);$db->beginTransaction();$q=$db->prepare('SELECT * FROM equipment WHERE name=? FOR UPDATE');$q->execute([$input['equipment']??'']);$eq=$q->fetch();if(!$eq||$eq['status']!=='Available')respond(['error'=>'Equipment is unavailable'],409);$supervisor=checkLoan($db,$eq,$input,$input);$input['id']='PV-'.strtoupper(bin2hex(random_bytes(4)));$input['total']=loanPrice($eq,$input);$q=$db->prepare('INSERT INTO rentals (id,customer,initials,color,equipment,start,end,total,status,customer_user_id,supervisor,rental_rate) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)');$q->execute([$input['id'],encryptField($input['customer']),mb_substr($input['initials']??'',0,2),'purple',$eq['name'],$input['start'],$input['end'],$input['total'],'Active',$customerId,$supervisor,$eq['rental_rate']]);$db->commit();$input['status']='Active';respond($input,201);}