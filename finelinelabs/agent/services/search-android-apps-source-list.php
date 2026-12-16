<?php
require __DIR__ . '/../agent-lib.php';
// Android Apps — curated source list — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('search-android-apps-source-list', 500,
    'Curated list of authoritative public sources/APIs/feeds for android apps, delivered by email. Refunded if we cannot do the work.',
    'Send: what you need sources for in android apps. You receive a curated source list with URLs and access notes.');
