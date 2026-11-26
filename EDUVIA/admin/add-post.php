<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
csrfToken();

$adminPageTitle = 'Create post';
$activeAdmin = 'posts';
$categories = [];
$title = '';
$content = '';
$categoryId = '';
$status = 'published';
$errorMessage = null;

if ($conn instanceof PDO) {
    try {
        $categories = $conn->query('SELECT id, name FROM categories ORDER BY name ASC')->fetchAll();
    } catch (PDOException $exception) {
        error_log('EDUVIA post form categories query failed: ' . $exception->getMessage());
        $errorMessage = 'Categories are temporarily unavailable.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = isset($_POST['title']) && is_string($_POST['title']) ? trim($_POST['title']) : '';
    $content = isset($_POST['content']) && is_string($_POST['content']) ? trim($_POST['content']) : '';
    $categoryId = $_POST['category_id'] ?? '';
    $status = isset($_POST['status']) && is_string($_POST['status']) ? $_POST['status'] : '';
    $validCategoryId = validId($categoryId);
    $categoryExists = false;
    foreach ($categories as $category) {
        if ((int) $category['id'] === $validCategoryId) {
            $categoryExists = true;
            break;
        }
    }

    if (!verifyCsrfToken()) {
        $errorMessage = 'Your form session expired. Please submit the form again.';
    } elseif ($title === '' || $content === '') {
        $errorMessage = 'Enter both a post title and its content.';
    } elseif (mb_strlen($title, 'UTF-8') > 255) {
        $errorMessage = 'Post titles must be 255 characters or fewer.';
    } elseif (strlen($content) > 65535) {
        $errorMessage = 'Post content must be 65,535 characters or fewer.';
    } elseif (!$categoryExists) {
        $errorMessage = 'Choose a valid category.';
    } elseif (!in_array($status, ['published', 'draft'], true)) {
        $errorMessage = 'Choose either Published or Draft as the post status.';
    } elseif (!$conn instanceof PDO) {
        $errorMessage = $databaseError;
    } else {
        try {
            $stmt = $conn->prepare(
                'INSERT INTO posts (title, content, category_id, status)
                 VALUES (:title, :content, :category_id, :status)'
            );
            $stmt->execute([
                ':title' => $title,
                ':content' => $content,
                ':category_id' => $validCategoryId,
                ':status' => $status,
            ]);
            header('Location: posts.php?created=1');
            exit;
        } catch (PDOException $exception) {
            error_log('EDUVIA post insert failed: ' . $exception->getMessage());
            $errorMessage = 'The post could not be saved. Please try again.';
        }
    }
}

require __DIR__ . '/../includes/admin-header.php';
?>
<div class="admin-page-heading">
    <div><h1><?= t('Create a post') ?></h1><p><?= t('Share a new idea with the EDUVIA learning community.') ?></p></div>
    <a class="btn btn-outline-secondary" href="posts.php"><i class="bi bi-arrow-left me-2"></i><?= t('Back to posts') ?></a>
</div>
<?php if ($errorMessage !== null): ?><div class="alert alert-danger"><?= e(t($errorMessage)) ?></div><?php endif; ?>
<?php if (!$categories && $databaseError === null): ?><div class="alert alert-info"><?= t('Create a category before adding a post.') ?> <a href="add-category.php"><?= t('Add a category') ?></a></div><?php endif; ?>
<form class="admin-form" method="post" action="add-post.php">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
    <div class="mb-4">
        <label class="form-label" for="title"><?= t('Post title') ?></label>
        <input class="form-control" id="title" name="title" type="text" maxlength="255" value="<?= e($title) ?>" placeholder="<?= e(t('Give your learning resource a clear title')) ?>" required>
    </div>
    <div class="mb-4">
        <label class="form-label" for="content"><?= t('Post content') ?></label>
        <textarea class="form-control" id="content" name="content" rows="9" maxlength="65535" placeholder="<?= e(t('Write the full learning resource here...')) ?>" required><?= e($content) ?></textarea>
        <div class="form-text"><?= t('Plain text is supported. Line breaks are preserved on the published article.') ?></div>
    </div>
    <div class="row g-3 mb-4">
        <div class="col-md-7">
            <label class="form-label" for="category_id"><?= t('Category') ?></label>
            <select class="form-select" id="category_id" name="category_id" required>
                <option value=""><?= t('Select a category') ?></option>
                <?php foreach ($categories as $category): ?><option value="<?= (int) $category['id'] ?>" <?= (string) $categoryId === (string) $category['id'] ? 'selected' : '' ?>><?= e(t($category['name'])) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-5">
            <label class="form-label" for="status"><?= t('Status') ?></label>
            <select class="form-select" id="status" name="status" required>
                <option value="published" <?= $status === 'published' ? 'selected' : '' ?>><?= t('Published') ?></option>
                <option value="draft" <?= $status === 'draft' ? 'selected' : '' ?>><?= t('Draft') ?></option>
            </select>
        </div>
    </div>
    <button class="btn btn-primary" type="submit" <?= !$categories ? 'disabled' : '' ?>><i class="bi bi-check2 me-2"></i><?= t('Save post') ?></button>
    <a class="btn btn-light ms-2" href="posts.php"><?= t('Cancel') ?></a>
</form>
<?php require __DIR__ . '/../includes/admin-footer.php'; ?>
