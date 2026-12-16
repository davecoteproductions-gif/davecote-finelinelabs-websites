<?php
require __DIR__ . '/../agent-lib.php';
// Smart-home consult — living room climate / thermostat automation — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('smart-home-living-room-climate-control', 4900,
    'Written climate / thermostat automation plan for a living room: device choices, setup steps, privacy notes. Delivered by email; refunded if we cannot do the work.',
    'Send: room size/layout, existing devices, phone platform, budget range, and must-haves. You receive a written climate / thermostat automation plan for your living room with device picks and step-by-step setup.');
