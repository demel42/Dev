<?php

declare(strict_types=1);

$setting = [
    'ProfileName'  => 'Local.Load',
    'ProfileType'  => VARIABLETYPE_FLOAT,
    'Icon'         => '',
    'Prefix'       => '',
    'Suffix'       => '',
    'MinValue'     => 0.0,
    'MaxValue'     => 0.0,
    'StepSize'     => 0.0,
    'Digits'       => 2,
    'Associations' => [
    ],
    'IsReadOnly' => false,
];
echo json_encode($setting);
