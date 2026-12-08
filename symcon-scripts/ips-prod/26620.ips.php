<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$contact_ts = GetValueInteger(15495);
$contact = seconds2duration(time() - $contact_ts);

$sec2fail = GetValueInteger(55080) * 60;

$msg = '';
$status = false;

if (time() - $contact_ts < $sec2fail) {
    $status = true;
}

SetValueBoolean(51618, $status);

IPS_LogMessage($scriptName, $scriptInfo . ': contact=' . $contact . ' => ' . bool2str($status));
