<?php
header('Content-Type: application/json; charset=utf-8');
$tok = isset($_GET['k']) ? $_GET['k'] : '';
if (!hash_equals('68de630adb90e643ea68f1692af9f3604bf6e6de', $tok)) {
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

$rootAdsFile = dirname(__DIR__) . '/app-ads.txt';
$newAdsFile = __DIR__ . '/merged_ad_networks_app_ads.txt';
$adsExistingRaw = file_exists($rootAdsFile) ? file($rootAdsFile, FILE_IGNORE_NEW_LINES) : [];
$adsNewRaw = file_exists($newAdsFile) ? file($newAdsFile, FILE_IGNORE_NEW_LINES) : [];
$seenAds = [];
$finalAds = [];
foreach (array_merge($adsExistingRaw, $adsNewRaw) as $line) {
    $trim = trim($line);
    if ($trim === '') continue;
    if (strpos($trim, '#') === 0) {
        $finalAds[] = $trim;
        continue;
    }
    $norm = strtolower(preg_replace('/\s+/', ' ', $trim));
    if (!isset($seenAds[$norm])) {
        $seenAds[$norm] = true;
        $finalAds[] = $trim;
    }
}
$okAds = file_put_contents($rootAdsFile, implode("\n", $finalAds) . "\n");

echo json_encode([
    'ok' => ($ok !== false),
    'ok_ads' => ($okAds !== false),
    'ads_lines' => count($finalAds),
    'before' => $beforeCount,
    'after' => count($existing),
    'merged' => count($added)
]);
