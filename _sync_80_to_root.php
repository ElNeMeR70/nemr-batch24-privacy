<?php
header('Content-Type: application/json; charset=utf-8');
$tok = isset($_GET['k']) ? $_GET['k'] : '';
if (!hash_equals('eb43a4077c3f08da830e7f38727f17c7a4950700', $tok)) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'err' => 'forbidden']);
    exit;
}
$rootFile = dirname(__DIR__) . '/apps_data.json';
$newFile = __DIR__ . '/uptodown_80_apps_data.json';
$existing = file_exists($rootFile) ? (json_decode(file_get_contents($rootFile), true) ?: []) : [];
$added = json_decode(file_get_contents($newFile), true) ?: [];
$beforeCount = count($existing);
foreach ($added as $k => $v) {
    $existing[$k] = $v;
}
$ok = file_put_contents($rootFile, json_encode($existing, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
echo json_encode([
    'ok' => ($ok !== false),
    'before' => $beforeCount,
    'after' => count($existing),
    'merged' => count($added)
]);
