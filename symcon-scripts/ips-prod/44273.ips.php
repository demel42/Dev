<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$ArchivID = GetLocalConfig('Archive Control');

$end = time();
$start = $end - 24 * 60 * 60 + 1;

$results = AC_GetLoggedValues($ArchivID, 30139, $start, $end, 0);
$min = '';
$max = '';
foreach ($results as $result) {
    $val = $result['Value'];
    if ($min == '' || $val < $min) {
        $min = $val;
    }
    if ($max == '' || $val > $max) {
        $max = $val;
    }
}

SetValueInteger(20307, $min);
SetValueInteger(32307, $max);

IPS_LogMessage($scriptName, $scriptInfo . ': min=' . $min . ', max=' . $max);
