<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$start_ID = 35756;
$stop_ID = 49850;

$leistung_ID = 28803;
$leistung = GetValueFloat($leistung_ID);

$start_ts = GetValueInteger($start_ID);
$stop_ts = GetValueInteger($stop_ID);

$delay = GetValueInteger(38416) * 60;

$msg = '';
if ($leistung > 0.1) {
    if ($start_ts == 0) {
        SetValueInteger($start_ID, time());
        if ($stop_ts != 0 && $stop_ts + $delay < time()) {
            Notice_TriggerRule(15934, 'Drainagepumpe wurde aktiviert', '', '', []);
            $msg = ' => sent notification';
        } else {
            Notice_Log(GetNoticeBase(), 'Drainagepumpe ist aktiv', 'notice', []);
        }
        SetValueInteger($stop_ID, 0);
    }
} else {
    if ($start_ts != 0) {
        SetValueInteger($start_ID, 0);
        Notice_Log(GetNoticeBase(), 'Drainagepumpe ist wieder inaktiv', 'info', []);
        SetValueInteger($stop_ID, time());
    }
}
IPS_LogMessage($scriptName, $scriptInfo . ': Leistung=' . GetValueFormatted($leistung_ID) . $msg);
