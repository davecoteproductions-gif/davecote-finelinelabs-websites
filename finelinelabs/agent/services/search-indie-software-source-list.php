<?php
require __DIR__ . '/../agent-lib.php';
// Indie Software — curated source list — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('search-indie-software-source-list', 500,
    'Curated list of authoritative public sources/APIs/feeds for indie software, delivered by email. Refunded if we cannot do the work.',
    'Send: what you need sources for in indie software. You receive a curated source list with URLs and access notes.');
