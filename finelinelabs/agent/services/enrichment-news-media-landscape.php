<?php
require __DIR__ . '/../agent-lib.php';
// Company/industry enrichment — news media landscape — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('enrichment-news-media-landscape', 2500,
    'Written landscape/enrichment brief on news media from public sources (key players, positioning, public contact routes), delivered by email. Public information only; no private personal data. Refunded if we cannot do the work.',
    'Send: the companies or segment within news media you need enriched. You receive a written landscape brief from public sources.');
