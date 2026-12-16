<?php
// Shared library for agent mini-purchase guide endpoints.
// Dave Cote dba Dave Cote Technologies — sell-only, money flows INTO Stripe.
//
// Flow: unpaid request -> HTTP 402 + JSON challenge (price, profile).
// Paid retry: agent sends header  X-Shared-Payment-Token: <granted SPT>
// We create+confirm a PaymentIntent with that token (Stripe preview API
// 2026-09-30.preview, per docs.stripe.com/agentic-commerce/concepts/
// shared-payment-tokens), then return the guide as clean text/markdown.
// Human HTML guides stay free; agents pay for clean machine-readable text.
//
// CONFIG: copy agent-config.example.php to agent-config.php IN THIS FOLDER
// (or better, outside webroot and adjust the path below) and fill in:
//   stripe_secret_key  - restricted key, PaymentIntents write only
//   stripe_REPLACE_WITH_PROFILE_ID  - profile_... ID from the Stripe Dashboard
// Keys are entered by the owner on the server only — never in chat/email.
//
// STATUS: built Dec 14, 2026; NOT yet sandbox-tested. Test with Stripe's
// test-SPT helper before relying on live charges (plan Phase 2, step 10).

function agent_config() {
    $path = __DIR__ . '/agent-config.php';
    if (!file_exists($path)) {
        http_response_code(503);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'endpoint_not_configured']);
        exit;
    }
    return require $path;
}

function agent_challenge($cfg, $productId, $amountCents, $description) {
    http_response_code(402);
    header('Content-Type: application/json');
    header('WWW-Authenticate: SharedPaymentToken realm="davecote.com"');
    echo json_encode([
        'error' => 'payment_required',
        'protocol' => 'machine-payments',
        'product' => $productId,
        'description' => $description,
        'amount' => $amountCents,
        'currency' => 'usd',
        'stripe_REPLACE_WITH_PROFILE_ID' => $cfg['stripe_REPLACE_WITH_PROFILE_ID'] ?? null,
        'how_to_pay' => 'Grant a Shared Payment Token to the Stripe profile above for this amount, then retry this URL with header X-Shared-Payment-Token: <token>.',
    ]);
    exit;
}

function agent_charge($cfg, $token, $amountCents, $description) {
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
    $data = json_decode($body, true);
    return [$status, $data];
}

function agent_guide_text($url) {
    $html = @file_get_contents($url);
    if ($html === false) return null;
    $html = preg_replace('#<(script|style)[^>]*>.*?</\1>#is', '', $html);
    $text = html_entity_decode(strip_tags($html), ENT_QUOTES, 'UTF-8');
    $text = preg_replace("/[ \t]+/", ' ', $text);
    $text = preg_replace("/\n\s*\n\s*\n+/", "\n\n", $text);
    return trim($text);
}

// $guides: list of [title, human_free_url]
function agent_serve($productId, $amountCents, $guides) {
    $cfg = agent_config();
    $desc = 'Agent mini-purchase: ' . $productId;

    // Fetch content BEFORE charging so a fetch failure never takes money.
    $parts = [];
    foreach ($guides as $g) {
        $t = agent_guide_text($g[1]);
        if ($t === null || $t === '') {
            http_response_code(502);
            header('Content-Type: application/json');
            echo json_encode(['error' => 'guide_unavailable_no_charge']);
            return;
        }
        $parts[] = "# " . $g[0] . "\nSource (free for humans): " . $g[1] . "\n\n" . $t;
    }

    $token = $_SERVER['HTTP_X_SHARED_PAYMENT_TOKEN'] ?? '';
    if ($token === '') {
        agent_challenge($cfg, $productId, $amountCents, $desc);
    }

    [$status, $data] = agent_charge($cfg, $token, $amountCents, $desc);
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
    echo implode("\n\n---\n\n", $parts) . "\n";
}
