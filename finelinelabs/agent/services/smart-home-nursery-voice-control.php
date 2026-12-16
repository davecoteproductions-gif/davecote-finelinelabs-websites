<?php
require __DIR__ . '/../agent-lib.php';
// Smart-home consult — nursery voice-control setup — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('smart-home-nursery-voice-control', 4900,
    'Written voice-control setup plan for a nursery: device choices, setup steps, privacy notes. Delivered by email; refunded if we cannot do the work.',
    'Send: room size/layout, existing devices, phone platform, budget range, and must-haves. You receive a written voice-control setup plan for your nursery with device picks and step-by-step setup.');
