<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));
require_once IPS_GetScriptFile(GetLocalConfig('VARIABLEPROFILE_HELPER'));
require_once IPS_GetScriptFile(GetLocalConfig('HM_INSTANCE_REVISE_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

// MediolaServer_SetValueBoolean(21557, '0A', true);
// echo MediolaServer_GetValueBoolean(21557, '0A') .PHP_EOL;

// MediolaServer_GetState(21557, 'Terrasse', 'Markise', 'position', 29278, false);

MediolaServer_ExecuteCommand(21557, 'Terrasse', 'Markise', 'stop', '', false);