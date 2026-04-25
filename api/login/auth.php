<?php

declare(strict_types=1);
require __DIR__ . '/../../sql/config.php';
require __DIR__ . '/../../vendor/autoload.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

define('COOKIE_NAME', 'school_erp_token');
define('JWT_SECRET', $secret_key); // change to strong key from env/config
define('JWT_ALGO', 'HS256');

function login_url(): string
{
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    $project = '/schoolmanagementsystem';
    return "$protocol://$host$project/login";
}
function require_auth(array $allowedRoles = []): array
{
    $token = $_COOKIE[COOKIE_NAME] ?? '';

    if (!$token) {
        header("Location: login");
        exit;
    }
    try {
        $decoded = JWT::decode($token, new Key(JWT_SECRET, JWT_ALGO));

        if ($allowedRoles && !in_array($decoded->role, $allowedRoles, true)) {
            header("Location: index?error=unauthorized");
            exit;
        }
        return (array)$decoded;
    } catch (\Firebase\JWT\ExpiredException $e) {
        header("Location: login?error=expired");
        exit;
    } catch (\Throwable $e) {
        header("Location: login");
        exit;
    }
}
