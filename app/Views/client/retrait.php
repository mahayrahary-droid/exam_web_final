<?= $this->extend('layout/client') ?>

<?= $this->section('content') ?>
<div class="client-form-wrapper">
    <div class="client-form-card">
        <div class="client-form-title">
            <i class="bi bi-dash-circle" style="font-size:1.8rem;color:var(--color-danger);display:block;margin-bottom:0.35rem;"></i>
            Retrait d'argent
        </div>
        <p class="client-form-subtitle">Des frais peuvent s'appliquer</p>
        <form action="<?= base_url('client/retraitDo') ?>" method="post">
            <div class="mb-3">
                <label for="amount" class="form-label">Montant du retrait (Ar)</label>
                <input type="number" class="form-control form-control-lg" id="amount" name="amount"
                       min="100" step="100" placeholder="Ex: 1000" required>
            </div>
            <button type="submit" class="btn btn-lg w-100" style="background:var(--color-danger);color:#fff;border:none;">
                <i class="bi bi-dash-lg me-1"></i> Retirer
            </button>
            <a href="<?php echo base_url('client/dashboard') ?>" class="btn btn-outline-secondary w-100 mt-2">
                <i class="bi bi-arrow-left me-1"></i> Retour
            </a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
