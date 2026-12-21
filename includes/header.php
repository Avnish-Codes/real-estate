<?php require_once __DIR__ . '/functions.php'; ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="description" content="<?= e(setting('meta_description','Modern real estate property marketplace')) ?>"><meta name="csrf" content="<?=e(csrf_token())?>">
<title><?= e($title ?? APP_NAME) ?></title>
<link rel="icon" href="<?= url('assets/images/favicon.svg') ?>">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="<?= url('assets/css/app.css') ?>" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/navbar.php'; ?>
<main>
<?php if($m=flash('success')): ?><div class="container mt-3"><div class="alert alert-success alert-dismissible fade show"><?=e($m)?><button class="btn-close" data-bs-dismiss="alert"></button></div></div><?php endif; ?>
<?php if($m=flash('error')): ?><div class="container mt-3"><div class="alert alert-danger alert-dismissible fade show"><?=e($m)?><button class="btn-close" data-bs-dismiss="alert"></button></div></div><?php endif; ?>
