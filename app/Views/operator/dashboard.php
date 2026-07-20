<?= $this->extend('layout/operator') ?>
<?= $this->section('content') ?>
<h2>Tableau de bord</h2>
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h6 class="card-subtitle mb-2">Clients actifs</h6>
                <h2><?= $total_clients ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h6 class="card-subtitle mb-2">Solde total</h6>
                <h2><?= number_format($total_balance, 0, ',', ' ') ?> Ar</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-info text-white">
            <a href="<?= base_url('operator/gains') ?>" class="text-white text-decoration-none stretched-link">
            <div class="card-body">
                <h6 class="card-subtitle mb-2">Gains totaux</h6>
                <h2><?= number_format($total_gains, 0, ',', ' ') ?> Ar</h2>
            </div>
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><strong>Gains par opération</strong></div>
            <div class="card-body">
                <?php if (empty($gains)): ?>
                    <p class="text-muted mb-0">Aucun gain pour l'instant</p>
                <?php else: ?>
                    <table class="table table-sm table-bordered mb-0">
                        <thead>
                            <tr><th>Opération</th><th class="text-end">Total gains</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($gains as $g): ?>
                                <tr><td><?= esc($g->operation) ?></td><td class="text-end"><?= number_format($g->total_gains, 0, ',', ' ') ?> Ar</td></tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>
                <?php endif ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
