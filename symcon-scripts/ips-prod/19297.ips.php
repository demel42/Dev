<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$ArchivID = GetLocalConfig('Archive Control');

$wday2name = ['Montag', 'Dienstag', 'Mittwoch', 'Donnerstag', 'Freitag', 'Samstag', 'Sonntag'];
$wday2name = ['Mo', 'Di', 'Mi', 'Do', 'Fr', 'Sa', 'So'];

$avars = AC_GetAggregationVariables($ArchivID, false);

$startArchived = [
    29267 => '06.08.2022',
    47072 => '10.08.2022',
    15576 => '10.08.2022',
    36502 => '12.08.2022',
    44114 => '11.08.2022',
    20759 => '11.08.2022',
];

$stopArchived = [
    24428 => '05.08.2022',
    45146 => '09.08.2022',
    28352 => '09.08.2022',
    22373 => '11.08.2022',
    28590 => '10.08.2022',
    17961 => '10.08.2022',
];

$typeValues = [];

$catID = IPS_GetObjectIDByName('Geräte', IPS_GetObjectIDByName('Energieverbrauch', 0));
$chlIDs = IPS_GetChildrenIDs($catID);

$varProfile2Factor = [];

foreach ($chlIDs as $chldID) {
    $name = IPS_GetName($chldID);

    $obj = IPS_GetObject($chldID);
    if ($obj['ObjectType'] != OBJECTTYPE_LINK) {
        continue;
    }
    $varID = IPS_GetLink($chldID)['TargetID'];

    $firstTime = 0;
    foreach ($avars as $avar) {
        if ($avar['VariableID'] == $varID) {
            $firstTime = $avar['FirstTime'];
        }
    }

    if (isset($startArchived[$chldID])) {
        $start = strtotime($startArchived[$chldID] . ' 00:00:00');
    } else {
        $start = 0;
    }

    if (isset($stopArchived[$chldID])) {
        $stop = strtotime($stopArchived[$chldID] . ' 23:59:59');
    } else {
        $stop = time();
    }

    $end = time();
    $begin = strtotime(date('Y', $end) . '-01-01 00:00:00');

    $var = IPS_GetVariable($varID);
    $varProfile = $var['VariableCustomProfile'] != '' ? $var['VariableCustomProfile'] : $var['VariableProfile'];

    $days = 365;

    /*

    $end = strtotime(date('Y', time()) . '-12-31 23:59:59');
    $begin = strtotime(date('Y', $end) . '-03-01 00:00:00');
    $end++;

    print 'end='.date("Y-m-d H:i:s", $end) . PHP_EOL;
    print 'begin='.date("Y-m-d H:i:s", $begin) . PHP_EOL;

    $d_end=new DateTime(date("Y-m-d H:i:s", $end));
    $d_begin=new DateTime(date("Y-m-d H:i:s", $begin));
    $diff=$d_begin->diff($d_end);
    $days = $diff['days'];
     */

    if (isset($varProfile2Factor[$varProfile]) == false) {
        $vp = IPS_GetVariableProfile($varProfile);
        if (preg_match('/^[ ]*([kK][wW][hH])[ ]*$/', $vp['Suffix'], $r)) {
            $factor = 1000;
        } elseif (preg_match('/^[ ]*([wW][hH])[ ]*$/', $vp['Suffix'], $r)) {
            $factor = 1;
        } else {
            $factor = 1;
        }
        $varProfile2Factor[$varProfile] = $factor;
    } else {
        $factor = $varProfile2Factor[$varProfile];
    }

    $todayValue = 0;
    $yesterdayValue = 0;
    $lastWeekConsumed = 0;
    $lastWeekAvg = 0;
    $yearConsumed = 0;
    $yearEstimated = 0;

    @$r = AC_GetAggregatedValues($ArchivID, $varID, 1 /* Täglich */, $begin, $end, 0);
    if (is_array($r)) {
        $yearCount = 0;
        $lastWeekCount = 0;
        foreach ($r as $e) {
            $ts = $e['TimeStamp'];
            if ($ts < $start || $ts > $stop) {
                continue;
            }

            $val = $e['Avg'] * $factor;

            if (date('d.m.Y', $ts) == date('d.m.Y', time())) {
                $todayValue = $val;
            } else {
                if ($val > 0) {
                    $yearConsumed += $val;
                    $yearCount++;
                }
                if (date('d.m.Y', $ts) == date('d.m.Y', strtotime('yesterday 00:00'))) {
                    $yesterdayValue = $val;
                }
                if ($ts >= strtotime('-1 week')) {
                    $lastWeekConsumed += $val;
                    $lastWeekCount++;
                }
            }
        }
        if ($yearCount) {
            $yearEstimated = $yearConsumed / $yearCount * 365;
        }
        if ($lastWeekCount) {
            $lastWeekAvg = $lastWeekConsumed / $lastWeekCount;
        }
    }

    $typeValues[] = [
        'name'           => $name,
        'todayValue'     => $todayValue,
        'yesterdayValue' => $yesterdayValue,
        'lastWeekAvg'    => $lastWeekAvg,
        'yearConsumed'   => $yearConsumed,
        'yearEstimated'  => $yearEstimated,
    ];
}

