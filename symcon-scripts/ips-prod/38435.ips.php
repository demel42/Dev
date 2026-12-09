<?php

declare(strict_types=1);

// HM-LC-Dim1TPBU-FM
$setting = [
    'name' => 'Dimmer',
    0      => [
        'AES_KEY' => [
            'isHidden' => true,
        ],
        'DEVICE_IN_BOOTLOADER' => [
            'isHidden' => true,
        ],
        'STICKY_UNREACH' => [
            'isHidden' => true,
        ],
        'UPDATE_PENDING' => [
            'isHidden' => true,
        ],
    ],
    1 => [
        'isMain'    => true,
        'DIRECTION' => [
            'isHidden' => true,
        ],
        'ERROR_OVERHEAT' => [
            'isHidden' => true,
        ],
        'ERROR_OVERLOAD' => [
            'isHidden' => true,
        ],
        'ERROR_REDUCED' => [
            'isHidden' => true,
        ],
        'INHIBIT' => [
            'isHidden' => true,
        ],
        'LEVEL' => [
            'name'          => 'Helligkeit',
            'doArchive'     => true,
            'customProfile' => '~Intensity.1',
        ],
        'LEVEL_REAL' => [
            'isHidden' => true,
        ],
        'WORKING' => [
            'isHidden' => true,
        ],
        'STATE' => [
            'name'               => 'Schalter',
            'create'             => true,
            'variablenTyp'       => VARIABLETYPE_BOOLEAN,
            'customProfile'      => '~Switch',
            'customPresentation' => [
                'PRESENTATION' => '{60AE6B26-B3E2-BDB1-A3A1-BE232940664B}', // Switch
                'TEMPLATE'     => '{16122D5C-A2BD-8C01-AB1F-B28E35749E62}', // Local.Licht
            ],
            'customAction'  => 'HM.SetDimmerState',
        ],
    ]
];

echo json_encode($setting);
