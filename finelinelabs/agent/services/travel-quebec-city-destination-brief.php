<?php
require __DIR__ . '/../agent-lib.php';
// Travel info — Quebec City destination brief — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('travel-quebec-city-destination-brief', 2500,
    'Written destination brief for Quebec City researched from public sources (season, costs, logistics, highlights), delivered by email. Not a booking service; no tickets sold. Refunded if we cannot do the work.',
    'Send: travel dates, party size, budget, interests, mobility needs. You receive a written destination brief for Quebec City with sources and links; you book directly with providers.');
