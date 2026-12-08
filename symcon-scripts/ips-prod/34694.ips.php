<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('JPGRAPH_HELPER'));

$opts = [
    'title'      => 'Temperatur',
    'time_dim'   => 'DAY',
    'time_range' => 14,
    'data_spec'  => 'minmax',
    'graph_mode' => 'line',
    'color0'     => 'red',
    'color1'     => 'darkgreen',
    'xsize'      => 400,
    'ysize'      => 200,
];
$temp_day_data = GraphBuild(46063, $opts);

$opts = [
    'title'      => 'Luftfeuchtigkeit',
    'time_dim'   => 'DAY',
    'time_range' => 14,
    'data_spec'  => 'minmax',
    'graph_mode' => 'line',
    'color0'     => 'darkorange',
    'color1'     => 'darkblue',
    'xsize'      => 400,
    'ysize'      => 200,
];
$hum_day_data = GraphBuild(49817, $opts);

$opts = [
    'title'      => 'Temperatur',
    'time_dim'   => 'HOUR',
    'time_range' => 24,
    'data_spec'  => 'avrg',
    'graph_mode' => 'line',
    'color0'     => 'red',
    'color1'     => 'darkgreen',
    'xsize'      => 400,
    'ysize'      => 200,
];
$temp_hour_data = GraphBuild(46063, $opts);

$opts = [
    'title'      => 'Luftfeuchtigkeit',
    'time_dim'   => 'HOUR',
    'time_range' => 24,
    'data_spec'  => 'avrg',
    'graph_mode' => 'line',
    'color0'     => 'darkorange',
    'color1'     => 'darkblue',
    'xsize'      => 400,
    'ysize'      => 200,
];
$hum_hour_data = GraphBuild(49817, $opts);

$html = '';

$html .= '<style>' . PHP_EOL;
$html .= 'body { margin: 1; padding: 0; font-family: "Open Sans", sans-serif; font-size: 20px; }' . PHP_EOL;
$html .= 'table { border-collapse: collapse; border: 0px solid; margin: 0.5em;}' . PHP_EOL;
$html .= 'th, td { padding: 10; }' . PHP_EOL;
$html .= 'thead, tdata { text-align: left; }' . PHP_EOL;
$html .= '</style>' . PHP_EOL;

$html .= '<body>' . PHP_EOL;
$html .= '<table>' . PHP_EOL;
$html .= '<tr>' . PHP_EOL;
$html .= '<td>' . PHP_EOL;
$html .= '<img src="data:image/jpg;base64,' . base64_encode($temp_day_data) . '">' . PHP_EOL;
$html .= '</td>' . PHP_EOL;
$html .= '<td>' . PHP_EOL;
$html .= '<img src="data:image/jpg;base64,' . base64_encode($hum_day_data) . '">' . PHP_EOL;
$html .= '</td>' . PHP_EOL;
$html .= '</tr>' . PHP_EOL;

$html .= '<tr>' . PHP_EOL;
$html .= '<td>' . PHP_EOL;
$html .= '<img src="data:image/jpg;base64,' . base64_encode($temp_hour_data) . '">' . PHP_EOL;
$html .= '</td>' . PHP_EOL;
$html .= '<td>' . PHP_EOL;
$html .= '<img src="data:image/jpg;base64,' . base64_encode($hum_hour_data) . '">' . PHP_EOL;
$html .= '</td>' . PHP_EOL;
$html .= '</tr>' . PHP_EOL;

$html .= '</table>' . PHP_EOL;

echo $html;
