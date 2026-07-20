<?= $this->extend('layout/operator') ?>
<?= $this->section('content') ?>
<div class="operator-page-header">
    <h2 class="operator-page-title"><i class="bi bi-graph-up-arrow me-1"></i> Gains</h2>
    <span class="operator-gains-summary">
        Total: <strong><?= number_format($total_gains->total ?? 0, 0, ',', ' ') ?> Ar</strong>
    </span>
</div>

<div class="row mb-4">
    <div class="col-lg-6">
        <div class="operator-table-card">
            <div class="card-header">
                <strong><i class="bi bi-pie-chart me-1"></i> Gains par type d'opération</strong>
            </div>
            <table class="table table-hover mb-0">
                <thead>
                    <tr><th>Opération</th><th class="text-end">Gains (Ar)</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($gains as $g): ?>
                    <tr>
                        <td><?= esc($g->operation) ?></td>
                        <td class="text-end tabular-nums"><?= number_format($g->total_gains, 0, ',', ' ') ?></td>
                    </tr>
                    <?php endforeach ?>
                    <?php if (empty($gains)): ?>
                    <tr><td colspan="2" class="text-center text-muted py-3">
                        <i class="bi bi-inbox d-block mb-1" style="font-size:1.3rem;"></i> Aucun gain
                    </td></tr>
                    <?php endif ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="operator-page-header">
    <h4 class="operator-page-title" style="font-size:1.1rem;"><i class="bi bi-clock-history me-1"></i> Transactions récentes</h4>
</div>

<div class="operator-table-card">
    <table class="table table-hover mb-0">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Client</th>
                <th>Opération</th>
                <th class="text-end">Montant</th>
                <th class="text-end">Frais</th>
                <th>Réf</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($recent_tx as $tx): ?>
            <?php $client = $client_map[$tx->client_id] ?? null ?>
            <?php $op = $op_map[$tx->operation_type_id] ?? null ?>
            <tr>
                <td><?php echo $tx->id ?></td>
                <td>
                    <?php echo $client ? esc($client->phone) : 'Inconnu' ?>
                    <?php if ($client && $client->name): ?>
                        <br><small class="text-muted"><?php echo esc($client->name) ?></small>
                    <?php endif ?>
                </td>
                <td>
                    <?php if ($op): ?>
                        <span class="badge bg-<?= strtolower($op->name) === 'depot' ? 'success' : (strtolower($op->name) === 'retrait' ? 'danger' : 'info') ?>">
                            <?= esc($op->name) ?>
                        </span>
                    <?php else: ?>
                        <span class="badge bg-secondary">-</span>
                    <?php endif ?>
                </td>
                <td class="text-end tabular-nums <?= $tx->direction === 'debit' ? 'text-danger' : 'text-success' ?>">
                    <?= number_format($tx->amount, 0, ',', ' ') ?>
                </td>
                <td class="text-end tabular-nums"><?= $tx->fee ? number_format($tx->fee, 0, ',', ' ') . ' Ar' : '-' ?></td>
                <td><code><?= esc($tx->reference) ?></code></td>
                <td><?= esc($tx->created_at) ?></td>
            </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
