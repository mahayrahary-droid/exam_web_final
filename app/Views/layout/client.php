<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Client') ?> | Mobile Money</title>
    <link href="<?= base_url('vendor/bootstrap-icons/css/bootstrap-icons.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('vendor/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('css/style.css') ?>" rel="stylesheet">
</head>
<body class="client-layout">
<div class="client-topbar">
    <a class="client-topbar-brand" href="<?= base_url('client/dashboard') ?>">
        <i class="bi bi-wallet2"></i> Mobile Money
    </a>
    <span class="client-topbar-info">
        <i class="bi bi-person-circle"></i> <?= esc(session('client_phone')) ?>
    </span>
    <a class="client-topbar-logout" href="<?= base_url('client/logout') ?>">
        <i class="bi bi-box-arrow-right"></i> Déconnexion
    </a>
</div>

<nav class="client-nav">
    <a class="client-nav-link <?= uri_string() === '' || str_contains(uri_string(), 'client/dashboard') ? 'active' : '' ?>" href="<?= base_url('client/dashboard') ?>">
        <i class="bi bi-grid-1x2"></i> Tableau de bord
    </a>
    <a class="client-nav-link <?= str_contains(uri_string(), 'client/depot') ? 'active' : '' ?>" href="<?= base_url('client/depot') ?>">
        <i class="bi bi-plus-circle"></i> Dépôt
    </a>
    <a class="client-nav-link <?= str_contains(uri_string(), 'client/retrait') ? 'active' : '' ?>" href="<?= base_url('client/retrait') ?>">
        <i class="bi bi-dash-circle"></i> Retrait
    </a>
    <a class="client-nav-link <?= str_contains(uri_string(), 'client/transfert') ? 'active' : '' ?>" href="<?= base_url('client/transfert') ?>">
        <i class="bi bi-send"></i> Transfert
    </a>
    <a class="client-nav-link <?= str_contains(uri_string(), 'client/historique') ? 'active' : '' ?>" href="<?= base_url('client/historique') ?>">
        <i class="bi bi-clock-history"></i> Historique
    </a>
</nav>

<div class="client-content">
    <div class="container-fluid px-3 px-md-4">
        <?php if (session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-1"></i><?= session('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif ?>
        <?php if (session('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-1"></i><?= session('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif ?>
        <?= $this->renderSection('content') ?>
    </div>
</div>

<footer class="client-footer">
    Mobile Money &mdash; ETU003923 &amp; ETU004128
</footer>

<script src="<?= base_url('vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
