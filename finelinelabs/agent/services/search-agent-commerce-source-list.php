<?php
require __DIR__ . '/../agent-lib.php';
// Agent Commerce — curated source list — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('search-agent-commerce-source-list', 500,
    'Curated list of authoritative public sources/APIs/feeds for agent commerce, delivered by email. Refunded if we cannot do the work.',
    'Send: what you need sources for in agent commerce. You receive a curated source list with URLs and access notes.');
