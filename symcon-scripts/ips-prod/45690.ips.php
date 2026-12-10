<?php

declare(strict_types=1);

$setting = [
    'PresentationID' => '{60AE6B26-B3E2-BDB1-A3A1-BE232940664B}', // Switch
    'DisplayName'    => 'Local.Stromversorgung',
    'Values'         => [
        'USE_ICON_FALSE' => true,
        'USAGE_TYPE'     => 0,
        'ICON_TRUE'      => 'bolt',
        'ICON_FALSE'     => 'bolt-slash',
        'GLOW_INTENSITY' => 30,
        'GLOW_COLOR'     => 16736848,
    ],
];

echo json_encode($setting);
