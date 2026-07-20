<?= $this->extend('layout/client') ?>

<?= $this->section('content') ?>
<div class="client-balance-card">
    <div class="client-balance-row">
        <div class="client-balance-name">
            <div class="client-balance-label">Votre solde</div>
            <div class="client-balance-amount"><?php echo number_format($client->balance, 0, ',', ' ') ?> Ar</div>
        </div>
        <div class="text-end">
            <div class="client-balance-label">Nom</div>
            <div style="font-size:0.95rem;font-weight:600;">
                <?php if ($client->name): ?>
                    <?php echo esc($client->name) ?>
                <?php else: ?>
                    <span style="opacity:0.6;">Pas encore de nom</span>
                <?php endif ?>
            </div>
        </div>
    </div>
</div>

<div class="client-actions" style="margin-top:1rem;">
    <a href="<?php echo base_url('client/depot') ?>" class="client-action-card">
        <div class="client-action-card-icon depot"><i class="bi bi-plus-lg"></i></div>
        <span class="client-action-card-label">Dépôt</span>
    </a>
    <a href="<?= base_url('client/retrait') ?>" class="client-action-card">
        <div class="client-action-card-icon retrait"><i class="bi bi-dash-lg"></i></div>
        <span class="client-action-card-label">Retrait</span>
    </a>
    <a href="<?= base_url('client/transfert') ?>" class="client-action-card" style="text-decoration:none;">
        <div class="client-action-card-icon transfert"><i class="bi bi-send-fill"></i></div>
        <span class="client-action-card-label">Transfert</span>
    </a>
    <a href="<?= base_url('client/historique') ?>" class="client-action-card">
        <div class="client-action-card-icon historique"><i class="bi bi-clock-history"></i></div>
        <span class="client-action-card-label">Historique</span>
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="client-tx-card">
            <div class="card-header">
                <strong><i class="bi bi-clock-history me-1"></i> Dernières transactions</strong>
                <a href="<?= base_url('client/historique') ?>" class="client-section-link">Tout voir <i class="bi bi-arrow-right"></i></a>
            </div>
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
                                <th>Date</th>
                                <th>Type</th>
                                <th style="text-align:right;">Montant</th>
                                <th style="text-align:right;">Frais</th>
                                <th>Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($transactions as $t): ?>
                            <tr>
                                <td><?php echo date('d/m/Y H:i', strtotime($t->created_at)) ?></td>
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
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <strong><i class="bi bi-person-gear me-1"></i> Paramètres</strong>
            </div>
            <div class="card-body">
                <form action="<?= base_url('client/updateName') ?>" method="post">
                    <label class="form-label" style="font-weight:600;font-size:0.85rem;">Votre nom</label>
                    <div class="input-group">
                        <input type="text" class="form-control" name="name" placeholder="Entrer votre nom" value="<?= esc($client->name ?? '') ?>">
                        <button class="btn btn-accent" type="submit"><i class="bi bi-check-lg"></i> OK</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
