<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$mode = isset($_IPS['mode']) ? $_IPS['mode'] : '';
$type = isset($_IPS['type']) ? $_IPS['type'] : '';
$state = isset($_IPS['state']) ? $_IPS['state'] : '';
$attempt = isset($_IPS['attempt']) ? $_IPS['attempt'] : '';

$r = [];
switch ($mode) {
    case 'host':
        $host = $_IPS['host_name'];
        IPS_LogMessage($scriptName, $scriptInfo . ': host ' . $host . ': state=' . $state . ', type=' . $type);
        $r = ['status' => 'OK'];
        break;
    case 'service':
        $host = $_IPS['host_name'];
        $service = $_IPS['service_name'];
        IPS_LogMessage($scriptName, $scriptInfo . ': service ' . $host . '!' . $service . ': state=' . $state . ', type=' . $type);
        $r = ['status' => 'OK'];
        break;
    default:
        $host = $_IPS['host_name'];
        IPS_LogMessage($scriptName, $scriptInfo . ': unknown mode ' . $mode . ' for host ' . $host . ': state=' . $state . ', type=' . $type);
        $r = ['status' => 'FAIL', 'info' => 'unknown mode "' . $mode . '"'];
        break;
}

echo json_encode($r);
