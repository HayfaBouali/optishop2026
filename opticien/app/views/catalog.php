<!-- app/views/catalog.php -->
<div class="row">
    <!-- Sidebar de filtres -->
    <aside class="col-lg-3 mb-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white sticky-top" style="top: 2rem;">
            <h5 class="fw-bold text-dark mb-4"><i class="bi bi-filter-left text-info me-2"></i><?= htmlspecialchars($translations['filters'] ?? 'Filtres'); ?></h5>
            
            <form action="<?= BASE_URL; ?>products" method="GET">
                <!-- Recherche -->
                <div class="mb-4">
                    <label class="form-label fw-semibold small text-uppercase text-muted"><?= htmlspecialchars($translations['search'] ?? 'Recherche'); ?></label>
                    <div class="input-group">
                        <input type="text" name="search" class="form-control border-end-0 rounded-start-pill" placeholder="<?= htmlspecialchars($translations['search_filter_placeholder'] ?? $translations['search_placeholder'] ?? 'Modèle, marque...'); ?>" value="<?= htmlspecialchars($params['search'] ?? ''); ?>">
                        <button class="btn btn-outline-secondary border-start-0 rounded-end-pill" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>

                <!-- Catégories -->
                <div class="mb-4">
                    <label class="form-label fw-semibold small text-uppercase text-muted"><?= htmlspecialchars($translations['filter_category'] ?? 'Catégorie'); ?></label>
                    <select name="categorie_id" class="form-select rounded-pill" onchange="this.form.submit()">
                        <option value=""><?= htmlspecialchars($translations['all_categories'] ?? 'Toutes les catégories'); ?></option>
                        <?php foreach ($categories as $cat): ?>
                            <?php 
                                $catSlug = str_replace('-', '_', $cat['slug']);
                                $catName = $translations['cat_' . $catSlug] ?? $cat['nom'];
                            ?>
                            <option value="<?= $cat['id']; ?>" <?= (isset($params['categorie_id']) && $params['categorie_id'] == $cat['id']) ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($catName); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Marques -->
                <div class="mb-4">
                    <label class="form-label fw-semibold small text-uppercase text-muted"><?= htmlspecialchars($translations['filter_brand'] ?? 'Marque'); ?></label>
                    <select name="marque" class="form-select rounded-pill" onchange="this.form.submit()">
                        <option value=""><?= htmlspecialchars($translations['all_brands'] ?? 'Toutes les marques'); ?></option>
                        <?php foreach ($brands as $brand): ?>
                            <option value="<?= htmlspecialchars($brand); ?>" <?= (isset($params['marque']) && $params['marque'] == $brand) ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($brand); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Genres -->
                <div class="mb-4">
                    <label class="form-label fw-semibold small text-uppercase text-muted"><?= htmlspecialchars($translations['filter_gender'] ?? 'Genre'); ?></label>
                    <div class="d-flex flex-column gap-2">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="genre" value="" id="genreAll" <?= empty($params['genre']) ? 'checked' : ''; ?> onchange="this.form.submit()">
                            <label class="form-check-label" for="genreAll"><?= htmlspecialchars($translations['gender_all'] ?? 'Tous'); ?></label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="genre" value="Homme" id="genreH" <?= (isset($params['genre']) && $params['genre'] == 'Homme') ? 'checked' : ''; ?> onchange="this.form.submit()">
                            <label class="form-check-label" for="genreH"><?= htmlspecialchars($translations['gender_men'] ?? 'Homme'); ?></label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="genre" value="Femme" id="genreF" <?= (isset($params['genre']) && $params['genre'] == 'Femme') ? 'checked' : ''; ?> onchange="this.form.submit()">
                            <label class="form-check-label" for="genreF"><?= htmlspecialchars($translations['gender_women'] ?? 'Femme'); ?></label>
                        </div>
                    </div>
                </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="genre" value="Enfant" id="genreE" <?= (isset($params['genre']) && $params['genre'] == 'Enfant') ? 'checked' : ''; ?> onchange="this.form.submit()">
                            <label class="form-check-label" for="genreE"><?= htmlspecialchars($translations['gender_kids'] ?? 'Enfant'); ?></label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="genre" value="Unisexe" id="genreU" <?= (isset($params['genre']) && $params['genre'] == 'Unisexe') ? 'checked' : ''; ?> onchange="this.form.submit()">
                            <label class="form-check-label" for="genreU"><?= htmlspecialchars($translations['gender_unisex'] ?? 'Unisexe'); ?></label>
                        </div>
                    </div>
                </div>

                <!-- Couleurs -->
                <div class="mb-4">
                    <label class="form-label fw-semibold small text-uppercase text-muted"><?= htmlspecialchars($translations['filter_color'] ?? 'Couleur'); ?></label>
                    <select name="couleur" class="form-select rounded-pill" onchange="this.form.submit()">
                        <option value=""><?= htmlspecialchars($translations['all_colors'] ?? 'Toutes les couleurs'); ?></option>
                        <?php foreach ($colors as $color): ?>
                            <option value="<?= htmlspecialchars($color); ?>" <?= (isset($params['couleur']) && $params['couleur'] == $color) ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($color); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Prix -->
                <div class="mb-4">
                    <label class="form-label fw-semibold small text-uppercase text-muted"><?= htmlspecialchars($translations['price_range'] ?? $translations['filter_price'] ?? 'Prix (TND)'); ?></label>
                    <div class="row g-2">
                        <div class="col-6">
                            <input type="number" name="min_prix" class="form-control form-control-sm rounded-pill" placeholder="<?= htmlspecialchars($translations['price_min'] ?? 'Min'); ?>" value="<?= htmlspecialchars($params['min_prix'] ?? ''); ?>">
                        </div>
                        <div class="col-6">
                            <input type="number" name="max_prix" class="form-control form-control-sm rounded-pill" placeholder="<?= htmlspecialchars($translations['price_max'] ?? 'Max'); ?>" value="<?= htmlspecialchars($params['max_prix'] ?? ''); ?>">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-sm btn-outline-info w-100 mt-2 rounded-pill"><?= htmlspecialchars($translations['apply'] ?? $translations['filter_apply'] ?? 'Appliquer'); ?></button>
                </div>

                <!-- Reset -->
                <a href="<?= BASE_URL; ?>products" class="btn btn-light w-100 rounded-pill btn-sm py-2">
                    <i class="bi bi-arrow-counterclockwise me-1"></i><?= htmlspecialchars($translations['filter_reset'] ?? 'Réinitialiser'); ?>
                </a>
            </form>
        </div>
    </aside>

    <!-- Contenu principal -->
    <div class="col-lg-9">
        <!-- Barre d'outils (Tri et Résultat) -->
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 bg-white p-3 rounded-4 shadow-sm">
            <div class="text-secondary small fw-semibold">
                <span class="text-dark fs-5"><?= $totalProducts; ?></span> <?= htmlspecialchars($translations['products_found'] ?? 'produits trouvés'); ?>
            </div>
            <div class="d-flex align-items-center gap-2">
                <label class="small text-muted text-nowrap d-none d-sm-block"><?= htmlspecialchars($translations['sort_by'] ?? 'Trier par :'); ?></label>
                <form action="<?= BASE_URL; ?>products" method="GET" class="d-flex gap-2">
                    <?php foreach ($params as $key => $val): ?>
                        <?php if ($key != 'sort' && $key != 'page' && $val !== '' && $val !== null): ?>
                            <input type="hidden" name="<?= htmlspecialchars($key); ?>" value="<?= htmlspecialchars($val); ?>">
                        <?php endif; ?>
                    <?php endforeach; ?>
                    <select name="sort" class="form-select form-select-sm rounded-pill border-secondary-subtle" onchange="this.form.submit()">
                        <option value="id_desc" <?= (($params['sort'] ?? '') == 'id_desc') ? 'selected' : ''; ?>><?= htmlspecialchars($translations['sort_newest'] ?? 'Nouveautés'); ?></option>
                        <option value="prix_asc" <?= (($params['sort'] ?? '') == 'prix_asc') ? 'selected' : ''; ?>><?= htmlspecialchars($translations['sort_price_asc'] ?? 'Prix croissant'); ?></option>
                        <option value="prix_desc" <?= (($params['sort'] ?? '') == 'prix_desc') ? 'selected' : ''; ?>><?= htmlspecialchars($translations['sort_price_desc'] ?? 'Prix décroissant'); ?></option>
                        <option value="nom_asc" <?= (($params['sort'] ?? '') == 'nom_asc') ? 'selected' : ''; ?>><?= htmlspecialchars($translations['sort_name_az'] ?? 'Nom (A-Z)'); ?></option>
                    </select>
                </form>
            </div>
        </div>

        <!-- Grille de produits -->
        <?php if (empty($products)): ?>
            <div class="text-center py-5 bg-white rounded-4 shadow-sm">
                <i class="bi bi-search display-1 text-muted opacity-25"></i>
                <h4 class="mt-4 text-dark"><?= htmlspecialchars($translations['no_products_found'] ?? 'Aucun produit ne correspond à votre recherche'); ?></h4>
                <p class="text-muted"><?= htmlspecialchars($translations['no_products_hint'] ?? 'Essayez de modifier vos filtres ou de réinitialiser la recherche.'); ?></p>
                <a href="<?= BASE_URL; ?>products" class="btn btn-info rounded-pill px-4 mt-2"><?= htmlspecialchars($translations['view_all_catalog'] ?? 'Voir tout le catalogue'); ?></a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($products as $prod): ?>
                    <div class="col-md-4 col-sm-6">
                        <div class="card h-100 border-0 shadow-sm overflow-hidden rounded-4 bg-white">
                            <!-- Image / Placeholder -->
                            <div class="position-relative bg-light text-center p-4" style="height: 180px; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-eyeglasses text-secondary display-1 opacity-25"></i>
                                <span class="position-absolute top-0 end-0 badge bg-info text-dark m-3 rounded-pill px-3 py-2 fw-bold shadow-sm">
                                    <?= number_format($prod['prix'], 3, '.', ' '); ?> TND
                                </span>
                                <?php if ($prod['stock'] <= 5 && $prod['stock'] > 0): ?>
                                    <span class="position-absolute top-0 start-0 badge bg-warning text-dark m-3 rounded-pill px-2 py-1 small fw-bold"><?= htmlspecialchars($translations['stock_limited'] ?? 'Stock limité'); ?></span>
                                <?php elseif ($prod['stock'] == 0): ?>
                                    <span class="position-absolute top-0 start-0 badge bg-danger text-white m-3 rounded-pill px-2 py-1 small fw-bold"><?= htmlspecialchars($translations['stock_out'] ?? 'Rupture'); ?></span>
                                <?php endif; ?>
                            </div>

                            <!-- Corps de la carte -->
                            <div class="card-body d-flex flex-column p-4">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div class="small fw-bold text-info text-uppercase"><?= htmlspecialchars($prod['marque']); ?></div>
                                    <?php 
                                        $genreKey = 'gender_' . strtolower($prod['genre'] ?? '');
                                        $genreLabel = $translations[$genreKey] ?? $prod['genre'];
                                    ?>
                                    <span class="badge bg-light text-secondary border small rounded-pill"><?= htmlspecialchars($genreLabel); ?></span>
                                </div>
                                <h6 class="card-title fw-bold text-dark mb-2 text-truncate"><?= htmlspecialchars($prod['nom']); ?></h6>
                                <p class="card-text text-secondary small flex-grow-1" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                    <?= htmlspecialchars($prod['description']); ?>
                                </p>
                                <div class="mb-3">
                                    <span class="badge bg-light text-dark fw-normal border-0 small"><i class="bi bi-palette me-1"></i><?= htmlspecialchars($prod['couleur'] ?? 'N/A'); ?></span>
                                    <?php 
                                        $catKey = 'cat_' . str_replace('-', '_', strtolower(preg_replace('/[^a-zA-Z0-9]+/', '_', $prod['categorie_nom'] ?? '')));
                                        $catName = $translations[$catKey] ?? ($prod['categorie_nom'] ?? 'Lunettes');
                                    ?>
                                    <span class="badge bg-light text-dark fw-normal border-0 small"><i class="bi bi-tag me-1"></i><?= htmlspecialchars($catName); ?></span>
                                </div>
                                <a href="<?= BASE_URL; ?>product?id=<?= $prod['id']; ?>" class="btn btn-dark w-100 rounded-pill py-2">
                                    <i class="bi bi-eye me-2"></i><?= htmlspecialchars($translations['view_details'] ?? 'Détails'); ?>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
                <nav class="mt-5" aria-label="Page navigation">
                    <ul class="pagination justify-content-center gap-2">
                        <!-- Précédent -->
                        <li class="page-item <?= ($currentPage <= 1) ? 'disabled' : ''; ?>">
                            <a class="page-link rounded-pill border-0 shadow-sm" href="<?= $currentPage <= 1 ? '#' : BASE_URL . 'products?' . http_build_query(array_merge($params, ['page' => $currentPage - 1])); ?>">
                                <i class="bi bi-chevron-left"></i>
                            </a>
                        </li>

                        <!-- Pages numérotées -->
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?= ($currentPage == $i) ? 'active' : ''; ?>">
                                <a class="page-link rounded-pill border-0 shadow-sm <?= ($currentPage == $i) ? 'bg-info text-dark fw-bold' : 'bg-white text-dark'; ?>" href="<?= BASE_URL . 'products?' . http_build_query(array_merge($params, ['page' => $i])); ?>">
                                    <?= $i; ?>
                                </a>
                            </li>
                        <?php endfor; ?>

                        <!-- Suivant -->
                        <li class="page-item <?= ($currentPage >= $totalPages) ? 'disabled' : ''; ?>">
                            <a class="page-link rounded-pill border-0 shadow-sm" href="<?= $currentPage >= $totalPages ? '#' : BASE_URL . 'products?' . http_build_query(array_merge($params, ['page' => $currentPage + 1])); ?>">
                                <i class="bi bi-chevron-right"></i>
                            </a>
                        </li>
                    </ul>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
