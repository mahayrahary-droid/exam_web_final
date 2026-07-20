<?= $this->extend('layout/client') ?>

<?= $this->section('content') ?>
<div class="client-form-wrapper">
    <div class="client-form-card">
        <div class="client-form-title">
            <i class="bi bi-send" style="font-size:1.8rem;color:var(--color-info);display:block;margin-bottom:0.35rem;"></i>
            Transfert d'argent
        </div>
        <p class="client-form-subtitle">Vers notre opérateur (033, 037) ou autres opérateurs (034, 038). Des frais s'appliquent ; une commission % est prélevée pour les transferts externes.</p>
        <form action="<?= base_url('client/transfertDo') ?>" method="post">
            <div class="mb-3">
                <label for="destinataire" class="form-label">Numéro du destinataire</label>
                <input type="tel" class="form-control form-control-lg" id="destinataire" name="destinataire"
                       placeholder="0331234567 ou 0341234567" pattern="[0-9]{10}" inputmode="numeric" required>
                <small class="text-muted">033/037 = interne · 034/038 = autre opérateur</small>
            </div>
            <div class="mb-3">
                <label for="amount" class="form-label">Montant à transférer (Ar)</label>
                <input type="number" class="form-control form-control-lg" id="amount" name="amount"
                       min="100" step="100" placeholder="1000" required>
            </div>
            <button type="submit" class="btn btn-lg w-100" style="background:var(--color-info);color:#fff;border:none;">
                <i class="bi bi-send-fill me-1"></i> Transférer
            </button>
            <a href="<?php echo base_url('client/dashboard') ?>" class="btn btn-outline-secondary w-100 mt-2">
                <i class="bi bi-arrow-left me-1"></i> Retour
            </a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
