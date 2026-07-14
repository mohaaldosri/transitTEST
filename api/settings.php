<?php
declare(strict_types=1);
require_once '../admin/config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'GET') jsonResponse(['success'=>false,'error'=>'Method not allowed'],405);
try{$rows=db()->query('SELECT key_name,value FROM settings')->fetchAll();$out=[];foreach($rows as $r)$out[$r['key_name']]=$r['value'];jsonResponse(['success'=>true,'data'=>$out]);}catch(Throwable $e){error_log($e->getMessage());jsonResponse(['success'=>false,'error'=>'Server error'],500);}
