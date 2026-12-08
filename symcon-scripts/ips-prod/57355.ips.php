<?php

declare(strict_types=1);

$setting = [
    'ProfileName'  => 'HM.RGBW_Level',
    'ProfileType'  => VARIABLETYPE_FLOAT,
    'Icon'         => 'brightness',
    'Prefix'       => '',
    'Suffix'       => ' %',
    'MinValue'     => 0.0,
    'MaxValue'     => 1.0,
    'StepSize'     => 0.01,
    'Digits'       => 0,
    'Associations' => [
    ],
    'IsReadOnly' => false,
];

echo json_encode($setting);
