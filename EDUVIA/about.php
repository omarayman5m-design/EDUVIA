<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'About EDUVIA';
$activePage = 'about';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<main>
    <section class="about-hero">
        <div class="container">
            <span class="eyebrow"><i class="bi bi-compass"></i> <?= t('About the project') ?></span>
            <h1><?= t('A small place for ') ?><span><?= t('useful learning.') ?></span></h1>
            <p><?= t('EDUVIA collects short educational articles in one simple library. It is built for students who want clear explanations and practical ideas without having to search several places.') ?></p>
        </div>
    </section>
    <section class="section-space">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <span class="section-kicker"><?= t('OUR PURPOSE') ?></span>
                    <h2 class="about-heading"><?= t('Keep learning material clear and easy to reach.') ?></h2>
                    <p class="about-copy"><?= t('The site is organized around a few straightforward categories. Articles are kept short enough to fit into a study break, while still giving enough detail to understand the topic.') ?></p>
                    <p class="about-copy"><?= t('Administrators can add categories and articles, publish or save drafts, and remove outdated resources. Visitors only see published articles.') ?></p>
                </div>
                <div class="col-lg-6">
                    <div class="about-values">
                        <article><span><i class="bi bi-lightbulb"></i></span><div><h3><?= t('Stay curious') ?></h3><p><?= t('Good learning starts with asking better questions.') ?></p></div></article>
                        <article><span><i class="bi bi-signpost-split"></i></span><div><h3><?= t('Find your path') ?></h3><p><?= t('Explore ideas in a way that fits your own journey.') ?></p></div></article>
                        <article><span><i class="bi bi-people"></i></span><div><h3><?= t('Grow together') ?></h3><p><?= t('Knowledge is more powerful when it is shared.') ?></p></div></article>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="closing-banner">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-4">
            <div><span class="section-kicker"><?= t('YOUR NEXT STEP') ?></span><h2><?= t('There is always more to discover.') ?></h2><p><?= t('Pick a subject and let curiosity lead.') ?></p></div>
            <a class="btn btn-light btn-lg" href="index.php#latest"><?= t('Browse resources') ?> <i class="bi bi-arrow-right ms-2"></i></a>
        </div>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
