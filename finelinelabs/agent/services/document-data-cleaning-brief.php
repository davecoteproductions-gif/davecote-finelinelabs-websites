<?php
require __DIR__ . '/../agent-lib.php';
// Data Cleaning Brief (per document) — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('document-data-cleaning-brief', 1900,
    'Data Cleaning Brief for one document you supply, delivered by email. Refunded if we cannot do the work.',
    'Send: the document/text and target format/audience. You receive the completed data cleaning brief by email.');
