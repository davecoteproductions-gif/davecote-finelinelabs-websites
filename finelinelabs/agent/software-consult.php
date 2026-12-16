<?php
require __DIR__ . '/agent-lib.php';
fl_serve_service('software-consult', 9900,
    'Software/programming consult: architecture and build plan for one project',
    "Send: project goal, platform, constraints and deadline. You receive a written "
    . "architecture/build plan and a quote if you want Fine Line Labs to build it.");
