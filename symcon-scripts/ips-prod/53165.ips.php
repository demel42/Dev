<?php

declare(strict_types=1);

if ($_IPS['SENDER'] == 'WebFront') {
    if ($_IPS['VALUE']) {
        $val = 1; // An
    } else {
        $val = 0; // Aus
    }
    NetatmoSecurity_SwitchLight(46653, $val);
    SetValue($_IPS['VARIABLE'], $_IPS['VALUE']);
}