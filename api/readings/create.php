<?php
$auth = getAuthUser();
if (!$auth) jsonError('로그인이 필요합니다.', 401);

$input = getInput();
$bookId = (int)($input['book_id'] ?? 0);
$readAt = $input['read_at'] ?? date('Y-m-d');
$photoPath = $input['photo_path'] ?? null;

if (!$bookId) jsonError('책 정보가 필요합니다.');

$db = getDB();

// 책 존재 확인
$stmt = $db->prepare('SELECT id FROM books WHERE id = ?');
$stmt->execute([$bookId]);
if (!$stmt->fetch()) jsonError('존재하지 않는 책입니다.');

$stmt = $db->prepare('INSERT INTO reading_logs (user_id, book_id, read_at, photo_path) VALUES (?, ?, ?, ?)');
$stmt->execute([$auth['id'], $bookId, $readAt, $photoPath]);

jsonResponse(['id' => (int) $db->lastInsertId(), 'message' => '독서 기록이 저장되었어요!'], 201);
