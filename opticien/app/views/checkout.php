<!-- app/views/checkout.php -->
<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
            <div class="d-flex justify-content-between mb-4 position-relative">
                <div class="text-center step-indicator active" id="step-tab-1" style="flex: 1;">
                    <div class="badge rounded-circle bg-info text-dark p-3 fs-6 mb-1"><i class="bi bi-geo-alt-fill"></i></div>
                    <div class="small fw-bold text-dark">1. Livraison</div>
                </div>
                <div class="text-center step-indicator" id="step-tab-2" style="flex: 1;">
                    <div class="badge rounded-circle bg-light text-secondary border p-3 fs-6 mb-1"><i class="bi bi-credit-card-2-front"></i></div>
                    <div class="small fw-bold text-muted">2. Paiement</div>
                </div>
                <div class="text-center step-indicator" id="step-tab-3" style="flex: 1;">
                    <div class="badge rounded-circle bg-light text-secondary border p-3 fs-6 mb-1"><i class="bi bi-check2-circle"></i></div>
                    <div class="small fw-bold text-muted">3. Confirmation</div>
                </div>
            </div>
            
            <form action="<?= BASE_URL; ?>checkout/process" method="POST" id="checkout-form">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token; ?>">

                <!-- Étape 1 -->
                <div id="step-1" class="step-content">
                    <h5 class="fw-bold text-dark mb-3"><i class="bi bi-truck text-info me-2"></i>Informations de livraison</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nom</label>
                            <input type="text" class="form-control rounded-pill" name="nom" value="<?= htmlspecialchars($user['nom'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Prénom</label>
                            <input type="text" class="form-control rounded-pill" name="prenom" value="<?= htmlspecialchars($user['prenom'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Email</label>
                            <input type="email" class="form-control rounded-pill" name="email" value="<?= htmlspecialchars($user['email'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Téléphone</label>
                            <input type="tel" class="form-control rounded-pill" name="tel" value="<?= htmlspecialchars($user['tel'] ?? ''); ?>" placeholder="+216 20 000 000" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Adresse complète</label>
                            <textarea class="form-control rounded-4" name="adresse" rows="2" placeholder="Rue, Ville, CP..." required><?= htmlspecialchars($user['adresse'] ?? ''); ?></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Notes / Ordonnance (Optionnel)</label>
                            <textarea class="form-control rounded-4" name="notes" rows="2" placeholder="Précisions de correction ou montage..."></textarea>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end mt-4">
                        <button type="button" class="btn btn-info px-4 rounded-pill fw-bold text-dark" onclick="goToStep(2)">
                            Continuer vers le paiement <i class="bi bi-arrow-right ms-1"></i>
                        </button>
                    </div>
                </div>
                <!-- Étape 2 -->
                <div id="step-2" class="step-content d-none">
                    <h5 class="fw-bold text-dark mb-3"><i class="bi bi-wallet2 text-info me-2"></i>Choisissez votre mode de paiement</h5>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <div class="card p-3 rounded-4 border-2 h-100 payment-card cursor-pointer text-center" onclick="selectPayment('Konnect', this)">
                                <i class="bi bi-credit-card fs-1 text-primary mb-2"></i>
                                <h6 class="fw-bold mb-1">Konnect</h6>
                                <p class="small text-muted mb-0">Carte bancaire</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card p-3 rounded-4 border-2 h-100 payment-card cursor-pointer text-center" onclick="selectPayment('Paymee', this)">
                                <i class="bi bi-qr-code-scan fs-1 text-success mb-2"></i>
                                <h6 class="fw-bold mb-1">Paymee</h6>
                                <p class="small text-muted mb-0">Portefeuille digital</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card p-3 rounded-4 border-2 h-100 payment-card cursor-pointer text-center border-info bg-light" onclick="selectPayment('COD', this)">
                                <i class="bi bi-cash-stack fs-1 text-warning mb-2"></i>
                                <h6 class="fw-bold mb-1">Livraison</h6>
                                <p class="small text-muted mb-0">Paiement en espèces</p>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="mode_paiement" id="selected-payment" value="COD">

                    <div class="d-flex justify-content-between mt-4">
                        <button type="button" class="btn btn-light px-4 rounded-pill" onclick="goToStep(1)"><i class="bi bi-arrow-left me-1"></i> Retour</button>
                        <button type="button" class="btn btn-info px-4 rounded-pill fw-bold text-dark" onclick="goToStep(3)">Vérifier la commande <i class="bi bi-arrow-right ms-1"></i></button>
                    </div>
                </div>

                <!-- Étape 3 -->
                <div id="step-3" class="step-content d-none">
                    <h5 class="fw-bold text-dark mb-3"><i class="bi bi-shield-check text-info me-2"></i>Vérification et validation</h5>
                    <div class="bg-light p-3 rounded-4 mb-4">
                        <div class="row">
                            <div class="col-md-6 mb-2"><span class="small text-muted d-block">Destinataire :</span><strong id="recap-nom"></strong></div>
                            <div class="col-md-6 mb-2"><span class="small text-muted d-block">Téléphone :</span><strong id="recap-tel"></strong></div>
                            <div class="col-12 mb-2"><span class="small text-muted d-block">Adresse :</span><strong id="recap-adresse"></strong></div>
                            <div class="col-12"><span class="small text-muted d-block">Paiement :</span><span class="badge bg-dark text-info fs-6 px-3 py-2 mt-1" id="recap-payment">Paiement à la livraison</span></div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between mt-4">
                        <button type="button" class="btn btn-light px-4 rounded-pill" onclick="goToStep(2)"><i class="bi bi-arrow-left me-1"></i> Modifier</button>
                        <button type="submit" class="btn btn-success px-5 py-3 rounded-pill fw-bold shadow-sm"><i class="bi bi-check-circle-fill me-2"></i>Confirmer & Commander (<?= number_format($total, 3, '.', ' '); ?> TND)</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!-- Récapitulatif latéral -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white sticky-top" style="top: 2rem;">
            <h5 class="fw-bold text-dark mb-3"><i class="bi bi-bag-check text-info me-2"></i>Votre Panier</h5>
            <div class="overflow-auto mb-3" style="max-height: 260px;">
                <?php foreach ($items as $it): ?>
                    <div class="d-flex align-items-center justify-content-between border-bottom py-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-secondary rounded-pill"><?= $it['quantite']; ?>x</span>
                            <div>
                                <div class="small fw-bold text-dark text-truncate" style="max-width: 140px;"><?= htmlspecialchars($it['nom']); ?></div>
                                <div class="text-muted" style="font-size: 0.75rem;"><?= htmlspecialchars($it['marque']); ?></div>
                            </div>
                        </div>
                        <span class="small fw-bold"><?= number_format($it['total_ligne'], 3, '.', ' '); ?> TND</span>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted">Sous-total :</span>
                <span class="fw-semibold"><?= number_format($total, 3, '.', ' '); ?> TND</span>
            </div>
            <div class="d-flex justify-content-between mb-3">
                <span class="text-muted">Frais de port :</span>
                <span class="text-success fw-bold">Gratuit</span>
            </div>
            <hr>
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0">Total TTC :</h6>
                <h5 class="fw-bold text-info mb-0"><?= number_format($total, 3, '.', ' '); ?> TND</h5>
            </div>
        </div>
    </div>
