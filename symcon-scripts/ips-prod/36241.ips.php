<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$status_oben = GetValueInteger(13713);
$status_unten = GetValueInteger(59895);

// 19.01.2022, 17:02:40 | Status ermitteln(36241) | Status\Status ermitteln: oben=1, unten=0 => 0

$status = -1; // Fehler
if ($status_oben == 1 /* Geöffnet */) {
    if ($status_unten == 1 /* Geöffnet */) {
        $status = 2; // Offen
    } else {
        $status = 1; // Lüften
    }
} else {
    $status = 0; // Geschlossen
}

SetValueInteger(57255, $status);

IPS_LogMessage($scriptName, $scriptInfo . ': oben=' . $status_oben . ', unten=' . $status_unten . ' => ' . $status);
