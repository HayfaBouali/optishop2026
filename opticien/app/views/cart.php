<!-- app/views/cart.php -->
<div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
    <h2 class="fw-bold text-dark mb-4"><i class="bi bi-cart3 text-info me-2"></i>Mon Panier</h2>

    <?php if (empty($items)): ?>
        <div class="text-center py-5">
            <i class="bi bi-cart-x display-1 text-muted opacity-25"></i>
            <h4 class="mt-4 text-dark">Votre panier est vide</h4>
            <p class="text-muted">Découvrez nos produits et commencez vos achats.</p>
            <a href="<?= BASE_URL; ?>products" class="btn btn-info rounded-pill px-4 mt-2">Voir le catalogue</a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr class="text-muted small text-uppercase">
                        <th style="width: 100px;">Produit</th>
                        <th>Détails</th>
                        <th class="text-center">Prix</th>
                        <th class="text-center" style="width: 150px;">Quantité</th>
                        <th class="text-end">Total</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr id="cart-item-<?= $item['product_id']; ?>">
                            <td>
                                <div class="bg-light rounded-3 d-flex align-items-center justify-content-center" style="height: 80px; width: 80px;">
                                    <i class="bi bi-eyeglasses text-secondary fs-2 opacity-50"></i>
                                </div>
                            </td>
                            <td>
                                <h6 class="fw-bold mb-0"><?= htmlspecialchars($item['nom']); ?></h6>
                                <small class="text-muted"><?= htmlspecialchars($item['marque']); ?> | <?= htmlspecialchars($item['couleur']); ?></small>
                            </td>
                            <td class="text-center"><?= number_format($item['prix'], 3, '.', ' '); ?> TND</td>
                            <td>
                                <div class="input-group input-group-sm">
                                    <button class="btn btn-outline-secondary rounded-start-pill update-qty" data-id="<?= $item['product_id']; ?>" data-action="minus">
                                        <i class="bi bi-dash"></i>
                                    </button>
                                    <input type="number" class="form-control text-center qty-input" value="<?= $item['quantite']; ?>" min="1" max="<?= $item['stock']; ?>" data-id="<?= $item['product_id']; ?>" readonly>
                                    <button class="btn btn-outline-secondary rounded-end-pill update-qty" data-id="<?= $item['product_id']; ?>" data-action="plus">
                                        <i class="bi bi-plus"></i>
                                    </button>
                                </div>
                            </td>
                            <td class="text-end fw-bold text-dark">
                                <span class="line-total" id="line-total-<?= $item['product_id']; ?>"><?= number_format($item['total_ligne'], 3, '.', ' '); ?></span> TND
                            </td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-outline-danger rounded-pill remove-item" data-id="<?= $item['product_id']; ?>">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="row mt-4 align-items-center">
            <div class="col-md-6 mb-3 mb-md-0">
                <a href="<?= BASE_URL; ?>products" class="btn btn-light rounded-pill">
                    <i class="bi bi-arrow-left me-2"></i>Continuer mes achats
                </a>
            </div>
            <div class="col-md-6">
                <div class="card bg-light border-0 rounded-4 p-4">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Sous-total</span>
                        <span class="fw-bold"><span id="cart-subtotal"><?= number_format($total, 3, '.', ' '); ?></span> TND</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Livraison</span>
                        <span class="text-success fw-bold">Gratuite</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0">Total TTC</h5>
                        <h4 class="fw-bold text-info mb-0"><span id="cart-total"><?= number_format($total, 3, '.', ' '); ?></span> TND</h4>
                    </div>
                    <a href="<?= BASE_URL; ?>checkout" class="btn btn-info btn-lg text-dark fw-bold rounded-pill w-100 shadow-sm">
                        Commander <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script src="<?= BASE_URL; ?>js/cart.js"></script>
