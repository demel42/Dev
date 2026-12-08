<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));
require_once IPS_GetScriptFile(GetLocalConfig('VARIABLEPROFILE_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

IPS_LogMessage($scriptName, ' IPS=' . print_r($_IPS, true));
IPS_LogMessage($scriptName, ' GET=' . print_r($_GET, true));
IPS_LogMessage($scriptName, ' POST=' . print_r($_POST, true));
IPS_LogMessage($scriptName, ' RAW=' . file_get_contents('php://input'));
