<?php
require __DIR__ . '/../agent-lib.php';
// Crypto 24h stats DOGE-USD — live public data, attributed. Fetch failure = 502, no charge.
fl_serve('market-crypto-doge-24h', 50, '24-hour price statistics for DOGE-USD from Coinbase Exchange public market data, clean JSON for agents. Market data only, not financial advice. No charge if source unavailable.', function () {
    $raw = fl_fetch_text('https://api.exchange.coinbase.com/products/DOGE-USD/stats');
    if ($raw === null) return null;
    $body = (strpos(ltrim($raw), '<') === 0) ? fl_strip_html($raw) : $raw;
    return "# Crypto 24h stats DOGE-USD\nSource: Coinbase Exchange public market data, fetched "
        . gmdate('Y-m-d H:i') . " UTC via Fine Line Labs.\n\n"
        . substr(trim($body), 0, 30000);
});
