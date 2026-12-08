<?php

declare(strict_types=1);

$setting = [
    'Reachable' => [
        'name'     => 'Status',
        'position' => 1,
        'icon'     => '',
    ],
    'Switch' => [
        'name'     => 'Schaltausgang',
        'position' => 10,
        'icon'     => '',
    ],
    'totalCurrent' => [
        'name'      => 'Gesamt Strom',
        'position'  => 11,
        'icon'      => '',
        'doArchive' => true,
    ],
    'totalActPower' => [
        'name'               => 'Gesamt Wirkleistung',
        'position'           => 13,
        'icon'               => '',
        'customPresentation' => [
            'PRESENTATION' => '{3319437D-7CDE-699D-750A-3C6A3841FA75}',	// Value Presentation
            'TEMPLATE'     => '{51ED7B46-1CF9-CA31-F00E-554FC271B026}',	// Local.Leistung (Basis W)
        ],
        'doArchive' => true,
    ],
    'totalAprtPower' => [
        'name'               => 'Gesamt Scheinleistung',
        'position'           => 14,
        'icon'               => '',
        'customPresentation' => [
            'PRESENTATION' => '{3319437D-7CDE-699D-750A-3C6A3841FA75}',	// Value Presentation
            'TEMPLATE'     => '{51ED7B46-1CF9-CA31-F00E-554FC271B026}',	// Local.Leistung (Basis W)
        ],
    ],
    'totalActEnergy' => [
        'name'               => 'Gesamt Bezug',
        'position'           => 16,
        'icon'               => '',
        'customPresentation' => [
            'PRESENTATION' => '{3319437D-7CDE-699D-750A-3C6A3841FA75}',	// Value Presentation
            'TEMPLATE'     => '{9D141F21-D7B4-0E6E-48A8-83A3B091A1FB}',	// Local.Energie (Basis kWh)
        ],
        'doArchive'       => true,
        'aggregationType' => 1,
        'ignoreZeros'     => true,
    ],
    'totalActRetEnergy' => [
        'name'               => 'Gesamt Einspeisung',
        'position'           => 17,
        'icon'               => '',
        'customPresentation' => [
            'PRESENTATION' => '{3319437D-7CDE-699D-750A-3C6A3841FA75}',	// Value Presentation
            'TEMPLATE'     => '{9D141F21-D7B4-0E6E-48A8-83A3B091A1FB}',	// Local.Energie (Basis kWh)
        ],
        'doArchive'       => true,
        'aggregationType' => 1,
        'ignoreZeros'     => true,
    ],
    'aVoltage' => [
        'name'     => 'Phase A Spannung',
        'position' => 21,
        'icon'     => '',
    ],
    'aCurrent' => [
        'name'      => 'Phase A Strom',
        'position'  => 22,
        'icon'      => '',
        'doArchive' => true,
    ],
    'aActPower' => [
        'name'               => 'Phase A Wirkleistung',
        'position'           => 23,
        'icon'               => '',
        'customPresentation' => [
            'PRESENTATION' => '{3319437D-7CDE-699D-750A-3C6A3841FA75}',	// Value Presentation
            'TEMPLATE'     => '{51ED7B46-1CF9-CA31-F00E-554FC271B026}',	// Local.Leistung (Basis W)
        ],
        'doArchive' => true,
    ],
    'aAprtPower' => [
        'name'               => 'Phase A Scheinleistung',
        'position'           => 24,
        'icon'               => '',
        'customPresentation' => [
            'PRESENTATION' => '{3319437D-7CDE-699D-750A-3C6A3841FA75}',	// Value Presentation
            'TEMPLATE'     => '{51ED7B46-1CF9-CA31-F00E-554FC271B026}',	// Local.Leistung (Basis W)
        ],
    ],
    'aPF' => [
        'name'     => 'Phase A Leistungsfaktor',
        'position' => 25,
        'icon'     => '',
    ],
    'aTotalActEnergy' => [
        'name'               => 'Phase A Bezug',
        'position'           => 26,
        'icon'               => '',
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
        'icon'               => '',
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
        'icon'     => '',
    ],
    'bCurrent' => [
        'name'      => 'Phase B Strom',
        'position'  => 32,
        'icon'      => '',
        'doArchive' => true,
    ],
    'bActPower' => [
        'name'               => 'Phase B Wirkleistung',
        'position'           => 33,
        'icon'               => '',
        'customPresentation' => [
            'PRESENTATION' => '{3319437D-7CDE-699D-750A-3C6A3841FA75}',	// Value Presentation
            'TEMPLATE'     => '{51ED7B46-1CF9-CA31-F00E-554FC271B026}',	// Local.Leistung (Basis W)
        ],
        'doArchive' => true,
    ],
    'bAprtPower' => [
        'name'               => 'Phase B Scheinleistung',
        'position'           => 34,
        'icon'               => '',
        'customPresentation' => [
            'PRESENTATION' => '{3319437D-7CDE-699D-750A-3C6A3841FA75}',	// Value Presentation
            'TEMPLATE'     => '{51ED7B46-1CF9-CA31-F00E-554FC271B026}',	// Local.Leistung (Basis W)
        ],
    ],
    'bPF' => [
        'name'     => 'Phase B Leistungsfaktor',
        'position' => 35,
        'icon'     => '',
    ],
    'bTotalActEnergy' => [
        'name'               => 'Phase B Bezug',
        'position'           => 36,
        'icon'               => '',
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
        'icon'               => '',
        'customPresentation' => [
            'PRESENTATION' => '{3319437D-7CDE-699D-750A-3C6A3841FA75}',	// Value Presentation
            'TEMPLATE'     => '{9D141F21-D7B4-0E6E-48A8-83A3B091A1FB}',	// Local.Energie (Basis kWh)
        ],
        'doArchive'       => true,
        'aggregationType' => 1,
        'ignoreZeros'     => true,
    ],
    'cVoltage' => [
        'name'     => 'Phase C Spannung',
        'position' => 41,
        'icon'     => '',
    ],
    'cCurrent' => [
        'name'      => 'Phase C Strom',
        'position'  => 42,
        'icon'      => '',
        'doArchive' => true,
    ],
    'cActPower' => [
        'name'               => 'Phase C Wirkleistung',
        'position'           => 43,
        'icon'               => '',
        'customPresentation' => [
            'PRESENTATION' => '{3319437D-7CDE-699D-750A-3C6A3841FA75}',	// Value Presentation
            'TEMPLATE'     => '{51ED7B46-1CF9-CA31-F00E-554FC271B026}',	// Local.Leistung (Basis W)
        ],
        'doArchive' => true,
    ],
    'cAprtPower' => [
        'name'               => 'Phase C Scheinleistung',
        'position'           => 44,
        'icon'               => '',
        'customPresentation' => [
            'PRESENTATION' => '{3319437D-7CDE-699D-750A-3C6A3841FA75}',	// Value Presentation
            'TEMPLATE'     => '{51ED7B46-1CF9-CA31-F00E-554FC271B026}',	// Local.Leistung (Basis W)
        ],
    ],
    'cPF' => [
        'name'     => 'Phase C Leistungsfaktor',
        'position' => 45,
        'icon'     => '',
    ],
    'cTotalActEnergy' => [
        'name'               => 'Phase C Bezug',
        'position'           => 46,
        'icon'               => '',
        'customPresentation' => [
            'PRESENTATION' => '{3319437D-7CDE-699D-750A-3C6A3841FA75}',	// Value Presentation
            'TEMPLATE'     => '{9D141F21-D7B4-0E6E-48A8-83A3B091A1FB}',	// Local.Energie (Basis kWh)
        ],
        'doArchive'       => true,
        'aggregationType' => 1,
        'ignoreZeros'     => true,
    ],
    'cTotalActRetEnergy' => [
        'name'               => 'Phase C Einspeisung',
        'position'           => 47,
        'icon'               => '',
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
