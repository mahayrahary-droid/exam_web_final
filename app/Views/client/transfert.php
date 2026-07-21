<?= $this->extend('layout/client') ?>

<?= $this->section('content') ?>
<div class="client-form-wrapper">
    <div class="client-form-card">
        <div class="client-form-title">
            <i class="bi bi-send" style="font-size:1.8rem;color:var(--color-info);display:block;margin-bottom:0.35rem;"></i>
            Transfert d'argent
        </div>
        <p class="client-form-subtitle">Vers notre opérateur (033, 037) ou autres opérateurs (034, 038). Des frais s'appliquent ; une commission % est prélevée pour les transferts externes.</p>

        <div class="btn-group w-100 mb-4" role="group">
            <input type="radio" class="btn-check" name="mode" id="mode-simple" value="simple" checked onchange="toggleMode()">
            <label class="btn btn-outline-primary" for="mode-simple"><i class="bi bi-send me-1"></i> Envoi simple</label>
            <input type="radio" class="btn-check" name="mode" id="mode-multiple" value="multiple" onchange="toggleMode()">
            <label class="btn btn-outline-primary" for="mode-multiple"><i class="bi bi-people me-1"></i> Envoi multiple</label>
        </div>

        <!-- Simple transfer form -->
        <div id="form-simple">
            <form action="<?= base_url('client/transfertDo') ?>" method="post">
                <div class="mb-3">
                    <label for="destinataire" class="form-label">Numéro du destinataire</label>
                    <input type="tel" class="form-control form-control-lg" id="destinataire" name="destinataire"
                           placeholder="Ex: 0331234567 ou 0341234567" pattern="[0-9]{10}" inputmode="numeric" required>
                    <small class="text-muted">033/037 = interne · 034/038 = autre opérateur</small>
                </div>
                <div class="mb-3">
                    <label for="amount" class="form-label">Montant à transférer (Ar)</label>
                    <input type="number" class="form-control form-control-lg" id="amount" name="amount"
                           min="100" step="100" placeholder="Ex: 1000" required oninput="updateFeeDisplay()">
                </div>
                <div class="mb-3">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="include_fee" name="include_fee" value="1" onchange="updateFeeDisplay()">
                        <label class="form-check-label" for="include_fee">
                            Offrir les frais de retrait au destinataire (il reçoit le montant + frais de retrait)
                        </label>
                    </div>
                </div>
                <div id="fee-display" class="alert alert-info d-none mb-3">
                    <small id="fee-text"></small>
                </div>
                <button type="submit" class="btn btn-lg w-100" style="background:var(--color-info);color:#fff;border:none;">
                    <i class="bi bi-send-fill me-1"></i> Transférer
                </button>
                <a href="<?php echo base_url('client/dashboard') ?>" class="btn btn-outline-secondary w-100 mt-2">
                    <i class="bi bi-arrow-left me-1"></i> Retour
                </a>
            </form>
        </div>

        <!-- Multiple transfer form -->
        <div id="form-multiple" class="d-none">
            <form action="<?= base_url('client/transfertMultipleDo') ?>" method="post">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="num_recipients" class="form-label">Nombre de destinataires</label>
                        <input type="number" class="form-control form-control-lg" id="num_recipients" name="num_recipients"
                               min="2" max="10" placeholder="Ex: 3" required oninput="updateMultipleFields()">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="total_amount" class="form-label">Montant total à envoyer (Ar)</label>
                        <input type="number" class="form-control form-control-lg" id="total_amount" name="total_amount"
                               min="200" step="100" placeholder="Ex: 3000" required oninput="updateMultipleFields()">
                    </div>
                </div>
                <div id="recipient-per-recipient" class="alert alert-secondary mb-3 d-none">
                    <small id="per-recipient-text"></small>
                </div>
                <div id="recipients-container"></div>
                <div class="mb-3">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="include_fee_multiple" name="include_fee" value="1" onchange="updateMultipleFields()">
                        <label class="form-check-label" for="include_fee_multiple">
                            Offrir les frais de retrait aux destinataires (ils reçoivent le montant + frais de retrait)
                        </label>
                    </div>
                </div>
                <button type="submit" class="btn btn-lg w-100" style="background:var(--color-info);color:#fff;border:none;">
                    <i class="bi bi-people-fill me-1"></i> Envoyer à plusieurs
                </button>
                <a href="<?php echo base_url('client/dashboard') ?>" class="btn btn-outline-secondary w-100 mt-2">
                    <i class="bi bi-arrow-left me-1"></i> Retour
                </a>
            </form>
        </div>
    </div>
</div>

<script>
    const promotionPercent = <?= (new \App\Models\SettingModel()) -> getInternalTransferFeePromotionPercent()?>;
