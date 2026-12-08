<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('SECURITY_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$precipitation = GetValueInteger(25854);
$precipitation_txt = GetValueFormatted(25854);
$start_ts = GetValueInteger(24514);

$last_precipitation = GetValueInteger(39801);
$last_obj2state = GetValueString(25806);

$sec2clear = 5 * 60; // 5 Minuten

$now = time();
$msg = '';
$sec2sleep = 0;
$obj2state = [];

if ($_IPS['SENDER'] == 'TimerEvent') {
    if ($precipitation > 0) {
        $sec2sleep = $sec2clear;
    } else {
        SetValueInteger(24514, 0);
        SetValueInteger(39801, 0);
        Notice_Log(GetNoticeBase(), 'Regen hat aufgehört', '', []);
    }
} else {
    if ($precipitation > 0) {
        $objIDs = IPS_GetChildrenIDs(34432);
        if ($precipitation > 2) {
            $objIDs = array_merge($objIDs, IPS_GetChildrenIDs(24995));
        }
        $state = 0;
        foreach ($objIDs as $objID) {
            $a = Security_CheckObject($objID);
            if ($a['state']) {
                $obj2state[$objID] = $a['state'];
            }
            if ($a['state'] > $state) {
                $state = $a['state'];
            }
        }
        $obj2state = json_encode($obj2state);
        $no_msg = $obj2state == $last_obj2state;

        $s = $precipitation_txt . ' setzt ein';
        $ok = $state > ($precipitation < 3 ? 1 : 0) ? false : true;
        if (!$ok) {
            $s .= ' und Fenster ' . ($state > 1 ? 'ist offen' : 'steht auf lüften');
        }
        if ($start_ts == 0) {
            SetValueInteger(24514, $now);
            if (!$ok && !$no_msg) {
                Notice_TriggerRule(34708, $s, 'Regen', '', []);
                $msg = 'sent notifiction';
            }
        } elseif ($precipitation > $last_precipitation) {
            Notice_Log(GetNoticeBase(), $s, 'notice', []);
            if (!$ok && !$no_msg) {
                Notice_TriggerRule(34708, $s, 'Regen', '', []);
                $msg = 'sent notifiction';
            }
        }
        SetValueString(25806, $obj2state);
    } else {
        if ($start_ts != 0) {
            $sec2sleep = $sec2clear;
        }
    }
}

IPS_SetScriptTimer($_IPS['SELF'], $sec2sleep);

$s = $scriptInfo;
$s .= ': precipitation=' . $precipitation_txt;
$s .= ', timer=' . $sec2sleep . 's';
$s .= $msg;
IPS_LogMessage($scriptName, $s);
