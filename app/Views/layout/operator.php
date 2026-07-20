<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Opérateur') ?> | Mobile Money</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="<?= base_url('operator/dashboard') ?>">Mobile Money</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" href="<?= base_url('operator/prefixes') ?>">Préfixes</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url('operator/operations') ?>">Barèmes</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url('operator/gains') ?>">Gains</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url('operator/clients') ?>">Clients</a></li>
            </ul>
        </div>
    </div>
</nav>
<div class="container">
    <?php if (session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show"><?= session('success') ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif ?>
    <?php if (session('errors')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <ul class="mb-0"><?php foreach (session('errors') as $e): ?><li><?= esc($e) ?></li><?php endforeach ?></ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif ?>
    <?= $this->renderSection('content') ?>
</div>
<footer class="text-center text-muted mt-5 py-3 border-top">
    <small>Mobile Money Operator Panel &mdash; CodeIgniter 4</small>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
