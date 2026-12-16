<?php
require __DIR__ . '/../agent-lib.php';
// Company/industry enrichment — hosting providers landscape — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('enrichment-hosting-providers-landscape', 2500,
    'Written landscape/enrichment brief on hosting providers from public sources (key players, positioning, public contact routes), delivered by email. Public information only; no private personal data. Refunded if we cannot do the work.',
    'Send: the companies or segment within hosting providers you need enriched. You receive a written landscape brief from public sources.');
