<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));
require_once IPS_GetScriptFile(GetLocalConfig('DEVICEGROUP_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

if ($_IPS['SENDER'] == 'Variable') {
    $state = $_IPS['VALUE'];
    $name = IPS_GetName($_IPS['VARIABLE']);

    $msg = '';
    if ($state) {
        Notice_TriggerRule(54532, 'CO-Melder (Wohnzimmer) hat ausgelöst', $name, 'alert', []);
        RunDeviceGroup(28927, 'moveup');
        SMTP_SendMail(24332, 'CO-Melder (Wohnzimmer) hat ausgelöst', 'Auslösung von: ' . $name);
        $msg = ' => ausgelöst';
    }

    IPS_LogMessage($scriptName, $scriptInfo . ': ' . $name . '=' . GetValueFormatted($_IPS['VARIABLE']) . $msg);
}
