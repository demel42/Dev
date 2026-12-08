<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$raining = GetValueBoolean(19356);
$rate = GetValueFloat(18675);

// https://www.dwd.de/DE/service/lexikon/begriffe/N/Niederschlagsintensitaet.html?view=renderHelp&nn=464144

if ($rate == 0) {
    $grade = 0 /* trocken */;
} elseif ($rate < 0.1) {
    $grade = 1 /* Nieselregen */;
} elseif ($rate < 0.5) {
    $grade = 2 /* Sprühregen */;
} elseif ($rate < 2.5) {
    $grade = 3 /* leichter Regen */;
} elseif ($rate < 10.0) {
    $grade = 4 /* mäßiger Regen */;
} else {
    $grade = 5 /* starker Regen */;
}

SetValueInteger(25854, $grade);

$s = $scriptInfo;
$s .= ': raining=' . bool2str($raining) . ', rate=' . $rate . '/h => grade=' . $grade . '(' . GetValueFormatted(25854) . ')';
IPS_LogMessage($scriptName, $s);
