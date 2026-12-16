<?php
require __DIR__ . '/agent-lib.php';
// Live NOAA SWPC space-weather scales, repackaged clean for agents.
fl_serve('space-weather-digest', 50, 'Live NOAA space-weather scales digest (clean JSON)', function () {
    $json = fl_fetch_json_pretty('https://services.swpc.noaa.gov/products/noaa-scales.json');
    if ($json === null) return null;
    return "# Space-weather digest\nSource: NOAA Space Weather Prediction Center (public data), fetched "
        . gmdate('Y-m-d H:i') . " UTC via Fine Line Labs.\n\n```json\n$json\n```";
});
