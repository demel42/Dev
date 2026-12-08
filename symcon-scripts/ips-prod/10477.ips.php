<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$ArchivID = GetLocalConfig('Archive Control');

// allgemeine Angaben zur Karte
$map = [];

$point = [
    'lat' => GetValueFloat(36266),
    'lng' => GetValueFloat(49175),
];

// Zentrum der Karte
$map['center'] = $point;

// Optionen für google.maps.Map
$map_options = [
    'zoom'      => 20,              // 1: World, 5: Landmass/continent, 10: City, 15: Streets, 20: Buildings
    'tilt'      => 0,               // 0..45
    'mapTypeId' => 'satellite',     // roadmap, terrain, hybrid, satellite
];
$map['map_options'] = $map_options;

// Standard-Optionen für google.maps.InfoWindow
$infowindow_options = [
    'maxWidth'  => 200,				// pixel
];
$map['infowindow_options'] = $infowindow_options;

// Karte mit Positionen
$markers = [];

$marker = [];

$marker_points = [];
$marker_points[0] = $point;

// Text eines Punktes für google.maps.InfoWindow
$marker_points[0]['info'] = GetValueFormatted(16892);

// Icon dazu
$activity_label = ['E', 'D', 'G', 'L', 'P', 'F', 'R', 'M', 'S'];
$activity = GetValueInteger(16892) - 2;
if ($activity < 0 || $activity >= count($activity_label)) {
    $activity = 0;
}
$label = $activity_label[$activity];
$url = 'http://maps.google.com/mapfiles/kml/paddle/' . $label . '.png';

// Optionen eines Punktes für google.maps.Marker
$marker_options = [
    'icon'		=> [
        'url'        => $url,
        'scaledSize' => [
            'width'		=> 32,
            'height'	=> 32
        ]
    ]
];
$marker['marker_options'] = $marker_options;

// GPS-Punkte
$marker['points'] = $marker_points;

$markers[] = $marker;

$map['markers'] = $markers;

// Karte mit verbundenen Punkten
$paths = [];

// Fahrten der letzten 3 Tage

$paths_color = ['#FF4040', '#7B68EE', '#00FF00'];

$dt = new DateTime(date('d.m.Y 00:00:00', time()));
$now = (int) $dt->format('U');

for ($i = 2; $i >= 0; $i--) {
    $from = $now - ($i * 24 * 60 * 60);
    $until = $from + (24 * 60 * 60) - 1;

    $values = AC_GetLoggedValues($ArchivID, 42971, $from, $until, 0);
    $points = [];
    foreach ($values as $value) {
        $pos = json_decode($value['Value'], true);
        $points[] = [
            'lat' => $pos['latitude'],
            'lng' => $pos['longitude'],
        ];
    }

    $path = [];

    // GPS-Punkte
    $path['points'] = $points;

    // Optionen für google.maps.Polyline
    $polyline_options = [
        'strokeColor'    => $paths_color[$i],
        'strokeOpacity'  => 1.0,
        'strokeWeight'   => 2,
    ];

    $path['polyline_options'] = $polyline_options;

    $paths[] = $path;
}

$map['paths'] = $paths;

$html = GoogleMaps_GenerateDynamicMap(48799, json_encode($map));
echo $html;
