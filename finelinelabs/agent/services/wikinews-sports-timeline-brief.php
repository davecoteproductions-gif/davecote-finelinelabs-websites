<?php
require __DIR__ . '/../agent-lib.php';
// WikiNews archive — sports timeline brief — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('wikinews-sports-timeline-brief', 900,
    'Written timeline brief on sports compiled from WikiNews.Live coverage and public sources, with links, delivered by email. Refunded if we cannot do the work.',
    'Send: date range and specific questions on sports. You receive a written timeline brief with source links.');
