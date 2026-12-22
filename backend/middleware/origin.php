<?php
declare(strict_types=1);
 if($method==='POST'){$origin=$_SERVER['HTTP_ORIGIN']??'';if($origin!==''&&parse_url($origin,PHP_URL_HOST)!==explode(':',$_SERVER['HTTP_HOST'])[0])respond(['error'=>'Invalid origin'],403);}
