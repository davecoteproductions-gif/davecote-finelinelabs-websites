<?php
require __DIR__ . '/../agent-lib.php';
// Stripe Agent Checkout — competitor landscape brief — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('research-stripe-agent-checkout-competitor-brief', 4900,
    'Written competitor landscape brief on stripe agent checkout, researched from public sources with citations, delivered by email. Refunded if we cannot do the work.',
    'Send: the decision this brief supports, your audience, and any specific questions. You receive a written competitor landscape brief on stripe agent checkout with sources cited.');
