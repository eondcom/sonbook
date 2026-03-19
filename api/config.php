<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// DB 설정
define('DB_HOST', 'localhost');
define('DB_NAME', 'sonbook');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// 네이버 API
define('NAVER_CLIENT_ID', ''); // 네이버 개발자센터에서 발급
define('NAVER_CLIENT_SECRET', '');

// JWT 시크릿
define('JWT_SECRET', 'sonbook-secret-change-this');

// 업로드 경로
define('UPLOAD_DIR', __DIR__ . '/uploads/');

function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
    return $pdo;
}

function jsonResponse(mixed $data, int $code = 200): void {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function jsonError(string $message, int $code = 400): void {
    jsonResponse(['error' => $message], $code);
}

function getInput(): array {
    $input = json_decode(file_get_contents('php://input'), true);
    return $input ?: [];
}

function getAuthUser(): ?array {
    $header = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
    if (!preg_match('/Bearer\s+(.+)/', $header, $m)) return null;

    $token = $m[1];
    $parts = explode('.', $token);
    if (count($parts) !== 3) return null;

    $payload = json_decode(base64_decode($parts[1]), true);
    if (!$payload || ($payload['exp'] ?? 0) < time()) return null;

    // 간단한 HMAC 검증
    $sig = hash_hmac('sha256', $parts[0] . '.' . $parts[1], JWT_SECRET);
    if (!hash_equals($sig, $parts[2])) return null;

    return $payload;
}

function createToken(array $user): string {
    $header = base64_encode(json_encode(['alg' => 'HS256', 'typ' => 'JWT']));
    $payload = base64_encode(json_encode([
        'id' => $user['id'],
        'name' => $user['name'],
        'role' => $user['role'],
        'exp' => time() + 86400 * 30, // 30일
    ]));
    $sig = hash_hmac('sha256', "$header.$payload", JWT_SECRET);
    return "$header.$payload.$sig";
}
