<?php
// watch.php
$lastCompile = 0;
while (true) {
    clearstatcache(true);
    $scssFiles = glob(__DIR__ . '/assets/styles/**/*.scss', GLOB_BRACE);
    if (empty($scssFiles)) {
        sleep(1);
        continue;
    }
    $maxMTime = max(array_map('filemtime', $scssFiles));
    if ($maxMTime > $lastCompile) {
        echo "[" . date('H:i:s') . "] SCSS changed → compiling...\n";
        exec('php bin/console asset-map:compile', $output, $status);
        foreach ($output as $line) {
            echo $line . "\n";
        }
        $lastCompile = $maxMTime;
    }
    sleep(1);
}

//docker compose exec php php watch.php
//docker compose logs -f php       # erreurs AssetMapper / watch
//docker compose logs -f nginx     # logs serveur web