<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$adminPageTitle = 'Dashboard';
$activeAdmin = 'dashboard';
$postCount = 0;
$categoryCount = 0;
$latestPosts = [];
$queryError = null;

if ($conn instanceof PDO) {
    try {
        $postCount = (int) $conn->query('SELECT COUNT(*) FROM posts')->fetchColumn();
        $categoryCount = (int) $conn->query('SELECT COUNT(*) FROM categories')->fetchColumn();
        $latestPosts = $conn->query(
            'SELECT posts.id, posts.title, posts.status, categories.name AS category_name
             FROM posts INNER JOIN categories ON categories.id = posts.category_id
             ORDER BY posts.id DESC LIMIT 5'
        )->fetchAll();
    } catch (PDOException $exception) {
        error_log('EDUVIA admin dashboard query failed: ' . $exception->getMessage());
        $queryError = 'Dashboard information is temporarily unavailable.';
    }
}

require __DIR__ . '/../includes/admin-header.php';
?>
<div class="admin-page-heading">
    <div><h1><?= t('Dashboard overview') ?></h1><p><?= t('Welcome back. Here\'s what\'s happening in your learning library.') ?></p></div>
    <a class="btn btn-primary" href="add-post.php"><i class="bi bi-plus-lg me-2"></i><?= t('New post') ?></a>
</div>
<?php if ($databaseError !== null): ?><div class="alert alert-warning"><?= e(t($databaseError)) ?></div><?php endif; ?>
<?php if ($queryError !== null): ?><div class="alert alert-danger"><?= e(t($queryError)) ?></div><?php endif; ?>
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-4"><div class="admin-card stat-card"><div><div class="stat-label"><?= t('Total posts') ?></div><div class="stat-value"><?= $postCount ?></div></div><span class="stat-icon"><i class="bi bi-journals"></i></span></div></div>
    <div class="col-sm-6 col-xl-4"><div class="admin-card stat-card"><div><div class="stat-label"><?= t('Total categories') ?></div><div class="stat-value"><?= $categoryCount ?></div></div><span class="stat-icon"><i class="bi bi-collection"></i></span></div></div>
</div>
<div class="row g-4">
    <div class="col-lg-7">
        <section class="admin-card">
            <div class="admin-section-title"><h2><?= t('Recent posts') ?></h2><a class="read-link" href="posts.php"><?= t('View all') ?> <i class="bi bi-arrow-right"></i></a></div>
            <?php if ($databaseError !== null): ?>
                <div class="admin-empty"><i class="bi bi-database-exclamation"></i><strong><?= t('Connect your database') ?></strong><?= t('Start MySQL and import database.sql.') ?></div>
            <?php elseif (!$latestPosts): ?>
                <div class="admin-empty"><i class="bi bi-journal-plus"></i><strong><?= t('No posts yet') ?></strong><?= t('Create your first learning resource.') ?></div>
            <?php else: ?>
                <div class="admin-table-wrap border-0">
                    <table class="table admin-table">
                        <thead><tr><th><?= t('Title') ?></th><th><?= t('Category') ?></th><th><?= t('Status') ?></th></tr></thead>
                        <tbody><?php foreach ($latestPosts as $post): ?><tr>
                            <td class="table-title"><?= e(t($post['title'])) ?></td>
                            <td><?= e(t($post['category_name'])) ?></td>
                            <td><span class="status-badge <?= $post['status'] === 'draft' ? 'draft' : '' ?>"><?= t($post['status'] === 'draft' ? 'Draft' : 'Published') ?></span></td>
                        </tr><?php endforeach; ?></tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </div>
    <div class="col-lg-5">
        <section class="admin-card">
            <div class="admin-section-title"><h2><?= t('Quick actions') ?></h2></div>
            <div class="d-grid gap-2">
                <a class="quick-link" href="add-post.php"><span class="quick-icon"><i class="bi bi-pencil-square"></i></span><span><strong><?= t('Create a post') ?></strong><small><?= t('Share a new learning resource') ?></small></span><i class="bi bi-arrow-right ms-auto"></i></a>
                <a class="quick-link" href="add-category.php"><span class="quick-icon"><i class="bi bi-folder-plus"></i></span><span><strong><?= t('Add a category') ?></strong><small><?= t('Organize your learning library') ?></small></span><i class="bi bi-arrow-right ms-auto"></i></a>
                <a class="quick-link" href="../index.php#latest"><span class="quick-icon"><i class="bi bi-eye"></i></span><span><strong><?= t('View public website') ?></strong><small><?= t('See published resources') ?></small></span><i class="bi bi-arrow-right ms-auto"></i></a>
            </div>
        </section>
    </div>
</div>
<?php require __DIR__ . '/../includes/admin-footer.php'; ?>
