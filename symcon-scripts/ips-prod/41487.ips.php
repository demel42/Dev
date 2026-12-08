<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

if ($_IPS['SENDER'] == 'Variable') {
    switch ($_IPS['VARIABLE']) {
        case 44833:
            SetValueBoolean(23096, false);
            IPS_RunScriptEx(27959, ['forceMode' => 'timerOff']);
            IPS_LogMessage($scriptName, $scriptInfo . ': Aussenleuchte dauerhaft ein');
            Notice_Log(GetNoticeBase(), 'Aussenleuchte durch Bewegungsmelder steuern: aus', '', []);
            break;
        case 46925:
            SetValueBoolean(23096, false);
            IPS_RunScriptEx(27959, ['forceMode' => 'timerOff']);
            IPS_LogMessage($scriptName, $scriptInfo . ': Aussenleuchte dauerhaft aus');
            Notice_Log(GetNoticeBase(), 'Aussenleuchte durch Bewegungsmelder steuern: aus', '', []);
            break;
        case 25840:
            SetValueBoolean(23096, true);
            IPS_RunScriptEx(27959, ['forceMode' => 'lightOn']);
            IPS_LogMessage($scriptName, $scriptInfo . ': Aussenleuchte ein, Bewegungsmelder steuert');
            Notice_Log(GetNoticeBase(), 'Aussenleuchte durch Bewegungsmelder steuern: ein', '', []);
            break;
        case 49577:
            SetValueBoolean(23096, true);
            IPS_RunScriptEx(27959, ['forceMode' => 'lightOff']);
            IPS_LogMessage($scriptName, $scriptInfo . ': Aussenleuchte aus, Bewegungsmelder steuert');
            Notice_Log(GetNoticeBase(), 'Aussenleuchte durch Bewegungsmelder steuern: ein', '', []);
            break;
    }
}
