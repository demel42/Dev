<?php

declare(strict_types=1);

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$hosts = [
    'amc-api.dss.husqvarnagroup.net',
    'weatherstation.wunderground.com'
];

foreach ($hosts as $host) {
    $ip = gethostbyname($host);
    if ($ip == $host) {
        IPS_LogMessage($scriptName, $scriptInfo . ': dns-problem with host ' . $host);
    }
}
