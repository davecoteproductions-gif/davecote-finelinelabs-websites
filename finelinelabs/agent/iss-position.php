<?php
require __DIR__ . '/agent-lib.php';
// Live ISS position/velocity, repackaged clean for agents.
fl_serve('iss-position', 50, 'Live ISS position and velocity (clean JSON)', function () {
    $json = fl_fetch_json_pretty('https://api.wheretheiss.at/v1/satellites/25544');
    if ($json === null) return null;
    return "# ISS live position\nSource: wheretheiss.at public API, fetched "
        . gmdate('Y-m-d H:i') . " UTC via Fine Line Labs.\n\n```json\n$json\n```";
});
