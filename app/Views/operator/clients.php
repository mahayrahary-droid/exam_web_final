<?= $this->extend('layout/operator') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Situation des comptes clients</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addClientModal">+ Ajouter client</button>
</div>
<table class="table table-bordered table-hover">
    <thead class="table-dark">
        <tr>
            <th>Téléphone</th>
            <th>Nom</th>
            <th>Solde (Ar)</th>
            <th>Statut</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($clients as $c): ?>
        <tr>
            <td><?= esc($c->phone) ?></td>
            <td><?= esc($c->name ?? '-') ?></td>
            <td class="text-end <?= $c->balance < 0 ? 'text-danger' : '' ?>">
                <?= number_format($c->balance, 0, ',', ' ') ?>
            </td>
            <td>
                <span class="badge bg-<?= $c->is_active ? 'success' : 'danger' ?>">
                    <?= $c->is_active ? 'Actif' : 'Suspendu' ?>
                </span>
            </td>
            <td>
                <form action="<?= base_url('operator/clients/toggle/' . $c->id) ?>" method="post">
                    <button class="btn btn-sm btn-outline-<?= $c->is_active ? 'warning' : 'success' ?>">
                        <?= $c->is_active ? 'Suspendre' : 'Activer' ?>
                    </button>
                </form>
            </td>
        </tr>
        <?php endforeach ?>
        <?php if (empty($clients)): ?>
        <tr><td colspan="5" class="text-center text-muted">Aucun client</td></tr>
        <?php endif ?>
    </tbody>
</table>

<div class="modal fade" id="addClientModal" tabindex="-1">
    <div class="modal-dialog"><form action="<?= base_url('operator/clients/create') ?>" method="post" class="modal-content">
        <div class="modal-header"><h5 class="modal-title">Ajouter un client</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
            <div class="mb-3">
                <label class="form-label">Numéro de téléphone (10 chiffres)</label>
                <input type="text" name="phone" class="form-control" placeholder="0331234567" required maxlength="10">
            </div>
            <div class="mb-3">
                <label class="form-label">Nom (optionnel)</label>
                <input type="text" name="name" class="form-control" placeholder="Nom du client">
            </div>
            <div class="mb-3">
                <label class="form-label">Solde initial (Ar)</label>
                <input type="text" name="balance" class="form-control" placeholder="0">
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
            <button type="submit" class="btn btn-primary">Ajouter</button>
        </div>
    </form></div>
</div>
<?= $this->endSection() ?>
