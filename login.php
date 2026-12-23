<?php require 'config.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_turnstile()) $error = 'فحص Cloudflare فشل، حاول مرة أخرى.';
    else {
        $st = $db->prepare('SELECT * FROM users WHERE email=?');
        $st->execute([trim($_POST['email'] ?? '')]); $u = $st->fetch(PDO::FETCH_ASSOC);
        if ($u && password_verify($_POST['password'] ?? '', $u['password_hash'])) {
            $_SESSION['user'] = $u['name']; header('Location: dashboard.php'); exit;
        } else $error = 'البريد أو كلمة المرور غير صحيحة.';
    }
}
?>
<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1"><title>تسجيل الدخول</title>
<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
<link rel="stylesheet" href="style.css"></head><body>
<main class="card"><h1>تسجيل الدخول</h1><p class="muted">مرحبًا بعودتك.</p>
<?php if ($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post">
<label>البريد الإلكتروني</label><input name="email" type="email" required placeholder="you@example.com">
<label>كلمة المرور</label><input name="password" type="password" required placeholder="••••••••">
<div class="cf-turnstile" data-sitekey="<?= TURNSTILE_SITE_KEY ?>"></div>
<button class="btn" type="submit">دخول</button>
<p class="muted center">ليس عندك حساب؟ <a href="index.php">إنشاء حساب</a></p>
</form></main></body></html>
