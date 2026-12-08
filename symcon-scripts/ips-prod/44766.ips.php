<?php

declare(strict_types=1);

$max_lines = 20;

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

// IPS_LogMessage($scriptName, $scriptInfo . ': _IPS=' . print_r($_IPS, true));

$instID = $_IPS['InstanceID'];
switch ($instID) {
    case 46653:
        $varID = 21090;
        break;
    default:
        return;
}

$html = '<style>' . PHP_EOL;
$html .= 'th, td { padding: 2px 10px; text-align: left; }' . PHP_EOL;
$html .= '</style>' . PHP_EOL;
$html .= '<table>' . PHP_EOL;
$html .= '<tr>' . PHP_EOL;
$html .= '<th>Zeitpunkt</th>' . PHP_EOL;
$html .= '<th>Meldung</th>' . PHP_EOL;
$html .= '</tr>' . PHP_EOL;

$data = NetatmoSecurity_GetNotifications($instID);
if ($data != '') {
    $notifications = json_decode($data, true);
    $n_notifications = count($notifications);
    for ($n = 0, $i = $n_notifications - 1; $n < $max_lines && $i >= 0; $n++, $i--) {
        $notification = $notifications[$i];
        $tstamp = $notification['tstamp'];
        $message = $notification['message'];

        $html .= '<tr>' . PHP_EOL;
        $html .= '<td>' . date('d.m. H:i:s', $tstamp) . '</td>' . PHP_EOL;
        $html .= '<td>' . $message . '</td>' . PHP_EOL;
        $html .= '</tr>' . PHP_EOL;
    }
}
$html .= '</table>' . PHP_EOL;

SetValueString($varID, $html);
