<?php
declare(strict_types=1);
 if($actor['role']!=='admin')respond(['error'=>'Administrator access required'],403);
