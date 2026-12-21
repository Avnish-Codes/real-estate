<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

$pdo = db();

$categories = $pdo->query("
    SELECT id, name
    FROM blog_categories
    WHERE status = 'active'
    ORDER BY name
")->fetchAll();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['_csrf'] ?? '')) {
        $errors[] = 'Invalid security token.';
    }

    $title = trim($_POST['title'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $categoryId = !empty($_POST['category_id'])
        ? (int)$_POST['category_id']
        : null;

    $image = trim($_POST['image'] ?? '');
    $shortDescription = trim($_POST['short_description'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $status = $_POST['status'] ?? 'draft';

    if ($title === '') {
        $errors[] = 'Title is required.';
    }

    if ($slug === '') {
        $slug = strtolower(
            trim(
                preg_replace(
                    '/[^a-z0-9]+/i',
                    '-',
                    $title
                ),
                '-'
            )
        );
    }

    if (!in_array($status, ['draft', 'published'], true)) {
        $status = 'draft';
    }

    if (!$errors) {

        try {

            $stmt = $pdo->prepare("
                INSERT INTO blog_posts
                (
                    title,
                    slug,
                    category_id,
                    image,
                    short_description,
                    content,
                    author_id,
                    status
                )
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                $title,
                $slug,
                $categoryId,
                $image ?: null,
                $shortDescription,
                $content,
                $_SESSION['admin_id'] ?? null,
                $status
            ]);

            header('Location: ' . url('admin/blogs/index.php'));
            exit;

        } catch (PDOException $e) {

            if ((int)$e->errorInfo[1] === 1062) {
                $errors[] = 'This slug already exists.';
            } else {
                throw $e;
            }
        }
    }
}

$title = 'Add Blog';

include __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1>Add Blog</h1>
        <p>Create a new blog article.</p>
    </div>

    <a
        href="<?= url('admin/blogs/index.php') ?>"
        class="btn btn-outline-secondary"
    >
        Back
    </a>
</div>

<?php if ($errors): ?>

    <div class="alert alert-danger">

        <?php foreach ($errors as $error): ?>

            <div>
                <?= e($error) ?>
            </div>

        <?php endforeach; ?>

    </div>

<?php endif; ?>

<div class="card">

    <form method="post">

        <input
            type="hidden"
            name="_csrf"
            value="<?= csrf_token() ?>"
        >

        <div class="mb-3">

            <label class="form-label">
                Title
            </label>

            <input
                type="text"
                name="title"
                class="form-control"
                required
                value="<?= e($_POST['title'] ?? '') ?>"
            >

        </div>

        <div class="mb-3">

            <label class="form-label">
                Slug
            </label>

            <input
                type="text"
                name="slug"
                class="form-control"
                placeholder="Leave empty to generate automatically"
                value="<?= e($_POST['slug'] ?? '') ?>"
            >

        </div>

        <div class="mb-3">

            <label class="form-label">
                Category
            </label>

            <select
                name="category_id"
                class="form-control"
            >

                <option value="">
                    Uncategorized
                </option>

                <?php foreach ($categories as $category): ?>

                    <option
                        value="<?= (int)$category['id'] ?>"
                    >
                        <?= e($category['name']) ?>
                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <div class="mb-3">

            <label class="form-label">
                Image filename
            </label>

            <input
                type="text"
                name="image"
                class="form-control"
                placeholder="example.jpg"
                value="<?= e($_POST['image'] ?? '') ?>"
            >

            <small class="text-muted">
                Put the image inside the uploads folder.
            </small>

        </div>

        <div class="mb-3">

            <label class="form-label">
                Short Description
            </label>

            <textarea
                name="short_description"
                class="form-control"
                rows="3"
            ><?= e($_POST['short_description'] ?? '') ?></textarea>

        </div>

        <div class="mb-3">

            <label class="form-label">
                Content
            </label>

            <textarea
                name="content"
                class="form-control"
                rows="10"
            ><?= e($_POST['content'] ?? '') ?></textarea>

        </div>

        <div class="mb-3">

            <label class="form-label">
                Status
            </label>

            <select
                name="status"
                class="form-control"
            >

                <option value="draft">
                    Draft
                </option>

                <option value="published">
                    Published
                </option>

            </select>

        </div>

        <button
            type="submit"
            class="btn btn-primary"
        >
            Create Blog
        </button>

    </form>

</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>