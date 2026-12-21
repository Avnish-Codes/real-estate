<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . url('admin/blogs/index.php'));
    exit;
}

if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['_csrf'] ?? '')) {
    http_response_code(403);
    exit('Invalid security token.');
}

$id = (int)($_POST['id'] ?? 0);

if ($id > 0) {

    $stmt = db()->prepare("
        DELETE FROM blog_posts
        WHERE id = ?
    ");

    $stmt->execute([$id]);
}

header('Location: ' . url('admin/blogs/index.php'));
exit;