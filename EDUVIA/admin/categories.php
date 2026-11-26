<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$adminPageTitle = 'Categories';
$activeAdmin = 'categories';
$categories = [];
$queryError = null;

if ($conn instanceof PDO) {
    try {
        $categories = $conn->query('SELECT id, name FROM categories ORDER BY name ASC')->fetchAll();
    } catch (PDOException $exception) {
        error_log('EDUVIA category list query failed: ' . $exception->getMessage());
        $queryError = 'Categories are temporarily unavailable.';
    }
}

require __DIR__ . '/../includes/admin-header.php';
?>
<div class="admin-page-heading">
    <div><h1><?= t('Categories') ?></h1><p><?= t('Keep learning resources organized and easy to explore.') ?></p></div>
    <a class="btn btn-primary" href="add-category.php"><i class="bi bi-plus-lg me-2"></i><?= t('Add category') ?></a>
</div>
<?php if (isset($_GET['created'])): ?><div class="alert alert-success"><?= t('Category created successfully.') ?></div><?php endif; ?>
<?php if ($databaseError !== null): ?><div class="alert alert-warning"><?= e(t($databaseError)) ?></div><?php endif; ?>
<?php if ($queryError !== null): ?><div class="alert alert-danger"><?= e(t($queryError)) ?></div><?php endif; ?>
<div class="admin-table-wrap">
    <table class="table admin-table">
        <thead><tr><th><?= t('Category ID') ?></th><th><?= t('Category name') ?></th></tr></thead>
        <tbody>
        <?php if (!$categories): ?><tr><td colspan="2"><div class="admin-empty"><i class="bi bi-collection"></i><strong><?= t('No categories yet') ?></strong><?= t('Add a category before publishing a post.') ?></div></td></tr>
        <?php else: foreach ($categories as $category): ?><tr><td><?= (int) $category['id'] ?></td><td class="table-title"><?= e(t($category['name'])) ?></td></tr><?php endforeach; endif; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/../includes/admin-footer.php'; ?>
