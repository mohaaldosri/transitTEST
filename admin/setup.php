<?php
require_once 'config.php';
$exists = (int)db()->query('SELECT COUNT(*) FROM admin_users')->fetchColumn() > 0;
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$exists) {
    verifyCsrf();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if (mb_strlen($username) < 3 || strlen($password) < 12) {
        $error = 'اسم المستخدم 3 أحرف على الأقل، وكلمة المرور 12 حرفًا على الأقل.';
    } else {
        db()->prepare('INSERT INTO admin_users (username,password) VALUES (?,?)')->execute([$username,password_hash($password,PASSWORD_DEFAULT)]);
        header('Location: index.php'); exit;
    }
}
?><!DOCTYPE html><html lang="ar" dir="rtl"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>إعداد مدير Transit</title><style>body{font-family:Arial,sans-serif;background:#eefafa;display:grid;place-items:center;min-height:100vh}.card{background:#fff;padding:32px;border-radius:18px;width:min(420px,90%);box-shadow:0 15px 50px #0001}input,button{box-sizing:border-box;width:100%;padding:13px;margin:7px 0;border:1px solid #b8ecea;border-radius:10px}button{background:#2bbfba;color:#fff;border:0;font-weight:bold}</style></head><body><div class="card"><h1>إعداد المدير الأول</h1><?php if($exists): ?><p>تم إنشاء حساب المدير مسبقًا. احذف ملف setup.php من الخادم.</p><a href="index.php">تسجيل الدخول</a><?php else: ?><?php if($error): ?><p><?= e($error) ?></p><?php endif; ?><form method="POST"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><label>اسم المستخدم</label><input name="username" required minlength="3"><label>كلمة المرور</label><input name="password" type="password" required minlength="12"><button>إنشاء الحساب</button></form><?php endif; ?></div></body></html>
