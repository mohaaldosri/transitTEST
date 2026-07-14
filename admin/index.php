<?php
require_once 'config.php';

if (!empty($_SESSION['admin_id'])) {
    header('Location: dashboard.php'); exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = db()->prepare('SELECT * FROM admin_users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    $attempts = array_values(array_filter($_SESSION['login_attempts'] ?? [], fn($t) => $t > time() - 900));
    if (count($attempts) >= 5) {
        $error = 'Too many login attempts. Please try again in 15 minutes.';
    } elseif ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $user['id'];
        $_SESSION['admin_user'] = $user['username'];
        $_SESSION['login_attempts'] = [];
        header('Location: dashboard.php'); exit;
    } else {
        $attempts[] = time();
        $_SESSION['login_attempts'] = $attempts;
    }
    $error = 'اسم المستخدم أو كلمة المرور غير صحيحة';
}
?><!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>لوحة تحكم ترانزيت</title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Cairo',sans-serif;background:linear-gradient(135deg,#EBF9F9,#fff);min-height:100vh;display:flex;align-items:center;justify-content:center}
.login-card{background:#fff;border-radius:24px;padding:48px 40px;width:100%;max-width:420px;box-shadow:0 20px 60px rgba(43,191,186,.15);border:1px solid #B8ECEA}
.logo{text-align:center;margin-bottom:32px}
.logo img{height:60px;margin:0 auto}
.logo-text{font-size:22px;font-weight:900;color:#060F0F;margin-top:10px}
.logo-sub{font-size:12px;color:#5A7A7A;margin-top:4px}
h1{font-size:20px;font-weight:700;color:#060F0F;margin-bottom:24px;text-align:center}
.field{margin-bottom:16px}
label{display:block;font-size:13px;font-weight:600;color:#1E3333;margin-bottom:6px}
input{width:100%;padding:12px 16px;border:1.5px solid #B8ECEA;border-radius:12px;font-family:inherit;font-size:14px;outline:none;transition:border .2s}
input:focus{border-color:#2BBFBA}
.btn{width:100%;padding:14px;background:#2BBFBA;color:#fff;border:none;border-radius:12px;font-family:inherit;font-size:15px;font-weight:700;cursor:pointer;transition:background .2s;margin-top:8px}
.btn:hover{background:#1DA8A3}
.error{background:#FFF0F0;color:#C0392B;padding:10px 14px;border-radius:10px;font-size:13px;margin-bottom:16px;text-align:center}
.hint{text-align:center;font-size:12px;color:#5A7A7A;margin-top:16px}
</style>
</head>
<body>
<div class="login-card">
  <div class="logo">
    <img src="../logo.png" alt="Transit" onerror="this.style.display='none'">
    <div class="logo-text">TRANSIT</div>
    <div class="logo-sub">لوحة التحكم الإدارية</div>
  </div>
  <?php if ($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <form method="POST">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
    <div class="field">
      <label>اسم المستخدم</label>
      <input type="text" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required autofocus>
    </div>
    <div class="field">
      <label>كلمة المرور</label>
      <input type="password" name="password" required>
    </div>
    <button class="btn" type="submit">دخول</button>
  </form>
  <div class="hint">Transit Admin Panel v1.0</div>
</div>
</body>
</html>
