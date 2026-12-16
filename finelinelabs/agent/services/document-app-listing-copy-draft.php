<?php
require __DIR__ . '/../agent-lib.php';
// App Listing Copy Draft (per document) — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('document-app-listing-copy-draft', 1900,
    'App Listing Copy Draft for one document you supply, delivered by email. Refunded if we cannot do the work.',
    'Send: the document/text and target format/audience. You receive the completed app listing copy draft by email.');
