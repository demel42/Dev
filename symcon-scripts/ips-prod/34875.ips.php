<?php

declare(strict_types=1);

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$instID = $_IPS['InstanceID'];

IPS_LogMessage($scriptName, 'vpn-url of instance ' . $instID . ' changed');

$varIDs = [
    19951,
];

foreach ($varIDs as $varID) {
    SetValue($varID, GetValue($varID));
}
