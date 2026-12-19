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

// Zeitpunkt des nächsten Wechsels der Anzeige (0 = keiner mehr)
if ($age < (2 * 60)) {
    $val = 'gerade';
    $wakeup = $changed + (2 * 60) + 1;
} elseif (date('Y-m-d', $now) == date('Y-m-d', $changed)) {
    $val = date('H:i', $changed);
    $wakeup = $midnight + 5;
} elseif (date('Y-m-d', strtotime('yesterday', $now)) == date('Y-m-d', $changed)) {
    $val = 'gestern';
    $wakeup = $midnight + 5;
} else {
    $val = date('d.m.', $changed);
    $wakeup = 0;
}

SetValueString(38065, $val);

// Der Script-Timer ist ein zyklisches Ereignis mit Tagesfenster und reicht nicht über Mitternacht,
// daher ein eigenes Ereignis, einmalig zu Datum und Uhrzeit des nächsten Wechsels.
IPS_SetScriptTimer($_IPS['SELF'], 0);

$eventID = @IPS_GetObjectIDByIdent('Wakeup', $_IPS['SELF']);
if ($eventID === false) {
    $eventID = IPS_CreateEvent(EVENTTYPE_CYCLIC);
    IPS_SetParent($eventID, $_IPS['SELF']);
    IPS_SetIdent($eventID, 'Wakeup');
    IPS_SetName($eventID, 'nächster Wechsel der Anzeige');
}
// Aktion „Automation ausführen“ (startet das übergeordnete Script), ohne Aktion warnt Symcon bei jedem Lauf
$actionID = '{7938A5A2-0981-5FE0-BE6C-8AA610D654EB}';
if (IPS_GetEvent($eventID)['EventActionID'] != $actionID) {
    IPS_SetEventAction($eventID, $actionID, []);
}
if ($wakeup > 0) {
    IPS_SetEventCyclic($eventID, EVENTCYCLICDATETYPE_ONCE, 0, 0, 0, EVENTCYCLICTIMETYPE_ONCE, 0);
    IPS_SetEventCyclicDateFrom($eventID, (int) date('j', $wakeup), (int) date('n', $wakeup), (int) date('Y', $wakeup));
    IPS_SetEventCyclicTimeFrom($eventID, (int) date('G', $wakeup), (int) date('i', $wakeup), (int) date('s', $wakeup));
    IPS_SetEventActive($eventID, true);
} else {
    IPS_SetEventActive($eventID, false);
}

$s = $scriptInfo;
$s .= ': age=' . $age . ', val=' . $val . ', wakeup=' . ($wakeup > 0 ? date('d.m.Y H:i:s', $wakeup) : '-');
IPS_LogMessage($scriptName, $s);
