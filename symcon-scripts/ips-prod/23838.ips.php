<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$status_oben = GetValueInteger(40210);
$status_unten = GetValueInteger(37574);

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

SetValueInteger(30520, $status);

IPS_LogMessage($scriptName, $scriptInfo . ': oben=' . $status_oben . ', unten=' . $status_unten . ' => ' . $status);
