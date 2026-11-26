<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
csrfToken();

$adminPageTitle = 'Posts';
$activeAdmin = 'posts';
$posts = [];
$queryError = null;

if ($conn instanceof PDO) {
    try {
        $posts = $conn->query(
            'SELECT posts.id, posts.title, posts.status, categories.name AS category_name
             FROM posts INNER JOIN categories ON categories.id = posts.category_id
             ORDER BY posts.id DESC'
        )->fetchAll();
    } catch (PDOException $exception) {
        error_log('EDUVIA post list query failed: ' . $exception->getMessage());
        $queryError = 'Posts are temporarily unavailable.';
    }
}

$messages = [
    'deleted' => 'The post was deleted.',
    'not-found' => 'That post was not found or has already been deleted.',
    'invalid' => 'The delete request was invalid. Select a post and try again.',
    'csrf' => 'The delete request expired. Please try again.',
    'method' => 'Posts can only be deleted using the delete form.',
];
$resultCode = isset($_GET['result']) && is_string($_GET['result']) ? $_GET['result'] : '';

require __DIR__ . '/../includes/admin-header.php';
?>
<div class="admin-page-heading">
    <div><h1><?= t('Posts') ?></h1><p><?= t('Write, organize, and manage your learning resources.') ?></p></div>
    <a class="btn btn-primary" href="add-post.php"><i class="bi bi-plus-lg me-2"></i><?= t('Create post') ?></a>
</div>
<?php if (isset($messages[$resultCode])): ?>
    <div class="alert <?= $resultCode === 'deleted' ? 'alert-success' : 'alert-warning' ?>"><?= e(t($messages[$resultCode])) ?></div>
<?php endif; ?>
<?php if (isset($_GET['created'])): ?><div class="alert alert-success"><?= t('Post created successfully.') ?></div><?php endif; ?>
<?php if ($databaseError !== null): ?><div class="alert alert-warning"><?= e(t($databaseError)) ?></div><?php endif; ?>
<?php if ($queryError !== null): ?><div class="alert alert-danger"><?= e(t($queryError)) ?></div><?php endif; ?>
<div class="admin-table-wrap">
    <table class="table admin-table">
        <thead><tr><th><?= t('Title') ?></th><th><?= t('Category') ?></th><th><?= t('Status') ?></th><th><?= t('Actions') ?></th></tr></thead>
        <tbody>
        <?php if (!$posts): ?><tr><td colspan="4"><div class="admin-empty"><i class="bi bi-journals"></i><strong><?= t('No posts yet') ?></strong><?= t('Create your first learning resource.') ?></div></td></tr>
        <?php else: foreach ($posts as $post): ?><tr>
            <td class="table-title"><?= e(t($post['title'])) ?></td>
            <td><?= e(t($post['category_name'])) ?></td>
            <td><span class="status-badge <?= $post['status'] === 'draft' ? 'draft' : '' ?>"><?= t($post['status'] === 'draft' ? 'Draft' : 'Published') ?></span></td>
            <td>
                <form method="post" action="delete-post.php" data-confirm="<?= e(t('Delete this post? This action cannot be undone.')) ?>">
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                    <input type="hidden" name="id" value="<?= (int) $post['id'] ?>">
                    <button class="btn btn-sm btn-outline-danger" type="submit" aria-label="<?= e(t('Delete')) ?> <?= e($post['title']) ?>"><i class="bi bi-trash3 me-sm-1"></i><span class="d-none d-sm-inline"><?= t('Delete') ?></span></button>
                </form>
            </td>
        </tr><?php endforeach; endif; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/../includes/admin-footer.php'; ?>
