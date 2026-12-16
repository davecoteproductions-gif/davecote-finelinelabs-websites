<?php
require __DIR__ . '/../agent-lib.php';
// Smart-home consult — living room pet monitoring setup — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('smart-home-living-room-pet-monitoring', 4900,
    'Written pet monitoring setup plan for a living room: device choices, setup steps, privacy notes. Delivered by email; refunded if we cannot do the work.',
    'Send: room size/layout, existing devices, phone platform, budget range, and must-haves. You receive a written pet monitoring setup plan for your living room with device picks and step-by-step setup.');
