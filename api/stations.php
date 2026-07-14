<?php
declare(strict_types=1);
require_once '../admin/config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'GET') jsonResponse(['success'=>false,'error'=>'Method not allowed'],405);
try {
    $status=allowedValue((string)($_GET['status']??'active'),['active','inactive','coming','all'],'active');
    $region=mb_substr(trim((string)($_GET['region']??'')),0,100);
    $where=[];$params=[];
    if($status!=='all'){$where[]='status=?';$params[]=$status;}
    if($region!==''){$where[]='region=?';$params[]=$region;}
    $sql='SELECT id,name_ar,name_en,address,region,city,lat,lng,map_url,services FROM stations'.($where?' WHERE '.implode(' AND ',$where):'').' ORDER BY id';
    $stmt=db()->prepare($sql);$stmt->execute($params);$rows=$stmt->fetchAll();
    foreach($rows as &$row){$row['id']=(int)$row['id'];$row['lat']=(float)$row['lat'];$row['lng']=(float)$row['lng'];$row['services']=array_values(array_filter(array_map('trim',explode(',',(string)$row['services']))));}
    jsonResponse(['success'=>true,'count'=>count($rows),'data'=>$rows]);
}catch(Throwable $e){error_log($e->getMessage());jsonResponse(['success'=>false,'error'=>'Server error'],500);}
