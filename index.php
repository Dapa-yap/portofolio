<?php
require __DIR__ . '/includes/functions.php';
$lang     = current_lang(); // harus dipanggil sebelum ada output (menyimpan cookie)
$data     = require __DIR__ . '/config/data.php';
$comments = read_list(COMMENTS_FILE);
$ctx      = compact('data', 'comments');
$i18n     = [
    'fillComment' => t('js.fill_comment'),
    'commentSent' => t('js.comment_sent'),
    'fillMessage' => t('js.fill_message'),
    'msgSent'     => t('js.msg_sent'),
    'error'       => t('js.error'),
];
?>
<!DOCTYPE html>
<html lang="<?= e($lang) ?>">
<head>
<meta charset="utf-8">
<title><?= e(tr($data['site']['title'])) ?></title>
<meta name="description" content="<?= e(tr($data['site']['description'])) ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<link rel="icon" type="image/svg+xml" href="<?= asset('img/favicon.svg') ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Instrument+Serif&display=swap">
<link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body>
<?php foreach (['nav', 'home', 'about', 'portfolio', 'contact'] as $section) partial($section, $ctx); ?>
<script>const I18N = <?= json_encode($i18n, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;</script>
<script src="<?= asset('js/script.js') ?>"></script>
</body>
</html>
