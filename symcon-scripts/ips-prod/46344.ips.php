<?php

declare(strict_types=1);

// Claude-Test 2: Übernahme von Änderungen von außen
echo 'Claude-Test 2 @ ' . date('H:i:s') . PHP_EOL;
echo 'Datei: ' . filesize(__FILE__) . ' Bytes, mtime ' . date('H:i:s', filemtime(__FILE__)) . PHP_EOL;