<?php
require __DIR__ . '/../includes/functions.php';
require_post();

$in    = json_input();
$name  = clean($in['name'] ?? '', 60);
$email = clean($in['email'] ?? '', 120);
$msg   = clean($in['message'] ?? '', 1000);
if ($name === '' || $msg === '') json_out(['ok' => false, 'error' => t('api.fill_message')], 422);
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) json_out(['ok' => false, 'error' => t('api.email_bad')], 422);

$list = append_item(MESSAGES_FILE, ['name' => $name, 'email' => $email, 'message' => $msg, 'date' => date('c')]);
if ($list === null) json_out(['ok' => false, 'error' => t('api.msg_fail')], 500);

json_out(['ok' => true]);
