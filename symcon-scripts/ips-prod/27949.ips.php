<?php

declare(strict_types=1);

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

// IPS_LogMessage($scriptName, $scriptInfo . ': _IPS=' . print_r($_IPS, true));

if (isset($_IPS['new_notifications'])) {
    $new_notifications = json_decode($_IPS['new_notifications'], true);
    foreach ($new_notifications as $notification) {
        $push_type = $notification['push_type'];
        switch ($push_type) {
            case 'NOC-human':
            case 'NOC-animal':
            case 'NOC-vehicle':
                IPS_LogMessage($scriptName, $scriptInfo . ': push_type=' . $push_type . ', message=' . $notification['message']);
                break;
        }
    }
}
