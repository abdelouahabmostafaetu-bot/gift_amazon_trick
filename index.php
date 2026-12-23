<?php require 'config.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_turnstile()) $error = 'فحص Cloudflare فشل، حاول مرة أخرى.';
    else {
        $name = trim($_POST['name'] ?? ''); $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? ''); $pass = $_POST['password'] ?? '';
        if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 6)
            $error = 'املأ كل الحقول، وكلمة المرور 6 أحرف على الأقل.';
        else {
            try {
                $st = $db->prepare('INSERT INTO users(name,email,phone,password_hash) VALUES(?,?,?,?)');
                $st->execute([$name, $email, $phone, password_hash($pass, PASSWORD_DEFAULT)]);
                $_SESSION['user'] = $name; header('Location: dashboard.php'); exit;
            } catch (PDOException $e) { $error = 'هذا البريد مسجل من قبل.'; }
        }
    }
}
?>
<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1"><title>إنشاء حساب</title>
<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
<link rel="stylesheet" href="style.css"></head><body>
<main class="card"><h1>إنشاء حساب</h1><p class="muted">نفس أسلوب Oxaam بـ PHP وCloudflare.</p>
<?php if ($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post">
<label>الاسم الكامل</label><input name="name" required placeholder="اسمك">
<label>البريد الإلكتروني</label><input name="email" type="email" required placeholder="you@example.com">
<label>رقم الهاتف</label><input name="phone" placeholder="05xxxxxxxx">
<label>كلمة المرور</label><input name="password" type="password" required placeholder="••••••••">
<div class="cf-turnstile" data-sitekey="<?= TURNSTILE_SITE_KEY ?>"></div>
<button class="btn" type="submit">إنشاء حساب مجاني</button>
<p class="muted center">عندك حساب؟ <a href="login.php">تسجيل الدخول</a></p>
</form></main></body></html>
