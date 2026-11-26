<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

function redirectToPosts(string $result): void
{
    header('Location: posts.php?result=' . rawurlencode($result), true, 303);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectToPosts('method');
}

if (!verifyCsrfToken()) {
    redirectToPosts('csrf');
}

$postId = validId($_POST['id'] ?? null);
if ($postId === null) {
    redirectToPosts('invalid');
}

if (!$conn instanceof PDO) {
    error_log('EDUVIA post deletion unavailable: database connection failed.');
    redirectToPosts('invalid');
}

try {
    $stmt = $conn->prepare('DELETE FROM posts WHERE id = :id');
    $stmt->execute([':id' => $postId]);
    redirectToPosts($stmt->rowCount() === 1 ? 'deleted' : 'not-found');
} catch (PDOException $exception) {
    error_log('EDUVIA post deletion failed: ' . $exception->getMessage());
    redirectToPosts('invalid');
}
