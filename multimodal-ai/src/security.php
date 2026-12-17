<?php
declare(strict_types=1);

// ===== 1) حماية الجلسة =====
ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Strict',
    'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);
session_start();

// ===== 2) ترويسات الأمان =====
header("Content-Security-Policy: default-src 'none'; style-src 'self'; form-action 'self'; base-uri 'none'; frame-ancestors 'none'");
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: no-referrer');

// ===== 3) منع XSS =====
function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

