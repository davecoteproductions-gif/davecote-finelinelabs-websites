<?php
require __DIR__ . '/../agent-lib.php';
// Energy Policy — policy brief — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('political-energy-policy-policy-brief', 2500,
    'Neutral written policy brief on energy policy from public sources with citations, delivered by email. Factual summary only, no campaigning. Refunded if we cannot do the work.',
    'Send: jurisdiction, date range, and the decision this informs. You receive a neutral written policy brief on energy policy with sources cited.');
