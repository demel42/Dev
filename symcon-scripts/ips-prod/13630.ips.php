<?php

declare(strict_types=1);

$setting = [
    'ProfileName'  => 'HM.RGBW_HUE',
    'ProfileType'  => VARIABLETYPE_INTEGER,
    'Icon'         => 'palette',
    'Prefix'       => '',
    'Suffix'       => ' °',
    'MinValue'     => 0,
    'MaxValue'     => 360,
    'StepSize'     => 1,
    'Digits'       => 0,
    'Associations' => [
    ],
    'IsReadOnly' => false,
];

echo json_encode($setting);
