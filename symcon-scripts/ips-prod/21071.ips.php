<?php

declare(strict_types=1);

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

IPS_LogMessage($scriptName, '_IPS=' . print_r($_IPS, true));

IPS_RequestAction(IPS_GetParent($_IPS['VARIABLE']), 'CONTROL', $_IPS['VALUE']);