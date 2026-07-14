<?php
require_once 'config.php';
requireLogin();

$id = (int)($_GET['id'] ?? 0);
$unit = [];
if ($id) {
    $stmt = db()->prepare('SELECT * FROM leasing_units WHERE id=?');
    $stmt->execute([$id]);
    $unit = $stmt->fetch();
    if (!$unit) { header('Location: units.php'); exit; }
}

$stations = db()->query('SELECT id, name_ar FROM stations ORDER BY name_ar')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $data = [
        'station_id'  => (int)$_POST['station_id'] ?: null,
        'unit_code'   => trim($_POST['unit_code']),
        'title_ar'    => trim($_POST['title_ar']),
        'title_en'    => trim($_POST['title_en']),
        'category'    => trim($_POST['category']),
        'area'        => (float)$_POST['area'] ?: null,
        'price'       => (float)$_POST['price'] ?: null,
        'status'      => allowedValue((string)($_POST['status'] ?? ''), ['available','reserved','rented'], 'available'),
        'description' => trim($_POST['description']),
        'lat'         => (float)$_POST['lat'] ?: null,
        'lng'         => (float)$_POST['lng'] ?: null,
    ];
    if (!$data['title_ar']) { $error = 'يرجى إدخال اسم الوحدة'; }
    else {
        try { $data['image'] = handleImageUpload($_FILES['image'] ?? [], $unit['image'] ?? null); }
        catch (RuntimeException $ex) { $error = $ex->getMessage(); }
    }
    if (empty($error)) {
        if ($id) {
            $sql = 'UPDATE leasing_units SET station_id=?,unit_code=?,title_ar=?,title_en=?,category=?,area=?,price=?,status=?,description=?,lat=?,lng=?,image=? WHERE id=?';
            db()->prepare($sql)->execute(array_merge(array_values($data), [$id]));
            flash('تم تحديث الوحدة بنجاح');
        } else {
            $sql = 'INSERT INTO leasing_units (station_id,unit_code,title_ar,title_en,category,area,price,status,description,lat,lng,image) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)';
            db()->prepare($sql)->execute(array_values($data));
            flash('تمت إضافة الوحدة بنجاح');
        }
        header('Location: units.php'); exit;
    }
}
$v = fn($k) => htmlspecialchars($unit[$k] ?? $_POST[$k] ?? '');
?><!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= $id?'تعديل':'إضافة' ?> وحدة — Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<style><?php include 'admin-style.css.php'; ?></style>
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="main">
  <div class="topbar"><h2><?= $id?'تعديل الوحدة':'إضافة وحدة تجارية' ?></h2><a href="units.php" class="btn btn-grey">← رجوع</a></div>
  <div class="form-card">
    <?php if (!empty($error)): ?><div class="flash error" style="margin-bottom:16px"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="POST" enctype="multipart/form-data"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
      <div class="form-grid">
        <div class="form-group"><label>اسم الوحدة (عربي) *</label><input name="title_ar" value="<?= $v('title_ar') ?>" required placeholder="مثال: محل تجاري A1"></div>
        <div class="form-group"><label>اسم الوحدة (English)</label><input name="title_en" value="<?= $v('title_en') ?>" placeholder="Commercial Unit A1"></div>
        <div class="form-group"><label>رمز الوحدة</label><input name="unit_code" value="<?= $v('unit_code') ?>" placeholder="A-101"></div>
        <div class="form-group"><label>الفئة</label>
          <select name="category">
            <?php foreach(['مطعم','كافيه','محل تجاري','صيدلية','خدمات سيارات','مغسلة','أخرى'] as $c): ?>
            <option value="<?= $c ?>" <?= $v('category')==$c?'selected':'' ?>><?= $c ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group"><label>المساحة (م²)</label><input type="number" name="area" step="0.01" value="<?= $v('area') ?>" placeholder="50"></div>
        <div class="form-group"><label>الإيجار السنوي (ر.س)</label><input type="number" name="price" step="0.01" value="<?= $v('price') ?>" placeholder="60000"></div>
        <div class="form-group"><label>المحطة</label>
          <select name="station_id">
            <option value="">بدون محطة</option>
            <?php foreach ($stations as $s): ?>
            <option value="<?= $s['id'] ?>" <?= $v('station_id')==$s['id']?'selected':'' ?>><?= htmlspecialchars($s['name_ar']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group"><label>الحالة</label>
          <select name="status">
            <option value="available" <?= ($v('status')||'available')=='available'?'selected':'' ?>>متاحة</option>
            <option value="reserved" <?= $v('status')=='reserved'?'selected':'' ?>>محجوزة</option>
            <option value="rented" <?= $v('status')=='rented'?'selected':'' ?>>مؤجرة</option>
          </select>
        </div>
        <div class="form-group full"><label>وصف الوحدة</label><textarea name="description" placeholder="تفاصيل إضافية عن الوحدة..."><?= $v('description') ?></textarea></div>
        <div class="form-group full"><label>صورة الفرصة</label><input type="file" name="image" accept="image/jpeg,image/png,image/webp"><small>JPG أو PNG أو WebP — بحد أقصى 5MB</small><?php if(!empty($unit['image'])): ?><img src="../<?= e($unit['image']) ?>" alt="" style="width:180px;max-height:120px;object-fit:cover;border-radius:12px;margin-top:8px"><?php endif; ?></div>
        <div class="form-group full">
          <label>📍 موقع الوحدة على الخريطة (اختياري)</label>
          <div id="mapPicker"></div>
          <div class="coords-row">
            <input type="number" name="lat" id="lat" step="any" placeholder="خط العرض" value="<?= $v('lat') ?>">
            <input type="number" name="lng" id="lng" step="any" placeholder="خط الطول" value="<?= $v('lng') ?>">
          </div>
        </div>
      </div>
      <div style="display:flex;gap:12px;margin-top:24px">
        <button class="btn btn-teal" type="submit"><?= $id?'حفظ التعديلات':'إضافة الوحدة' ?></button>
        <a href="units.php" class="btn btn-grey">إلغاء</a>
      </div>
    </form>
  </div>
</div>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const iLat = parseFloat(document.getElementById('lat').value)||24.7136;
const iLng = parseFloat(document.getElementById('lng').value)||46.6753;
const map = L.map('mapPicker').setView([iLat,iLng], iLat===24.7136?6:13);
L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png').addTo(map);
const icon = L.divIcon({className:'',html:'<div style="width:16px;height:16px;background:#2BBFBA;border:3px solid white;border-radius:50%;box-shadow:0 2px 8px rgba(0,0,0,.3)"></div>',iconSize:[16,16],iconAnchor:[8,8]});
let marker=null;
if(parseFloat(document.getElementById('lat').value)){marker=L.marker([iLat,iLng],{icon,draggable:true}).addTo(map);}
map.on('click',e=>{
  document.getElementById('lat').value=e.latlng.lat.toFixed(7);
  document.getElementById('lng').value=e.latlng.lng.toFixed(7);
  if(marker)marker.setLatLng(e.latlng);
  else marker=L.marker(e.latlng,{icon,draggable:true}).addTo(map);
});
</script>
</body></html>
