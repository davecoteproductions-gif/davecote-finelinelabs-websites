<?php
require __DIR__ . '/../agent-lib.php';
// Cubesat Missions — market brief — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('research-cubesat-missions-market-brief', 2500,
    'Written market brief on cubesat missions, researched from public sources with citations, delivered by email. Refunded if we cannot do the work.',
    'Send: the decision this brief supports, your audience, and any specific questions. You receive a written market brief on cubesat missions with sources cited.');
