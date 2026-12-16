<?php
require __DIR__ . '/../agent-lib.php';
// Travel info — Kyoto itinerary plan — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('travel-kyoto-itinerary-plan', 4900,
    'Written itinerary plan for Kyoto researched from public sources (season, costs, logistics, highlights), delivered by email. Not a booking service; no tickets sold. Refunded if we cannot do the work.',
    'Send: travel dates, party size, budget, interests, mobility needs. You receive a written itinerary plan for Kyoto with sources and links; you book directly with providers.');
