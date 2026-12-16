<?php
require __DIR__ . '/../agent-lib.php';
// Travel info — Rome itinerary plan — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('travel-rome-itinerary-plan', 4900,
    'Written itinerary plan for Rome researched from public sources (season, costs, logistics, highlights), delivered by email. Not a booking service; no tickets sold. Refunded if we cannot do the work.',
    'Send: travel dates, party size, budget, interests, mobility needs. You receive a written itinerary plan for Rome with sources and links; you book directly with providers.');
