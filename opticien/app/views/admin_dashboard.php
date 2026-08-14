<!-- app/views/admin_dashboard.php -->
<!-- Tableau de bord Opticien Administrateur - Contrôle d'accès par rôle de la Phase 1 -->

<div class="card shadow border-0 rounded-4">
    <div class="card-header bg-dark text-info pt-4 px-4 d-flex align-items-center border-bottom border-secondary">
        <i class="bi bi-speedometer2 fs-3 me-2"></i>
        <h3 class="fw-bold mb-0">Tableau de bord - Administration</h3>
    </div>
    
    <div class="card-body p-4">
        <!-- Badge de confirmation de rôle sécurisé -->
        <div class="alert alert-info border-0 shadow-sm d-flex align-items-center" role="alert">
            <i class="bi bi-shield-fill-check fs-4 me-3 text-primary"></i>
            <div>
                <strong>Accès autorisé (Rôle Admin)</strong> : Félicitations ! Le système de contrôle d'accès sécurisé de la <strong>Phase 1</strong> fonctionne de manière nominale et sécurisée.
            </div>
        </div>

        <!-- Raccourcis de Gestion Admin -->
        <div class="row my-3 g-3">
            <div class="col-md-6 col-lg-3">
                <a href="<?= BASE_URL ?>admin/products" class="btn btn-outline-info w-100 p-3 rounded-4 fw-bold text-start d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-glasses me-2 fs-5"></i> Produits</span>
                    <i class="bi bi-chevron-right"></i>
                </a>
            </div>
            <div class="col-md-6 col-lg-3">
                <a href="<?= BASE_URL ?>admin/orders" class="btn btn-outline-primary w-100 p-3 rounded-4 fw-bold text-start d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-box-seam me-2 fs-5"></i> Commandes</span>
                    <i class="bi bi-chevron-right"></i>
                </a>
            </div>
            <div class="col-md-6 col-lg-3">
                <a href="<?= BASE_URL ?>admin/categories" class="btn btn-outline-success w-100 p-3 rounded-4 fw-bold text-start d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-tags me-2 fs-5"></i> Catégories</span>
                    <i class="bi bi-chevron-right"></i>
                </a>
            </div>
            <div class="col-md-6 col-lg-3">
                <a href="<?= BASE_URL ?>admin/promotions" class="btn btn-outline-warning w-100 p-3 rounded-4 fw-bold text-start d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-ticket-perforated me-2 fs-5"></i> Promotions</span>
                    <i class="bi bi-chevron-right"></i>
                </a>
            </div>
        </div>

        <!-- Statistiques -->
        <div class="row mt-4">
            <div class="col-md-3 mb-4"><div class="card bg-info text-dark p-3 shadow-sm rounded-4"><h6 class="fw-bold">CA Total</h6><h3 class="fw-bold"><?= number_format($stats['total_ca'], 2); ?> TND</h3></div></div>
            <div class="col-md-3 mb-4"><div class="card bg-warning p-3 shadow-sm rounded-4"><h6 class="fw-bold">Commandes en attente</h6><h3 class="fw-bold"><?= $stats['pending_orders']; ?></h3></div></div>
            <div class="col-md-3 mb-4"><div class="card bg-light p-3 shadow-sm rounded-4"><h6 class="fw-bold">Total Produits</h6><h3 class="fw-bold"><?= $stats['total_products']; ?></h3></div></div>
            <div class="col-md-3 mb-4"><div class="card bg-secondary text-light p-3 shadow-sm rounded-4"><h6 class="fw-bold">Clients</h6><h3 class="fw-bold"><?= $stats['total_users']; ?></h3></div></div>
        </div>

        <!-- Commandes récentes -->
        <div class="card border-0 shadow-sm rounded-4 mt-4">
            <div class="card-header bg-white border-0 pt-4 px-4"><h5 class="fw-bold">Commandes récentes</h5></div>
            <div class="card-body">
                <table class="table align-middle">
                    <thead><tr><th>Client</th><th>Date</th><th>Total</th><th>Statut</th></tr></thead>
                    <tbody>
                        <?php foreach ($recentOrders as $o): ?>
                            <tr>
                                <td><?= htmlspecialchars($o['prenom'] . ' ' . $o['nom']); ?></td>
                                <td><?= date('d/m/Y', strtotime($o['created_at'])); ?></td>
                                <td><?= number_format($o['total'], 2); ?> TND</td>
                                <td><span class="badge bg-info text-dark"><?= htmlspecialchars($o['statut']); ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
