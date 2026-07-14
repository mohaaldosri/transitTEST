<?php
require_once 'config.php';
requireLogin();

// Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    verifyCsrf();
    $stmt = db()->prepare('DELETE FROM stations WHERE id=?');
    $stmt->execute([(int)$_POST['delete']]);
    flash('تم حذف المحطة بنجاح');
    header('Location: stations.php'); exit;
}

$search = trim($_GET['q'] ?? '');
$region = $_GET['region'] ?? '';
$status = $_GET['status'] ?? '';

$where = []; $params = [];
if ($search) { $where[] = '(name_ar LIKE ? OR name_en LIKE ? OR city LIKE ?)'; $s="%$search%"; $params=array_merge($params,[$s,$s,$s]); }
if ($region) { $where[] = 'region=?'; $params[]=$region; }
if ($status) { $where[] = 'status=?'; $params[]=$status; }
$sql = 'SELECT * FROM stations' . ($where ? ' WHERE '.implode(' AND ',$where) : '') . ' ORDER BY created_at DESC';
$stmt = db()->prepare($sql); $stmt->execute($params);
$stations = $stmt->fetchAll();
$regions = db()->query('SELECT DISTINCT region FROM stations WHERE region IS NOT NULL ORDER BY region')->fetchAll(PDO::FETCH_COLUMN);
$flash = getFlash();
?><!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>المحطات — ترانزيت Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
<style><?php include 'admin-style.css.php'; ?></style>
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="main">
  <div class="topbar"><h2>إدارة المحطات</h2><span><?= count($stations) ?> محطة</span></div>
  <?php if ($flash): ?><div class="flash <?= $flash['type'] ?>"><?= htmlspecialchars($flash['msg']) ?></div><?php endif; ?>
  <div class="page-head">
    <form method="GET" style="display:flex;gap:10px;flex-wrap:wrap">
      <input class="search-input" type="text" name="q" placeholder="بحث..." value="<?= htmlspecialchars($search) ?>">
      <select name="region" style="padding:8px 14px;border:1.5px solid #EBF9F9;border-radius:10px;font-family:'Cairo',sans-serif;font-size:13px;outline:none">
        <option value="">كل المناطق</option>
        <?php foreach ($regions as $r): ?><option value="<?= htmlspecialchars($r) ?>" <?= $r==$region?'selected':'' ?>><?= htmlspecialchars($r) ?></option><?php endforeach; ?>
      </select>
      <select name="status" style="padding:8px 14px;border:1.5px solid #EBF9F9;border-radius:10px;font-family:'Cairo',sans-serif;font-size:13px;outline:none">
        <option value="">كل الحالات</option>
        <option value="active" <?= $status=='active'?'selected':'' ?>>نشطة</option>
        <option value="inactive" <?= $status=='inactive'?'selected':'' ?>>متوقفة</option>
        <option value="coming" <?= $status=='coming'?'selected':'' ?>>قريباً</option>
      </select>
      <button class="btn btn-grey" type="submit">بحث</button>
    </form>
    <a href="station-form.php" class="btn btn-teal">+ إضافة محطة</a>
  </div>
  <div class="list-card" style="margin-top:16px">
    <table class="tbl" style="margin:0">
      <thead>
        <tr>
          <th>#</th><th>اسم المحطة</th><th>المنطقة</th><th>المدينة</th>
          <th>الإحداثيات</th><th>الحالة</th><th>الإجراءات</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($stations as $s): ?>
      <tr>
        <td style="color:#aaa;font-size:12px"><?= $s['id'] ?></td>
        <td><strong><?= htmlspecialchars($s['name_ar']) ?></strong>
          <?php if ($s['name_en']): ?><br><small style="color:#aaa"><?= htmlspecialchars($s['name_en']) ?></small><?php endif; ?>
        </td>
        <td><?= htmlspecialchars($s['region'] ?? '-') ?></td>
        <td><?= htmlspecialchars($s['city'] ?? '-') ?></td>
        <td style="font-size:11px;color:#5A7A7A;direction:ltr"><?= $s['lat'] ?>, <?= $s['lng'] ?></td>
        <td><span class="badge <?= $s['status'] ?>"><?= ['active'=>'نشطة','inactive'=>'متوقفة','coming'=>'قريباً'][$s['status']] ?></span></td>
        <td>
          <div class="tbl-actions">
            <a href="station-form.php?id=<?= $s['id'] ?>" class="btn btn-grey btn-sm">تعديل</a>
            <form method="POST" style="display:inline" onsubmit="return confirm('حذف هذه المحطة؟')"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><button type="submit" name="delete" value="<?= (int)$s['id'] ?>" class="btn btn-red btn-sm">حذف</button></form>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if (!$stations): ?><tr><td colspan="7" style="text-align:center;padding:32px;color:#aaa">لا توجد محطات</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
</body></html>
