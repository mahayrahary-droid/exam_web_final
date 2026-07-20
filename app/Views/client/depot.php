<?= $this->extend('layout/client') ?>

<?= $this->section('content') ?>
<div class="client-form-wrapper">
    <div class="client-form-card">
        <div class="client-form-title">
            <i class="bi bi-plus-circle" style="font-size:1.8rem;color:var(--color-success);display:block;margin-bottom:0.35rem;"></i>
            Dépôt d'argent
        </div>
        <p class="client-form-subtitle">L'argent est crédité instantanément</p>
        <form action="<?php echo base_url('client/depotDo') ?>" method="post">
            <div class="mb-3">
                <label for="amount" class="form-label">Montant du dépôt (Ar)</label>
                <input type="number" class="form-control form-control-lg" id="amount" name="amount"
                       min="100" step="100" placeholder="Ex: 1000" required>
            </div>
            <button type="submit" class="btn btn-lg w-100" style="background:var(--color-success);color:#fff;border:none;">
                <i class="bi bi-plus-lg me-1"></i> Déposer
            </button>
            <a href="<?= base_url('client/dashboard') ?>" class="btn btn-outline-secondary w-100 mt-2">
                <i class="bi bi-arrow-left me-1"></i> Retour
            </a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
