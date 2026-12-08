<?php

declare(strict_types=1);

/*
OpenSprinkler Certificate

"tg"  // TLS cert: get certificate info
"tl"  // TLS cert: upload custom cert+key (PEM)
"td"  // TLS cert: delete custom cert


curl "http://192.168.178.153/tg?pw=f84c0210c5738a6330305cec6fbc8fcd"
{"type":"internal","subject":"C=DE, ST=NRW, L=Duesseldorf, O=OpenSprinkler, CN=opensprinkler.local","issuer":"C=DE, ST=NRW, L=Duesseldorf, O=OpenSprinkler, CN=opensprinkler.local","not_before":"2026-02-24","not_after":"2036-02-22"}

curl -X POST -H "Content-Type: application/x-www-form-urlencoded" "http://192.168.178.153/tl?pw=f84c0210c5738a6330305cec6fbc8fcd" -d='{cert="",key=""}'


curl -X POST -H "Content-Type: application/x-www-form-urlencoded" "http://192.168.178.153/tl?pw=f84c0210c5738a6330305cec6fbc8fcd" --data-urlencode "cert=`cat $cert_name.crt`" --data-urlencode "key=`cat $cert_name.key`"


curl -X POST -H "Content-Type: application/x-www-form-urlencoded" "http://192.168.178.153/tl?pw=f84c0210c5738a6330305cec6fbc8fcd" --data-urlencode cert@$cert_name.crt --data-urlencode key@$cert_name.key


 */

$webserver_instID = 29668;

$certificate_b64 = IPS_GetProperty($webserver_instID, 'Certificate');
$privateKey_b64 = IPS_GetProperty($webserver_instID, 'PrivateKey');

$certificate = base64_decode($certificate_b64);
$privateKey = base64_decode($privateKey_b64);

echo $certificate . PHP_EOL;
echo $privateKey . PHP_EOL;

$curl_opts = [
    CURLOPT_URL            => 'http://192.168.178.153/tl?pw=f84c0210c5738a6330305cec6fbc8fcd',
    CURLOPT_HTTPHEADER     => ['Content-Type: application/x-www-form-urlencoded'],
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => http_build_query(['cert'=>$certificate, 'key'=>$privateKey]),
];

$ch = curl_init();
curl_setopt_array($ch, $curl_opts);
$response = curl_exec($ch);
$cerrno = curl_errno($ch);
$cerror = $cerrno ? curl_error($ch) : '';
$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo $response;

return;

$instID = 33169;

$cfg = json_decode(IPS_GetConfiguration($instID), true);

echo print_r($cfg, true);

$server = $cfg['server'];
$port = $cfg['port'];
$cert_name = $cfg['cert_name'];
$cert_apikey = $cfg['cert_apikey'];
$key_name = $cfg['key_name'];
$key_apikey = $cfg['key_apikey'];

/*

// $endpoint = '/certwarden/api/v1/download/certificates/' . $cert_name;
// $endpoint = '/certwarden/api/v1/download/privatekeys/' . $key_name;

    $curl_opts = [
        CURLOPT_URL            => 'https://' . $server . ':' . $port . '/certwarden/api/v1/download/certificates/' . $cert_name,
        CURLOPT_HTTPHEADER     => [ 'X-API-KEY: ' . $cert_apikey ],
        CURLOPT_RETURNTRANSFER => true,
    ];

  $ch = curl_init();
        curl_setopt_array($ch, $curl_opts);
        $response = curl_exec($ch);
        $cerrno = curl_errno($ch);
        $cerror = $cerrno ? curl_error($ch) : '';
        $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curl_info = curl_getinfo($ch);
        curl_close($ch);


        $certificate = $this->download_certificate();
        if ($certificate === false) {
            echo 'unable to get certificate' . PHP_EOL;
            return;
        }
        $privateKey = $this->download_privatekey();
        if ($privateKey === false) {
            echo 'unable to get private key' . PHP_EOL;
            return;
        }

        $cert_parsed = openssl_x509_parse($certificate, false);
        $check = openssl_x509_check_private_key($certificate, $privateKey);
        if ($check == false) {
            echo 'certificate and private key don\'t match' . PHP_EOL;
            return;
        }

        $validFrom_time_t = $cert_parsed['validFrom_time_t'];
        $validTo_time_t = $cert_parsed['validTo_time_t'];
        $validFrom_time_s = date('d.m.Y H:i', $validFrom_time_t);
        $validTo_time_s = date('d.m.Y H:i', $validTo_time_t);
        $this->SendDebug(__FUNCTION__, 'certificate is valid from ' . $validFrom_time_s . ' ... until ' . $validTo_time_s, 0);

        $now = time();
        if ($validFrom_time_t > $now) {
            $this->SendDebug(__FUNCTION__, 'certificate is not yet valid', 0);
            $this->AddModuleActivity('certificate is not yet valid (< ' . $validFrom_time_s . ')', 0);
            return;
        }

        if ($validTo_time_t < $now) {
            $this->SendDebug(__FUNCTION__, 'certificate is not longer valid', 0);
            $this->AddModuleActivity('certificate is not longer valid (> ' . $validTo_time_s . ')', 0);
            return;
        }


 */