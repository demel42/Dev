<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$instID = 46653;

$monitoring_mode = GetValueInteger(12688);
$all_outside = GetValueBoolean(47438);
$camera_status = GetValueInteger(IPS_GetObjectIDByIdent('CameraStatus', $instID));

$camera_change = 0; // keine Aktion
switch ($monitoring_mode) {
    case 0: // automatisch
        if ($all_outside) {
            $camera_change = 1; // einschalten
        } else {
            $camera_change = 2; // ausschalten
        }
        break;
    case 1: // ein
        $camera_change = 1; // einschalten
        break;
    case 2: // aus
        $camera_change = 2; // ausschalten
        break;
    default:
        break;
}

$msg = '';
switch ($camera_change) {
    case 1: // einschalten
        if ($camera_status != 1) {
            NetatmoSecurity_SwitchCamera($instID, 1);
            $msg = ' => Überwachung aktiviert';
        }
        break;
    case 2: // ausschalten
        if ($camera_status != 0) {
            NetatmoSecurity_SwitchCamera($instID, 0);
            $msg = ' => Kamera deaktiviert';
        }
        break;
    default:
        break;
}

IPS_LogMessage($scriptName, $scriptInfo . ': alle abwesend=' . bool2str($all_outside) . ', monitoring_mode=' . $monitoring_mode . ', camera_status=' . $camera_status . $msg);
