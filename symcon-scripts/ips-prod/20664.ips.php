<?php

declare(strict_types=1);

$setting = [
    'ProfileName'  => 'Local.MB',
    'ProfileType'  => VARIABLETYPE_FLOAT,
    'Icon'         => '',
    'Prefix'       => '',
    'Suffix'       => ' MB',
    'MinValue'     => 0.0,
    'MaxValue'     => 0.0,
    'StepSize'     => 0.0,
    'Digits'       => 0,
    'Associations' => [
    ],
    'IsReadOnly' => false,
];
echo json_encode($setting);
