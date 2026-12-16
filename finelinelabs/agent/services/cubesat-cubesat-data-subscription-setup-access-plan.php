<?php
require __DIR__ . '/../agent-lib.php';
// Cubesat Data Subscription Setup — access plan — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('cubesat-cubesat-data-subscription-setup-access-plan', 4900,
    'Written access plan: cubesat data subscription setup, covering the CubeSat for UFO Disclosure project and public satellite data sources. Delivered by email; refunded if we cannot do the work.',
    'Send: what data or outcome you need and your timeline. You receive a written access plan for cubesat data subscription setup with next steps for data access.');
