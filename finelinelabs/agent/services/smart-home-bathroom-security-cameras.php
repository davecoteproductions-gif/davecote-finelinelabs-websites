<?php
require __DIR__ . '/../agent-lib.php';
// Smart-home consult — bathroom security camera setup — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('smart-home-bathroom-security-cameras', 4900,
    'Written security camera setup plan for a bathroom: device choices, setup steps, privacy notes. Delivered by email; refunded if we cannot do the work.',
    'Send: room size/layout, existing devices, phone platform, budget range, and must-haves. You receive a written security camera setup plan for your bathroom with device picks and step-by-step setup.');
