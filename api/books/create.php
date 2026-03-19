<?php
$auth = getAuthUser();
if (!$auth) jsonError('로그인이 필요합니다.', 401);

$input = getInput();
$isbn = trim($input['isbn'] ?? '');
$title = trim($input['title'] ?? '');

if (!$title) jsonError('책 제목을 입력해주세요.');

$db = getDB();

// ISBN이 있으면 중복 체크
if ($isbn) {
    $stmt = $db->prepare('SELECT id FROM books WHERE isbn = ?');
    $stmt->execute([$isbn]);
    $existing = $stmt->fetch();
    if ($existing) {
        jsonResponse(['id' => $existing['id'], 'message' => '이미 등록된 책입니다.']);
    }
}

$stmt = $db->prepare('INSERT INTO books (isbn, title, author, publisher, cover_url, description) VALUES (?, ?, ?, ?, ?, ?)');
$stmt->execute([
    $isbn ?: null,
    $title,
    $input['author'] ?? '',
    $input['publisher'] ?? '',
    $input['cover_url'] ?? '',
    $input['description'] ?? '',
]);

jsonResponse(['id' => (int) $db->lastInsertId()], 201);
