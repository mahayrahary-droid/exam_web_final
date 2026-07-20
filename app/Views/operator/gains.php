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
                <strong><i class="bi bi-house-fill me-1"></i> Gains — Notre opérateur (033, 037)</strong>
            </div>
            <table class="table table-hover mb-0">
                <thead>
                    <tr><th>Opération</th><th class="text-end">Gains (Ar)</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($gains_internal as $g): ?>
                    <tr>
                        <td><?= esc($g->operation) ?></td>
                        <td class="text-end tabular-nums"><?= number_format($g->total_gains, 0, ',', ' ') ?></td>
                    </tr>
                    <?php endforeach ?>
                    <?php if (empty($gains_internal)): ?>
                    <tr><td colspan="2" class="text-center text-muted py-3">Aucun gain interne</td></tr>
                    <?php endif ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="operator-table-card">
            <div class="card-header">
                <strong><i class="bi bi-globe2 me-1"></i> Gains — Autres opérateurs (034, 038)</strong>
            </div>
            <table class="table table-hover mb-0">
                <thead>
                    <tr><th>Source</th><th class="text-end">Gains (Ar)</th></tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Frais de transfert externe</td>
                        <td class="text-end tabular-nums"><?= number_format($gains_external_fees, 0, ',', ' ') ?></td>
                    </tr>
                    <tr>
                        <td>Commissions (%)</td>
                        <td class="text-end tabular-nums"><?= number_format($gains_external_commission, 0, ',', ' ') ?></td>
                    </tr>
                    <tr class="table-light fw-bold">
                        <td>Total autres opérateurs</td>
                        <td class="text-end tabular-nums"><?= number_format($gains_external_total, 0, ',', ' ') ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="operator-page-header">
    <h4 class="operator-page-title" style="font-size:1.1rem;"><i class="bi bi-send-check me-1"></i> Montants à envoyer vers les autres opérateurs</h4>
    <span class="operator-gains-summary">
        Total à remettre: <strong><?= number_format($settlements['total'], 0, ',', ' ') ?> Ar</strong>
    </span>
</div>

<div class="operator-table-card mb-4">
    <table class="table table-hover mb-0">
        <thead class="table-dark">
            <tr>
                <th>Destinataire</th>
                <th>Préfixe</th>
                <th>Opérateur</th>
                <th class="text-end">Nb transferts</th>
                <th class="text-end">Montant à envoyer (Ar)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($settlements['by_recipient'] as $s): ?>
            <tr>
                <td><strong><?= esc($s->recipient_phone) ?></strong></td>
                <td><strong><?= esc($s->prefix_code) ?></strong></td>
                <td><?= esc($s->prefix_label ?? 'Autre opérateur') ?></td>
                <td class="text-end"><?= (int) $s->transfer_count ?></td>
                <td class="text-end tabular-nums"><?= number_format($s->amount_to_send, 0, ',', ' ') ?></td>
            </tr>
            <?php endforeach ?>
            <?php if (empty($settlements['by_recipient'])): ?>
            <tr><td colspan="4" class="text-center text-muted py-3">Aucun transfert vers d'autres opérateurs</td></tr>
            <?php endif ?>
        </tbody>
    </table>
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
                <th class="text-end">Commission</th>
                <th>Destinataire</th>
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
                        <?php if ($tx->is_external): ?>
                            <br><small class="text-warning">Externe</small>
                        <?php endif ?>
                    <?php else: ?>
                        <span class="badge bg-secondary">-</span>
                    <?php endif ?>
                </td>
                <td class="text-end tabular-nums <?= $tx->direction === 'debit' ? 'text-danger' : 'text-success' ?>">
                    <?= number_format($tx->amount, 0, ',', ' ') ?>
                </td>
                <td class="text-end tabular-nums"><?= $tx->fee ? number_format($tx->fee, 0, ',', ' ') . ' Ar' : '-' ?></td>
                <td class="text-end tabular-nums"><?= $tx->commission ? number_format($tx->commission, 0, ',', ' ') . ' Ar' : '-' ?></td>
                <td><?= $tx->recipient_phone ? esc($tx->recipient_phone) : '-' ?></td>
                <td><code><?= esc($tx->reference) ?></code></td>
                <td><?= esc($tx->created_at) ?></td>
            </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
