<?php
declare(strict_types=1);
 require __DIR__.'/../middleware/http.php';
if(!file_exists(__DIR__.'/../../api/config.local.php')) respond(['error'=>'Database is not configured. Follow README.md.'],503);
$config=require __DIR__.'/../../api/config.local.php';
require __DIR__.'/../services/security.php';
try {
 $db=require __DIR__.'/../config/database.php';
 $action=$_GET['action']??'dashboard';$method=$_SERVER['REQUEST_METHOD'];

 require __DIR__.'/../middleware/origin.php';
 require __DIR__.'/auth/session.php';
 require __DIR__.'/../middleware/authenticated.php';
 require __DIR__.'/../services/school.php';
 require __DIR__.'/payments/payments.php';
 require __DIR__.'/workspace/workspace.php';
 require __DIR__.'/requests/requests.php';
 require __DIR__.'/customers/rentals.php';
 require __DIR__.'/../middleware/admin.php';
 require __DIR__.'/admin/inventory.php';
 if($method==='POST'){
  $input=json_decode(file_get_contents('php://input'),true,512,JSON_THROW_ON_ERROR);
 require __DIR__.'/admin/actions.php';
 }
 respond(['error'=>'Endpoint not found'],404);
}catch(Throwable $e){if(isset($db)&&$db->inTransaction())$db->rollBack();error_log($e->getMessage());respond(['error'=>'Request could not be completed. Check the server configuration.'],500);}
