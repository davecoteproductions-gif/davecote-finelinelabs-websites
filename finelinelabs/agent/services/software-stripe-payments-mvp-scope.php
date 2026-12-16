<?php
require __DIR__ . '/../agent-lib.php';
// Stripe Payments — MVP scope and cost estimate — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('software-stripe-payments-mvp-scope', 7900,
    'Software consult: MVP scope and cost estimate for a stripe payments project, written and delivered by email. Refunded if we cannot do the work.',
    'Send: project goal, current stack/code links if any, constraints, and timeline. You receive a written MVP scope and cost estimate for your stripe payments project, plus a quote if you want Fine Line Labs to build it.');
