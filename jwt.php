<?php
require_once __DIR__ . '/config.php';

function base64url_encode($data) {
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function base64url_decode($data) {
    return base64_decode(strtr($data, '-_', '+/'));
}

function jwt_encode($payload) {
    $header = ['alg' => 'HS256', 'typ' => 'JWT'];
    $header_enc = base64url_encode(json_encode($header));
    $payload_enc = base64url_encode(json_encode($payload));
    $signature = hash_hmac('sha256', "$header_enc.$payload_enc", SECRET_KEY, true);
    $signature_enc = base64url_encode($signature);
    return "$header_enc.$payload_enc.$signature_enc";
}

function jwt_decode($token) {
    $parts = explode('.', $token);
    if (count($parts) !== 3) return null;
    [$header_enc, $payload_enc, $signature_enc] = $parts;
    $signature = base64url_decode($signature_enc);
    $expected = hash_hmac('sha256', "$header_enc.$payload_enc", SECRET_KEY, true);
    if (!hash_equals($expected, $signature)) return null;
    $payload = json_decode(base64url_decode($payload_enc), true);
    if (!$payload || !isset($payload['exp']) || $payload['exp'] < time()) return null;
    return $payload;
}

function getUser() {
    if (!isset($_COOKIE['token'])) return null;
    return jwt_decode($_COOKIE['token']);
}

function requireAuth() {
    $user = getUser();
    if (!$user) {
        header('Location: login.php');
        exit;
    }
    return $user;
}

function requireAdmin() {
    $user = requireAuth();
    if ($user['role'] !== 'admin') {
        http_response_code(403);
        echo "Доступ запрещён";
        exit;
    }
    return $user;
}
