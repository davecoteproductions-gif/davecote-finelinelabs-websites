<?php
require __DIR__ . '/../agent-lib.php';
// Stripe Agent Checkout — technology brief — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('research-stripe-agent-checkout-tech-brief', 2500,
    'Written technology brief on stripe agent checkout, researched from public sources with citations, delivered by email. Refunded if we cannot do the work.',
    'Send: the decision this brief supports, your audience, and any specific questions. You receive a written technology brief on stripe agent checkout with sources cited.');
