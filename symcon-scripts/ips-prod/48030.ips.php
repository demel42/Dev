<?php

declare(strict_types=1);

$setting = [
    'ProfileName'  => 'HM.RGBW_ColorTemperature',
    'ProfileType'  => VARIABLETYPE_INTEGER,
    'Icon'         => 'palette',
    'Prefix'       => '',
    'Suffix'       => ' K',
    'MinValue'     => 1000,
    'MaxValue'     => 10200,
    'StepSize'     => 1,
    'Digits'       => 0,
    'Associations' => [
    ],
    'IsReadOnly' => false,
];

echo json_encode($setting);
