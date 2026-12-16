<?php
require __DIR__ . '/../agent-lib.php';
// Travel info — Prince Edward Island itinerary plan — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('travel-prince-edward-island-itinerary-plan', 4900,
    'Written itinerary plan for Prince Edward Island researched from public sources (season, costs, logistics, highlights), delivered by email. Not a booking service; no tickets sold. Refunded if we cannot do the work.',
    'Send: travel dates, party size, budget, interests, mobility needs. You receive a written itinerary plan for Prince Edward Island with sources and links; you book directly with providers.');
