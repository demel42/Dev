<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$instID = 53918;

$status = GetValueBoolean(51618);
$contact_ts = GetValueInteger(15495);
$contact = seconds2duration(time() - $contact_ts);

// Symcon erlaubt beim Script-Timer nur weniger als 1 Tag
$sec4reset = min(GetValueInteger(40543) * 60, 86399);

$msg = '';
$sec2sleep = 0;

if ($_IPS['SENDER'] == 'TimerEvent') {
    if ($status == false) {
        Notice_Log(GetNoticeBase(), 'Luftdaten wird zurückgesetzt, ist offline seit ' . $contact, 'warn', []);
        $msg = 'reset sensor';
        HM_SwitchPowerOff($instID);
        IPS_Sleep(1000);
        HM_SwitchPowerOn($instID);
        $sec2sleep = 0;
    }
} else {
    if ($status == false) {
        $msg = 'delay reset';
        $sec2sleep = $sec4reset;
    }
}

IPS_SetScriptTimer($_IPS['SELF'], $sec2sleep);

IPS_LogMessage($scriptName, $scriptInfo . ': status=' . bool2str($status) . ', contact=' . $contact . ', timer=' . $sec2sleep . 's' . $msg);
