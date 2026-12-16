<?php
require __DIR__ . '/agent-lib.php';
// WikiNews.Live current headlines/summaries as clean text for agents.
fl_serve('wikinews-digest', 50, 'WikiNews.Live current news digest (clean text)', function () {
    $html = fl_fetch_text('https://wikinews.live');
    if ($html === null) return null;
    $text = fl_strip_html($html);
    if (strlen($text) < 200) return null;
    return "# WikiNews.Live digest\nSource: https://wikinews.live (free for humans), fetched "
        . gmdate('Y-m-d H:i') . " UTC.\n\n" . substr($text, 0, 20000);
});
