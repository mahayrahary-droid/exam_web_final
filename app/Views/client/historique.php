<?= $this->extend('layout/client') ?>

<?= $this->section('content') ?>
<div class="client-section-header" style="margin-bottom:1rem;">
    <h5 class="section-title" style="font-size:1.1rem;font-weight:700;margin:0;">
        <i class="bi bi-clock-history me-1"></i> Historique des transactions
    </h5>
    <a href="<?php echo base_url('client/dashboard') ?>" class="client-section-link">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="client-tx-card">
    <?php if (empty($transactions)): ?>
        <div style="text-align:center;padding:2.5rem 0;color:var(--color-text-muted);font-size:0.85rem;">
            <i class="bi bi-inbox" style="font-size:1.5rem;display:block;margin-bottom:0.5rem;"></i>
            Aucune transaction
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Réf</th>
                        <th>Date</th>
                        <th>Type</th>
                        <th class="text-end">Montant</th>
                        <th class="text-end">Frais</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($transactions as $t): ?>
                    <tr>
                        <td><code><?= esc($t->reference) ?></code></td>
                        <td><?= esc(date('d/m/Y H:i', strtotime($t->created_at))) ?></td>
                        <td>
                            <?php if (strtolower($t->operation_name) === 'depot'): ?>
                                <span class="badge bg-success"><i class="bi bi-plus-circle me-1"></i>Dépôt</span>
                            <?php elseif (strtolower($t->operation_name) === 'retrait'): ?>
                                <span class="badge bg-danger"><i class="bi bi-dash-circle me-1"></i>Retrait</span>
                            <?php else: ?>
                                <span class="badge bg-info"><i class="bi bi-send me-1"></i><?= esc($t->operation_name) ?></span>
                            <?php endif ?>
                        </td>
                        <td class="text-end tabular-nums <?= $t->direction === 'credit' ? 'text-success' : 'text-danger' ?>">
                            <?= $t->direction === 'credit' ? '+' : '-' ?> <?= number_format($t->amount, 0, ',', ' ') ?> Ar
                        </td>
                        <td class="text-end tabular-nums"><?= $t->fee > 0 ? number_format($t->fee, 0, ',', ' ') . ' Ar' : '-' ?></td>
                        <td><?= esc($t->description) ?></td>
                    </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    <?php endif ?>
</div>
<?= $this->endSection() ?>
