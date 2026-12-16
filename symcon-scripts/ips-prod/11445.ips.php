<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

// 23149 = Klingel (true = betätigt, kurz danach wieder false = Ruhezustand)
// Die Variable wird auch ohne Klingeln regelmäßig aktualisiert, maßgeblich ist daher nur die letzte Änderung.
$var = IPS_GetVariable(23149);
$updated = $var['VariableUpdated'];
$changed = $var['VariableChanged'];

if ($_IPS['SENDER'] == 'Variable') {
    if ($_IPS['VALUE'] != true) {
        // Taster losgelassen (false), kein neues Klingeln
        return;
    }
    if ($updated != $changed) {
        // reine Aktualisierung ohne Klingeln
        return;
    }
}

$now = time();
$age = $now - $changed;
$midnight = strtotime('tomorrow', $now);

if ($age < (2 * 60)) {
    $val = 'gerade';
    $sec2sleep = (2 * 60) - $age + 1;
} elseif (date('Y-m-d', $now) == date('Y-m-d', $changed)) {
    $val = date('H:i', $changed);
    $sec2sleep = min($midnight - $now + 1, 86399);
} elseif (date('Y-m-d', strtotime('yesterday', $now)) == date('Y-m-d', $changed)) {
    $val = 'gestern';
    $sec2sleep = min($midnight - $now + 1, 86399);
} else {
    $val = date('d.m.', $changed);
    $sec2sleep = 0;
}

SetValueString(38065, $val);

if ($sec2sleep > 0 && $sec2sleep < 86400) {
    IPS_SetScriptTimer($_IPS['SELF'], $sec2sleep);
} else {
    IPS_SetScriptTimer($_IPS['SELF'], 0);
}

$s = $scriptInfo;
$s .= ': age=' . $age . ', val=' . $val . ', sec2sleep=' . $sec2sleep;
IPS_LogMessage($scriptName, $s);
