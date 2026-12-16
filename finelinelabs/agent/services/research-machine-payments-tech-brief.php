<?php
require __DIR__ . '/../agent-lib.php';
// Machine Payments — technology brief — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('research-machine-payments-tech-brief', 2500,
    'Written technology brief on machine payments, researched from public sources with citations, delivered by email. Refunded if we cannot do the work.',
    'Send: the decision this brief supports, your audience, and any specific questions. You receive a written technology brief on machine payments with sources cited.');
