<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$now = time();
$at_time = date('H:i', (int) ceil(($now + 60) / 60) * 60);
$at_cmd = '$HOME/bin/symcon-init restart';
$full_cmd = 'echo ' . escapeshellarg($at_cmd) . ' | at ' . escapeshellarg($at_time) . ' 2>&1';
$output = shell_exec($full_cmd);
$output = preg_replace('/^warning: commands will be executed using \/bin\/sh.*$\n?/m', '', $output);
echo $at_cmd . ' => ' . $output . PHP_EOL;
