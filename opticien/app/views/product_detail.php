<!-- app/views/product_detail.php -->
<div class="row mb-4">
    <div class="col-md-6 mb-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white text-center">
            <?php $imgs = json_decode($product['images'], true) ?: ['default.jpg']; ?>
            <div class="bg-light rounded-3 mb-3 d-flex align-items-center justify-content-center" style="height: 250px; position: relative;">
                <i class="bi bi-eyeglasses text-secondary display-1 opacity-25"></i>
                <span class="position-absolute top-0 start-0 m-3 badge bg-dark text-info px-3 py-2 fw-bold fs-6 shadow-sm"><?= number_format($product['prix'], 3, '.', ' '); ?> TND</span>
            </div>
            <?php if (count($imgs) > 1): ?>
                <div class="d-flex gap-2 justify-content-center">
                    <?php foreach ($imgs as $i): ?>
                        <div class="p-2 border rounded-3 bg-light" style="width: 60px; height: 50px; display: flex; align-items: center; justify-content: center; cursor: pointer;">
                            <i class="bi bi-eyeglasses text-secondary fs-5"></i>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100 d-flex flex-column">
            <div class="mb-3">
                <span class="badge bg-light text-dark text-uppercase border px-2 py-1 small mb-2"><?= htmlspecialchars($product['categorie_nom']); ?></span>
                <h2 class="fw-bold text-dark"><?= htmlspecialchars($product['nom']); ?></h2>
                <p class="lead text-info fw-bold mb-0"><?= htmlspecialchars($product['marque']); ?></p>
            </div>
            <hr class="my-2">
            <div class="mb-3">
                <div class="fs-3 fw-bold text-dark mb-1"><?= number_format($product['prix'], 3, '.', ' '); ?> TND</div>
                <?php if ($product['stock'] == 0): ?><span class="badge bg-danger rounded-pill px-3 py-2 fw-bold"><?= htmlspecialchars($translations['stock_out'] ?? 'Rupture de stock'); ?></span>
                <?php elseif ($product['stock'] <= 10): ?><span class="badge bg-warning text-dark rounded-pill px-3 py-2 fw-bold"><?= htmlspecialchars($translations['stock_limited'] ?? 'Stock limité'); ?> (<?= $product['stock']; ?> <?= htmlspecialchars($translations['remaining'] ?? 'restants !'); ?>)</span>
                <?php else: ?><span class="badge bg-success rounded-pill px-3 py-2 fw-bold"><?= htmlspecialchars($translations['stock_available'] ?? 'En stock'); ?></span><?php endif; ?>
            </div>
            <div class="mb-3">
                <h6 class="fw-bold text-dark"><?= htmlspecialchars($translations['description'] ?? 'Description'); ?></h6>
                <p class="text-secondary small mb-0"><?= nl2br(htmlspecialchars($product['description'])); ?></p>
            </div>
            <div class="mt-auto">
                <form action="<?= BASE_URL; ?>cart/add" method="POST">
                    <input type="hidden" name="product_id" value="<?= $product['id']; ?>">
                    <div class="row g-2 align-items-center mb-3">
                        <div class="col-auto"><label class="col-form-label fw-semibold"><?= htmlspecialchars($translations['quantity'] ?? 'Quantité :'); ?></label></div>
                        <div class="col-auto" style="width: 80px;">
                            <input type="number" class="form-control" name="quantity" value="1" min="1" max="<?= $product['stock']; ?>" <?= ($product['stock'] == 0) ? 'disabled' : ''; ?>>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-info text-dark w-100 fw-bold rounded-pill shadow-sm" <?= ($product['stock'] == 0) ? 'disabled' : ''; ?>><i class="bi bi-cart-plus-fill me-2"></i><?= htmlspecialchars($translations['add_to_cart'] ?? 'Ajouter au Panier'); ?></button>
                </form>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
            <h5 class="fw-bold text-dark mb-3"><i class="bi bi-info-circle text-info me-2"></i><?= htmlspecialchars($translations['specifications'] ?? 'Caractéristiques'); ?></h5>
            <table class="table table-striped table-hover mb-0 small">
                <tbody>
                    <tr><td class="fw-semibold text-secondary" style="width: 40%;"><?= htmlspecialchars($translations['brand'] ?? 'Marque'); ?></td><td><?= htmlspecialchars($product['marque'] ?? 'N/A'); ?></td></tr>
                    <tr><td class="fw-semibold text-secondary"><?= htmlspecialchars($translations['filter_color'] ?? 'Couleur'); ?></td><td><?= htmlspecialchars($product['couleur'] ?? 'N/A'); ?></td></tr>
                    <tr><td class="fw-semibold text-secondary"><?= htmlspecialchars($translations['gender'] ?? 'Genre'); ?></td><td>
                        <?php 
                            $genreKey = 'gender_' . strtolower($product['genre'] ?? '');
                            $genreLabel = $translations[$genreKey] ?? ($product['genre'] ?? 'N/A');
                        ?>
                        <?= htmlspecialchars($genreLabel); ?>
                    </td></tr>
                    <tr><td class="fw-semibold text-secondary"><?= htmlspecialchars($translations['material'] ?? 'Matière'); ?></td><td><?= htmlspecialchars($product['matiere'] ?? 'N/A'); ?></td></tr>
                    <tr><td class="fw-semibold text-secondary"><?= htmlspecialchars($translations['shape'] ?? 'Forme'); ?></td><td><?= htmlspecialchars($product['forme'] ?? 'N/A'); ?></td></tr>
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-md-6 mb-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
            <h5 class="fw-bold text-dark mb-3"><i class="bi bi-chat-left-text text-info me-2"></i><?= htmlspecialchars($translations['reviews_title'] ?? 'Avis clients'); ?> (<?= $rating['count'] ?? 0; ?>)</h5>
            
            <?php if (isset($rating['avg_rating']) && $rating['avg_rating'] > 0): ?>
                <div class="mb-3">
                    <span class="fs-4 fw-bold text-dark"><?= number_format($rating['avg_rating'], 1); ?>/5</span>
                    <div class="text-warning">
                        <?php for ($i=1; $i<=5; $i++): ?><i class="bi bi-star<?= $i <= round($rating['avg_rating']) ? '-fill' : ''; ?>"></i><?php endfor; ?>
                    </div>
                </div>
            <?php endif; ?>

            <div class="overflow-auto mb-3" style="max-height: 250px;">
                <?php if (empty($reviews)): ?>
                    <p class="text-muted small"><?= htmlspecialchars($translations['no_reviews'] ?? 'Aucun avis pour le moment.'); ?></p>
                <?php else: ?>
                    <?php foreach ($reviews as $rev): ?>
                        <div class="mb-3 border-bottom pb-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold small"><?= htmlspecialchars($rev['prenom'] . ' ' . $rev['nom']); ?></span>
                                <span class="text-warning small"><?= str_repeat('★', $rev['rating']); ?><span class="text-muted"><?= str_repeat('★', 5-$rev['rating']); ?></span></span>
                            </div>
                            <p class="small text-secondary mb-0"><?= htmlspecialchars($rev['comment']); ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <?php if (isset($_SESSION['user_id'])): ?>
                <form action="<?= BASE_URL; ?>product/review" method="POST" class="mt-auto">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? ''; ?>">
                    <input type="hidden" name="product_id" value="<?= $product['id']; ?>">
                    <div class="mb-2">
                        <select class="form-select form-select-sm" name="rating" required>
                            <option value="5">★★★★★ (5/5)</option>
                            <option value="4">★★★★☆ (4/5)</option>
                            <option value="3">★★★☆☆ (3/5)</option>
                            <option value="2">★★☆☆☆ (2/5)</option>
                            <option value="1">★☆☆☆☆ (1/5)</option>
                        </select>
                    </div>
                    <textarea class="form-control form-control-sm mb-2" name="comment" placeholder="<?= htmlspecialchars($translations['review_placeholder'] ?? 'Votre avis...'); ?>" required></textarea>
                    <button type="submit" class="btn btn-sm btn-info w-100 fw-bold"><?= htmlspecialchars($translations['submit_review'] ?? 'Publier'); ?></button>
                </form>
            <?php else: ?>
                <p class="small text-muted text-center pt-2"><a href="<?= BASE_URL; ?>login" class="text-info"><?= htmlspecialchars($translations['menu_login'] ?? 'Connectez-vous'); ?></a><?= htmlspecialchars($translations['login_to_review_suffix'] ?? ' pour laisser un avis.'); ?></p>
            <?php endif; ?>
        </div>
    </div>
</div>
