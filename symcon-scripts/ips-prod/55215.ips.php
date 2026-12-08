<?php

declare(strict_types=1);
/*
unserialize(string $data, array $options = []): mixed
 */
$data = '\n\x11ledsettings.proto\x12\ndevice.api\"i\n\x0eLedSettingsGet\x12\x32\n\x05state\x18\x01 \x01(\x0e\x32#.device.api.LedSettingsGet.Ledstate\"#\n\x08Ledstate\x12\n\n\x06LED_ON\x10\x00\x12\x0b\n\x07LED_OFF\x10\x01\"i\n\x0eLedSettingsSet\x12\x32\n\x05state\x18\x01 \x01(\x0e\x32#.device.api.LedSettingsSet.Ledstate\"#\n\x08Ledstate\x12\n\n\x06LED_ON\x10\x00\x12\x0b\n\x07LED_OFF\x10\x01\"~\n\x16LedSettingsSetResponse\x12\x39\n\x06result\x18\x01 \x01(\x0e\x32).device.api.LedSettingsSetResponse.Result\")\n\x06Result\x12\x0b\n\x07SUCCESS\x10\x00\x12\x12\n\rUNKNOWN_ERROR\x10\xff\x01\x42\x0e\n\x06\x64\x65viceB\x04ledsb\x06proto3';
$r = unserialize($data);
var_dump($r);

echo '=====' . PHP_EOL;

return;
$dnssdIDs = IPS_GetInstanceListByModuleID('{780B2D48-916C-4D59-AD35-5A429B2355A5}'); // DNSSD Control
if (count($dnssdIDs) == 0) {
    return false;
}
$dnssdID = $dnssdIDs[0];

$r = ZC_QueryServiceType(24076, '_dvl-deviceapi._tcp', 'local.');
echo print_r($r, true);

$r = ZC_QueryService(24076, 'Magic 2 WiFi next', '_dvl-deviceapi._tcp', 'local.');
// $r = ZC_QueryService(24076, 'Magic 2 WiFi next', '_dvl-plcnetapi._tcp', 'local.');
echo 'r=' . print_r($r, true) . PHP_EOL;
$v = [];
foreach ($r[0]['TXTRecords'] as $e) {
    if (preg_match('/([^=]*)=(.*)$/', $e, $a)) {
        $v[$a[1]] = $a[2];
    }
}

echo 'v=' . print_r($v, true) . PHP_EOL;

return;

$user = 'devolo';
$password = 'FgVwRL2bkj@C';

$ip = $r[0]['IPv4'][0];
$port = $r[0]['Port'];

$path = $v['Path'];
$version = $v['Version'];

$cmd = 'LedSettingsGet';
$cmd = 'WifiConnectedStationsGet';
// $cmd = 'SupportInfoDump';
// $cmd = 'GetNetworkOverview';

/*
"DataRate"
"LogicalNetwork"
 */

//$password = base64_encode(hash('sha256', $password, true));

$header = [
    'Accept: application/x-protobuf',
];

$url = 'http://' . $ip . ':' . $port . '/' . $path . '/' . $version . '/' . $cmd;
echo 'url=' . $url . PHP_EOL;

$curl_opts = [
    CURLOPT_URL            => $url,
    CURLOPT_USERNAME       => $user,
    CURLOPT_PASSWORD       => $password,
    CURLOPT_HTTPAUTH       => CURLAUTH_BASIC | CURLAUTH_DIGEST,
    // CURLOPT_HTTPHEADER     => $header,
    // CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HEADER         => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT        => 30,
    // CURLOPT_SSL_VERIFYHOST => false,
    // CURLOPT_SSL_VERIFYPEER => false,
];
$ch = curl_init();
curl_setopt_array($ch, $curl_opts);
$response = curl_exec($ch);
$cerrno = curl_errno($ch);
$cerror = $cerrno ? curl_error($ch) : '';
$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curl_info = curl_getinfo($ch);
curl_close($ch);

echo PHP_EOL;
echo 'cerrno=' . $cerrno . '(' . $cerror . '), httpcode=' . $httpcode . PHP_EOL;
echo PHP_EOL;

$header_size = $curl_info['header_size'];
$head = substr($response, 0, $header_size);
$body = substr($response, $header_size);
echo 'head=' . $head . PHP_EOL;
echo 'body=' . $body . PHP_EOL;
