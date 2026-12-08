<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));
require_once IPS_GetScriptFile(GetLocalConfig('VARIABLEPROFILE_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$instID = 10432;
$host = 'SMA-Wechselrichter.damsky.name';

$is_open = (bool) IPS_GetProperty($instID, 'Open');
$alive = Sys_Ping($host, 60);

if ($alive == true && $is_open == false) {
    IPS_Sleep(30);
    $alive = Sys_Ping($host, 45);
    if ($alive) {
        IPS_SetProperty($instID, 'Open', true);
        $r = @IPS_ApplyChanges($instID);
        IPS_LogMessage($scriptName, $host . ' is online => open socket' . ($r ? '' : ' failed'));
    }
}

if ($alive == false && $is_open == true) {
    IPS_SetProperty($instID, 'Open', false);
    $r = @IPS_ApplyChanges($instID);
    IPS_LogMessage($scriptName, $host . ' is offline => close socket' . ($r ? '' : ' failed'));
}

return;

IPS_LogMessage($scriptName, 'is_open=' . $is_open . ', alive=' . $alive . ', _IPS=' . print_r($_IPS, true));

if ($_IPS['SENDER'] == 'TimerEvent') {
    $timer = IPS_GetScriptTimer($_IPS['SELF']);
    IPS_LogMessage($scriptName, 'timer=' . $timer);
    if (isset($_IPS['ENVIRONMENT']) && $_IPS['ENVIRONMENT'] == 'EventCyclic') {
        if ($timer == 0) {
            // Host ist erreichbar aber Socket ist nicht aktiv
            if ($alive == true && $is_open == false) {
                IPS_SetScriptTimer($_IPS['SELF'], 120);
            }
            // Host ist nicht erreichbar aber Socket ist aktiv
            if ($alive == false && $is_open == true) {
                IPS_SetScriptTimer($_IPS['SELF'], 60);
            }
        }
    } else {
        // Host ist erreichbar aber Socket ist nicht aktiv
        if ($alive == true && $is_open == false) {
            IPS_SetProperty($instID, 'Open', true);
            $r = @IPS_ApplyChanges($instID);
            IPS_LogMessage($scriptName, $host . ' is online => open socket' . ($r ? '' : ' failed'));
        }
        // Host ist nicht erreichbar aber Socket ist aktiv
        if ($alive == false && $is_open == true) {
            IPS_SetProperty($instID, 'Open', false);
            $r = @IPS_ApplyChanges($instID);
            IPS_LogMessage($scriptName, $host . ' is offline => close socket' . ($r ? '' : ' failed'));
        }
    }
}
