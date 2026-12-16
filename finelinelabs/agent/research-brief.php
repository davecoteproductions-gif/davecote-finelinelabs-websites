<?php
require __DIR__ . '/agent-lib.php';
// Paid clean-text brief: Fine Line Labs research areas + services menu.
fl_serve('research-brief', 50, 'Fine Line Labs research and services brief (clean text)', function () {
    return "# Fine Line Labs — research & services brief\n\n"
        . "Fine Line Labs works across space, VR, data and quantum research, "
        . "and builds Android software (SmartSync, RELAY, Catch Your Love "
        . "Cheating) and news infrastructure (WikiNews.Live).\n\n"
        . "## Buy per call (machine payments, HTTP 402)\n"
        . "- Space-weather digest \$0.50 — /agent/space-weather.php\n"
        . "- ISS live position \$0.50 — /agent/iss-position.php\n"
        . "- WikiNews digest \$0.50 — /agent/wikinews-digest.php\n"
        . "- Data bundle (all three) \$1.00 — /agent/data-bundle.php\n"
        . "- CubeSat brief \$0.50 — /agent/cubesat-brief.php\n\n"
        . "## Subscriptions (discovery-only, email to subscribe)\n"
        . "- SmartSync Android data sync to email: \$25 USD/month\n"
        . "- CubeSat satellite data: \$25 USD/month\n\n"
        . "## Services (paid intake, delivered by email)\n"
        . "- App promotion audit \$49 — /agent/app-promo-audit.php\n"
        . "- Smart-home automation consult \$49 — /agent/smart-home-consult.php\n"
        . "- Software/programming consult \$99 — /agent/software-consult.php\n\n"
        . "Contact: info@finelinelabs.com · https://finelinelabs.com/llms.txt\n";
});
