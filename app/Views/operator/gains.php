<?= $this->extend('layout/operator') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Gains</h2>
    <span class="h5">Total des gains: <strong><?= number_format($total_gains->total ?? 0, 0, ',', ' ') ?> Ar</strong></span>
</div>
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><strong>Gains par type d'opération</strong></div>
            <table class="table table-hover mb-0">
                <thead><tr><th>Opération</th><th class="text-end">Gains (Ar)</th></tr></thead>
                <tbody>
                    <?php foreach ($gains as $g): ?>
                    <tr><td><?= esc($g->operation) ?></td><td class="text-end"><?= number_format($g->total_gains, 0, ',', ' ') ?></td></tr>
                    <?php endforeach ?>
                    <?php if (empty($gains)): ?>
                    <tr><td colspan="2" class="text-center text-muted">Aucun gain</td></tr>
                    <?php endif ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<h4>Transactions récentes</h4>
<table class="table table-sm table-bordered table-hover">
    <thead class="table-dark">
        <tr><th>#</th><th>Client</th><th>Opération</th><th>Montant</th><th>Frais</th><th>Réf</th><th>Date</th></tr>
    </thead>
    <tbody>
        <?php foreach ($recent_tx as $tx): ?>
        <?php $client = $client_map[$tx->client_id] ?? null ?>
        <?php $op = $op_map[$tx->operation_type_id] ?? null ?>
        <tr>
            <td><?= $tx->id ?></td>
            <td><?= $client ? esc($client->phone) . ($client->name ? ' (' . esc($client->name) . ')' : '') : 'Inconnu' ?></td>
            <td><?= $op ? esc($op->name) : '-' ?></td>
            <td class="text-end text-<?= $tx->direction === 'debit' ? 'danger' : 'success' ?>"><?= number_format($tx->amount, 0, ',', ' ') ?></td>
            <td class="text-end"><?= $tx->fee ? number_format($tx->fee, 0, ',', ' ') . ' Ar' : '-' ?></td>
            <td><?= esc($tx->reference) ?></td>
            <td><?= esc($tx->created_at) ?></td>
        </tr>
        <?php endforeach ?>
    </tbody>
</table>
<?= $this->endSection() ?>
