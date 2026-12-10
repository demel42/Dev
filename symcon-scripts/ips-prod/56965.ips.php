<?php

declare(strict_types=1);

$setting = [
    'PresentationID' => '{6B9CAEEC-5958-C223-30F7-BD36569FC57A}', // Slider
    'DisplayName'    => 'Local.Raumtemperatur',
    'Values'         => [
        'USAGE_TYPE'          => 0,
        'THOUSANDS_SEPARATOR' => '',
        'DECIMAL_SEPARATOR'   => 'Client',
        'PERCENTAGE'          => false,
        'DIGITS'              => 1,
        'INTERVALS'           => '[]',
        'ICON'                => 'temperature-half',
        'INTERVALS_ACTIVE'    => false,
        'MAX'                 => 30,
        'GRADIENT_TYPE'       => 1,
        'MIN'                 => 5,
        'CUSTOM_GRADIENT'     => '[]',
        'PREFIX'              => '',
        'STEP_SIZE'           => 0.5,
        'SUFFIX'              => ' °C',
    ],
];

echo json_encode($setting);
