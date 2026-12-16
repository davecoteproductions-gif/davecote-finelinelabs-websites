<?php
require __DIR__ . '/../agent-lib.php';
// Api Docs Draft (per document) — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('document-api-docs-draft', 1900,
    'Api Docs Draft for one document you supply, delivered by email. Refunded if we cannot do the work.',
    'Send: the document/text and target format/audience. You receive the completed api docs draft by email.');
