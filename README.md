# Website code — Dave Cote / Fine Line Labs

Sanitized source pack prepared December 16, 2026 for publication on GitHub.
This repository contains website code only. It contains **no API keys,
passwords, tokens, server addresses, or customer data** — see
"Configuration" below.

## What's included

### `finelinelabs/` — finelinelabs.com
- `index.php` — homepage (the December 15, 2026 homepage).
- `space.html`, `vr.html`, `data.html`, `Quantum.html`, `signup.html`,
  `cubesatDON.html`, `about.html`, `contact.html`, `terms.html`,
  `refund.html`, `privacy.html`, `dmca.html`, `reportabuse.html` —
  linked site pages (latest themed versions).
- `llms.txt`, `agents.json` — agent-discovery files for the site root.
- `llms-1000.txt`, `agents-1000.json` — discovery listings for the
  1,000 paid agent endpoints.
- `agent/` — paid agent endpoints (HTTP 402 machine payments):
  shared library (`agent-lib.php`), hand-written endpoints
  (data bundle, ISS position, space weather, WikiNews digest,
  CubeSat/research briefs, app-promo/software/smart-home consults),
  and `agent/services/` with the 1,000 generated service/data endpoints.
- `tools/generate-1000.py` — generator that produces the 1,000
  endpoints plus their catalog/discovery listings.
- `catalog/` — Stripe agentic-commerce catalog feeds
  (`catalog-1000.csv`, `finelinelabs-catalog-v3.csv`).

### `davecote/` — davecote.com
- `relay.html` — RELAY product page.
- `guides/` — the three free human guides (backup texts to email;
  SMS backup/restore vs Takeout vs RELAY; location-history and
  notification backup).
- `llms.txt`, `agents.json` — agent-discovery files for the site root.
- `agent/` — paid agent mini-purchase endpoints for the guides
  (`guide1.php`, `guide2.php`, `guide3.php`, `guides-bundle.php`,
  shared `agent-lib.php`). Humans read the HTML guides free; agents
  pay for clean machine-readable text.
- `catalog/` — agent catalog feed (`relay-catalog-v7.csv`,
  `relay-catalog.json`).
- `robots.txt`, `sitemap.xml`.

Media assets referenced by the pages (images/GIFs) live on the servers
and are not included in this pack.

## Configuration (placeholders only)

Each `agent/` folder contains `agent-config.example.php` with dummy
placeholder values. To deploy:

1. Copy `agent-config.example.php` to `agent-config.php` **on the
   server only** (ideally outside the web root, adjusting the path in
   `agent-lib.php`).
2. Fill in that site's Stripe restricted key (PaymentIntents write
   only) and Stripe profile ID, entered by the owner on the server.
3. Never commit the real `agent-config.php` — it is covered by
   `.gitignore`. Never send keys by email or chat.

The two sites use separate Stripe accounts and separate config files;
do not mix their keys.

## Notes

- Agent endpoints are sell-only: unpaid requests get an HTTP 402
  challenge; content is fetched before charging, so a fetch failure
  never takes money.
- Public contact addresses shown in the pages
  (`info@finelinelabs.com`, `info@davecote.com`) are the published
  site contacts.
- License: see `LICENSE` (placeholder — owner to choose).

## December 16, 2026 update — ZIP-only app downloads

Customer app downloads on https://davecote.com,
https://finelinelabs.com and https://cbtherapy.life changed from
direct .apk files to ZIP files (download the ZIP, extract it, then
install the APK inside). Sanitized placeholders:
`davecote/app-download.html`, `finelinelabs/app-download.html`,
`cbtherapy/app-download.html`. Payment/checkout code (charge.php
and similar) is intentionally excluded from this repository.
