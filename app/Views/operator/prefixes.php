<?= $this->extend('layout/operator') ?>
<?= $this->section('content') ?>
<div class="operator-page-header">
    <h2 class="operator-page-title"><i class="bi bi-telephone-forward me-1"></i> Préfixes</h2>
    <button class="btn btn-accent" data-bs-toggle="modal" data-bs-target="#addPrefixModal">
        <i class="bi bi-plus-lg me-1"></i> Ajouter
    </button>
</div>

<div class="alert alert-info">
    <i class="bi bi-info-circle me-1"></i>
    <strong>Notre opérateur</strong> : préfixes 033 et 037 (connexion client, transferts internes).
    <strong>Autres opérateurs</strong> : ex. 034, 038 (transferts inter-opérateurs avec commission).
</div>

<div class="operator-table-card">
    <table class="table table-hover mb-0">
        <thead class="table-dark">
            <tr>
                <th>Code</th>
                <th>Label</th>
                <th>Type</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($prefixes as $p): ?>
            <tr>
                <td><strong><?php echo esc($p->code) ?></strong></td>
                <td><?php echo esc($p->label) ?></td>
                <td>
                    <?php if ($p->type === 'own'): ?>
                        <span class="badge bg-primary"><i class="bi bi-house-fill me-1"></i>Notre opérateur</span>
                    <?php else: ?>
                        <span class="badge bg-warning text-dark"><i class="bi bi-globe2 me-1"></i>Autre opérateur</span>
                    <?php endif ?>
                </td>
                <td>
                    <span class="badge bg-<?= $p->is_active ? 'success' : 'secondary' ?>">
                        <i class="bi <?= $p->is_active ? 'bi-check-circle-fill' : 'bi-x-circle-fill' ?>"></i>
                        <?= $p->is_active ? 'Actif' : 'Inactif' ?>
                    </span>
                </td>
                <td>
                    <div style="display:flex;gap:0.4rem;flex-wrap:wrap;">
                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editPrefixModal<?= $p->id ?>">
                            <i class="bi bi-pencil me-1"></i>Modifier
                        </button>
                        <form action="<?= base_url('operator/prefixes/toggle/' . $p->id) ?>" method="post" class="d-inline">
                            <button class="btn btn-sm btn-outline-<?= $p->is_active ? 'warning' : 'success' ?>">
                                <i class="bi <?= $p->is_active ? 'bi-pause-circle' : 'bi-play-circle' ?> me-1"></i><?= $p->is_active ? 'Désactiver' : 'Activer' ?>
                            </button>
                        </form>
                        <form action="<?= base_url('operator/prefixes/delete/' . $p->id) ?>" method="post" class="d-inline" onsubmit="return confirm('Supprimer ce préfixe ?')">
                            <button class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash me-1"></i>Supprimer
                            </button>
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
                        <div class="mb-3">
                            <label class="form-label">Type</label>
                            <select name="type" class="form-select" required>
                                <option value="own" <?= $p->type === 'own' ? 'selected' : '' ?>>Notre opérateur (033, 037)</option>
                                <option value="other" <?= $p->type === 'other' ? 'selected' : '' ?>>Autre opérateur (034, 038)</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> Enregistrer</button>
                    </div>
                </form></div>
            </div>
            <?php endforeach ?>
            <?php if (empty($prefixes)): ?>
            <tr><td colspan="5" class="text-center text-muted py-4">
                <i class="bi bi-inbox d-block mb-1" style="font-size:1.3rem;"></i> Aucun préfixe
            </td></tr>
            <?php endif ?>
        </tbody>
    </table>
</div>

<div class="modal fade" id="addPrefixModal" tabindex="-1">
    <div class="modal-dialog"><form action="<?= base_url('operator/prefixes/create') ?>" method="post" class="modal-content">
        <div class="modal-header"><h5 class="modal-title"><i class="bi bi-plus-circle me-1"></i> Ajouter un préfixe</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
            <div class="mb-3"><label class="form-label">Code (3 chiffres)</label><input type="text" name="code" class="form-control" placeholder="033" required maxlength="3"></div>
            <div class="mb-3"><label class="form-label">Label</label><input type="text" name="label" class="form-control" placeholder="Notre opérateur" required></div>
            <div class="mb-3">
                <label class="form-label">Type</label>
                <select name="type" class="form-select" required>
                    <option value="own">Notre opérateur (033, 037)</option>
                    <option value="other">Autre opérateur (034, 038)</option>
                </select>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
            <button type="submit" class="btn btn-accent"><i class="bi bi-plus-lg me-1"></i> Ajouter</button>
        </div>
    </form></div>
</div>
<?= $this->endSection() ?>
