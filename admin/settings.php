<?php
require_once 'config.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    foreach ($_POST['settings'] as $key => $val) {
        db()->prepare('UPDATE settings SET value=? WHERE key_name=?')->execute([trim($val), $key]);
    }
    if (!empty($_POST['new_password']) && strlen($_POST['new_password']) >= 12) {
        $hash = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
        db()->prepare('UPDATE admin_users SET password=? WHERE id=?')->execute([$hash, $_SESSION['admin_id']]);
    }
    flash('تم حفظ الإعدادات بنجاح');
    header('Location: settings.php'); exit;
}

$settings = [];
foreach (db()->query('SELECT key_name, value, label FROM settings')->fetchAll() as $r) {
    $settings[$r['key_name']] = $r;
}
$flash = getFlash();
?><!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>الإعدادات — Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
<style><?php include 'admin-style.css.php'; ?></style>
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="main">
  <div class="topbar"><h2>إعدادات الموقع</h2></div>
  <?php if ($flash): ?><div class="flash <?= $flash['type'] ?>"><?= htmlspecialchars($flash['msg']) ?></div><?php endif; ?>
  <div class="form-card">
    <form method="POST">
      <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
      <h3 style="margin-bottom:20px;font-size:16px">أرقام الموقع الرئيسية</h3>
      <div class="form-grid">
        <?php foreach ($settings as $key => $s): ?>
        <div class="form-group">
          <label><?= htmlspecialchars($s['label']) ?></label>
          <input type="number" name="settings[<?= htmlspecialchars($key) ?>]" value="<?= htmlspecialchars($s['value']) ?>">
        </div>
        <?php endforeach; ?>
      </div>
      <hr style="border:none;border-top:1px solid #EBF9F9;margin:28px 0">
      <h3 style="margin-bottom:20px;font-size:16px">تغيير كلمة المرور</h3>
      <div class="form-grid">
        <div class="form-group"><label>كلمة المرور الجديدة</label><input type="password" name="new_password" placeholder="اتركها فارغة إن لم تريد التغيير"></div>
      </div>
      <div style="margin-top:24px">
        <button class="btn btn-teal" type="submit">حفظ الإعدادات</button>
      </div>
    </form>
  </div>
</div>
</body></html>
