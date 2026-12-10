<?php

declare(strict_types=1);

// Shelly PM Mini Gen3
$setting = [
    'Reachable' => [
        'name'     => 'Status',
        'position' => 1,
    ],
    'Voltage' => [
        'name'     => 'Spannung',
        'position' => 21,
    ],
    'Current' => [
        'name'      => 'Strom',
        'position'  => 22,
        'doArchive' => true,
    ],
    'Power' => [
        'name'               => 'Leistung',
        'position'           => 23,
        'customPresentation' => [
            'PRESENTATION' => '{3319437D-7CDE-699D-750A-3C6A3841FA75}',	// Value Presentation
            'TEMPLATE'     => 'Local.Leistung (Basis W)',
        ],
        'doArchive' => true,
    ],
    'TotalEnergy' => [
        'name'               => 'Energie',
        'position'           => 24,
        'customPresentation' => [
            'PRESENTATION' => '{3319437D-7CDE-699D-750A-3C6A3841FA75}',	// Value Presentation
            'TEMPLATE'     => 'Local.Energie (Basis kWh)',
        ],
        'doArchive'       => true,
        'aggregationType' => 1,
        'ignoreZeros'     => true,
    ],
    'Frequency' => [
        'name'     => 'Frequenz',
        'position' => 25,
    ],
];

echo json_encode($setting);
