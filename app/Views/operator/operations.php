<?= $this->extend('layout/operator') ?>
<?= $this->section('content') ?>
<div class="operator-page-header">
    <h2 class="operator-page-title"><i class="bi bi-cash-stack me-1"></i> Barèmes des frais</h2>
</div>

<div class="operator-table-card mb-4">
    <div class="card-header">
        <strong><i class="bi bi-percent me-1"></i> Commission transferts vers autres opérateurs</strong>
    </div>
    <div class="card-body">
        <form action="<?= base_url('operator/operations/updateCommission') ?>" method="post" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Pourcentage de commission (%)</label>
                <div class="input-group">
                    <input type="number" name="external_transfer_commission_percent" class="form-control"
                           value="<?= esc($external_commission_percent) ?>" min="0" max="100" step="0.01" required>
                    <span class="input-group-text">%</span>
                </div>
                <small class="text-muted">Appliqué sur le montant transféré vers les préfixes 034, 038, etc.</small>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-accent">
                    <i class="bi bi-check-lg me-1"></i> Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>

<?php foreach ($operation_types as $op): ?>
<div class="operator-table-card mb-4">
    <div class="card-header">
        <strong>
            <?php if (strtolower($op->name) === 'depot'): ?>
                <span class="badge bg-success me-1"><i class="bi bi-plus-circle"></i></span>
            <?php elseif (strtolower($op->name) === 'retrait'): ?>
                <span class="badge bg-danger me-1"><i class="bi bi-dash-circle"></i></span>
            <?php else: ?>
                <span class="badge bg-info me-1"><i class="bi bi-send"></i></span>
            <?php endif ?>
            <?= esc(strtoupper($op->name)) ?>
        </strong>
        <button class="btn btn-sm btn-accent" data-bs-toggle="modal" data-bs-target="#addFeeModal<?= $op->id ?>">
            <i class="bi bi-plus-lg me-1"></i> Ajouter barème
        </button>
    </div>
    <div class="card-body p-0">
        <?php $fees = $fees_by_op[$op->id] ?? [] ?>
        <?php if (empty($fees)): ?>
            <p class="text-muted m-3 mb-0"><i class="bi bi-info-circle me-1"></i> Aucun barème défini</p>
        <?php else: ?>
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Min (Ar)</th>
                    <th>Max (Ar)</th>
                    <th>Frais fixe (Ar)</th>
                    <th style="width:180px">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($fees as $fee): ?>
                <tr>
                    <td class="tabular-nums"><?php echo number_format($fee->min_amount, 0, ',', ' ') ?></td>
                    <td class="tabular-nums"><?= $fee->max_amount ? number_format($fee->max_amount, 0, ',', ' ') : '∞' ?></td>
                    <td class="tabular-nums"><?php echo number_format($fee->flat_fee, 0, ',', ' ') ?></td>
                    <td>
                        <div style="display:flex;gap:0.4rem;flex-wrap:wrap;">
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editFeeModal<?= $fee->id ?>">
                                <i class="bi bi-pencil me-1"></i>Modifier
                            </button>
                            <form action="<?= base_url('operator/operations/deleteFee/' . $fee->id) ?>" method="post" class="d-inline" onsubmit="return confirm('Supprimer ce barème ?')">
                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash me-1"></i>Supprimer
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach ?>
            </tbody>
        </table>
        <?php endif ?>
    </div>
</div>

<?php foreach ($fees as $fee): ?>
<div class="modal fade" id="editFeeModal<?= $fee->id ?>" tabindex="-1">
    <div class="modal-dialog"><form action="<?= base_url('operator/operations/updateFee/' . $fee->id) ?>" method="post" class="modal-content">
        <div class="modal-header"><h5 class="modal-title"><i class="bi bi-pencil me-1"></i> Modifier barème</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
            <div class="mb-2"><label class="form-label">Montant min (Ar)</label><input type="text" name="min_amount" class="form-control" value="<?= $fee->min_amount ?>" required></div>
            <div class="mb-2"><label class="form-label">Montant max (Ar) (optionnel)</label><input type="text" name="max_amount" class="form-control" value="<?= $fee->max_amount ?>"></div>
            <div class="mb-2"><label class="form-label">Frais fixe (Ar)</label><input type="text" name="flat_fee" class="form-control" value="<?= $fee->flat_fee ?>"></div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> Enregistrer</button>
        </div>
    </form></div>
</div>
<?php endforeach ?>

<div class="modal fade" id="addFeeModal<?= $op->id ?>" tabindex="-1">
    <div class="modal-dialog"><form action="<?= base_url('operator/operations/addFee/' . $op->id) ?>" method="post" class="modal-content">
        <div class="modal-header"><h5 class="modal-title"><i class="bi bi-plus-circle me-1"></i> Ajouter barème (<?= esc($op->name) ?>)</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
            <div class="mb-2"><label class="form-label">Montant min (Ar)</label><input type="text" name="min_amount" class="form-control" placeholder="0" required></div>
            <div class="mb-2"><label class="form-label">Montant max (Ar) (optionnel)</label><input type="text" name="max_amount" class="form-control" placeholder="10000"></div>
            <div class="mb-2"><label class="form-label">Frais fixe (Ar)</label><input type="text" name="flat_fee" class="form-control" placeholder="0"></div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
            <button type="submit" class="btn btn-accent"><i class="bi bi-plus-lg me-1"></i> Ajouter</button>
        </div>
    </form></div>
</div>
<?php endforeach ?>
<?= $this->endSection() ?>
