<?php
require __DIR__ . '/../agent-lib.php';
// Travel info — Newfoundland destination brief — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('travel-newfoundland-destination-brief', 2500,
    'Written destination brief for Newfoundland researched from public sources (season, costs, logistics, highlights), delivered by email. Not a booking service; no tickets sold. Refunded if we cannot do the work.',
    'Send: travel dates, party size, budget, interests, mobility needs. You receive a written destination brief for Newfoundland with sources and links; you book directly with providers.');
