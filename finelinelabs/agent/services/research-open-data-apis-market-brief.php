<?php
require __DIR__ . '/../agent-lib.php';
// Open Data Apis — market brief — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('research-open-data-apis-market-brief', 2500,
    'Written market brief on open data apis, researched from public sources with citations, delivered by email. Refunded if we cannot do the work.',
    'Send: the decision this brief supports, your audience, and any specific questions. You receive a written market brief on open data apis with sources cited.');
