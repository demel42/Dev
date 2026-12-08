<?php

declare(strict_types=1);

// SHY_callRPCFunction(51937, 'Switch.Set, ["id" => 0, "on" => false, "toggle_after" => 3');

$payload = [
    'id'     => time(),
    'src'    => 'symcon',
    'method' => 'Switch.Set',
    'params' => [
        'id'           => 0,
        'on'           => false,
        'toggle_after' => 3,
    ],
];

echo json_encode($payload) . PHP_EOL;

SHELLY_ToggleAfter(51937, 0, false, 3);
