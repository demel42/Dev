<?php

declare(strict_types=1);

$setting = [
    'PresentationID' => '{3319437D-7CDE-699D-750A-3C6A3841FA75}', // Value Presentation
    'DisplayName'    => 'HM.Window',
    'Values'         => [
        'USAGE_TYPE'          => 0,
        'THOUSANDS_SEPARATOR' => '',
        'SHOW_PREVIEW'        => true,
        'SUFFIX'              => '',
        'COLOR'               => -1,
        'MAX'                 => 100,
        'DECIMAL_SEPARATOR'   => 'Client',
        'PERCENTAGE'          => false,
        'DIGITS'              => 2,
        'INTERVALS'           => '[{"ColorDisplay":9884511,"ContentColorDisplay":-1,"IntervalMinValue":0,"IntervalMaxValue":0,"ConstantActive":true,"ConstantValue":"Geschlossen","ConversionFactor":1,"PrefixActive":false,"PrefixValue":"","SuffixActive":false,"SuffixValue":"","DigitsActive":false,"DigitsValue":0,"IconActive":true,"IconValue":"window-left-closed","ColorActive":true,"ColorValue":9884511,"ContentColorActive":true,"ContentColorValue":-1},{"ColorDisplay":7645183,"ContentColorDisplay":-1,"IntervalMinValue":1,"IntervalMaxValue":1,"ConstantActive":true,"ConstantValue":"Gekippt","ConversionFactor":1,"PrefixActive":false,"PrefixValue":"","SuffixActive":false,"SuffixValue":"","DigitsActive":false,"DigitsValue":0,"IconActive":true,"IconValue":"window-left-tilted","ColorActive":true,"ColorValue":7645183,"ContentColorActive":true,"ContentColorValue":-1},{"ColorDisplay":16728085,"ContentColorDisplay":-1,"IntervalMinValue":2,"IntervalMaxValue":2,"ConstantActive":true,"ConstantValue":"Geöffnet","ConversionFactor":1,"PrefixActive":false,"PrefixValue":"","SuffixActive":false,"SuffixValue":"","DigitsActive":false,"DigitsValue":0,"IconActive":true,"IconValue":"window-left-open","ColorActive":true,"ColorValue":16728085,"ContentColorActive":true,"ContentColorValue":-1}]',
        'DISPLAY_TYPE'        => 0,
        'GROUP'               => '{883E24FA-9174-4E4A-C12E-0A739F0A2FF4}',
        'ICON'                => 'window-frame',
        'INTERVALS_ACTIVE'    => true,
        'PREVIEW_STYLE'       => 1,
        'MIN'                 => 0,
        'CONTENT_COLOR'       => -1,
        'PREFIX'              => '',
    ],
];

echo json_encode($setting);
