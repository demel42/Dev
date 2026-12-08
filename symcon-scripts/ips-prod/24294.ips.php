<?php

declare(strict_types=1);

// Shelly Plus2PM
$setting = [
    'Reachable' => [
        'name'     => 'Status',
        'position' => 1,
    ],
    'State0' => [
        'name'      => 'Zustand 1',
        'position'  => 11,
        'doArchive' => true,
    ],
    'Voltage0' => [
        'name'     => 'Spannung 1',
        'position' => 12,
    ],
    'Current0' => [
        'name'     => 'Strom 1',
        'position' => 13,
    ],
    'Power0' => [
        'name'               => 'Leistung 1',
        'position'           => 14,
        'customPresentation' => [
            'PRESENTATION' => '{3319437D-7CDE-699D-750A-3C6A3841FA75}',	// Value Presentation
            'TEMPLATE'     => '{51ED7B46-1CF9-CA31-F00E-554FC271B026}',	// Local.Leistung (Basis W)
        ],
        'doArchive' => true,
    ],
    'TotalEnergy0' => [
        'name'               => 'Gesamtverbrauch 1',
        'position'           => 15,
        'customPresentation' => [
            'PRESENTATION' => '{3319437D-7CDE-699D-750A-3C6A3841FA75}',	// Value Presentation
            'TEMPLATE'     => '{9D141F21-D7B4-0E6E-48A8-83A3B091A1FB}',	// Local.Energie (Basis kWh)
        ],
        'doArchive'       => true,
        'aggregationType' => 1,
        'ignoreZeros'     => true,
    ],
    'State1' => [
        'name'      => 'Zustand 2',
        'position'  => 21,
        'doArchive' => true,
    ],
    'Voltage1' => [
        'name'     => 'Spannung 2',
        'position' => 22,
    ],
    'Current1' => [
        'name'     => 'Strom 2',
        'position' => 23,
    ],
    'Power1' => [
        'name'               => 'Leistung 2',
        'position'           => 24,
        'customPresentation' => [
            'PRESENTATION' => '{3319437D-7CDE-699D-750A-3C6A3841FA75}',	// Value Presentation
            'TEMPLATE'     => '{51ED7B46-1CF9-CA31-F00E-554FC271B026}',	// Local.Leistung (Basis W)
        ],
        'doArchive' => true,
    ],
    'TotalEnergy1' => [
        'name'               => 'Gesamtverbrauch 2',
        'position'           => 25,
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
