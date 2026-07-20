<?= $this->extend('layout/operator') ?>
<?= $this->section('content') ?>
<h2>Barèmes des frais</h2>
<?php foreach ($operation_types as $op): ?>
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <strong><?= esc(strtoupper($op->name)) ?></strong>
        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addFeeModal<?= $op->id ?>">+ Ajouter barème</button>
    </div>
    <div class="card-body p-0">
        <?php $fees = $fees_by_op[$op->id] ?? [] ?>
        <?php if (empty($fees)): ?>
            <p class="text-muted m-3">Aucun barème défini</p>
        <?php else: ?>
        <table class="table table-sm table-bordered table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Min (Ar)</th>
                    <th>Max (Ar)</th>
                    <th>Frais fixe (Ar)</th>
                    <th style="width:100px">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($fees as $fee): ?>
                <tr>
                    <td><?= number_format($fee->min_amount, 0, ',', ' ') ?></td>
                    <td><?= $fee->max_amount ? number_format($fee->max_amount, 0, ',', ' ') : '∞' ?></td>
                    <td><?= number_format($fee->flat_fee, 0, ',', ' ') ?></td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editFeeModal<?= $fee->id ?>">Modifier</button>
                            <form action="<?= base_url('operator/operations/deleteFee/' . $fee->id) ?>" method="post" class="d-inline" onsubmit="return confirm('Supprimer ce barème ?')">
                                <button class="btn btn-outline-danger">Suppr</button>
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
        <div class="modal-header"><h5 class="modal-title">Modifier barème</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
            <div class="mb-2"><label class="form-label">Montant min (Ar)</label><input type="text" name="min_amount" class="form-control" value="<?= $fee->min_amount ?>" required></div>
            <div class="mb-2"><label class="form-label">Montant max (Ar) (optionnel)</label><input type="text" name="max_amount" class="form-control" value="<?= $fee->max_amount ?>"></div>
            <div class="mb-2"><label class="form-label">Frais fixe (Ar)</label><input type="text" name="flat_fee" class="form-control" value="<?= $fee->flat_fee ?>"></div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
    </form></div>
</div>
<?php endforeach ?>

<div class="modal fade" id="addFeeModal<?= $op->id ?>" tabindex="-1">
    <div class="modal-dialog"><form action="<?= base_url('operator/operations/addFee/' . $op->id) ?>" method="post" class="modal-content">
        <div class="modal-header"><h5 class="modal-title">Ajouter barème (<?= esc($op->name) ?>)</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
            <div class="mb-2"><label class="form-label">Montant min (Ar)</label><input type="text" name="min_amount" class="form-control" placeholder="0" required></div>
            <div class="mb-2"><label class="form-label">Montant max (Ar) (optionnel)</label><input type="text" name="max_amount" class="form-control" placeholder="10000"></div>
            <div class="mb-2"><label class="form-label">Frais fixe (Ar)</label><input type="text" name="flat_fee" class="form-control" placeholder="0"></div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
            <button type="submit" class="btn btn-primary">Ajouter</button>
        </div>
    </form></div>
</div>
<?php endforeach ?>
<?= $this->endSection() ?>
