<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$status_oben = GetValueBoolean(56597);
$status_unten = GetValueBoolean(23526);

$status = -1; // Fehler
if ($status_oben && $status_unten) {
    $status = 1; // lüften
} elseif ($status_oben && !$status_unten) {
    $status = 0; // geschlossen
} elseif (!$status_oben && $status_unten) {
    $status = 2; // offen
}

$old_status = GetValueInteger(44626);
SetValueInteger(44626, $status);

if ($old_status == 0 /* geschlossen */ && $status != 0 /* geschlossen */) {
    Notice_Log(GetNoticeBase(), 'Garagentor rechts wird geöffnet', '', []);
}

$action = $status == 0 ? 1 : 0;
SetValueInteger(22964, $action);

IPS_LogMessage($scriptName, $scriptInfo . ': oben=' . bool2str($status_oben) . ', unten=' . bool2str($status_unten) . ' => ' . $status);
