<?php
require __DIR__ . '/../agent-lib.php';
// Document Translation En Es (per document) — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('document-document-translation-en-es', 1900,
    'Document Translation En Es for one document you supply, delivered by email. Refunded if we cannot do the work.',
    'Send: the document/text and target format/audience. You receive the completed document translation en es by email.');
