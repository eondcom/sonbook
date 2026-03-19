<?php
$isbn = $_GET['isbn'] ?? '';
$query = $_GET['q'] ?? '';

if (!$isbn && !$query) {
    jsonError('ISBN 또는 검색어를 입력해주세요.');
}

// 먼저 DB에서 검색
$db = getDB();
if ($isbn) {
    $stmt = $db->prepare('SELECT * FROM books WHERE isbn = ?');
    $stmt->execute([$isbn]);
    $book = $stmt->fetch();
    if ($book) {
        jsonResponse(['books' => [$book], 'source' => 'db']);
    }
}

// 네이버 API 검색
$searchQuery = $isbn ?: $query;
$url = 'https://openapi.naver.com/v1/search/book.json?' . http_build_query([
    'query' => $searchQuery,
    'display' => 10,
]);

$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => $url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        'X-Naver-Client-Id: ' . NAVER_CLIENT_ID,
        'X-Naver-Client-Secret: ' . NAVER_CLIENT_SECRET,
    ],
]);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode !== 200) {
    jsonError('네이버 API 검색 실패', 502);
}

$data = json_decode($response, true);
$books = [];

foreach ($data['items'] ?? [] as $item) {
    $books[] = [
        'isbn' => preg_replace('/\s+/', '', $item['isbn'] ?? ''),
        'title' => strip_tags($item['title'] ?? ''),
        'author' => strip_tags($item['author'] ?? ''),
        'publisher' => $item['publisher'] ?? '',
        'cover_url' => $item['image'] ?? '',
        'description' => strip_tags($item['description'] ?? ''),
    ];
}

jsonResponse(['books' => $books, 'source' => 'naver']);
