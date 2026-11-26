<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Learning resource';
$post = null;
$requestedId = validId($_GET['id'] ?? null);
$invalidId = $requestedId === null;
$queryError = false;

if (!$invalidId && $conn instanceof PDO) {
    try {
        $stmt = $conn->prepare(
            "SELECT posts.id, posts.title, posts.content, categories.name AS category_name
             FROM posts
             INNER JOIN categories ON categories.id = posts.category_id
             WHERE posts.id = :id AND posts.status = 'published'
             LIMIT 1"
        );
        $stmt->execute([':id' => $requestedId]);
        $post = $stmt->fetch();
        if ($post) {
            $post = localizePost($post);
            $pageTitle = $post['title'];
        }
    } catch (PDOException $exception) {
        error_log('EDUVIA post query failed: ' . $exception->getMessage());
        $queryError = true;
    }
}

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<main class="article-page">
    <div class="container">
        <a class="back-link" href="index.php#latest"><i class="bi bi-arrow-left"></i> <?= t('Back to learning resources') ?></a>
        <?php if ($databaseError !== null): ?>
            <div class="article-message"><i class="bi bi-database-exclamation"></i><h1><?= t('Library connection needed') ?></h1><p><?= e(t($databaseError)) ?></p></div>
        <?php elseif ($queryError): ?>
            <div class="article-message"><i class="bi bi-exclamation-circle"></i><h1><?= t('We couldn\'t load this resource.') ?></h1><p><?= t('Please try again shortly.') ?></p></div>
        <?php elseif ($invalidId || !$post): ?>
            <div class="article-message"><i class="bi bi-journal-x"></i><h1><?= t('Article not found.') ?></h1><p><?= t('This link may be incorrect, or the article may no longer be published. You can browse the other available resources instead.') ?></p><a class="btn btn-primary" href="index.php#latest"><?= t('Browse articles') ?></a></div>
        <?php else: ?>
            <article class="article-content">
                <div class="article-cover"><i class="bi bi-book-half"></i></div>
                <span class="category-pill"><?= e($post['category_name']) ?></span>
                <h1><?= e($post['title']) ?></h1>
                <div class="article-meta"><i class="bi bi-mortarboard"></i> <?= t('An EDUVIA learning resource') ?></div>
                <div class="article-prose"><?= nl2br(e($post['content'])) ?></div>
                <div class="article-end"><i class="bi bi-stars"></i> <?= t('Keep learning. Keep wondering.') ?></div>
            </article>
        <?php endif; ?>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
