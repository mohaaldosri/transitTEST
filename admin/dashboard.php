<?php
require_once 'config.php';
requireLogin();
$stations = db()->query('SELECT COUNT(*) FROM stations')->fetchColumn();
$active   = db()->query("SELECT COUNT(*) FROM stations WHERE status='active'")->fetchColumn();
$units    = db()->query('SELECT COUNT(*) FROM leasing_units')->fetchColumn();
$avail    = db()->query("SELECT COUNT(*) FROM leasing_units WHERE status='available'")->fetchColumn();
$flash    = getFlash();
?><!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>لوحة التحكم — ترانزيت</title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
<style>
<?php include 'admin-style.css.php'; ?>
</style>
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="main">
  <div class="topbar">
    <h2>لوحة التحكم</h2>
    <span>مرحباً، <?= htmlspecialchars($_SESSION['admin_user']) ?></span>
  </div>
  <?php if ($flash): ?>
  <div class="flash <?= $flash['type'] ?>"><?= htmlspecialchars($flash['msg']) ?></div>
  <?php endif; ?>
  <div class="stats-grid">
    <div class="stat-card teal">
      <div class="stat-num"><?= $stations ?></div>
      <div class="stat-label">إجمالي المحطات</div>
    </div>
    <div class="stat-card green">
      <div class="stat-num"><?= $active ?></div>
      <div class="stat-label">محطات نشطة</div>
    </div>
    <div class="stat-card blue">
      <div class="stat-num"><?= $units ?></div>
      <div class="stat-label">وحدات تجارية</div>
    </div>
    <div class="stat-card orange">
      <div class="stat-num"><?= $avail ?></div>
      <div class="stat-label">وحدات متاحة</div>
    </div>
  </div>
  <div class="cards-row">
    <div class="card">
      <div class="card-head"><h3>آخر المحطات المضافة</h3><a href="stations.php" class="link">عرض الكل</a></div>
      <table class="tbl">
        <thead><tr><th>الاسم</th><th>المنطقة</th><th>الحالة</th></tr></thead>
        <tbody>
        <?php
        $rows = db()->query('SELECT * FROM stations ORDER BY created_at DESC LIMIT 5')->fetchAll();
        foreach ($rows as $r):
        $st = ['active'=>'نشطة','inactive'=>'متوقفة','coming'=>'قريباً'][$r['status']] ?? $r['status'];
        ?>
        <tr>
          <td><?= htmlspecialchars($r['name_ar']) ?></td>
          <td><?= htmlspecialchars($r['region'] ?? '-') ?></td>
          <td><span class="badge <?= $r['status'] ?>"><?= $st ?></span></td>
        </tr>
        <?php endforeach; ?>
        <?php if (!$rows): ?><tr><td colspan="3" style="text-align:center;color:#aaa">لا توجد محطات بعد</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>
    <div class="card">
      <div class="card-head"><h3>آخر الوحدات التجارية</h3><a href="units.php" class="link">عرض الكل</a></div>
      <table class="tbl">
        <thead><tr><th>الوحدة</th><th>الفئة</th><th>الحالة</th></tr></thead>
        <tbody>
        <?php
        $urows = db()->query('SELECT * FROM leasing_units ORDER BY created_at DESC LIMIT 5')->fetchAll();
        foreach ($urows as $u):
        $us = ['available'=>'متاحة','rented'=>'مؤجرة','reserved'=>'محجوزة'][$u['status']] ?? $u['status'];
        ?>
        <tr>
          <td><?= htmlspecialchars($u['title_ar'] ?? $u['unit_code']) ?></td>
          <td><?= htmlspecialchars($u['category'] ?? '-') ?></td>
          <td><span class="badge <?= $u['status'] ?>"><?= $us ?></span></td>
        </tr>
        <?php endforeach; ?>
        <?php if (!$urows): ?><tr><td colspan="3" style="text-align:center;color:#aaa">لا توجد وحدات بعد</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</body></html>
