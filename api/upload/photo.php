<?php
$auth = getAuthUser();
if (!$auth) jsonError('로그인이 필요합니다.', 401);

if (empty($_FILES['photo'])) {
    jsonError('사진 파일이 필요합니다.');
}

$file = $_FILES['photo'];
$allowed = ['image/jpeg', 'image/png', 'image/webp'];

if (!in_array($file['type'], $allowed)) {
    jsonError('JPG, PNG, WebP 파일만 업로드 가능합니다.');
}

if ($file['size'] > 5 * 1024 * 1024) {
    jsonError('파일 크기는 5MB 이하여야 합니다.');
}

if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}

$ext = match ($file['type']) {
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/webp' => 'webp',
};
$filename = date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
$path = UPLOAD_DIR . $filename;

if (!move_uploaded_file($file['tmp_name'], $path)) {
    jsonError('파일 저장에 실패했습니다.', 500);
}

jsonResponse(['path' => 'uploads/' . $filename]);