function toggleMode() {
    var simple = document.getElementById('mode-simple').checked;
    document.getElementById('form-simple').classList.toggle('d-none', !simple);
    document.getElementById('form-multiple').classList.toggle('d-none', simple);
}

const feeTiers = {
    default: [
        { min: 0, max: 10000, fee: 50 },
        { min: 10001, max: 50000, fee: 100 },
        { min: 50001, max: 100000, fee: 300 },
        { min: 100001, max: 500000, fee: 500 },
        { min: 500001, max: null, fee: 1000 }
    ]
};

function getFee(amount, applyPromotion = false) {
    let fee = 0;
    for (const tier of feeTiers.default) {
        if (amount >= tier.min && (tier.max === null || amount <= tier.max)) {
            fee = tier.fee;
            break;
        }
    }
    if (applyPromotion && promotionPercent > 0) {
        fee = Math.round(fee * (1 - promotionPercent / 100)*100) / 100;
    }
    return fee;
}

document.getElementById('destinataire').addEventListener('input', function() {
    const phone = this.value;
    const isInternal = phone.startsWith('033') || phone.startsWith('037');
    updateFeeDisplay(isInternal);
});

function updateFeeDisplay() {
    const amountInput = document.getElementById('amount');
    const includeFee = document.getElementById('include_fee').checked;
    const transferFee = getFee(amount, isInternal);
    const retraitFee = getFee(amount, false);
    const feeDisplay = document.getElementById('fee-display');
    const feeText = document.getElementById('fee-text');
    
    const amount = parseFloat(amountInput.value) || 0;
    if (amount <= 0) {
        feeDisplay.classList.add('d-none');
        return;
    }
    
    const transferFee = getFee(amount);
    const retraitFee = getFee(amount);
    
    if (includeFee) {
        const total = amount + transferFee + retraitFee;
        feeText.innerHTML = 'Frais de transfert: <strong>' + transferFee + ' Ar</strong> | Frais de retrait offerts: <strong>' + retraitFee + ' Ar</strong> | Total débité: <strong>' + total + ' Ar</strong> | Destinataire reçoit: <strong>' + (amount + retraitFee) + ' Ar</strong>';
    } else {
        const total = amount + transferFee;
        feeText.innerHTML = 'Frais de transfert: <strong>' + transferFee + ' Ar</strong> | Total débité: <strong>' + total + ' Ar</strong> | Destinataire reçoit: <strong>' + amount + ' Ar</strong>';
    }
    
    feeDisplay.classList.remove('d-none');
}

function updateMultipleFields() {
    const num = parseInt(document.getElementById('num_recipients').value) || 0;
    const total = parseFloat(document.getElementById('total_amount').value) || 0;
    const container = document.getElementById('recipients-container');
    const perRecipientDiv = document.getElementById('recipient-per-recipient');
    const perRecipientText = document.getElementById('per-recipient-text');
    const includeFee = document.getElementById('include_fee_multiple').checked;
    
    container.innerHTML = '';
    
    if (num < 2 || total <= 0) {
        perRecipientDiv.classList.add('d-none');
        return;
    }
    
    const perRecipient = Math.floor(total / num);
    const transferFee = getFee(perRecipient);
    const retraitFee = getFee(perRecipient);
    
    let perRecipientDisplay, totalDeducted;
    
    if (includeFee) {
        perRecipientDisplay = perRecipient + retraitFee;
        totalDeducted = perRecipient * num + transferFee * num + retraitFee * num;
    } else {
        perRecipientDisplay = perRecipient;
        totalDeducted = perRecipient * num + transferFee * num;
    }
    
    perRecipientText.innerHTML = 'Chaque destinataire reçoit: <strong>' + perRecipientDisplay + ' Ar</strong>' + 
        (includeFee ? ' (frais de retrait offerts: +' + retraitFee + ' Ar)' : '') +
        ' | Frais de transfert par transfert: <strong>' + transferFee + ' Ar</strong>' +
        ' | Total frais de transfert: <strong>' + (transferFee * num) + ' Ar</strong>' +
        (includeFee ? ' | Total frais de retrait offerts: <strong>' + (retraitFee * num) + ' Ar</strong>' : '') +
        ' | Total débité: <strong>' + totalDeducted + ' Ar</strong>';
    perRecipientDiv.classList.remove('d-none');
    
    for (let i = 1; i <= num; i++) {
        const div = document.createElement('div');
        div.className = 'mb-2';
        div.innerHTML = `
            <label class="form-label small mb-0">Destinataire ${i}</label>
            <input type="tel" class="form-control" name="recipients[]" 
                   placeholder="0331234567" pattern="[0-9]{10}" inputmode="numeric" required>
        `;
        container.appendChild(div);
    }
}
</script>
<?= $this->endSection() ?>
