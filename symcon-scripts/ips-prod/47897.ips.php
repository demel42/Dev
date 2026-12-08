<?php

declare(strict_types=1);

// ELV-SH-CTH
$setting = [
    'name' => 'Raumklima',
    0      => [
        'LOWBAT' => [
            'name'      => 'Batterie',
            'doArchive' => true,
        ],
        'RSSI_DEVICE' => [
            'doArchive' => true,
        ],
        'OPERATING_VOLTAGE' => [
            'isHidden' => true,
        ],
        'OPERATING_VOLTAGE_STATUS' => [
            'isHidden' => true,
        ],
        'RSSI_PEER' => [
            'doArchive' => true,
        ],
        'STICKY_UNREACH' => [
            'isHidden' => true,
        ],
    ],
    1 => [
        'isMain'             => true,
        'ACTUAL_TEMPERATURE' => [
            'name'      => 'Temperatur',
            'doArchive' => true,
        ],
        'ACTUAL_TEMPERATURE_STATUS' => [
            'isHidden' => true,
        ],
        'HUMIDITY' => [
            'name'      => 'Luftfeuchte',
            'doArchive' => true,
        ],
        'HUMIDITY_STATUS' => [
            'isHidden' => true,
        ],
    ],
];

echo json_encode($setting);
