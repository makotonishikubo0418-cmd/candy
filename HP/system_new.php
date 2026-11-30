<?php

header('Content-Type: text/html; charset=UTF-8');
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store');

$template = __DIR__ . '/source/system_new.html';
if (!is_readable($template)) {
    http_response_code(503);
    exit('料金プレビューを読み込めません。');
}

readfile($template);
