<?php
require __DIR__ . '/../agent-lib.php';
// Satellite Data — web research brief with sources — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('search-satellite-data-web-research-brief', 900,
    'Researched web research brief with sources on satellite data from public web sources, delivered by email with citations. Refunded if we cannot do the work.',
    'Send: your exact question(s) on satellite data and desired depth. You receive a web research brief with sources.');
