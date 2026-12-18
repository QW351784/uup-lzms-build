<?php
// Generate fresh aria2 input files straight from Windows Update servers.
error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
chdir(__DIR__);
require __DIR__.'/api/get.php';

$updateId = '6853776c-8167-4c70-ac0f-fabcd1bdadba';

function writeAria($res, $outFile) {
    if (isset($res['error'])) {
        fwrite(STDERR, "ERROR: ".$res['error']."\n");
        exit(1);
    }
    $buf = '';
    $total = 0;
    foreach ($res['files'] as $name => $v) {
        $buf .= $v['url']."\n  out=".$name."\n  checksum=sha-1=".$v['sha1']."\n\n";
        $total += $v['size'];
    }
    file_put_contents($outFile, $buf);
    echo "Wrote ".count($res['files'])." files (".round($total/1073741824, 2)." GB) to $outFile\n";
}

$uup = uupGetFiles($updateId, 'zh-cn', ['CORE', 'CORECOUNTRYSPECIFIC', 'PROFESSIONAL'], 0);
writeAria($uup, __DIR__.'/aria2_uup.txt');

$app = uupGetFiles($updateId, 'neutral', ['APP'], 0);
if (isset($app['error'])) {
    fwrite(STDERR, "WARN: apps not fetched: ".$app['error']."\n");
} else {
    writeAria($app, __DIR__.'/aria2_app.txt');
}