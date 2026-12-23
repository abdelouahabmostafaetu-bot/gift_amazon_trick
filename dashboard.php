<?php require 'config.php';
if (empty($_SESSION['user'])) { header('Location: login.php'); exit; }
?>
<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1"><title>لوحتي</title>
<link rel="stylesheet" href="style.css"></head><body>
<main class="card"><h1>مرحبًا <?= htmlspecialchars($_SESSION['user']) ?></h1>
<p class="muted">سجلت الدخول بنجاح.</p>
<p><a class="btn" href="logout.php">تسجيل الخروج</a></p></main></body></html>
