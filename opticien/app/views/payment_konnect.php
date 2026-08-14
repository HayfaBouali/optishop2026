<!-- app/views/payment_konnect.php -->
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white text-center">
            <div class="mb-4">
                <span class="badge bg-primary text-white fs-4 px-4 py-2 rounded-pill fw-bold">Konnect Gateway</span>
                <p class="text-muted small mt-2">Simulation de paiement sécurisé en ligne (Tunisie)</p>
            </div>
            <div class="bg-light p-4 rounded-4 mb-4 text-start">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Marchand :</span>
                    <strong>OptiShop 2026</strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Montant total :</span>
                    <strong class="text-primary fs-5"><?= number_format($total, 3, '.', ' '); ?> TND</strong>
                </div>
            </div>

            <form action="<?= BASE_URL; ?>payment/confirm" method="POST">
                <input type="hidden" name="gateway" value="Konnect">
                <div class="mb-3 text-start">
                    <label class="form-label small fw-semibold">Numéro de carte bancaire</label>
                    <input type="text" class="form-control rounded-pill" value="4000 1234 5678 9010" readonly>
                </div>
                <div class="row g-2 mb-4">
                    <div class="col-6 text-start">
                        <label class="form-label small fw-semibold">Expiration</label>
                        <input type="text" class="form-control rounded-pill" value="12/28" readonly>
                    </div>
                    <div class="col-6 text-start">
                        <label class="form-label small fw-semibold">CVV</label>
                        <input type="password" class="form-control rounded-pill" value="123" readonly>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" name="payment_status" value="success" class="btn btn-primary rounded-pill py-3 fw-bold shadow-sm">
                        <i class="bi bi-lock-fill me-2"></i>Simuler un Paiement Réussi
                    </button>
                    <button type="submit" name="payment_status" value="failed" class="btn btn-outline-danger rounded-pill py-2">
                        Simuler un Échec / Annulation
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
