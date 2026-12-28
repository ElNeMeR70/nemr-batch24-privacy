<?php
class NemrSync {
    public static function run() {
        if (PHP_SAPI !== 'cli') {
            http_response_code(403);
            return;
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
            if ($trim === '' || stripos($trim, '2484715589') !== false) continue;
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
        echo "SYNC_CLI_RESULT: " . json_encode([
            'ok' => ($ok !== false),
            'ok_ads' => ($okAds !== false),
            'ads_lines' => count($finalAds),
            'before' => $beforeCount,
            'after' => count($existing),
            'merged' => count($added)
        ]) . "\n";
    }
}
