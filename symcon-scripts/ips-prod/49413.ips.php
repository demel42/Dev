<?php

declare(strict_types=1);

$setting = [
    'PresentationID' => '{60AE6B26-B3E2-BDB1-A3A1-BE232940664B}', // Switch
    'DisplayName'    => 'Local.Deckenleuchte',
    'Values'         => [
        'USE_ICON_FALSE' => false,
        'USAGE_TYPE'     => 0,
        'ICON_TRUE'      => 'light-ceiling',
        'ICON_FALSE'     => 'power-off',
        'GLOW_INTENSITY' => 50,
        'GLOW_COLOR'     => 16771899,
    ],
];

echo json_encode($setting);
