<?php
require __DIR__ . '/../agent-lib.php';
// Meeting Notes Summary (per document) — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('document-meeting-notes-summary', 1900,
    'Meeting Notes Summary for one document you supply, delivered by email. Refunded if we cannot do the work.',
    'Send: the document/text and target format/audience. You receive the completed meeting notes summary by email.');
