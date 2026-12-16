<?php
require __DIR__ . '/../agent-lib.php';
// Smart-home consult — living room elder-care check-in setup (with consent) — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('smart-home-living-room-elder-care-monitoring', 4900,
    'Written elder-care check-in setup (with consent) plan for a living room: device choices, setup steps, privacy notes. Delivered by email; refunded if we cannot do the work.',
    'Send: room size/layout, existing devices, phone platform, budget range, and must-haves. You receive a written elder-care check-in setup (with consent) plan for your living room with device picks and step-by-step setup.');
