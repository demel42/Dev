<?php

declare(strict_types=1);

function generateTOTP($key)
{
    // RFC4648 Base32 alphabet
    $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';

    /* Base32 decoder */

    // Remove spaces from the given public key and converting to an array
    $key = str_split(str_replace(' ', '', $key));

    $n = 0;
    $j = 0;
    $binary_key = '';

    // Decode public key's each character to base32 and save into binary chunks
    foreach ($key as $char) {
        $n = $n << 5;
        $n = $n + stripos($alphabet, $char);
        $j += 5;

        if ($j >= 8) {
            $j -= 8;
            $binary_key .= chr(($n & (0xFF << $j)) >> $j);
        }
    }
    /* End of Base32 decoder */

    // current unix time 30sec period as binary
    $binary_timestamp = pack('N*', 0) . pack('N*', floor(microtime(true) / 30));
    // generate keyed hash
    $hash = hash_hmac('sha1', $binary_timestamp, $binary_key, true);

    // generate otp from hash
    $offset = ord($hash[19]) & 0xf;
    $otp = (
        ((ord($hash[$offset + 0]) & 0x7f) << 24) |
        ((ord($hash[$offset + 1]) & 0xff) << 16) |
        ((ord($hash[$offset + 2]) & 0xff) << 8) |
        (ord($hash[$offset + 3]) & 0xff)
    ) % pow(10, 6);

    return $otp;
}

echo generateTOTP('FYFUAMTSBTWDOIGG') . PHP_EOL;
