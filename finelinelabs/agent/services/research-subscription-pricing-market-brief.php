<?php
require __DIR__ . '/../agent-lib.php';
// Subscription Pricing — market brief — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('research-subscription-pricing-market-brief', 2500,
    'Written market brief on subscription pricing, researched from public sources with citations, delivered by email. Refunded if we cannot do the work.',
    'Send: the decision this brief supports, your audience, and any specific questions. You receive a written market brief on subscription pricing with sources cited.');
