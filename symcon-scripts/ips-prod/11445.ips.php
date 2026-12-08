<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$val = '';
$sec2sleep = -1;

$var = IPS_GetVariable(23149);
$updated = $var['VariableUpdated'];
$changed = $var['VariableChanged'];
$age = time() - $updated;

if ($_IPS['SENDER'] == 'TimerEvent') {
    if ($age < (2 * 60)) {
        $val = 'gerade';
        $sec2sleep = (2 * 60) - $age + 1;
    } elseif (date('d.m.Y', time()) == date('d.m.Y', $updated)) {
        $val = date('H:i', $updated);
        $sec2sleep = strtotime(date('d.m.Y', time())) + (24 * 60 * 60) - time() + 1;
    } elseif (strtotime(date('d.m.Y', $updated)) - strtotime(date('d.m.Y', time())) < (24 * 60 * 60)) {
        $val = 'gestern';
        $sec2sleep = strtotime(date('d.m.Y', time())) + (2 * 24 * 60 * 60) - time() + 1;
    } else {
        $val = '-';
        $sec2sleep = 0;
    }
} elseif ($updated == $changed) {
    $val = 'gerade';
    $sec2sleep = (2 * 60) - $age + 1;
}

SetValueString(38065, $val);

if ($sec2sleep < 0) {
    $sec2sleep = 1;
}
if ($sec2sleep != -1) {
    IPS_SetScriptTimer($_IPS['SELF'], $sec2sleep);
}

$s = $scriptInfo;
$s .= 'age=' . $age . ', val=' . $val . ', sec2sleep=' . $sec2sleep;
IPS_LogMessage($scriptName, $s);