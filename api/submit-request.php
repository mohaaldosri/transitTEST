<?php
declare(strict_types=1);
require_once '../admin/config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') jsonResponse(['success'=>false,'message'=>'Method not allowed'],405);
if (!empty($_POST['website'] ?? '')) jsonResponse(['success'=>true]);

$type=allowedValue((string)($_POST['type']??'contact'),['contact','leasing','career'],'contact');
$name=trim((string)($_POST['name']??''));$email=trim((string)($_POST['email']??''));
$phone=trim((string)($_POST['phone']??''));$subject=trim((string)($_POST['subject']??''));
$message=trim((string)($_POST['message']??''));$details=trim((string)($_POST['details']??''));
if(mb_strlen($name)<2||mb_strlen($name)>150||!filter_var($email,FILTER_VALIDATE_EMAIL)||mb_strlen($message)>5000||mb_strlen($details)>2000){jsonResponse(['success'=>false,'message'=>'يرجى التأكد من البيانات المدخلة.'],422);}
if($phone!==''&&!preg_match('/^[0-9+()\-\s]{7,25}$/',$phone)){jsonResponse(['success'=>false,'message'=>'رقم الجوال غير صحيح.'],422);}

try{
    $ipHash=hash_hmac('sha256',(string)($_SERVER['REMOTE_ADDR']??''),DB_NAME.DB_USER);
    $limit=db()->prepare('SELECT COUNT(*) FROM inquiries WHERE ip_hash=? AND created_at >= DATE_SUB(NOW(), INTERVAL 10 MINUTE)');
    $limit->execute([$ipHash]);
    if((int)$limit->fetchColumn()>=5) jsonResponse(['success'=>false,'message'=>'تم استلام عدة طلبات. حاول مجددًا بعد عشر دقائق.'],429);
    $stmt=db()->prepare('INSERT INTO inquiries (type,name,email,phone,subject,message,details,ip_hash) VALUES (?,?,?,?,?,?,?,?)');
    $stmt->execute([$type,mb_substr($name,0,150),mb_substr($email,0,190),mb_substr($phone,0,50),mb_substr($subject,0,200),mb_substr($message,0,5000),mb_substr($details,0,2000),$ipHash]);
    jsonResponse(['success'=>true,'message'=>'تم استلام طلبك بنجاح وسنتواصل معك قريبًا.']);
}catch(Throwable $e){error_log($e->getMessage());jsonResponse(['success'=>false,'message'=>'تعذر إرسال الطلب الآن.'],500);}
