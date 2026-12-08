<?php

declare(strict_types=1);

// Shelly ProEM
$setting = [
    'Reachable' => [
        'name'     => 'Status',
        'position' => 1,
    ],
    'State' => [
        'name'     => 'Schaltausgang',
        'position' => 10,
    ],
    'aVoltage' => [
        'name'     => 'Phase A Spannung',
        'position' => 21,
    ],
    'aCurrent' => [
        'name'      => 'Phase A Strom',
        'position'  => 22,
        'doArchive' => true,
    ],
    'aActPower' => [
        'name'               => 'Phase A Wirkleistung',
        'position'           => 23,
        'customPresentation' => [
            'PRESENTATION' => '{3319437D-7CDE-699D-750A-3C6A3841FA75}',	// Value Presentation
            'TEMPLATE'     => '{51ED7B46-1CF9-CA31-F00E-554FC271B026}',
        ],
        'doArchive' => true,
    ],
    'aAprtPower' => [
        'name'               => 'Phase A Scheinleistung',
        'position'           => 24,
        'customPresentation' => [
            'PRESENTATION' => '{3319437D-7CDE-699D-750A-3C6A3841FA75}',	// Value Presentation
            'TEMPLATE'     => '{51ED7B46-1CF9-CA31-F00E-554FC271B026}',	// Local.Leistung (Basis W)
        ],
    ],
    'aPF' => [
        'name'     => 'Phase A Leistungsfaktor',
        'position' => 25,
    ],
    'aTotalActEnergy' => [
        'name'               => 'Phase A Bezug',
        'position'           => 26,
        'customPresentation' => [
            'PRESENTATION' => '{3319437D-7CDE-699D-750A-3C6A3841FA75}',	// Value Presentation
            'TEMPLATE'     => '{9D141F21-D7B4-0E6E-48A8-83A3B091A1FB}',	// Local.Energie (Basis kWh)
        ],
        'doArchive'       => true,
        'aggregationType' => 1,
        'ignoreZeros'     => true,
    ],
    'aTotalActRetEnergy' => [
        'name'               => 'Phase A Einspeisung',
        'position'           => 27,
        'customPresentation' => [
            'PRESENTATION' => '{3319437D-7CDE-699D-750A-3C6A3841FA75}',	// Value Presentation
            'TEMPLATE'     => '{9D141F21-D7B4-0E6E-48A8-83A3B091A1FB}',	// Local.Energie (Basis kWh)
        ],
        'doArchive'       => true,
        'aggregationType' => 1,
        'ignoreZeros'     => true,
    ],
    'bVoltage' => [
        'name'     => 'Phase B Spannung',
        'position' => 31,
    ],
    'bCurrent' => [
        'name'      => 'Phase B Strom',
        'position'  => 32,
        'doArchive' => true,
    ],
    'bActPower' => [
        'name'               => 'Phase B Wirkleistung',
        'position'           => 33,
        'customPresentation' => [
            'PRESENTATION' => '{3319437D-7CDE-699D-750A-3C6A3841FA75}',	// Value Presentation
            'TEMPLATE'     => '{51ED7B46-1CF9-CA31-F00E-554FC271B026}',	// Local.Leistung (Basis W)
        ],
        'doArchive' => true,
    ],
    'bAprtPower' => [
        'name'               => 'Phase B Scheinleistung',
        'position'           => 34,
        'customPresentation' => [
            'PRESENTATION' => '{3319437D-7CDE-699D-750A-3C6A3841FA75}',	// Value Presentation
            'TEMPLATE'     => '{51ED7B46-1CF9-CA31-F00E-554FC271B026}',	// Local.Leistung (Basis W)
        ],
    ],
    'bPF' => [
        'name'     => 'Phase B Leistungsfaktor',
        'position' => 35,
    ],
    'bTotalActEnergy' => [
        'name'               => 'Phase B Bezug',
        'position'           => 36,
        'customPresentation' => [
            'PRESENTATION' => '{3319437D-7CDE-699D-750A-3C6A3841FA75}',	// Value Presentation
            'TEMPLATE'     => '{9D141F21-D7B4-0E6E-48A8-83A3B091A1FB}',	// Local.Energie (Basis kWh)
        ],
        'doArchive'       => true,
        'aggregationType' => 1,
        'ignoreZeros'     => true,
    ],
    'bTotalActRetEnergy' => [
        'name'               => 'Phase B Einspeisung',
        'position'           => 37,
        'customPresentation' => [
            'PRESENTATION' => '{3319437D-7CDE-699D-750A-3C6A3841FA75}',	// Value Presentation
            'TEMPLATE'     => '{9D141F21-D7B4-0E6E-48A8-83A3B091A1FB}',	// Local.Energie (Basis kWh)
        ],
        'doArchive'       => true,
        'aggregationType' => 1,
        'ignoreZeros'     => true,
    ],
];

echo json_encode($setting);
