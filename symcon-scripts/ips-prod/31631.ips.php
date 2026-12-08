<?php

declare(strict_types=1);

${'A' . '1'} = '_a1_';
echo $A1 . PHP_EOL;

$j = ['a' => 1, 'b' => 2];
echo print_r($j, true) . PHP_EOL;
foreach ($j as $k => $v) {
    ${$k} = $v;
}
echo 'a=' . $a . ', b=' . $b . PHP_EOL;