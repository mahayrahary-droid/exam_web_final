<?= $this->extend('layout/operator') ?>
<?= $this->section('content') ?>
<div class="operator-stat-cards">
    <div class="operator-stat-card primary">
        <div class="operator-stat-label">Clients actifs</div>
        <div class="operator-stat-value"><?php echo $total_clients ?></div>
    </div>
    <div class="operator-stat-card success">
        <div class="operator-stat-label">Solde total</div>
        <div class="operator-stat-value"><?php echo number_format($total_balance, 0, ',', ' ') ?> Ar</div>
    </div>
    <div class="operator-stat-card info">
        <div class="operator-stat-label">Gains totaux</div>
        <div class="operator-stat-value">
            <a href="<?= base_url('operator/gains') ?>" class="text-white text-decoration-none">
                <?= number_format($total_gains, 0, ',', ' ') ?> Ar
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="operator-table-card">
            <div class="card-header">
                <strong><i class="bi bi-graph-up-arrow me-1"></i> Gains par opération</strong>
            </div>
            <div class="card-body">
                <?php if (empty($gains)): ?>
                    <p class="text-muted mb-0">Aucun gain pour l'instant</p>
                <?php else: ?>
                    <table class="table table-sm mb-0">
                        <thead>
                            <tr><th>Opération</th><th class="text-end">Total gains</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($gains as $g): ?>
                                <tr>
                                    <td><?= esc($g->operation) ?></td>
                                    <td class="text-end tabular-nums"><?= number_format($g->total_gains, 0, ',', ' ') ?> Ar</td>
                                </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>
                <?php endif ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
