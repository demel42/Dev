<?php

declare(strict_types=1);

// HmIP-SWDM
$setting = [
    'name' => 'Türkontakt',
    0      => [
        'DUTY_CYCLE' => [
            'doArchive' => true,
        ],
        'INSTALL_TEST' => [
            'isHidden' => true,
        ],
        'LOW_BAT' => [
            'name'          => 'Batterie',
            'customProfile' => '~Battery',
            'doArchive'     => true,
        ],
        'OPERATING_VOLTAGE' => [
            'name'          => 'Versorgungsspannung',
            'customProfile' => '~Volt',
            'doArchive'     => true,
        ],
        'OPERATING_VOLTAGE_STATUS' => [
            'isHidden' => true,
        ],
        'RSSI_DEVICE' => [
            'doArchive' => true,
        ],
        'RSSI_PEER' => [
            'doArchive' => true,
        ],
        'UPDATE_PENDING' => [
            'isHidden' => true,
        ],
        'SABOTAGE' => [
            'isHidden' => true,
        ],
    ],
    1 => [
        'isMain'               => true,
        'STATE'                => [
            'name'               => 'Zustand',
            'customProfile'      => 'HM.Door',
            'customPresentation' => [
                'PRESENTATION' => '{3319437D-7CDE-699D-750A-3C6A3841FA75}', // Value Presentation
                'TEMPLATE'     => '{9073420E-B923-8FEC-C449-B6BC775E0B13}', // HM.Door
            ],
            'doArchive'     => true,
        ],
    ],
];

echo json_encode($setting);
