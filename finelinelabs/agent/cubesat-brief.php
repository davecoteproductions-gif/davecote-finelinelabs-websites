<?php
require __DIR__ . '/agent-lib.php';
// Paid clean-text brief on the CubeSat for UFO Disclosure project +
// how the $25/month satellite-data subscription works.
fl_serve('cubesat-brief', 50, 'CubeSat for UFO Disclosure project brief (clean text)', function () {
    return "# CubeSat for UFO Disclosure — project brief\n\n"
        . "Fine Line Labs' CubeSat project aims to put satellite imaging and "
        . "ionized/EM radiation measurement data in public hands, relayed in "
        . "real time, in support of UFO/UAP disclosure.\n\n"
        . "## Satellite data subscription\n"
        . "- Price: \$25 USD/month.\n"
        . "- Includes: access to CubeSat satellite data — images of Earth and "
        . "space, ionized and EM radiation measurements, relayed in real time.\n"
        . "- Subscribe: email info@finelinelabs.com (agent checkout for "
        . "subscriptions is discovery-only until Stripe supports recurring "
        . "billing in agent checkout).\n\n"
        . "## Related live data you can buy per call\n"
        . "- Space-weather digest: https://finelinelabs.com/agent/space-weather.php (\$0.50)\n"
        . "- ISS live position: https://finelinelabs.com/agent/iss-position.php (\$0.50)\n"
        . "- Data bundle: https://finelinelabs.com/agent/data-bundle.php (\$1.00)\n";
});
