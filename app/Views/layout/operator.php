<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Opérateur') ?> | Mobile Money</title>
    <link href="<?= base_url('vendor/bootstrap-icons/css/bootstrap-icons.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('vendor/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('css/style.css') ?>" rel="stylesheet">
</head>
<body class="operator-layout">
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>
<aside class="operator-sidebar" id="sidebar">
    <a class="sidebar-brand" href="<?= base_url('operator/dashboard') ?>">
        <i class="bi bi-phone"></i> Mobile Money
    </a>
    <?php $uri = uri_string(); ?>
    <nav class="sidebar-nav">
        <a class="sidebar-nav-link <?= ($uri === '' || $uri === '/' || str_contains($uri, 'operator/dashboard')) ? 'active' : '' ?>" href="<?= base_url('operator/dashboard') ?>">
            <i class="bi bi-speedometer2"></i> Tableau de bord
        </a>
        <a class="sidebar-nav-link <?= str_contains($uri, 'operator/prefixes') ? 'active' : '' ?>" href="<?= base_url('operator/prefixes') ?>">
            <i class="bi bi-telephone-forward"></i> Préfixes
        </a>
        <a class="sidebar-nav-link <?= str_contains($uri, 'operator/operations') ? 'active' : '' ?>" href="<?= base_url('operator/operations') ?>">
            <i class="bi bi-cash-stack"></i> Barèmes de frais
        </a>
        <a class="sidebar-nav-link <?= str_contains($uri, 'operator/clients') ? 'active' : '' ?>" href="<?= base_url('operator/clients') ?>">
            <i class="bi bi-people"></i> Comptes clients
        </a>
        <a class="sidebar-nav-link <?= str_contains($uri, 'operator/gains') ? 'active' : '' ?>" href="<?= base_url('operator/gains') ?>">
            <i class="bi bi-graph-up-arrow"></i> Gains
        </a>
    </nav>
    <div class="sidebar-footer">
        Mobile Money Operator Panel
    </div>
</aside>

<main class="operator-main">
    <div class="operator-topbar">
        <button class="sidebar-toggle" onclick="toggleSidebar()" aria-label="Menu">
            <i class="bi bi-list"></i>
        </button>
        <h1 class="operator-topbar-title"><?= esc($title ?? 'Opérateur') ?></h1>
        <div></div>
    </div>

    <div class="operator-content">
        <?php if (session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-1"></i><?= session('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif ?>
        <?php if (session('errors')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                <ul class="mb-0 mt-1"><?php foreach (session('errors') as $e): ?><li><?= esc($e) ?></li><?php endforeach ?></ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif ?>
        <?= $this->renderSection('content') ?>
    </div>
</main>

<script src="<?= base_url('vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('show');
    document.getElementById('sidebarOverlay').classList.toggle('show');
}
</script>
</body>
</html>
