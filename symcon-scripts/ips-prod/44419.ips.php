<?php

declare(strict_types=1);

// HmIP-BDT
$setting = [
    'name' => 'Dimmer',
    0      => [
        'ACTUAL_TEMPERATURE' => [
            'isHidden' => true,
        ],
        'ACTUAL_TEMPERATURE_STATUS' => [
            'isHidden' => true,
        ],
        'ERROR_CODE' => [
            'isHidden' => true,
        ],
        'ERROR_OVERHEAT' => [
            'isHidden' => true,
        ],
        'ERROR_OVERLOAD' => [
            'isHidden' => true,
        ],
        'ERROR_UPDATE' => [
            'isHidden' => true,
        ],
        'INSTALL_TEST' => [
            'isHidden' => true,
        ],
        'OPERATING_VOLTAGE' => [
            'isHidden' => true,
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
    ],
    4 => [
        'isMain'         => true,
        'ACTIVITY_STATE' => [
            'isHidden' => true,
        ],
        'LEVEL' => [
            'name'          => 'Helligkeit',
            'doArchive'     => true,
            'customProfile' => '~Intensity.1',
        ],
        'LEVEL_STATUS' => [
            'isHidden' => true,
        ],
        'PROCESS' => [
            'isHidden' => true,
        ],
        'SECTION' => [
            'isHidden' => true,
        ],
        'SECTION_STATUS' => [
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
    ],
];

echo json_encode($setting);
