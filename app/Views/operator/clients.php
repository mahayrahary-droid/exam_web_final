<?= $this->extend('layout/operator') ?>
<?= $this->section('content') ?>
<div class="operator-page-header">
    <h2 class="operator-page-title"><i class="bi bi-people me-1"></i> Comptes clients</h2>
    <button class="btn btn-accent" data-bs-toggle="modal" data-bs-target="#addClientModal">
        <i class="bi bi-plus-lg me-1"></i> Ajouter client
    </button>
</div>

<div class="operator-table-card">
    <table class="table table-hover mb-0">
        <thead class="table-dark">
            <tr>
                <th>Téléphone</th>
                <th>Nom</th>
                <th class="text-end">Solde (Ar)</th>
                <th>Statut</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($clients as $c): ?>
            <tr>
                <td><strong><?php echo esc($c->phone) ?></strong></td>
                <td><?php echo esc($c->name ?? '-') ?></td>
                <td class="text-end tabular-nums <?php echo $c->balance < 0 ? 'text-danger' : '' ?>">
                    <?php echo number_format($c->balance, 0, ',', ' ') ?>
                </td>
                <td>
                    <span class="badge bg-<?= $c->is_active ? 'success' : 'danger' ?>">
                        <i class="bi <?= $c->is_active ? 'bi-check-circle-fill' : 'bi-x-circle-fill' ?>"></i>
                        <?= $c->is_active ? 'Actif' : 'Suspendu' ?>
                    </span>
                </td>
                <td>
                    <div style="display:flex;gap:0.4rem;flex-wrap:wrap;">
                        <form action="<?= base_url('operator/clients/toggle/' . $c->id) ?>" method="post" class="d-inline">
                            <button class="btn btn-sm btn-outline-<?= $c->is_active ? 'warning' : 'success' ?>">
                                <i class="bi <?= $c->is_active ? 'bi-pause-circle' : 'bi-play-circle' ?> me-1"></i><?= $c->is_active ? 'Suspendre' : 'Activer' ?>
                            </button>
                        </form>
                        <form action="<?= base_url('operator/clients/delete/' . $c->id) ?>" method="post" class="d-inline" onsubmit="return confirm('Supprimer le client <?= esc($c->phone) ?> et tout son historique ?')">
                            <button class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash me-1"></i>Supprimer
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach ?>
            <?php if (empty($clients)): ?>
            <tr><td colspan="5" class="text-center text-muted py-4">
                <i class="bi bi-inbox d-block mb-1" style="font-size:1.3rem;"></i> Aucun client
            </td></tr>
            <?php endif ?>
        </tbody>
    </table>
</div>

<div class="modal fade" id="addClientModal" tabindex="-1">
    <div class="modal-dialog"><form action="<?= base_url('operator/clients/create') ?>" method="post" class="modal-content">
        <div class="modal-header"><h5 class="modal-title"><i class="bi bi-person-plus me-1"></i> Ajouter un client</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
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
            <button type="submit" class="btn btn-accent"><i class="bi bi-plus-lg me-1"></i> Ajouter</button>
        </div>
    </form></div>
</div>
<?= $this->endSection() ?>
