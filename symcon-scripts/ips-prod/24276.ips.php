<?php

declare(strict_types=1);

$setting = [
    'PresentationID' => '{3319437D-7CDE-699D-750A-3C6A3841FA75}', // Value Presentation
    'DisplayName'    => 'Local.Energie (Basis Wh)',
    'Values'         => [
        'USAGE_TYPE'          => 0,
        'THOUSANDS_SEPARATOR' => 'Client',
        'SHOW_PREVIEW'        => true,
        'SUFFIX'              => ' Wh',
        'COLOR'               => -1,
        'MAX'                 => 0,
        'DECIMAL_SEPARATOR'   => 'Client',
        'PERCENTAGE'          => false,
        'DIGITS'              => 1,
        'INTERVALS'           => '[{"ColorDisplay":-1,"ContentColorDisplay":-1,"IntervalMinValue":0.001,"IntervalMaxValue":0.999,"ConstantActive":false,"ConstantValue":"","ConversionFactor":1,"PrefixActive":false,"PrefixValue":"","SuffixActive":false,"SuffixValue":" mWh","DigitsActive":true,"DigitsValue":2,"IconActive":false,"IconValue":"","ColorActive":false,"ColorValue":-1,"ContentColorActive":false,"ContentColorValue":-1},{"ColorDisplay":-1,"ContentColorDisplay":-1,"IntervalMinValue":1000,"IntervalMaxValue":999999,"ConstantActive":false,"ConstantValue":"","ConversionFactor":1000,"PrefixActive":false,"PrefixValue":"","SuffixActive":true,"SuffixValue":" kWh","DigitsActive":false,"DigitsValue":0,"IconActive":false,"IconValue":"","ColorActive":false,"ColorValue":-1,"ContentColorActive":false,"ContentColorValue":-1},{"ColorDisplay":-1,"ContentColorDisplay":-1,"IntervalMinValue":1000000,"IntervalMaxValue":999999999,"ConstantActive":false,"ConstantValue":"","ConversionFactor":1000000,"PrefixActive":false,"PrefixValue":"","SuffixActive":true,"SuffixValue":" MWh","DigitsActive":true,"DigitsValue":2,"IconActive":false,"IconValue":"","ColorActive":false,"ColorValue":-1,"ContentColorActive":false,"ContentColorValue":-1},{"ColorDisplay":-1,"ContentColorDisplay":-1,"IntervalMinValue":1000000000,"IntervalMaxValue":999999999999,"ConstantActive":false,"ConstantValue":"","ConversionFactor":1000000000,"PrefixActive":false,"PrefixValue":"","SuffixActive":true,"SuffixValue":"GWh","DigitsActive":true,"DigitsValue":2,"IconActive":false,"IconValue":"","ColorActive":false,"ColorValue":-1,"ContentColorActive":false,"ContentColorValue":-1}]',
        'DISPLAY_TYPE'        => 0,
        'GROUP'               => '{883E24FA-9174-4E4A-C12E-0A739F0A2FF4}',
        'ICON'                => 'bolt',
        'INTERVALS_ACTIVE'    => true,
        'PREVIEW_STYLE'       => 1,
        'MIN'                 => 0,
        'CONTENT_COLOR'       => -1,
        'PREFIX'              => '',
    ],
];

echo json_encode($setting);
