<!-- app/views/home.php -->
<div class="text-center py-5 bg-white rounded-4 shadow-sm mb-5 p-5">
    <div class="mb-4">
        <i class="bi bi-eyeglasses text-info" style="font-size: 6rem;"></i>
    </div>
    <h1 class="display-4 fw-bold text-dark mb-3"><?= htmlspecialchars($title); ?></h1>
    <p class="lead text-secondary mb-4"><?= htmlspecialchars($subtitle); ?></p>
    <hr class="my-4 mx-auto" style="width: 120px; height: 3px; background-color: #0dcaf0; border: none; border-radius: 5px;">
    
    <div class="mt-4 d-flex justify-content-center gap-3 flex-wrap">
        <a href="<?= BASE_URL; ?>products" class="btn btn-info btn-lg text-dark px-4 py-3 fw-bold shadow-sm">
            <i class="bi bi-shop me-2"></i><?= htmlspecialchars($translations['discover_glasses'] ?? 'Découvrir nos lunettes'); ?>
        </a>
    </div>
</div>

<!-- Section Catégories -->
<div class="mb-5">
    <h3 class="fw-bold text-dark mb-4 text-center text-md-start"><i class="bi bi-grid-fill text-info me-2"></i><?= htmlspecialchars($translations['categories_title'] ?? 'Nos Catégories d\'Équipements'); ?></h3>
    <div class="row">
        <?php foreach ($categories as $cat): ?>
            <?php 
                $catSlug = str_replace('-', '_', $cat['slug']);
                $catName = $translations['cat_' . $catSlug] ?? $cat['nom'];
                $catDesc = $translations['cat_' . $catSlug . '_desc'] ?? $cat['description'];
            ?>
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="card h-100 border-0 shadow-sm overflow-hidden text-center rounded-4 p-3 bg-white">
                    <div class="p-3">
                        <i class="bi <?php 
                            if ($cat['id'] == 1) echo 'bi-eyeglasses text-primary';
                            elseif ($cat['id'] == 2) echo 'bi-sun-fill text-warning';
                            elseif ($cat['id'] == 3) echo 'bi-circle-half text-success';
                            else echo 'bi-box-seam text-danger';
                        ?> display-4"></i>
                    </div>
                    <div class="card-body p-2">
                        <h5 class="fw-bold text-dark mb-2"><?= htmlspecialchars($catName); ?></h5>
                        <p class="small text-muted mb-3"><?= htmlspecialchars($catDesc); ?></p>
                        <a href="<?= BASE_URL; ?>products?categorie_id=<?= $cat['id']; ?>" class="btn btn-sm btn-outline-info w-100 rounded-pill"><?= htmlspecialchars($translations['view_more'] ?? 'Voir plus'); ?></a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Section Produits Vedettes -->
<div>
    <h3 class="fw-bold text-dark mb-4 text-center text-md-start"><i class="bi bi-star-fill text-warning me-2"></i><?= htmlspecialchars($translations['featured_products'] ?? 'Produits Vedettes'); ?></h3>
    <div class="row">
        <?php foreach ($featured as $prod): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm overflow-hidden rounded-4 bg-white">
                    <div class="position-relative bg-light text-center p-4" style="height: 180px; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-eyeglasses text-secondary display-1 opacity-25"></i>
                        <span class="position-absolute top-0 end-0 badge bg-info text-dark m-3 rounded-pill px-3 py-2 fw-bold"><?= number_format($prod['prix'], 3, '.', ' '); ?> TND</span>
                    </div>
                    <div class="card-body d-flex flex-column p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-uppercase text-muted small fw-bold"><?= htmlspecialchars($prod['marque']); ?></span>
                            <?php 
                                $genreKey = 'gender_' . strtolower($prod['genre'] ?? '');
                                $genreLabel = $translations[$genreKey] ?? $prod['genre'];
                            ?>
                            <span class="badge bg-light text-dark"><?= htmlspecialchars($genreLabel); ?></span>
                        </div>
                        <h5 class="card-title fw-bold text-dark mb-2"><?= htmlspecialchars($prod['nom']); ?></h5>
                        <p class="card-text text-secondary small flex-grow-1"><?= htmlspecialchars($prod['description']); ?></p>
                        <hr class="my-3 text-muted">
                        <a href="<?= BASE_URL; ?>product?id=<?= $prod['id']; ?>" class="btn btn-dark w-100 rounded-pill py-2"><i class="bi bi-eye me-2"></i><?= htmlspecialchars($translations['view_details'] ?? 'Voir les détails'); ?></a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

