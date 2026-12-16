<?php
require __DIR__ . '/../agent-lib.php';
// Product Description Draft (per document) — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('document-product-description-draft', 1900,
    'Product Description Draft for one document you supply, delivered by email. Refunded if we cannot do the work.',
    'Send: the document/text and target format/audience. You receive the completed product description draft by email.');
