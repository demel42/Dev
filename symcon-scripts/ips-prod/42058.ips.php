<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));
require_once IPS_GetScriptFile(GetLocalConfig('IMAP_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$inbox = IMAP_GetCachedMails(17633);
foreach ($inbox as $item) {
    $subject = $item['Subject'];
    $uid = $item['UID'];
    $date = date('d.m.Y H:i:s', $item['Date']);
    IPS_LogMessage($scriptName, $scriptInfo . ': Mail #' . $uid . ' von ' . $date . ': "' . $subject . '"');

    $msg = IMAP_GetMailEx(17633, $uid);
    $text = $msg['Text'];
    $lines = explode("\r\n", $text);

    $n = 0;
    $goodcount = 0;
    $failcount = 0;
    foreach ($lines as $line) {
        $r = preg_replace('/^- [^,]*, ([0-9\.]*) Abfuhr ([A-Za-z]*).*$/', '$1;$2', $line);
        if ($r != $line) {
            $vals = explode(';', $r);
            switch (strtolower($vals[1])) {
                case 'grau':
                    $oid = 25592;
                    break;
                case 'gelb':
                    $oid = 39213;
                    break;
                case 'blau':
                    $oid = 39628;
                    break;
                default:
                    $oid = '';
                    break;
            }
            if ($oid) {
                $ts = intval(strtotime($vals[0]));
                SetValueInteger($oid, $ts);
                IPS_LogMessage($scriptName, $scriptInfo . ':  ... decoded line #' . $n . ' "' . $line . '"');
                $goodcount++;
            } else {
                echo 'unable to decoded line #' . $n . ' "' . $line . '"' . "\n";
                $failcount++;
            }
        }
        $n++;
    }

    if ($goodcount && !$failcount) {
        Imap_DeleteMessage(17633, $uid);
    }
}
