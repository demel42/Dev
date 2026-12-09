<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$state = GetValueBoolean(20243);
if ($state) {
    IPS_RunScript(53218); // Ablaufplan „Alarm Rauchmelder an“
    SMTP_SendMail(24332, 'Rauchmelder-Auslösung', 'ein Rauchmelder hat ausgelöst');
} else {
    SMTP_SendMail(24332, 'Rauchmelder-Auslösung quittiert', 'die Auslösung eines Rauchmelders wurde quittiert');
}
