<?php

declare(strict_types=1);

$setting = [
    'Reachable' => [
        'name'     => 'Status',
        'position' => 1,
        'icon'     => '',
    ],
    'State' => [
        'name'      => 'Zustand',
        'position'  => 11,
        'icon'      => '',
        'doArchive' => true,
    ],
    'Voltage' => [
        'name'     => 'Spannung',
        'position' => 12,
        'icon'     => '',
    ],
    'Current' => [
        'name'      => 'Strom',
        'position'  => 13,
        'icon'      => '',
        'doArchive' => true,
    ],
    'Power' => [
        'name'               => 'Leistung',
        'position'           => 14,
        'icon'               => '',
        'customPresentation' => [
            'PRESENTATION' => '{3319437D-7CDE-699D-750A-3C6A3841FA75}',	// Value Presentation
            'TEMPLATE'     => '{51ED7B46-1CF9-CA31-F00E-554FC271B026}',	// Local.Leistung (Basis W)
        ],
        'doArchive' => true,
    ],
    'TotalEnergy' => [
        'name'               => 'Energie',
        'position'           => 15,
        'icon'               => '',
        'customPresentation' => [
            'PRESENTATION' => '{3319437D-7CDE-699D-750A-3C6A3841FA75}',	// Value Presentation
            'TEMPLATE'     => '{9D141F21-D7B4-0E6E-48A8-83A3B091A1FB}',	// Local.Energie (Basis kWh)
        ],
        'doArchive'       => true,
        'aggregationType' => 1,
        'ignoreZeros'     => true,
    ],
    'POWERCYCLE' => [
        'name'               => 'Netztrennung',
        'create'             => true,
        'variablenTyp'       => 0,
        'position'           => 98,
        'icon'               => '',
        'customPresentation' => [
            'PRESENTATION' => '{4153A8D4-5C33-C65F-C1F3-7B61AAF99B1C}',	// Legacy Profile
            'PROFILE'      => 'Local.PowerCycle',
        ],
        'customProfile' => 'Local.PowerCycle',
        'customAction'  => 33241,
    ],
    'POWERCYCLE_DELAY' => [
        'name'               => 'Dauer der Netztrennung',
        'create'             => true,
        'variablenTyp'       => 1,
        'position'           => 99,
        'icon'               => '',
        'customPresentation' => [
            'PRESENTATION' => '{4153A8D4-5C33-C65F-C1F3-7B61AAF99B1C}',	// Legacy Profile
            'PROFILE'      => 'Local.Sekunden',
        ],
        'customProfile' => 'Local.Sekunden',
        'customAction'  => 27576,
    ],
];

echo json_encode($setting);
