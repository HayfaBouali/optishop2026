<!-- app/views/admin_orders.php -->
<div class="card shadow border-0 rounded-4">
    <div class="card-header bg-dark text-info pt-4 px-4 d-flex justify-content-between align-items-center border-bottom border-secondary">
        <div class="d-flex align-items-center">
            <i class="bi bi-box-seam fs-3 me-2"></i>
            <h3 class="fw-bold mb-0">Gestion des Commandes</h3>
        </div>
        <a href="<?= BASE_URL ?>admin" class="btn btn-outline-info rounded-3">
            <i class="bi bi-arrow-left me-1"></i> Tableau de bord
        </a>
    </div>

    <div class="card-body p-4">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> <?= htmlspecialchars($_SESSION['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= htmlspecialchars($_SESSION['error']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <?php if (empty($orders)): ?>
            <div class="text-center py-5">
                <i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>
                <p class="lead text-muted">Aucune commande enregistrée pour le moment.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>N° Commande</th>
                            <th>Client</th>
                            <th>Date</th>
                            <th>Mode de Paiement</th>
                            <th>Total</th>
                            <th>Statut Actuel</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $o): ?>
                            <tr>
                                <td><span class="fw-bold text-primary">#<?= sprintf('%05d', $o['id']); ?></span></td>
                                <td>
                                    <strong><?= htmlspecialchars($o['user_prenom'] . ' ' . $o['user_nom']); ?></strong><br>
                                    <small class="text-muted"><i class="bi bi-envelope me-1"></i><?= htmlspecialchars($o['user_email']); ?></small>
                                </td>
                                <td><?= date('d/m/Y H:i', strtotime($o['created_at'])); ?></td>
                                <td>
                                    <span class="badge bg-secondary"><?= htmlspecialchars($o['mode_paiement']); ?></span>
                                </td>
                                <td class="fw-bold text-success"><?= number_format($o['total'], 2); ?> TND</td>
                                <td>
                                    <span class="badge bg-info text-dark px-3 py-2"><?= htmlspecialchars($o['statut']); ?></span>
                                </td>
                                <td>
                                    <form method="POST" action="<?= BASE_URL ?>admin/orders/update-status" class="d-flex align-items-center gap-2">
                                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? ''; ?>">
                                        <input type="hidden" name="order_id" value="<?= $o['id']; ?>">
                                        
                                        <select name="statut" class="form-select form-select-sm rounded-3">
                                            <?php 
                                            $statuses = ['En cours', 'Payée', 'En préparation', 'Expédiée', 'Livrée', 'Annulée'];
                                            foreach ($statuses as $s): 
                                            ?>
                                                <option value="<?= $s; ?>" <?= $o['statut'] === $s ? 'selected' : ''; ?>>
                                                    <?= $s; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        
                                        <button type="submit" class="btn btn-sm btn-info text-white rounded-3">
                                            <i class="bi bi-check-lg"></i>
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
