<?php
require __DIR__ . '/../agent-lib.php';
// Smart-home consult — living room energy-saving automation — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('smart-home-living-room-energy-saving', 4900,
    'Written energy-saving automation plan for a living room: device choices, setup steps, privacy notes. Delivered by email; refunded if we cannot do the work.',
    'Send: room size/layout, existing devices, phone platform, budget range, and must-haves. You receive a written energy-saving automation plan for your living room with device picks and step-by-step setup.');
