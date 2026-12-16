<?php
require __DIR__ . '/../agent-lib.php';
// Weather Data — content retrieval brief (clean text + links) — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('search-weather-data-content-retrieval-brief', 500,
    'Researched content retrieval brief (clean text + links) on weather data from public web sources, delivered by email with citations. Refunded if we cannot do the work.',
    'Send: your exact question(s) on weather data and desired depth. You receive a content retrieval brief (clean text + links).');
