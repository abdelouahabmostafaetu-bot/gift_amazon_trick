<?php
// إعدادات الموقع
session_start();
define('TURNSTILE_SITE_KEY', 'YOUR_SITE_KEY');
define('TURNSTILE_SECRET_KEY', 'YOUR_SECRET_KEY');
$db = new PDO('sqlite:' . __DIR__ . '/users.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->exec('CREATE TABLE IF NOT EXISTS users (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name TEXT NOT NULL,
  email TEXT UNIQUE NOT NULL,
  phone TEXT,
  password_hash TEXT NOT NULL,
  created_at TEXT DEFAULT CURRENT_TIMESTAMP
)');
function verify_turnstile(): bool {
    $token = $_POST['cf-turnstile-response'] ?? '';
    if (!$token || TURNSTILE_SECRET_KEY === 'YOUR_SECRET_KEY') return true; // تجريبي
    $res = file_get_contents('https://challenges.cloudflare.com/turnstile/v0/siteverify', false,
        stream_context_create(['http' => ['method' => 'POST',
        'header' => 'Content-Type: application/x-www-form-urlencoded',
        'content' => http_build_query(['secret' => TURNSTILE_SECRET_KEY, 'response' => $token])]]));
    return (bool)(json_decode($res, true)['success'] ?? false);
}
