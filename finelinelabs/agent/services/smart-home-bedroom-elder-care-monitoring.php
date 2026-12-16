<?php
require __DIR__ . '/../agent-lib.php';
// Smart-home consult — bedroom elder-care check-in setup (with consent) — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('smart-home-bedroom-elder-care-monitoring', 4900,
    'Written elder-care check-in setup (with consent) plan for a bedroom: device choices, setup steps, privacy notes. Delivered by email; refunded if we cannot do the work.',
    'Send: room size/layout, existing devices, phone platform, budget range, and must-haves. You receive a written elder-care check-in setup (with consent) plan for your bedroom with device picks and step-by-step setup.');
