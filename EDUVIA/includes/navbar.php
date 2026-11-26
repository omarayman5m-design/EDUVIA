<nav class="navbar navbar-expand-lg site-navbar">
    <div class="container">
        <a class="navbar-brand brand-lockup" href="index.php" aria-label="<?= e(t('EDUVIA home')) ?>">
            <span class="brand-mark"><i class="bi bi-book-half"></i></span>
            <span>edu<span class="brand-highlight">via</span><small><?= t('LEARN WITH CLARITY') ?></small></span>
        </a>
        <div class="collapse navbar-collapse" id="mainNavigation">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link <?= ($activePage ?? '') === 'home' ? 'active' : '' ?>" href="index.php"><?= t('Home') ?></a></li>
                <li class="nav-item"><a class="nav-link <?= ($activePage ?? '') === 'about' ? 'active' : '' ?>" href="about.php"><?= t('About') ?></a></li>
                <li class="nav-item ms-lg-2"><a class="btn btn-primary nav-cta" href="index.php#latest"><?= t('Explore resources') ?> <i class="bi bi-arrow-up-right ms-1"></i></a></li>
            </ul>
        </div>
        <div class="navbar-actions">
            <div class="language-switch" role="group" aria-label="<?= e(t('Language')) ?>">
                <a href="<?= e(languageUrl('en')) ?>" lang="en" aria-pressed="<?= !isArabic() ? 'true' : 'false' ?>" class="<?= !isArabic() ? 'active' : '' ?>">EN</a>
                <a href="<?= e(languageUrl('ar')) ?>" lang="ar" aria-pressed="<?= isArabic() ? 'true' : 'false' ?>" class="<?= isArabic() ? 'active' : '' ?>">عربي</a>
            </div>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation" aria-controls="mainNavigation" aria-expanded="false" aria-label="<?= e(t('Toggle navigation')) ?>">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>
    </div>
</nav>
