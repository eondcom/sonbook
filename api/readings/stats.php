<?php
$auth = getAuthUser();
if (!$auth) jsonError('로그인이 필요합니다.', 401);

$db = getDB();
$userId = $_GET['child_id'] ?? $auth['id'];

// 권한 확인
if ($userId != $auth['id'] && $auth['role'] === 'parent') {
    $stmt = $db->prepare('SELECT id FROM users WHERE id = ? AND parent_id = ?');
    $stmt->execute([$userId, $auth['id']]);
    if (!$stmt->fetch()) jsonError('권한이 없습니다.', 403);
}

// 이번 주 권수
$stmt = $db->prepare('
    SELECT COUNT(*) as count FROM reading_logs
    WHERE user_id = ? AND read_at >= DATE_SUB(CURDATE(), INTERVAL WEEKDAY(CURDATE()) DAY)
');
$stmt->execute([$userId]);
$weekly = $stmt->fetch()['count'];

// 이번 달 권수
$stmt = $db->prepare('
    SELECT COUNT(*) as count FROM reading_logs
    WHERE user_id = ? AND YEAR(read_at) = YEAR(CURDATE()) AND MONTH(read_at) = MONTH(CURDATE())
');
$stmt->execute([$userId]);
$monthly = $stmt->fetch()['count'];

// 전체 권수
$stmt = $db->prepare('SELECT COUNT(*) as count FROM reading_logs WHERE user_id = ?');
$stmt->execute([$userId]);
$total = $stmt->fetch()['count'];

// 최근 7일 일별 권수
$stmt = $db->prepare('
    SELECT read_at, COUNT(*) as count FROM reading_logs
    WHERE user_id = ? AND read_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    GROUP BY read_at ORDER BY read_at
');
$stmt->execute([$userId]);
$daily = $stmt->fetchAll();

jsonResponse([
    'weekly' => (int) $weekly,
    'monthly' => (int) $monthly,
    'total' => (int) $total,
    'daily' => $daily,
]);
