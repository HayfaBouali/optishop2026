<!-- app/views/admin_clients.php -->
<div class="card shadow border-0 rounded-4">
    <div class="card-header bg-dark text-info pt-4 px-4 d-flex justify-content-between align-items-center border-bottom border-secondary">
        <div class="d-flex align-items-center">
            <i class="bi bi-people fs-3 me-2"></i>
            <h3 class="fw-bold mb-0">Gestion des Clients</h3>
        </div>
        <a href="<?= BASE_URL ?>admin" class="btn btn-outline-info rounded-3">
            <i class="bi bi-arrow-left me-1"></i> Dashboard
        </a>
    </div>

    <div class="card-body p-4">
        <?php if (empty($clients)): ?>
            <div class="text-center py-5">
                <i class="bi bi-person-x fs-1 text-muted d-block mb-3"></i>
                <p class="lead text-muted">Aucun client enregistré pour le moment.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nom & Prénom</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th>Date d'inscription</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clients as $c): ?>
                            <tr>
                                <td>#<?= $c['id']; ?></td>
                                <td class="fw-bold"><?= htmlspecialchars($c['prenom'] . ' ' . $c['nom']); ?></td>
                                <td><?= htmlspecialchars($c['email']); ?></td>
                                <td><?= htmlspecialchars($c['tel'] ?? 'N/A'); ?></td>
                                <td><?= date('d/m/Y', strtotime($c['created_at'])); ?></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-info rounded-3" title="Voir l'historique (Phase Future)">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
