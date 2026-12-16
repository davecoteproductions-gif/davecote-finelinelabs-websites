<?php
require __DIR__ . '/../agent-lib.php';
// Agent Commerce — web research brief with sources — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('search-agent-commerce-web-research-brief', 900,
    'Researched web research brief with sources on agent commerce from public web sources, delivered by email with citations. Refunded if we cannot do the work.',
    'Send: your exact question(s) on agent commerce and desired depth. You receive a web research brief with sources.');
