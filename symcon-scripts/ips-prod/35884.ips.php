<?php

declare(strict_types=1);

function GetChildren4Instance($conID)
{
    $pair = [];
    foreach (IPS_GetInstanceList() as $instID) {
        $inst = IPS_GetInstance($instID);
        if ($inst['ConnectionID'] != $conID) {
            continue;
        }
        $pair[IPS_GetName($instID)] = $instID;
    }
    ksort($pair);
    foreach ($pair as $name => $instID) {
        echo $instID . '(' . $name . ')' . PHP_EOL;
    }
}

GetChildren4Instance(52555);