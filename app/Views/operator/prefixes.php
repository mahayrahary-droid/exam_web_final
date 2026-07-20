<?= $this->extend('layout/operator') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Préfixes</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPrefixModal">+ Ajouter</button>
</div>
<table class="table table-bordered table-hover">
    <thead class="table-dark">
        <tr>
            <th>Code</th>
            <th>Label</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($prefixes as $p): ?>
        <tr>
            <td><?= esc($p->code) ?></td>
            <td><?= esc($p->label) ?></td>
            <td>
                <span class="badge bg-<?= $p->is_active ? 'success' : 'secondary' ?>">
                    <?= $p->is_active ? 'Actif' : 'Inactif' ?>
                </span>
            </td>
            <td>
                <div class="btn-group btn-group-sm">
                    <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editPrefixModal<?= $p->id ?>">Modifier</button>
                    <form action="<?= base_url('operator/prefixes/toggle/' . $p->id) ?>" method="post" class="d-inline">
                        <button class="btn btn-outline-warning"><?= $p->is_active ? 'Désactiver' : 'Activer' ?></button>
                    </form>
                    <form action="<?= base_url('operator/prefixes/delete/' . $p->id) ?>" method="post" class="d-inline" onsubmit="return confirm('Supprimer ce préfixe ?')">
                        <button class="btn btn-outline-danger">Supprimer</button>
                    </form>
                </div>
            </td>
        </tr>

        <div class="modal fade" id="editPrefixModal<?= $p->id ?>" tabindex="-1">
            <div class="modal-dialog"><form action="<?= base_url('operator/prefixes/edit/' . $p->id) ?>" method="post" class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Modifier <?= esc($p->code) ?></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label">Code</label><input type="text" name="code" class="form-control" value="<?= esc($p->code) ?>" required maxlength="3"></div>
                    <div class="mb-3"><label class="form-label">Label</label><input type="text" name="label" class="form-control" value="<?= esc($p->label) ?>" required></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form></div>
        </div>
        <?php endforeach ?>
        <?php if (empty($prefixes)): ?>
        <tr><td colspan="4" class="text-center text-muted">Aucun préfixe</td></tr>
        <?php endif ?>
    </tbody>
</table>

<div class="modal fade" id="addPrefixModal" tabindex="-1">
    <div class="modal-dialog"><form action="<?= base_url('operator/prefixes/create') ?>" method="post" class="modal-content">
        <div class="modal-header"><h5 class="modal-title">Ajouter un préfixe</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
            <div class="mb-3"><label class="form-label">Code (3 chiffres)</label><input type="text" name="code" class="form-control" placeholder="033" required maxlength="3"></div>
            <div class="mb-3"><label class="form-label">Label</label><input type="text" name="label" class="form-control" placeholder="Orange Money" required></div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
            <button type="submit" class="btn btn-primary">Ajouter</button>
        </div>
    </form></div>
</div>
<?= $this->endSection() ?>