</div>

<script>
function goToStep(step) {
    if (step === 2) {
        const nom = document.querySelector('input[name="nom"]').value.trim();
        const prenom = document.querySelector('input[name="prenom"]').value.trim();
        const email = document.querySelector('input[name="email"]').value.trim();
        const tel = document.querySelector('input[name="tel"]').value.trim();
        const adresse = document.querySelector('textarea[name="adresse"]').value.trim();
        if (!nom || !prenom || !email || !tel || !adresse) {
            alert('Veuillez remplir tous les champs de livraison obligatoires.');
            return;
        }
    }
    if (step === 3) {
        const nom = document.querySelector('input[name="nom"]').value.trim();
        const prenom = document.querySelector('input[name="prenom"]').value.trim();
        const tel = document.querySelector('input[name="tel"]').value.trim();
        const adresse = document.querySelector('textarea[name="adresse"]').value.trim();
        const mode = document.getElementById('selected-payment').value;

        document.getElementById('recap-nom').textContent = prenom + ' ' + nom;
        document.getElementById('recap-tel').textContent = tel;
        document.getElementById('recap-adresse').textContent = adresse;
        document.getElementById('recap-payment').textContent = (mode === 'COD') ? 'Paiement à la livraison' : 'Paiement en ligne via ' + mode;
    }

    document.querySelectorAll('.step-content').forEach(el => el.classList.add('d-none'));
    document.getElementById('step-' + step).classList.remove('d-none');

    for (let i = 1; i <= 3; i++) {
        const tab = document.getElementById('step-tab-' + i);
        const badge = tab.querySelector('.badge');
        if (i <= step) {
            badge.className = 'badge rounded-circle bg-info text-dark p-3 fs-6 mb-1';
            tab.querySelector('div:last-child').className = 'small fw-bold text-dark';
        } else {
            badge.className = 'badge rounded-circle bg-light text-secondary border p-3 fs-6 mb-1';
            tab.querySelector('div:last-child').className = 'small fw-bold text-muted';
        }
    }
}

function selectPayment(mode, card) {
    document.querySelectorAll('.payment-card').forEach(c => c.classList.remove('border-info', 'bg-light'));
    card.classList.add('border-info', 'bg-light');
    document.getElementById('selected-payment').value = mode;
}
</script>
<style>.cursor-pointer { cursor: pointer; }</style>
</div>
