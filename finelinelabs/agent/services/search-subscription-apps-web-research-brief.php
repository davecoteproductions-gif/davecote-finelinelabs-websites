<?php
require __DIR__ . '/../agent-lib.php';
// Subscription Apps — web research brief with sources — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('search-subscription-apps-web-research-brief', 900,
    'Researched web research brief with sources on subscription apps from public web sources, delivered by email with citations. Refunded if we cannot do the work.',
    'Send: your exact question(s) on subscription apps and desired depth. You receive a web research brief with sources.');
