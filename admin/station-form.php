<?php
require_once 'config.php';
requireLogin();

$id = (int)($_GET['id'] ?? 0);
$station = [];
if ($id) {
    $stmt = db()->prepare('SELECT * FROM stations WHERE id=?');
    $stmt->execute([$id]);
    $station = $stmt->fetch();
    if (!$station) { header('Location: stations.php'); exit; }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $data = [
        'name_ar'  => trim($_POST['name_ar']),
        'name_en'  => trim($_POST['name_en']),
        'address'  => trim($_POST['address'] ?? ''),
        'region'   => trim($_POST['region']),
        'city'     => trim($_POST['city']),
        'lat'      => (float)$_POST['lat'],
        'lng'      => (float)$_POST['lng'],
        'services' => trim($_POST['services']),
        'map_url'  => trim($_POST['map_url'] ?? ''),
        'status'   => allowedValue((string)($_POST['status'] ?? ''), ['active','inactive','coming'], 'active'),
    ];
    if (!$data['name_ar'] || !$data['lat'] || !$data['lng']) {
        $error = 'يرجى إدخال اسم المحطة والموقع على الخريطة';
    } else {
        if ($id) {
            $sql = 'UPDATE stations SET name_ar=?,name_en=?,address=?,region=?,city=?,lat=?,lng=?,services=?,map_url=?,status=? WHERE id=?';
            db()->prepare($sql)->execute(array_merge(array_values($data), [$id]));
            flash('تم تحديث المحطة بنجاح');
        } else {
            $sql = 'INSERT INTO stations (name_ar,name_en,address,region,city,lat,lng,services,map_url,status) VALUES (?,?,?,?,?,?,?,?,?,?)';
            db()->prepare($sql)->execute(array_values($data));
            flash('تمت إضافة المحطة بنجاح');
        }
        header('Location: stations.php'); exit;
    }
}
$v = fn($k) => htmlspecialchars($station[$k] ?? $_POST[$k] ?? '');
?><!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= $id ? 'تعديل' : 'إضافة' ?> محطة — ترانزيت Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<style><?php include 'admin-style.css.php'; ?></style>
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="main">
  <div class="topbar">
    <h2><?= $id ? 'تعديل المحطة' : 'إضافة محطة جديدة' ?></h2>
    <a href="stations.php" class="btn btn-grey">← رجوع</a>
  </div>
  <div class="form-card">
    <?php if (!empty($error)): ?><div class="flash error" style="margin-bottom:16px"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="POST"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
      <div class="form-grid">
        <div class="form-group">
          <label>اسم المحطة (عربي) *</label>
          <input type="text" name="name_ar" value="<?= $v('name_ar') ?>" required placeholder="مثال: محطة ترانزيت الرياض">
        </div>
        <div class="form-group">
          <label>اسم المحطة (English)</label>
          <input type="text" name="name_en" value="<?= $v('name_en') ?>" placeholder="Transit Riyadh Station">
        </div>
        <div class="form-group">
          <label>المنطقة</label>
          <select name="region">
            <option value="">اختر المنطقة</option>
            <?php
            $regions = ['الرياض','مكة المكرمة','المنطقة الشرقية','القصيم','عسير','جازان','حائل','المدينة المنورة','نجران','الحدود الشمالية','الجوف','تبوك','الباحة'];
            foreach ($regions as $r):
              $sel = ($v('region') == $r) ? 'selected' : '';
            ?><option value="<?= $r ?>" <?= $sel ?>><?= $r ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label>المدينة</label>
          <input type="text" name="city" value="<?= $v('city') ?>" placeholder="مثال: الرياض">
        </div>
        <div class="form-group"><label>العنوان المختصر</label><input type="text" name="address" value="<?= $v('address') ?>" placeholder="الحي، الشارع"></div>
        <div class="form-group"><label>رابط Google Maps</label><input type="url" name="map_url" value="<?= $v('map_url') ?>" placeholder="https://maps.google.com/..."></div>
        <div class="form-group">
          <label>الحالة</label>
          <select name="status">
            <option value="active" <?= ($v('status')||'active')=='active'?'selected':'' ?>>نشطة</option>
            <option value="inactive" <?= $v('status')=='inactive'?'selected':'' ?>>متوقفة</option>
            <option value="coming" <?= $v('status')=='coming'?'selected':'' ?>>قريباً</option>
          </select>
        </div>
        <div class="form-group">
          <label>الخدمات المتاحة</label>
          <input type="text" name="services" value="<?= $v('services') ?>" placeholder="وقود, مطعم, صيانة">
        </div>

        <!-- Map Picker -->
        <div class="form-group full">
          <label>📍 حدد موقع المحطة على الخريطة (اضغط للتحديد)</label>
          <div id="mapPicker"></div>
          <div class="coords-row">
            <input type="number" name="lat" id="lat" step="any" placeholder="خط العرض (Latitude)" value="<?= $v('lat') ?>" required>
            <input type="number" name="lng" id="lng" step="any" placeholder="خط الطول (Longitude)" value="<?= $v('lng') ?>" required>
          </div>
          <small style="color:#5A7A7A;font-size:11px;margin-top:4px;display:block">أو اكتب الإحداثيات يدوياً — يمكنك الحصول عليها من Google Maps بالضغط على الموقع</small>
        </div>
      </div>
      <div style="display:flex;gap:12px;margin-top:24px">
        <button class="btn btn-teal" type="submit"><?= $id ? 'حفظ التعديلات' : 'إضافة المحطة' ?></button>
        <a href="stations.php" class="btn btn-grey">إلغاء</a>
      </div>
    </form>
  </div>
</div>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const initLat = parseFloat(document.getElementById('lat').value) || 24.7136;
const initLng = parseFloat(document.getElementById('lng').value) || 46.6753;
const map = L.map('mapPicker').setView([initLat, initLng], initLat === 24.7136 ? 6 : 13);
L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {attribution:'© OpenStreetMap'}).addTo(map);

const icon = L.divIcon({className:'',html:'<div style="width:20px;height:20px;background:#2BBFBA;border:3px solid white;border-radius:50%;box-shadow:0 2px 8px rgba(0,0,0,.3)"></div>',iconSize:[20,20],iconAnchor:[10,10]});
let marker = null;

if (initLat !== 24.7136 || parseFloat(document.getElementById('lng').value)) {
  marker = L.marker([initLat, initLng], {icon, draggable: true}).addTo(map);
  marker.on('dragend', e => {
    const p = e.target.getLatLng();
    document.getElementById('lat').value = p.lat.toFixed(7);
    document.getElementById('lng').value = p.lng.toFixed(7);
  });
}

map.on('click', e => {
  document.getElementById('lat').value = e.latlng.lat.toFixed(7);
  document.getElementById('lng').value = e.latlng.lng.toFixed(7);
  if (marker) marker.setLatLng(e.latlng);
  else { marker = L.marker(e.latlng, {icon, draggable: true}).addTo(map); marker.on('dragend', ev => { const p=ev.target.getLatLng(); document.getElementById('lat').value=p.lat.toFixed(7); document.getElementById('lng').value=p.lng.toFixed(7); }); }
});
</script>
</body></html>
