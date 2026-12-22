<?php
declare(strict_types=1);
 if($action==='equipment-photo'&&$method==='POST'){
  $origin=$_SERVER['HTTP_ORIGIN']??'';if($origin!==''&&parse_url($origin,PHP_URL_HOST)!==explode(':',$_SERVER['HTTP_HOST'])[0])respond(['error'=>'Invalid origin'],403);
  $file=$_FILES['image_file']??null;
  if(!$file||is_array($file['error']))respond(['error'=>'Choose an image within the server upload limit'],422);
  if($file['error']!==UPLOAD_ERR_OK)respond(['error'=>'Image upload failed. Check the file size and PHP upload limit.'],422);
  if($file['size']>5*1024*1024||$file['size']===0)respond(['error'=>'Images must be between 1 byte and 5 MB'],422);
  $mime=(new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);$extensions=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
  $size=@getimagesize($file['tmp_name']);
  if(!isset($extensions[$mime])||!$size||$size[0]*$size[1]>40000000)respond(['error'=>'Upload a valid JPG, PNG, or WebP image under 40 megapixels'],422);
  $id=$_POST['equipment_id']??null;
  if($id!==null){$q=$db->prepare("SELECT id FROM equipment WHERE id=? AND service_state <> 'Archived'");$q->execute([$id]);if(!$q->fetch())respond(['error'=>'Equipment not found'],404);}
  $directory=__DIR__.'/../../../uploads';if(!is_dir($directory)&&!mkdir($directory,0755,true))throw new RuntimeException('Upload directory unavailable');
  $filename=bin2hex(random_bytes(16)).'.'.$extensions[$mime];
  if(!move_uploaded_file($file['tmp_name'],$directory.'/'.$filename))throw new RuntimeException('Upload could not be saved');
  $image='/ProjectVault/uploads/'.$filename;
  if($id!==null){$q=$db->prepare('UPDATE equipment SET image=? WHERE id=?');$q->execute([$image,$id]);}
  respond(['image'=>$image],201);
 }
 if($action==='customers'&&$method==='GET')respond($db->query("SELECT id,name,email FROM users WHERE role='customer' AND enabled=1 ORDER BY name")->fetchAll());
 if($action==='dashboard'&&$method==='GET'){$equipment=$db->query("SELECT * FROM equipment WHERE service_state <> 'Archived' ORDER BY id")->fetchAll();foreach($equipment as &$e)$e['rate']=(float)$e['rate'];unset($e);$rentals=$db->query('SELECT * FROM rentals ORDER BY created_at DESC')->fetchAll();foreach($rentals as &$r){$r['customer']=decryptField($r['customer']);$r['total']=(float)$r['total'];}$customers=$db->query("SELECT id,name,email FROM users WHERE role='customer' AND enabled=1 ORDER BY name")->fetchAll();respond(['equipment'=>$equipment,'rentals'=>$rentals,'customers'=>$customers,'requests'=>requestRows($db)]+workspaceData($db,$actor));}
