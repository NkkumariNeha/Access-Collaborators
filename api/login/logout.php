<?php

declare(strict_types=1);
// session_start();
// header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
// header("Pragma: no-cache");
// header("Expires: 0");


require __DIR__ . '/../../sql/config.php';

define('COOKIE_NAME', 'school_erp_token');

$token = $_COOKIE[COOKIE_NAME] ?? '';

if (!empty($token)) {
    try {
        $stmt = $conn->prepare("INSERT INTO jwt_blacklist (token) VALUES (?)");
        $stmt->bind_param("s", $token);
        $stmt->execute();
    } catch (Throwable $e) {
    }
}
$_SESSION = [];
if (session_status() === PHP_SESSION_ACTIVE) {
    session_unset();
    session_destroy();
}
setcookie(COOKIE_NAME, '', [
    'expires'  => time() - 3600,
    'path'     => '/',
    'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
    'httponly' => true,
    'samesite' => 'Strict'
]);
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

header('Location: ../../login?error=logout');
exit;
