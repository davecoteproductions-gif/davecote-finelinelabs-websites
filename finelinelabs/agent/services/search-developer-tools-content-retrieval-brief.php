<?php
require __DIR__ . '/../agent-lib.php';
// Developer Tools — content retrieval brief (clean text + links) — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('search-developer-tools-content-retrieval-brief', 500,
    'Researched content retrieval brief (clean text + links) on developer tools from public web sources, delivered by email with citations. Refunded if we cannot do the work.',
    'Send: your exact question(s) on developer tools and desired depth. You receive a content retrieval brief (clean text + links).');
