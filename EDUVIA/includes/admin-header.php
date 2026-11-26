<?php
$adminPageTitle = isset($adminPageTitle) ? t($adminPageTitle) : t('EDUVIA Admin');
$documentTitle = $adminPageTitle . ' | ' . t('EDUVIA Admin');
$activeAdmin = $activeAdmin ?? '';
?>
<!doctype html>
<html lang="<?= isArabic() ? 'ar' : 'en' ?>" dir="<?= isArabic() ? 'rtl' : 'ltr' ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#142b4a">
    <title><?= e($documentTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Noto+Sans+Arabic:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap<?= isArabic() ? '.rtl' : '' ?>.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="admin-body <?= isArabic() ? 'language-ar' : 'language-en' ?>">
<div class="admin-shell">
    <aside class="admin-sidebar">
        <div class="admin-brand">
            <a class="brand-lockup" href="index.php"><span class="brand-mark"><i class="bi bi-book-half"></i></span><span>edu<span class="brand-highlight">via</span><small><?= t('ADMINISTRATION') ?></small></span></a>
            <button type="button" class="mobile-menu-button" data-admin-menu aria-expanded="false" aria-label="<?= e(t('Toggle admin menu')) ?>"><i class="bi bi-list"></i></button>
        </div>
        <div class="admin-sidebar-inner" data-admin-sidebar>
            <span class="sidebar-caption"><?= t('Workspace') ?></span>
            <nav class="admin-nav" aria-label="<?= e(t('Admin navigation')) ?>">
                <a class="<?= $activeAdmin === 'dashboard' ? 'active' : '' ?>" href="index.php"><i class="bi bi-grid-1x2"></i> <?= t('Dashboard') ?></a>
                <a class="<?= $activeAdmin === 'posts' ? 'active' : '' ?>" href="posts.php"><i class="bi bi-journals"></i> <?= t('Posts') ?></a>
                <a class="<?= $activeAdmin === 'categories' ? 'active' : '' ?>" href="categories.php"><i class="bi bi-collection"></i> <?= t('Categories') ?></a>
            </nav>
            <span class="sidebar-caption"><?= t('Website') ?></span>
            <nav class="admin-nav" aria-label="<?= e(t('Public website')) ?>">
                <a href="../index.php"><i class="bi bi-box-arrow-up-right"></i> <?= t('View website') ?></a>
            </nav>
            <div class="sidebar-bottom"><a href="../about.php"><i class="bi bi-info-circle me-2"></i><?= t('About EDUVIA') ?></a></div>
        </div>
    </aside>
    <div class="admin-main">
        <header class="admin-topbar">
            <span class="admin-topbar-label"><?= t('Student Learning Hub') ?> <span class="mx-2">/</span> <?= e($adminPageTitle) ?></span>
            <div class="d-flex align-items-center gap-3">
                <div class="language-switch" role="group" aria-label="<?= e(t('Language')) ?>">
                    <a href="<?= e(languageUrl('en')) ?>" lang="en" aria-pressed="<?= !isArabic() ? 'true' : 'false' ?>" class="<?= !isArabic() ? 'active' : '' ?>">EN</a>
                    <a href="<?= e(languageUrl('ar')) ?>" lang="ar" aria-pressed="<?= isArabic() ? 'true' : 'false' ?>" class="<?= isArabic() ? 'active' : '' ?>">عربي</a>
                </div>
                <span class="admin-topbar-user"><span class="admin-avatar"><i class="bi bi-person"></i></span> <?= t('Administrator') ?></span>
            </div>
        </header>
        <main class="admin-content">
