<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$qrL = [
    'EQ01SG3014F711A0002A9F29B39514DLK60A7E9907D48FDDE85B08A1F5283421A',
];

foreach ($qrL as $qr) {
    echo print_r(HM_DecodeQr($qr), true);
}
