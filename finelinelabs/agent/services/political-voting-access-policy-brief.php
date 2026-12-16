<?php
require __DIR__ . '/../agent-lib.php';
// Voting Access — policy brief — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('political-voting-access-policy-brief', 2500,
    'Neutral written policy brief on voting access from public sources with citations, delivered by email. Factual summary only, no campaigning. Refunded if we cannot do the work.',
    'Send: jurisdiction, date range, and the decision this informs. You receive a neutral written policy brief on voting access with sources cited.');