foreach ($chlIDs as $chldID) {
    $name = IPS_GetName($chldID);

    $obj = IPS_GetObject($chldID);
    if ($obj['ObjectType'] != OBJECTTYPE_VARIABLE) {
        continue;
    }
    $varID = $chldID;

    $todayValue = 0;
    $yesterdayValue = 0;
    $lastWeekAvg = 0;
    $yearConsumed = 0;
    $yearEstimated = 0;

    $var = IPS_GetVariable($varID);
    $varProfile = $var['VariableCustomProfile'] != '' ? $var['VariableCustomProfile'] : $var['VariableProfile'];

    switch ($varProfile) {
        case 'Local.Energy_AnnualConsumption':
            $yearEstimated = GetValueFloat($varID) * 1000;
            break;
        case 'Local.Power_Consumption':
            $yearEstimated = GetValueFloat($varID) * 24 * 365;
            break;
        default:
            break;
    }

    $typeValues[] = [
        'name'           => $name,
        'todayValue'     => $todayValue,
        'yesterdayValue' => $yesterdayValue,
        'lastWeekAvg'    => $lastWeekAvg,
        'yearConsumed'   => $yearConsumed,
        'yearEstimated'  => $yearEstimated,
    ];
}

$s = sprintf('%-60s ', mb_convert_encoding('Gerät', 'ISO-8859-1', 'UTF-8'));
$s .= sprintf('%12s ', 'heute (Wh)');
$s .= sprintf('%12s ', 'gestern (Wh)');
$s .= sprintf('%12s ', 'Avg/W (Wh)');
$s .= sprintf('%12s ', 'y2d (kWh)');
$s .= sprintf('%12s ', 'y2e (kWh)');
echo $s . PHP_EOL;

sort($typeValues);

$totalConsumed = 0;
$totalEstimated = 0;

foreach ($typeValues as $values) {
    $name = $values['name'];
    $todayValue = isset($values['todayValue']) ? $values['todayValue'] : 0;
    $yesterdayValue = isset($values['yesterdayValue']) ? $values['yesterdayValue'] : 0;
    $lastWeekAvg = isset($values['lastWeekAvg']) ? $values['lastWeekAvg'] : 0;
    $yearConsumed = isset($values['yearConsumed']) ? $values['yearConsumed'] : 0;
    $yearEstimated = isset($values['yearEstimated']) ? $values['yearEstimated'] : 0;

    $totalConsumed += $yearConsumed;
    $totalEstimated += $yearEstimated;

    $s = sprintf('%-60s ', mb_convert_encoding($name, 'ISO-8859-1', 'UTF-8'));
    $s .= sprintf('%12.1f ', $todayValue);
    $s .= sprintf('%12.1f ', $yesterdayValue);
    $s .= sprintf('%12.1f ', $lastWeekAvg);
    $s .= sprintf('%12.1f ', $yearConsumed / 1000);
    $s .= sprintf('%12.1f ', $yearEstimated / 1000);
    echo $s . PHP_EOL;
}

$s = sprintf('%-60s ', mb_convert_encoding('Summe', 'ISO-8859-1', 'UTF-8'));
$s .= sprintf('%12s ', '');
$s .= sprintf('%12s ', '');
$s .= sprintf('%12s ', '');
$s .= sprintf('%12.1f ', $totalConsumed / 1000);
$s .= sprintf('%12.1f ', $totalEstimated / 1000);
echo $s . PHP_EOL;
