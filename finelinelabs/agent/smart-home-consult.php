<?php
require __DIR__ . '/agent-lib.php';
fl_serve_service('smart-home-consult', 4900,
    'Smart-home automation consult: device plan and automation design',
    "Send: home size, current devices/platforms, and the automations you want. "
    . "You receive a written device/automation plan with setup steps.");
