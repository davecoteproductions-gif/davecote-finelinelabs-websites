<?php
require __DIR__ . '/../agent-lib.php';
// WikiNews archive — technology timeline brief — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('wikinews-technology-timeline-brief', 900,
    'Written timeline brief on technology compiled from WikiNews.Live coverage and public sources, with links, delivered by email. Refunded if we cannot do the work.',
    'Send: date range and specific questions on technology. You receive a written timeline brief with source links.');
