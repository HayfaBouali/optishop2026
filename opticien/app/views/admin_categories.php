<!-- app/views/admin_categories.php -->
<div class="card shadow border-0 rounded-4">
    <div class="card-header bg-dark text-info pt-4 px-4 d-flex justify-content-between align-items-center border-bottom border-secondary">
        <div class="d-flex align-items-center">
            <i class="bi bi-tags fs-3 me-2"></i>
            <h3 class="fw-bold mb-0">Gestion des Catégories</h3>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-info text-dark fw-bold rounded-3" data-bs-toggle="modal" data-bs-target="#categoryModal" onclick="resetCategoryForm()">
                <i class="bi bi-plus-circle me-1"></i> Ajouter
            </button>
            <a href="<?= BASE_URL ?>admin" class="btn btn-outline-info rounded-3">
                <i class="bi bi-arrow-left me-1"></i> Dashboard
            </a>
        </div>
    </div>

    <div class="card-body p-4">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> <?= htmlspecialchars($_SESSION['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (empty($categories)): ?>
            <div class="text-center py-5">
                <i class="bi bi-folder2-open fs-1 text-muted d-block mb-3"></i>
                <p class="lead text-muted">Aucune catégorie enregistrée.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Slug</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $cat): ?>
                            <tr>
                                <td>#<?= $cat['id']; ?></td>
                                <td class="fw-bold"><?= htmlspecialchars($cat['nom']); ?></td>
                                <td><code><?= htmlspecialchars($cat['slug']); ?></code></td>
                                <td><?= htmlspecialchars($cat['description'] ?? ''); ?></td>
                                <td>
                                    <form method="POST" action="<?= BASE_URL ?>admin/categories/delete" onsubmit="return confirm('Confirmer la suppression ?');" class="d-inline">
                                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? ''; ?>">
                                        <input type="hidden" name="id" value="<?= $cat['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-3">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
