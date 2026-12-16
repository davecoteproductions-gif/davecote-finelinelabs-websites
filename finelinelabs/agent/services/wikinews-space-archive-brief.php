<?php
require __DIR__ . '/../agent-lib.php';
// WikiNews archive — space archive brief — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('wikinews-space-archive-brief', 500,
    'Written archive brief on space compiled from WikiNews.Live coverage and public sources, with links, delivered by email. Refunded if we cannot do the work.',
    'Send: date range and specific questions on space. You receive a written archive brief with source links.');
