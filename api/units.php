<?php
declare(strict_types=1);
require_once '../admin/config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'GET') jsonResponse(['success'=>false,'error'=>'Method not allowed'],405);
try {
    $status=allowedValue((string)($_GET['status']??'available'),['available','rented','reserved','all'],'available');
    $category=mb_substr(trim((string)($_GET['category']??'')),0,100);
    $where=["s.status='active'"];$params=[];
    if($status!=='all'){$where[]='u.status=?';$params[]=$status;}
    if($category!==''){$where[]='u.category=?';$params[]=$category;}
    $sql='SELECT u.id,u.station_id,u.unit_code,u.title_ar,u.title_en,u.category,u.area,u.price,u.status,u.description,u.image,u.lat,u.lng,s.name_ar station_name,s.region,s.city,s.lat station_lat,s.lng station_lng FROM leasing_units u JOIN stations s ON u.station_id=s.id WHERE '.implode(' AND ',$where).' ORDER BY u.created_at DESC';
    $stmt=db()->prepare($sql);$stmt->execute($params);$rows=$stmt->fetchAll();
    foreach($rows as &$row){$row['id']=(int)$row['id'];$row['station_id']=(int)$row['station_id'];$row['area']=$row['area']!==null?(float)$row['area']:null;$row['price']=$row['price']!==null?(float)$row['price']:null;}
    jsonResponse(['success'=>true,'count'=>count($rows),'data'=>$rows]);
}catch(Throwable $e){error_log($e->getMessage());jsonResponse(['success'=>false,'error'=>'Server error'],500);}
