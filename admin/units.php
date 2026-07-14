<?php
require_once 'config.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    verifyCsrf();
    db()->prepare('DELETE FROM leasing_units WHERE id=?')->execute([(int)$_POST['delete']]);
    flash('تم حذف الوحدة بنجاح');
    header('Location: units.php'); exit;
}

$search = trim($_GET['q'] ?? '');
$status = $_GET['status'] ?? '';
$where = []; $params = [];
if ($search) { $where[] = '(u.title_ar LIKE ? OR u.unit_code LIKE ?)'; $s="%$search%"; $params[]=$s; $params[]=$s; }
if ($status) { $where[] = 'u.status=?'; $params[]=$status; }
$sql = 'SELECT u.*, s.name_ar as station_name FROM leasing_units u LEFT JOIN stations s ON u.station_id=s.id' . ($where?' WHERE '.implode(' AND ',$where):'') . ' ORDER BY u.created_at DESC';
$stmt = db()->prepare($sql); $stmt->execute($params);
$units = $stmt->fetchAll();
$flash = getFlash();
?><!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>الوحدات التجارية — Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
<style><?php include 'admin-style.css.php'; ?></style>
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="main">
  <div class="topbar"><h2>الوحدات التجارية</h2><span><?= count($units) ?> وحدة</span></div>
  <?php if ($flash): ?><div class="flash <?= $flash['type'] ?>"><?= htmlspecialchars($flash['msg']) ?></div><?php endif; ?>
  <div class="page-head">
    <form method="GET" style="display:flex;gap:10px;flex-wrap:wrap">
      <input class="search-input" name="q" placeholder="بحث..." value="<?= htmlspecialchars($search) ?>">
      <select name="status" style="padding:8px 14px;border:1.5px solid #EBF9F9;border-radius:10px;font-family:'Cairo',sans-serif;font-size:13px;outline:none">
        <option value="">كل الحالات</option>
        <option value="available" <?= $status=='available'?'selected':'' ?>>متاحة</option>
        <option value="rented" <?= $status=='rented'?'selected':'' ?>>مؤجرة</option>
        <option value="reserved" <?= $status=='reserved'?'selected':'' ?>>محجوزة</option>
      </select>
      <button class="btn btn-grey" type="submit">بحث</button>
    </form>
    <a href="unit-form.php" class="btn btn-teal">+ إضافة وحدة</a>
  </div>
  <div class="list-card" style="margin-top:16px">
    <table class="tbl">
      <thead><tr><th>#</th><th>رمز الوحدة</th><th>الاسم</th><th>الفئة</th><th>المساحة</th><th>الإيجار/سنة</th><th>المحطة</th><th>الحالة</th><th>إجراءات</th></tr></thead>
      <tbody>
      <?php foreach ($units as $u): ?>
      <tr>
        <td style="color:#aaa;font-size:12px"><?= $u['id'] ?></td>
        <td><code style="font-size:11px;background:#F4FAFA;padding:2px 6px;border-radius:4px"><?= htmlspecialchars($u['unit_code'] ?? '-') ?></code></td>
        <td><?= htmlspecialchars($u['title_ar'] ?? '-') ?></td>
        <td><?= htmlspecialchars($u['category'] ?? '-') ?></td>
        <td><?= $u['area'] ? $u['area'].' م²' : '-' ?></td>
        <td><?= $u['price'] ? number_format($u['price']).' ر.س' : '-' ?></td>
        <td style="font-size:12px;color:#5A7A7A"><?= htmlspecialchars($u['station_name'] ?? '-') ?></td>
        <td><span class="badge <?= $u['status'] ?>"><?= ['available'=>'متاحة','rented'=>'مؤجرة','reserved'=>'محجوزة'][$u['status']] ?></span></td>
        <td>
          <div class="tbl-actions">
            <a href="unit-form.php?id=<?= $u['id'] ?>" class="btn btn-grey btn-sm">تعديل</a>
            <form method="POST" style="display:inline" onsubmit="return confirm('حذف هذه الوحدة؟')"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><button type="submit" name="delete" value="<?= (int)$u['id'] ?>" class="btn btn-red btn-sm">حذف</button></form>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if (!$units): ?><tr><td colspan="9" style="text-align:center;padding:32px;color:#aaa">لا توجد وحدات تجارية</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
</body></html>
