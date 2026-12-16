<?php
require __DIR__ . '/../agent-lib.php';
// FX rate CAD/CHF (ECB reference) — live public data, attributed. Fetch failure = 502, no charge.
fl_serve('market-fx-cad-chf', 50, 'Latest ECB reference exchange rate CAD to CHF via Frankfurter public API, clean JSON for agents. No charge if source unavailable.', function () {
    $raw = fl_fetch_text('https://api.frankfurter.dev/v1/latest?from=CAD&to=CHF');
    if ($raw === null) return null;
    $body = (strpos(ltrim($raw), '<') === 0) ? fl_strip_html($raw) : $raw;
    return "# FX rate CAD/CHF (ECB reference)\nSource: Frankfurter / ECB reference rates (public data), fetched "
        . gmdate('Y-m-d H:i') . " UTC via Fine Line Labs.\n\n"
        . substr(trim($body), 0, 30000);
});
