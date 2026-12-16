<?php
require __DIR__ . '/../agent-lib.php';
// Ai Tools — curated source list — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('search-ai-tools-source-list', 500,
    'Curated list of authoritative public sources/APIs/feeds for ai tools, delivered by email. Refunded if we cannot do the work.',
    'Send: what you need sources for in ai tools. You receive a curated source list with URLs and access notes.');
