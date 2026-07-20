<?= $this->extend('layout/client') ?>

<?= $this->section('content') ?>
<div class="client-form-wrapper">
    <div class="client-form-card">
        <div class="client-login-title">
            <i class="bi bi-wallet2" style="font-size:2rem;color:var(--color-primary);display:block;margin-bottom:0.5rem;"></i>
            Connexion
        </div>
        <form action="<?php echo base_url('client/authenticate') ?>" method="post">
            <div class="mb-3">
                <label for="phone" class="form-label">Numéro de téléphone</label>
                <input type="tel" class="form-control form-control-lg" id="phone" name="phone"
                       placeholder="Ex: 0331234567" pattern="[0-9]{10}" inputmode="numeric" required autofocus>
                <div class="form-text">Entrez votre numéro à 10 chiffres pour vous connecter.</div>
            </div>
            <button type="submit" class="btn btn-primary btn-lg w-100">
                <i class="bi bi-box-arrow-in-right me-1"></i> Se connecter
            </button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
