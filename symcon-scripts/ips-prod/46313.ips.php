<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));
require_once IPS_GetScriptFile(GetLocalConfig('DEVICEGROUP_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$state = GetValueBoolean(20243);
if ($state) {
    RunDeviceGroup(23621, 'on');
    RunDeviceGroup(50641, 'on');
    RunDeviceGroup(13501, 'on');
    RunDeviceGroup(36906, 'light.on');
    RunDeviceGroup(28927, 'moveup');
    SMTP_SendMail(24332, 'Rauchmelder-Auslösung', 'ein Rauchmelder hat ausgelöst');
} else {
    SMTP_SendMail(24332, 'Rauchmelder-Auslösung quittiert', 'die Auslösung eines Rauchmelders wurde quittiert');
}
