<?php
require __DIR__ . '/../includes/functions.php';
require_post();

$in   = json_input();
$name = clean($in['name'] ?? '', 40);
$text = clean($in['text'] ?? '', 300);
if ($name === '' || $text === '') json_out(['ok' => false, 'error' => t('api.fill_comment')], 422);

$now  = date('c');
$list = append_item(COMMENTS_FILE, ['name' => $name, 'text' => $text, 'date' => $now]);
if ($list === null) json_out(['ok' => false, 'error' => t('api.comment_fail')], 500);

json_out(['ok' => true, 'total' => count($list), 'comment' => ['name' => $name, 'text' => $text, 'date' => fmt_date($now)]]);
