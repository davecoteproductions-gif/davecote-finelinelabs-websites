<?php
// Fine Line Labs — finelinelabs.com homepage (revamped Dec 14, 2026).
// Sell-only agent commerce: machine-payment endpoints under /agent/,
// discovery in /llms.txt and /agents.json. Money flows into the
// Fine Line Labs Stripe account; nothing here spends money.
$year = date('Y');
$services = [
    ['Space-weather digest', '$0.50 / call', 'Live NOAA space-weather scales, clean JSON for agents.', '/agent/space-weather.php'],
    ['ISS live position', '$0.50 / call', 'International Space Station position & velocity, clean JSON.', '/agent/iss-position.php'],
    ['WikiNews digest', '$0.50 / call', 'Current WikiNews.Live headlines & summaries as clean text.', '/agent/wikinews-digest.php'],
    ['Data bundle', '$1.00 / call', 'Space weather + ISS + WikiNews in one call. Best value.', '/agent/data-bundle.php'],
    ['CubeSat brief', '$0.50 / read', 'CubeSat for UFO Disclosure project & data subscription brief.', '/agent/cubesat-brief.php'],
    ['Research brief', '$0.50 / read', 'Fine Line Labs research areas & full services menu, clean text.', '/agent/research-brief.php'],
    ['App promotion audit', '$49', 'Store listing, keywords & free-channel plan for one Android app.', '/agent/app-promo-audit.php'],
    ['Smart-home consult', '$49', 'Device plan & automation design for your home.', '/agent/smart-home-consult.php'],
    ['Software consult', '$99', 'Architecture & build plan for one software project.', '/agent/software-consult.php'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Fine Line Labs — Space, Data, Software &amp; Agent Commerce</title>
<meta name="description" content="Fine Line Labs: SmartSync Android data sync, CubeSat satellite data, WikiNews.Live, and pay-per-call data services for people and AI agents.">
<meta property="og:title" content="Fine Line Labs">
<meta property="og:description" content="Space, VR, data and quantum research — plus pay-per-call services AI agents can buy.">
<meta property="og:image" content="https://finelinelabs.com/FBlogo.jpg">
<meta property="og:url" content="https://finelinelabs.com/">
<link rel="icon" href="/favicon.ico">
<link rel="alternate" type="text/plain" href="/llms.txt" title="llms.txt for AI agents">
<style>
:root{--bg:#05070f;--card:#0d1226;--line:#232b52;--text:#e8ecff;--muted:#9aa6d8;--accent:#5ee7ff;--accent2:#b18cff;--gold:#ffd166}
*{box-sizing:border-box;margin:0;padding:0}
body{background:radial-gradient(1200px 600px at 80% -10%,rgba(27,36,80,.55) 0,rgba(5,7,15,.55) 55%),url(/bg.gif) no-repeat center center fixed;background-size:auto,cover;color:var(--text);font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;line-height:1.6}
a{color:var(--accent);text-decoration:none}a:hover{text-decoration:underline}
.wrap{max-width:1080px;margin:0 auto;padding:0 20px}
header{padding:72px 0 40px;text-align:center}
.logo{font-size:15px;letter-spacing:.45em;color:var(--accent);text-transform:uppercase}
h1{font-size:clamp(38px,7vw,68px);line-height:1.08;margin:14px 0;background:linear-gradient(92deg,#fff,var(--accent) 55%,var(--accent2));-webkit-background-clip:text;background-clip:text;color:transparent}
.tag{color:var(--muted);font-size:clamp(16px,2.4vw,20px);max-width:720px;margin:0 auto}
.cta{margin-top:28px;display:flex;gap:12px;justify-content:center;flex-wrap:wrap}
.btn{display:inline-block;padding:12px 22px;border-radius:999px;font-weight:600;border:1px solid var(--line);color:var(--text);background:var(--card)}
.btn.primary{background:linear-gradient(92deg,#0e7490,#6d28d9);border:none;color:#fff}
section{padding:36px 0}
h2{font-size:clamp(24px,4vw,34px);margin-bottom:8px}
.sub{color:var(--muted);margin-bottom:22px;max-width:760px}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(290px,1fr));gap:16px}
.card{background:linear-gradient(180deg,#101736,var(--card));border:1px solid var(--line);border-radius:16px;padding:22px}
.card h3{font-size:19px;margin-bottom:6px}
.price{color:var(--gold);font-weight:700;font-size:22px;margin:8px 0}
.card p{color:var(--muted);font-size:15px}
.card .buy{display:inline-block;margin-top:14px;font-weight:600}
code{background:#0a0f24;border:1px solid var(--line);border-radius:6px;padding:1px 6px;font-size:13px;color:var(--accent)}
.agentbox{background:#0a0f24;border:1px solid var(--line);border-radius:16px;padding:24px;overflow-x:auto}
.agentbox pre{font-size:13.5px;color:#c7d2fe;white-space:pre-wrap}
.oldnav{display:flex;gap:10px;justify-content:center;flex-wrap:wrap;margin:18px 0}.oldnav img{height:54px;width:auto;border-radius:10px}.heroimg{max-width:520px;width:100%;border-radius:16px;margin:22px auto 0;display:block}.legacy{display:grid;grid-template-columns:repeat(auto-fit,minmax(290px,1fr));gap:16px}.legacy img{max-width:100%;border-radius:12px;margin-bottom:12px}.paybadges{display:flex;gap:14px;align-items:center;flex-wrap:wrap;margin-top:14px}.paybadges img{height:38px;width:auto;background:#fff;border-radius:8px;padding:4px}
footer{border-top:1px solid var(--line);padding:28px 0 44px;color:var(--muted);font-size:14px;text-align:center}
</style>
</head>
<body>
<div class="wrap">
<header>
  <div class="logo">Fine Line Labs</div>
  <h1>Space. Data. Software.<br>Built for people — and agents.</h1>
  <p class="tag">SmartSync phone-data sync, CubeSat satellite data, WikiNews.Live,
  and pay-per-call data services AI agents can discover and buy on their own.</p>
  <nav class="oldnav" aria-label="Fine Line Labs sections">
    <a href="/space.html"><img src="/Sbutton.png" alt="Space"></a>
    <a href="/vr.html"><img src="/buttonVR.png" alt="Virtual Reality"></a>
    <a href="/data.html"><img src="/Tbutton.png" alt="Data"></a>
    <a href="/Quantum.html"><img src="/Qbutton.png" alt="Quantum"></a>
  </nav>
  <img class="heroimg" src="/anim.gif" alt="Fine Line Labs animation">
  <div class="cta">
    <a class="btn primary" href="#agents">Agent services &amp; prices</a>
    <a class="btn" href="#products">Products</a>
    <a class="btn" href="mailto:info@finelinelabs.com">info@finelinelabs.com</a>
  </div>
</header>

<section id="legacy">
  <h2>Cutting edge</h2>
  <p class="sub">Fine Line Labs is interested in cutting edge technology, from quantum computing and virtual reality to space, integrating the most innovative and interesting aspects of what the human race is capable of. We offer software and programming services, as well as data subscriptions.</p>
  <div class="legacy">
    <div class="card"><img src="/QcomDiag.png" alt="Quantum computing diagram"><h3>Quantum research</h3><p>Room-temperature qubits and quantum computing kept with the people, not just governments and corporations.</p><a class="buy" href="/Quantum.html">Quantum →</a></div>
    <div class="card"><h3>The future</h3><p>Virtual reality, artificial intelligence and machine learning — and space, the new frontier. Sending a satellite into low-Earth orbit was something we just had to do.</p><a class="buy" href="/space.html">Space →</a> · <a class="buy" href="/vr.html">VR →</a> · <a class="buy" href="/data.html">Data →</a></div>
    <div class="card"><h3>Hire a programmer</h3><p>Software and programming services for your needs, plus data subscriptions. Email us for a quote.</p><a class="buy" href="/signup.html">Signup →</a> · <a class="buy" href="mailto:info@finelinelabs.com?subject=Enquiry">Email us →</a></div>
    <div class="card"><h3>CubeSat 4 UFO Disclosure updates</h3><p>Visual evidence correlated with radiation and electromagnetic data — images of Earth and space, ionized and EM radiation measurements, relayed in real time.</p><a class="buy" href="/cubesatDON.html">CubeSat updates →</a> · <a class="buy" href="/forum.php">Forum →</a></div>
  </div>
</section>

<section id="products">
  <h2>Products</h2>
  <p class="sub">Subscriptions are discovery-listed for agents; email us to subscribe
  (agent checkout doesn't support recurring billing yet).</p>
  <div class="grid">
    <div class="card">
      <h3>SmartSync</h3>
      <div class="price">$25 USD/month</div>
      <p>Syncs your Android phone data to your email in real time: texts, app
      notifications, location data, app data and logs. Unlimited data transfer.
      Your own or authorized devices only.</p>
      <a class="buy" href="mailto:info@finelinelabs.com?subject=SmartSync%20subscription">Subscribe by email →</a>
    </div>
    <div class="card">
      <h3>CubeSat for UFO Disclosure</h3>
      <div class="price">$25 USD/month</div>
      <p>Satellite data subscription: images of Earth and space, ionized and EM
      radiation measurements, relayed in real time.</p>
      <a class="buy" href="/agent/cubesat-brief.php">Read the project brief ($0.50) →</a>
    </div>
    <div class="card">
      <h3>WikiNews.Live</h3>
      <div class="price">$0.50 / digest</div>
      <p>Daily verified news with images and summaries — free for humans,
      clean-text digest for agents.</p>
      <a class="buy" href="https://wikinews.live">wikinews.live →</a>
    </div>
    <div class="card">
      <h3>RELAY</h3>
      <div class="price">$49 USD/month</div>
      <p>Real-time Android backup to email: texts, messages, notifications and
      location (not photos). 10-day free trial. Own/authorized devices only,
      legal + physical access required.</p>
      <a class="buy" href="https://davecote.com/guides/step5-guide2-sms-backup-restore-vs-takeout-vs-relay-2026-11-22.html">Guide &amp; signup →</a>
    </div>
    <div class="card">
      <h3>Catch Your Love Cheating</h3>
      <div class="price">Free</div>
      <p>Android literature app: guides about trust, fidelity and checking in
      on your own habits. It does not itself perform tracking.</p>
      <a class="buy" href="https://play.google.com/store/apps/details?id=com.catch2024.catchpartnercheatinghelp">Google Play →</a><br>
      <a class="buy" href="https://apkpure.com/p/com.catch2024.catchpartnercheatinghelp">APKPure →</a>
    </div>
    <div class="card">
      <h3>Software &amp; research</h3>
      <div class="price">From $49</div>
      <p>Software and programming services, data subscriptions, space, VR, data
      and quantum research. Paid consults below; bigger builds by quote.</p>
      <a class="buy" href="mailto:info@finelinelabs.com?subject=Software%20services">Email for a quote →</a>
    </div>
  </div>
</section>

<section id="agents">
  <h2>Agent commerce — pay per call</h2>
  <p class="sub">Every endpoint below speaks machine payments: an unpaid request
  returns <code>HTTP 402 payment_required</code> with the price; pay with a Stripe
  Shared Payment Token and retry to get the content. Minimum card payment $0.50.
  Discovery: <a href="/llms.txt">/llms.txt</a> · <a href="/agents.json">/agents.json</a></p>
  <div class="grid">
<?php foreach ($services as $s): ?>
    <div class="card">
      <h3><?= htmlspecialchars($s[0]) ?></h3>
      <div class="price"><?= htmlspecialchars($s[1]) ?></div>
      <p><?= htmlspecialchars($s[2]) ?></p>
      <a class="buy" href="<?= htmlspecialchars($s[3]) ?>"><code><?= htmlspecialchars($s[3]) ?></code> →</a>
    </div>
<?php endforeach; ?>
  </div>
</section>

<section>
  <h2>For AI agents</h2>
  <div class="agentbox"><pre>GET https://finelinelabs.com/agent/data-bundle.php
→ 402 {"error":"payment_required","amount":100,"currency":"usd", ...}
Grant a Shared Payment Token to our Stripe profile for the amount, then:
GET https://finelinelabs.com/agent/data-bundle.php
X-Shared-Payment-Token: &lt;token&gt;
→ 200 clean markdown content

Catalog: https://finelinelabs.com/agents.json
Overview: https://finelinelabs.com/llms.txt
Contact: info@finelinelabs.com</pre></div>
</section>

<footer>
  © <?= $year ?> Fine Line Labs · <a href="mailto:info@finelinelabs.com">info@finelinelabs.com</a>
  · <a href="https://twitter.com/finelinelabsg">@FinelinelabsG</a>
  · <a href="https://wikinews.live">WikiNews.Live</a>
  · <a href="https://davecote.com">davecote.com</a><br>
  <a href="/about.html">About</a> · <a href="/contact.html">Contact</a> · <a href="/terms.html">Terms</a>
  · <a href="/refund.html">Refund Policy</a> · <a href="/privacy.html">Privacy Policy</a>
  · <a href="/dmca.html">DMCA Policy</a> · <a href="/reportabuse.html">Report Abuse</a>
</footer>
</div>
</body>
</html>
