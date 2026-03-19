<?php
$auth = getAuthUser();
if (!$auth) jsonError('로그인이 필요합니다.', 401);

$db = getDB();

// 부모는 자녀들의 기록도 조회 가능
$userId = $_GET['child_id'] ?? $auth['id'];

// 부모가 자녀 기록 조회 시 권한 확인
if ($userId != $auth['id'] && $auth['role'] === 'parent') {
    $stmt = $db->prepare('SELECT id FROM users WHERE id = ? AND parent_id = ?');
    $stmt->execute([$userId, $auth['id']]);
    if (!$stmt->fetch()) jsonError('권한이 없습니다.', 403);
}

$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 20;
$offset = ($page - 1) * $limit;

$stmt = $db->prepare('
    SELECT r.id, r.read_at, r.photo_path, r.created_at,
           b.id as book_id, b.isbn, b.title, b.author, b.cover_url
    FROM reading_logs r
    JOIN books b ON r.book_id = b.id
    WHERE r.user_id = ?
    ORDER BY r.read_at DESC
    LIMIT ? OFFSET ?
');
$stmt->execute([$userId, $limit, $offset]);

jsonResponse($stmt->fetchAll());
