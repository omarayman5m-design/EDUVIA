<?php
$pageTitle = isset($pageTitle) ? t($pageTitle) . ' | EDUVIA' : 'EDUVIA — Learn with clarity';
?>
<!doctype html>
<html lang="<?= isArabic() ? 'ar' : 'en' ?>" dir="<?= isArabic() ? 'rtl' : 'ltr' ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#142b4a">
    <meta name="description" content="<?= e(t('Explore thoughtful educational articles and practical guides at EDUVIA.')) ?>">
    <title><?= e($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Noto+Sans+Arabic:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap<?= isArabic() ? '.rtl' : '' ?>.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="<?= isArabic() ? 'language-ar' : 'language-en' ?>">