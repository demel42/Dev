<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$instID = $_IPS['InstanceID'];

$type = $_IPS['type'];
$output = $_IPS['output'];
$comment = $_IPS['comment'];
$user = $_IPS['user'];

$severity = 'info';

$state = $_IPS['state'];
switch ($state) {
    case 'DOWN':
    case 'CRITICAL':
        $notify = true;
        break;
    case 'WARNING':
        $notify = false;
        break;
    case 'UP':
    case 'OK':
    default:
        $notify = false;
        break;
}

$mode = $_IPS['mode'];
switch ($mode) {
    case 'host':
        $host_name = $_IPS['host_name'];
        $text = 'Host ' . $host_name . ' => ' . $state;
        if ($notify) {
            Notice_TriggerRule(33748, $text, '', $severity, []);
        } else {
            Notice_Log(GetNoticeBase(), $text, $severity, []);
        }
        break;
    case 'service':
        $host_name = $_IPS['host_name'];
        $service_name = $_IPS['service_name'];
        $text = 'Service ' . $host_name . '!' . $service_name . ' => ' . $state;
        if ($notify) {
            Notice_TriggerRule(33748, $text, '', $severity, []);
        } else {
            Notice_Log(GetNoticeBase(), $text, $severity, []);
        }
        break;
    default:
        echo json_encode(['status' => 'FAIL', 'info' => 'unknown mode "' . $mode . '"']);
        return;
}

echo json_encode(['status' => 'OK']);
