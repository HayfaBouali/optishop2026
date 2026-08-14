<!-- app/views/admin_products.php -->
<div class="card shadow border-0 rounded-4">
    <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
        <h3 class="fw-bold mb-0 text-dark"><i class="bi bi-box-seam text-info me-2"></i>Gestion du Catalogue</h3>
        <button class="btn btn-info text-dark fw-bold rounded-pill px-4 shadow-sm" onclick="showAddModal()">
            <i class="bi bi-plus-lg me-2"></i>Nouveau Produit
        </button>
    </div>
    
    <div class="card-body p-4">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success border-0 shadow-sm mb-4"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger border-0 shadow-sm mb-4"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Produit</th>
                        <th>Catégorie</th>
                        <th>Marque</th>
                        <th>Prix</th>
                        <th>Stock</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $p): ?>
                        <tr>
                            <td>#<?= $p['id']; ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-light rounded-2 me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <i class="bi bi-eyeglasses text-secondary"></i>
                                    </div>
                                    <span class="fw-semibold text-dark"><?= htmlspecialchars($p['nom']); ?></span>
                                </div>
                            </td>
                            <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($p['categorie_nom']); ?></span></td>
                            <td><?= htmlspecialchars($p['marque']); ?></td>
                            <td class="fw-bold text-dark"><?= number_format($p['prix'], 3, '.', ' '); ?> TND</td>
                            <td>
                                <?php if ($p['stock'] <= 5): ?>
                                    <span class="badge bg-danger rounded-pill"><?= $p['stock']; ?></span>
                                <?php elseif ($p['stock'] <= 15): ?>
                                    <span class="badge bg-warning text-dark rounded-pill"><?= $p['stock']; ?></span>
                                <?php else: ?>
                                    <span class="badge bg-success rounded-pill"><?= $p['stock']; ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <div class="btn-group shadow-sm rounded-pill overflow-hidden">
                                    <button class="btn btn-light btn-sm px-3" onclick='showEditModal(<?= json_encode($p, JSON_HEX_APOS | JSON_HEX_QUOT); ?>)' title="Modifier"><i class="bi bi-pencil-square text-info"></i></button>
                                    <form action="<?= BASE_URL; ?>admin/products/delete" method="POST" onsubmit="return confirm('Supprimer ce produit ?');" class="d-inline">
                                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token']; ?>">
                                        <input type="hidden" name="id" value="<?= $p['id']; ?>">
                                        <button type="submit" class="btn btn-light btn-sm px-3 text-danger" title="Supprimer"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Ajout/Modification Produit -->
<div class="modal fade" id="productModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg border-0">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="fw-bold" id="modalTitle"><i class="bi bi-plus-circle text-info me-2"></i>Ajouter un nouveau produit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= BASE_URL; ?>admin/products/save" method="POST">
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token']; ?>">
                <input type="hidden" name="id" id="prod_id" value="">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nom du produit</label>
                            <input type="text" class="form-control bg-light border-0" name="nom" id="prod_nom" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Marque</label>
                            <input type="text" class="form-control bg-light border-0" name="marque" id="prod_marque" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Catégorie</label>
                            <select class="form-select bg-light border-0" name="categorie_id" id="prod_categorie_id" required>
                                <option value="">Choisir une catégorie...</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['id']; ?>"><?= htmlspecialchars($cat['nom']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Genre</label>
                            <select class="form-select bg-light border-0" name="genre" id="prod_genre" required>
                                <option value="Homme">Homme</option>
                                <option value="Femme">Femme</option>
                                <option value="Enfant">Enfant</option>
                                <option value="Unisexe">Unisexe</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Prix (TND)</label>
                            <input type="number" step="0.001" class="form-control bg-light border-0" name="prix" id="prod_prix" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Stock</label>
                            <input type="number" class="form-control bg-light border-0" name="stock" id="prod_stock" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Couleur</label>
                            <input type="text" class="form-control bg-light border-0" name="couleur" id="prod_couleur">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Matière</label>
                            <input type="text" class="form-control bg-light border-0" name="matiere" id="prod_matiere">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Forme</label>
                            <input type="text" class="form-control bg-light border-0" name="forme" id="prod_forme">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Description</label>
                            <textarea class="form-control bg-light border-0" name="description" id="prod_description" rows="3" required></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-info text-dark fw-bold rounded-pill px-4 shadow-sm">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let productModalInstance;
document.addEventListener("DOMContentLoaded", function() {
    let modalEl = document.getElementById('productModal');
    if (modalEl) {
        productModalInstance = new bootstrap.Modal(modalEl);
    }
});

function showAddModal() {
    document.getElementById('prod_id').value = '';
    document.getElementById('prod_nom').value = '';
    document.getElementById('prod_marque').value = '';
    document.getElementById('prod_categorie_id').value = '';
    document.getElementById('prod_genre').value = 'Homme';
    document.getElementById('prod_prix').value = '';
    document.getElementById('prod_stock').value = '';
    document.getElementById('prod_couleur').value = '';
    document.getElementById('prod_matiere').value = '';
    document.getElementById('prod_forme').value = '';
    document.getElementById('prod_description').value = '';
    document.getElementById('modalTitle').innerHTML = '<i class="bi bi-plus-circle text-info me-2"></i>Ajouter un nouveau produit';
    if (productModalInstance) productModalInstance.show();
}

function showEditModal(p) {
    document.getElementById('prod_id').value = p.id;
    document.getElementById('prod_nom').value = p.nom;
    document.getElementById('prod_marque').value = p.marque;
    document.getElementById('prod_categorie_id').value = p.categorie_id;
    document.getElementById('prod_genre').value = p.genre || 'Homme';
    document.getElementById('prod_prix').value = p.prix;
    document.getElementById('prod_stock').value = p.stock;
    document.getElementById('prod_couleur').value = p.couleur || '';
    document.getElementById('prod_matiere').value = p.matiere || '';
    document.getElementById('prod_forme').value = p.forme || '';
    document.getElementById('prod_description').value = p.description || '';
    document.getElementById('modalTitle').innerHTML = '<i class="bi bi-pencil-square text-info me-2"></i>Modifier le produit #' + p.id;
    if (productModalInstance) productModalInstance.show();
}
</script>

