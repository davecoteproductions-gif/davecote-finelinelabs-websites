<?php
require __DIR__ . '/../agent-lib.php';
// News Media — web research brief with sources — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('search-news-media-web-research-brief', 900,
    'Researched web research brief with sources on news media from public web sources, delivered by email with citations. Refunded if we cannot do the work.',
    'Send: your exact question(s) on news media and desired depth. You receive a web research brief with sources.');
