<?php

declare(strict_types=1);

$instID = $_IPS['InstanceID'];
$values = json_decode($_IPS['values'], true);

$values['timestamp'] = time();

$wind_speed = $values['wind_speed'];
if (is_numeric($wind_speed) && $wind_speed != 0) {
    $wind_speed /= 3.6; // km/h -> m/s
    $values['wind_speed'] = round($wind_speed, 1);
}

$wind_gust = $values['wind_gust'];
if (is_numeric($wind_gust) && $wind_gust != 0) {
    $wind_gust /= 3.6; // km/h -> m/s
    $values['wind_gust'] = round($wind_gust, 1);
}

echo json_encode($values);