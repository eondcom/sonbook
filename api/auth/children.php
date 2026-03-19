<?php
$auth = getAuthUser();
if (!$auth || $auth['role'] !== 'parent') {
    jsonError('로그인이 필요합니다.', 401);
}

$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $db->prepare('SELECT id, name, avatar, created_at FROM users WHERE parent_id = ? AND role = ?');
    $stmt->execute([$auth['id'], 'child']);
    jsonResponse($stmt->fetchAll());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = getInput();
    $name = trim($input['name'] ?? '');
    $pin = trim($input['pin'] ?? '');
    $avatar = $input['avatar'] ?? 'bear';

    if (!$name || !$pin || strlen($pin) !== 4) {
        jsonError('이름과 4자리 PIN을 입력해주세요.');
    }

    $stmt = $db->prepare('INSERT INTO users (name, role, parent_id, pin, avatar) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$name, 'child', $auth['id'], $pin, $avatar]);

    jsonResponse([
        'id' => (int) $db->lastInsertId(),
        'name' => $name,
        'avatar' => $avatar,
    ], 201);
}
