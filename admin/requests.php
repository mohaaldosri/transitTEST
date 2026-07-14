<?php
require_once 'config.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['status'])) {
    verifyCsrf();
    $allowed = ['new', 'in_progress', 'closed'];
    $status = in_array($_POST['status'], $allowed, true) ? $_POST['status'] : 'new';
    db()->prepare('UPDATE inquiries SET status=? WHERE id=?')->execute([$status, (int)$_POST['id']]);
    flash('تم تحديث حالة الطلب');
    header('Location: requests.php'); exit;
}

$rows = db()->query('SELECT * FROM inquiries ORDER BY created_at DESC LIMIT 500')->fetchAll();
$flash = getFlash();
?><!DOCTYPE html><html lang="ar" dir="rtl"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>الطلبات — Transit Admin</title><link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet"><style><?php include 'admin-style.css.php'; ?></style></head><body>
<?php include 'sidebar.php'; ?><div class="main"><div class="topbar"><h2>طلبات العملاء</h2><span><?= count($rows) ?> طلب</span></div>
<?php if ($flash): ?><div class="flash <?= e($flash['type']) ?>"><?= e($flash['msg']) ?></div><?php endif; ?>
<div class="list-card"><table class="tbl" style="margin:0"><thead><tr><th>التاريخ</th><th>النوع</th><th>العميل</th><th>التواصل</th><th>التفاصيل</th><th>الحالة</th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr><td><?= e($r['created_at']) ?></td><td><?= e($r['type']) ?></td><td><strong><?= e($r['name']) ?></strong><br><small><?= e($r['subject']) ?></small></td><td><a href="mailto:<?= e($r['email']) ?>"><?= e($r['email']) ?></a><br><?= e($r['phone']) ?></td><td style="max-width:340px;white-space:normal"><?= nl2br(e(trim($r['message'].' '.$r['details']))) ?></td><td><form method="POST"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><select name="status" onchange="this.form.submit()"><option value="new" <?= $r['status']==='new'?'selected':'' ?>>جديد</option><option value="in_progress" <?= $r['status']==='in_progress'?'selected':'' ?>>قيد المتابعة</option><option value="closed" <?= $r['status']==='closed'?'selected':'' ?>>مغلق</option></select></form></td></tr><?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="6" style="text-align:center;padding:32px">لا توجد طلبات بعد</td></tr><?php endif; ?></tbody></table></div></div></body></html>
