<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Learn with clarity';
$activePage = 'home';
$posts = [];
$queryError = null;

if ($conn instanceof PDO) {
    try {
        $stmt = $conn->query(
            "SELECT posts.id, posts.title, posts.content, categories.name AS category_name
             FROM posts
             INNER JOIN categories ON categories.id = posts.category_id
             WHERE posts.status = 'published'
             ORDER BY posts.id DESC
             LIMIT 6"
        );
        $posts = array_map('localizePost', $stmt->fetchAll(PDO::FETCH_ASSOC));
    } catch (PDOException $exception) {
        error_log('EDUVIA homepage query failed: ' . $exception->getMessage());
        $queryError = t('Learning resources are temporarily unavailable. Please try again shortly.');
    }
}

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<main>
    <section class="hero-section">
        <div class="container hero-inner">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <span class="eyebrow"><i class="bi bi-stars"></i> <?= t('Useful learning, without the noise') ?></span>
                    <h1><?= t('Find something useful to ') ?><span><?= t('learn today.') ?></span></h1>
                    <p class="hero-copy"><?= t('Browse clear articles on studying, science, and well-being, written to help you understand a topic and put it to work.') ?></p>
                    <div class="d-flex flex-wrap gap-3">
                        <a class="btn btn-primary btn-lg" href="#latest"><?= t('Browse learning resources') ?> <i class="bi bi-arrow-right ms-2"></i></a>
                        <a class="btn btn-outline-light btn-lg hero-secondary" href="about.php"><?= t('About the project') ?></a>
                    </div>
                    <div class="hero-note"><i class="bi bi-book-half"></i> <?= t('A growing library for lifelong learners') ?></div>
                </div>
                <div class="col-lg-5">
                    <div class="hero-art" aria-hidden="true">
                        <div class="art-orbit orbit-one"></div>
                        <div class="art-orbit orbit-two"></div>
                        <div class="book-card">
                            <span class="book-icon"><i class="bi bi-lightbulb"></i></span>
                            <span class="book-label"><?= t('A little learning,') ?><br><?= t('every day.') ?></span>
                            <span class="book-lines"></span>
                        </div>
                        <span class="floating-icon float-book"><i class="bi bi-journal-richtext"></i></span>
                        <span class="floating-icon float-star"><i class="bi bi-stars"></i></span>
                        <span class="floating-icon float-pencil"><i class="bi bi-pencil"></i></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-space" id="latest">
        <div class="container">
            <div class="section-heading d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3">
                <div>
                    <span class="section-kicker"><?= t('LATEST ARTICLES') ?></span>
                    <h2><?= t('Recently added ') ?><span><?= t('resources.') ?></span></h2>
                    <p><?= t('Practical notes and short guides you can read in one sitting.') ?></p>
                </div>
                <span class="resource-count"><i class="bi bi-journal-bookmark"></i> <?= t('Fresh learning, just for you') ?></span>
            </div>

            <?php if ($databaseError !== null): ?>
                <div class="alert alert-warning"><i class="bi bi-database-exclamation me-2"></i><?= e($databaseError) ?></div>
            <?php elseif ($queryError !== null): ?>
                <div class="alert alert-warning"><?= e($queryError) ?></div>
            <?php elseif (!$posts): ?>
                <div class="empty-state">
                    <i class="bi bi-journal-plus"></i>
                    <h3><?= t('Your next favorite read is on its way.') ?></h3>
                    <p><?= t('There are no published resources yet. Check back soon.') ?></p>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($posts as $index => $post): ?>
                        <div class="col-md-6 col-lg-4">
                            <article class="resource-card h-100">
                                <div class="resource-art resource-art-<?= ($index % 3) + 1 ?>">
                                    <span class="resource-art-icon"><i class="bi <?= ['bi-journal-richtext', 'bi-lightbulb', 'bi-compass'][($index % 3)] ?>"></i></span>
                                    <span class="resource-art-mark"><?= sprintf('%02d', $index + 1) ?></span>
                                </div>
                                <div class="resource-body">
                                    <span class="category-pill"><?= e(t($post['category_name'])) ?></span>
                                    <h3><?= e($post['title']) ?></h3>
                                    <p><?= e(excerpt($post['content'], 145)) ?></p>
                                    <a class="read-link" href="post.php?id=<?= (int) $post['id'] ?>"><?= t('Read the article') ?> <i class="bi bi-arrow-up-right"></i></a>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="closing-banner">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-4">
            <div>
                <span class="section-kicker"><?= t('STAY CURIOUS') ?></span>
                <h2><?= t('Make room for a new idea.') ?></h2>
                <p><?= t('Every great journey starts with a question.') ?></p>
            </div>
            <a class="btn btn-light btn-lg" href="#latest"><?= t('Explore the library') ?> <i class="bi bi-arrow-right ms-2"></i></a>
        </div>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
