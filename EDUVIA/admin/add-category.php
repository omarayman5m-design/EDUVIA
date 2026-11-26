<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
csrfToken();

$adminPageTitle = 'Add category';
$activeAdmin = 'categories';
$categoryName = '';
$errorMessage = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $categoryName = isset($_POST['category_name']) && is_string($_POST['category_name'])
        ? trim($_POST['category_name'])
        : '';

    if (!verifyCsrfToken()) {
        $errorMessage = 'Your form session expired. Please submit the form again.';
    } elseif ($categoryName === '') {
        $errorMessage = 'Enter a category name.';
    } elseif (mb_strlen($categoryName, 'UTF-8') > 100) {
        $errorMessage = 'Category names must be 100 characters or fewer.';
    } elseif (!$conn instanceof PDO) {
        $errorMessage = $databaseError;
    } else {
        try {
            $stmt = $conn->prepare('INSERT INTO categories (name) VALUES (:name)');
            $stmt->execute([':name' => $categoryName]);
            header('Location: categories.php?created=1');
            exit;
        } catch (PDOException $exception) {
            error_log('EDUVIA category insert failed: ' . $exception->getMessage());
            $errorMessage = 'The category could not be saved. Please try again.';
        }
    }
}

require __DIR__ . '/../includes/admin-header.php';
?>
<div class="admin-page-heading">
    <div><h1><?= t('Add a category') ?></h1><p><?= t('Create a category to organize related learning resources.') ?></p></div>
    <a class="btn btn-outline-secondary" href="categories.php"><i class="bi bi-arrow-left me-2"></i><?= t('Back to categories') ?></a>
</div>
<?php if ($errorMessage !== null): ?><div class="alert alert-danger"><?= e(t($errorMessage)) ?></div><?php endif; ?>
<form class="admin-form" method="post" action="add-category.php" novalidate>
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
    <div class="mb-4">
        <label class="form-label" for="category_name"><?= t('Category name') ?></label>
        <input class="form-control" id="category_name" name="category_name" type="text" maxlength="100" value="<?= e($categoryName) ?>" placeholder="<?= e(t('e.g. Study Skills')) ?>" required>
        <div class="form-text"><?= t('Choose a short, clear name that helps learners find related resources.') ?></div>
    </div>
    <button class="btn btn-primary" type="submit"><i class="bi bi-check2 me-2"></i><?= t('Create category') ?></button>
    <a class="btn btn-light ms-2" href="categories.php"><?= t('Cancel') ?></a>
</form>
<?php require __DIR__ . '/../includes/admin-footer.php'; ?>
