<?php
$input = getInput();

$name = trim($input['name'] ?? '');
$email = trim($input['email'] ?? '');
$password = $input['password'] ?? '';

if (!$name || !$email || !$password) {
    jsonError('이름, 이메일, 비밀번호를 입력해주세요.');
}

$db = getDB();

$exists = $db->prepare('SELECT id FROM users WHERE email = ?');
$exists->execute([$email]);
if ($exists->fetch()) {
    jsonError('이미 가입된 이메일입니다.');
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $db->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)');
$stmt->execute([$name, $email, $hash, 'parent']);

$userId = (int) $db->lastInsertId();
$user = ['id' => $userId, 'name' => $name, 'role' => 'parent'];
$token = createToken($user);

jsonResponse(['token' => $token, 'user' => $user], 201);
