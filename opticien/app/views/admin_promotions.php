<!-- app/views/admin_promotions.php -->
<div class="card shadow border-0 rounded-4">
    <div class="card-header bg-dark text-info pt-4 px-4 d-flex justify-content-between align-items-center border-bottom border-secondary">
        <div class="d-flex align-items-center">
            <i class="bi bi-ticket-perforated fs-3 me-2"></i>
            <h3 class="fw-bold mb-0">Gestion des Codes Promo</h3>
        </div>
        <div class="d-flex gap-2">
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

        <?php if (empty($promotions)): ?>
            <div class="text-center py-5">
                <i class="bi bi-ticket fs-1 text-muted d-block mb-3"></i>
                <p class="lead text-muted">Aucun code promo configuré.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Code</th>
                            <th>Réduction</th>
                            <th>Début</th>
                            <th>Expiration</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($promotions as $p): ?>
                            <tr>
                                <td><span class="badge bg-primary fs-6"><?= htmlspecialchars($p['code']); ?></span></td>
                                <td class="fw-bold text-success">-<?= $p['reduction_pct']; ?>%</td>
                                <td><?= htmlspecialchars($p['date_debut']); ?></td>
                                <td><?= htmlspecialchars($p['date_expiration']); ?></td>
                                <td>
                                    <?php if ($p['actif']): ?>
                                        <span class="badge bg-success">Actif</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Inactif</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <form method="POST" action="<?= BASE_URL ?>admin/promotions/delete" onsubmit="return confirm('Confirmer la suppression ?');" class="d-inline">
                                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? ''; ?>">
                                        <input type="hidden" name="id" value="<?= $p['id']; ?>">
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
