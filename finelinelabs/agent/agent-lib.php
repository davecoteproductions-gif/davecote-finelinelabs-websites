<?php
// Fine Line Labs — agent mini-purchase endpoints (sell-only).
// Money flows INTO the Fine Line Labs Stripe account (info@finelinelabs.com).
// Nothing here buys anything or spends money.
//
// Flow: unpaid request -> HTTP 402 + JSON payment_required challenge.
// Paid retry: header X-Shared-Payment-Token: <granted SPT>.
// Content is fetched BEFORE charging, so a fetch failure never takes money.
// Optional header X-Agent-Contact: <email> for service-order intake.
//
// CONFIG: copy agent-config.example.php to agent-config.php in this folder
// on the server and fill in the Fine Line Labs Stripe restricted key
// (PaymentIntents write only) + profile_... ID. Keys entered on server
// only — never in chat/email. Until configured, endpoints still return
// the 402 challenge (discovery), but cannot accept payment yet.
//
// STATUS: built Dec 14, 2026; NOT sandbox-tested. Test with Stripe's
// test-SPT helper before relying on live charges.

function fl_config() {
    $path = __DIR__ . '/agent-config.php';
    if (!file_exists($path)) return null;
    return require $path;
}

function fl_challenge($cfg, $productId, $amountCents, $description) {
    http_response_code(402);
    header('Content-Type: application/json');
    header('WWW-Authenticate: SharedPaymentToken realm="finelinelabs.com"');
    echo json_encode([
        'error' => 'payment_required',
        'protocol' => 'machine-payments',
        'product' => $productId,
        'description' => $description,
        'amount' => $amountCents,
        'amount_usd' => $amountCents / 100,
        'currency' => 'usd',
        'seller' => 'Fine Line Labs',
        'contact' => 'info@finelinelabs.com',
        'stripe_REPLACE_WITH_PROFILE_ID' => $cfg['stripe_REPLACE_WITH_PROFILE_ID'] ?? null,
        'payment_status' => $cfg ? 'live' : 'setup_pending',
        'how_to_pay' => 'Grant a Shared Payment Token to the Stripe profile above for this amount, then retry this URL with header X-Shared-Payment-Token: <token>. For service orders also send X-Agent-Contact: <email>.',
    ], JSON_PRETTY_PRINT);
    exit;
}

function fl_charge($cfg, $token, $amountCents, $description) {
    $ch = curl_init('https://api.stripe.com/v1/payment_intents');
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_USERPWD => $cfg['stripe_secret_key'] . ':',
        CURLOPT_HTTPHEADER => ['Stripe-Version: 2026-09-30.preview'],
        CURLOPT_POSTFIELDS => http_build_query([
            'amount' => $amountCents,
            'currency' => 'usd',
            'confirm' => 'true',
            'description' => $description,
            'payment_method_data' => ['shared_payment_granted_token' => $token],
        ]),
    ]);
    $body = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    curl_close($ch);
    return [$status, json_decode($body, true)];
}

function fl_fetch_text($url) {
    $ctx = stream_context_create(['http' => ['timeout' => 15, 'user_agent' => 'FineLineLabs-AgentService/1.0']]);
    $raw = @file_get_contents($url, false, $ctx);
    if ($raw === false || trim($raw) === '') return null;
    return $raw;
}

function fl_fetch_json_pretty($url) {
    $raw = fl_fetch_text($url);
    if ($raw === null) return null;
    $data = json_decode($raw, true);
    if ($data === null) return null;
    return json_encode($data, JSON_PRETTY_PRINT);
}

function fl_strip_html($html) {
    $html = preg_replace('#<(script|style)[^>]*>.*?</\1>#is', '', $html);
    $text = html_entity_decode(strip_tags($html), ENT_QUOTES, 'UTF-8');
    $text = preg_replace("/[ \t]+/", ' ', $text);
    $text = preg_replace("/\n\s*\n\s*\n+/", "\n\n", $text);
    return trim($text);
}

// $producer: callable returning content string, or null if unavailable.
function fl_serve($productId, $amountCents, $description, $producer) {
    $cfg = fl_config();
    $content = $producer();
    if ($content === null || trim($content) === '') {
        http_response_code(502);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'content_unavailable_no_charge', 'product' => $productId]);
        return;
    }
    $token = $_SERVER['HTTP_X_SHARED_PAYMENT_TOKEN'] ?? '';
    if ($token === '') fl_challenge($cfg, $productId, $amountCents, $description);
    if (!$cfg) {
        http_response_code(503);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'payment_not_configured_no_charge', 'product' => $productId]);
        return;
    }
    [$status, $data] = fl_charge($cfg, $token, $amountCents, 'Fine Line Labs agent purchase: ' . $productId);
    if ($status >= 300 || ($data['status'] ?? '') !== 'succeeded') {
        http_response_code(402);
        header('Content-Type: application/json');
        echo json_encode([
            'error' => 'payment_failed',
            'stripe_status' => $data['status'] ?? null,
            'stripe_error' => $data['error']['message'] ?? 'unknown',
        ]);
        return;
    }
    header('Content-Type: text/markdown; charset=utf-8');
    header('X-Payment-Intent: ' . ($data['id'] ?? ''));
    echo $content . "\n";
}

// Service orders: paid intake receipt. Work is delivered by email after
// the buyer sends details to info@finelinelabs.com quoting the payment ID.
function fl_serve_service($productId, $amountCents, $description, $intakeInstructions) {
    fl_serve($productId, $amountCents, $description, function () use ($productId, $intakeInstructions) {
        $contact = $_SERVER['HTTP_X_AGENT_CONTACT'] ?? '(not provided)';
        return "# Fine Line Labs — service order received: $productId\n"
            . "Agent contact supplied: $contact\n\n"
            . $intakeInstructions . "\n\n"
            . "Next step: email info@finelinelabs.com with your project details and the "
            . "X-Payment-Intent ID from this response header. Delivery is by email. "
            . "If we cannot do the work, the payment is refunded to the paying agent.";
    });
}
