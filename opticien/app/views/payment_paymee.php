<!-- app/views/payment_paymee.php -->
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white text-center">
            <div class="mb-4">
                <span class="badge bg-success text-white fs-4 px-4 py-2 rounded-pill fw-bold">Paymee Checkout</span>
                <p class="text-muted small mt-2">Portefeuille numérique & Paiement mobile</p>
            </div>
            <div class="bg-light p-4 rounded-4 mb-4 text-start">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Boutique :</span>
                    <strong>OptiShop 2026</strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Montant à régler :</span>
                    <strong class="text-success fs-5"><?= number_format($total, 3, '.', ' '); ?> TND</strong>
                </div>
            </div>

            <div class="mb-4">
                <div class="p-3 bg-white border rounded-3 d-inline-block shadow-sm">
                    <i class="bi bi-qr-code display-1 text-dark"></i>
                </div>
                <p class="small text-muted mt-2">Scannez le QR code avec votre application bancaire tunisienne</p>
            </div>

            <form action="<?= BASE_URL; ?>payment/confirm" method="POST">
                <input type="hidden" name="gateway" value="Paymee">
                <div class="d-grid gap-2">
                    <button type="submit" name="payment_status" value="success" class="btn btn-success rounded-pill py-3 fw-bold shadow-sm">
                        <i class="bi bi-check-circle me-2"></i>Valider le Paiement Paymee
                    </button>
                    <button type="submit" name="payment_status" value="failed" class="btn btn-outline-danger rounded-pill py-2">
                        Annuler la transaction
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
