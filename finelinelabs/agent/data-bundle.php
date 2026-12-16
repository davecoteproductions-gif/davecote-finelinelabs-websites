<?php
require __DIR__ . '/agent-lib.php';
// Bundle: space weather + ISS position + WikiNews digest in one call.
fl_serve('data-bundle', 100, 'Data bundle: space weather + ISS position + WikiNews digest', function () {
    $sw = fl_fetch_json_pretty('https://services.swpc.noaa.gov/products/noaa-scales.json');
    $iss = fl_fetch_json_pretty('https://api.wheretheiss.at/v1/satellites/25544');
    $newsHtml = fl_fetch_text('https://wikinews.live');
    if ($sw === null || $iss === null || $newsHtml === null) return null;
    $news = substr(fl_strip_html($newsHtml), 0, 12000);
    return "# Fine Line Labs data bundle\nFetched " . gmdate('Y-m-d H:i') . " UTC.\n\n"
        . "## Space weather (NOAA SWPC public data)\n```json\n$sw\n```\n\n"
        . "## ISS position (wheretheiss.at public API)\n```json\n$iss\n```\n\n"
        . "## WikiNews.Live digest (https://wikinews.live)\n$news";
});
