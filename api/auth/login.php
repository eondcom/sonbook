<?php
$input = getInput();

$email = trim($input['email'] ?? '');
$password = $input['password'] ?? '';
$pin = $input['pin'] ?? '';
$childId = $input['child_id'] ?? null;

$db = getDB();

// 아이 PIN 로그인
if ($childId && $pin) {
    $stmt = $db->prepare('SELECT id, name, role, pin FROM users WHERE id = ? AND role = ?');
    $stmt->execute([$childId, 'child']);
    $child = $stmt->fetch();

    if (!$child || $child['pin'] !== $pin) {
        jsonError('PIN이 틀렸어요.', 401);
    }

    $token = createToken($child);
    jsonResponse(['token' => $token, 'user' => [
        'id' => $child['id'],
        'name' => $child['name'],
        'role' => $child['role'],
    ]]);
}

// 부모 이메일 로그인
if (!$email || !$password) {
    jsonError('이메일과 비밀번호를 입력해주세요.');
}

$stmt = $db->prepare('SELECT id, name, email, password, role FROM users WHERE email = ?');
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password'])) {
    jsonError('이메일 또는 비밀번호가 틀렸습니다.', 401);
}

$token = createToken($user);
jsonResponse(['token' => $token, 'user' => [
    'id' => $user['id'],
    'name' => $user['name'],
    'role' => $user['role'],
]]);
