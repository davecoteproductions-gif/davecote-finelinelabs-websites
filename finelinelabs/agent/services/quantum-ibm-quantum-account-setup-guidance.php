<?php
require __DIR__ . '/../agent-lib.php';
// Ibm Quantum Account Setup — guidance brief — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('quantum-ibm-quantum-account-setup-guidance', 4900,
    'Written guidance brief: ibm quantum account setup. Guidance for using your own quantum-cloud accounts (free tiers where available); Fine Line Labs does not resell third-party quantum computer time. Delivered by email; refunded if we cannot do the work.',
    'Send: your experience level, goal, and any existing accounts. You receive a written guidance brief for ibm quantum account setup with step-by-step setup on your own accounts.');
