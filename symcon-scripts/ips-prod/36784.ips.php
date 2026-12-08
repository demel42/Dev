<?php

declare(strict_types=1);

$s = Icinga2_Query4Service(36019, 'check_temp', 'PVE1');
$r = json_decode($s, true);
// echo print_r($r, true).PHP_EOL;
echo $r[0]['attrs']['last_check_result']['performance_data'][0] . PHP_EOL;