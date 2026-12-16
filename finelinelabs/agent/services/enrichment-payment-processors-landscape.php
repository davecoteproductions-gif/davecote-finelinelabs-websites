<?php
require __DIR__ . '/../agent-lib.php';
// Company/industry enrichment — payment processors landscape — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('enrichment-payment-processors-landscape', 2500,
    'Written landscape/enrichment brief on payment processors from public sources (key players, positioning, public contact routes), delivered by email. Public information only; no private personal data. Refunded if we cannot do the work.',
    'Send: the companies or segment within payment processors you need enriched. You receive a written landscape brief from public sources.');
