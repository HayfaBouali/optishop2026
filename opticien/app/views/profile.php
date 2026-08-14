<!-- app/views/profile.php -->
<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card shadow border-0 rounded-4 text-center p-4">
            <div class="card-body">
                <i class="bi bi-person-badge text-info display-1"></i>
                <h4 class="fw-bold mt-3"><?= htmlspecialchars($user['prenom']) . ' ' . htmlspecialchars($user['nom']); ?></h4>
                <p class="badge bg-secondary mb-2"><?= htmlspecialchars(ucfirst($user['role'])); ?></p>
                <p class="text-muted small"><?= htmlspecialchars($user['email']); ?></p>
                <hr class="my-3">
                <div class="text-start">
                    <p class="small text-muted mb-2"><i class="bi bi-telephone text-info me-2"></i><strong>Tél :</strong> <?= !empty($user['tel']) ? htmlspecialchars($user['tel']) : 'Non renseigné'; ?></p>
                    <p class="small text-muted mb-0"><i class="bi bi-geo-alt text-info me-2"></i><strong>Adresse :</strong> <?= !empty($user['adresse']) ? htmlspecialchars($user['adresse']) : 'Non renseignée'; ?></p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <?php if (!empty($error)): ?><div class="alert alert-danger border-0 shadow-sm mb-3"><?= htmlspecialchars($error); ?></div><?php endif; ?>
        <?php if (!empty($success)): ?><div class="alert alert-success border-0 shadow-sm mb-3"><?= htmlspecialchars($success); ?></div><?php endif; ?>
        <div class="card shadow border-0 rounded-4">
            <div class="card-header bg-white border-0 pt-4 px-4"><h3 class="fw-bold mb-0 text-dark"><?= htmlspecialchars($translations['menu_profile']); ?></h3></div>
            <div class="card-body p-4">
                <ul class="nav nav-tabs mb-4" id="profileTab" role="tablist">
                    <li class="nav-item"><button class="nav-link active fw-semibold" data-bs-toggle="tab" data-bs-target="#infos" type="button">Coordonnées</button></li>
                    <li class="nav-item"><button class="nav-link fw-semibold text-danger" data-bs-toggle="tab" data-bs-target="#security" type="button">Changer mot de passe</button></li>
                    <li class="nav-item"><button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#orders" type="button">Mes Commandes</button></li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="infos" role="tabpanel">
                        <form action="<?= BASE_URL; ?>profile" method="POST">
                            <input type="hidden" name="csrf_token" value="<?= $csrf_token; ?>">
                            <input type="hidden" name="action" value="update_profile">
                            <div class="row">
                                <div class="col-md-6 mb-3"><label class="form-label fw-semibold">Nom</label><input type="text" class="form-control bg-light" name="nom" value="<?= htmlspecialchars($user['nom']); ?>" required></div>
                                <div class="col-md-6 mb-3"><label class="form-label fw-semibold">Prénom</label><input type="text" class="form-control bg-light" name="prenom" value="<?= htmlspecialchars($user['prenom']); ?>" required></div>
                            </div>
                            <div class="mb-3"><label class="form-label fw-semibold">Adresse Email</label><input type="email" class="form-control bg-light" name="email" value="<?= htmlspecialchars($user['email']); ?>" required></div>
                            <div class="mb-3"><label class="form-label fw-semibold">Téléphone</label><input type="tel" class="form-control bg-light" name="tel" value="<?= htmlspecialchars($user['tel']); ?>"></div>
                            <div class="mb-4"><label class="form-label fw-semibold">Adresse de livraison</label><textarea class="form-control bg-light" name="adresse" rows="2"><?= htmlspecialchars($user['adresse']); ?></textarea></div>
                            <button type="submit" class="btn btn-info text-dark fw-bold px-4 shadow-sm"><i class="bi bi-save me-2"></i>Enregistrer</button>
                        </form>
                    </div>
                    <div class="tab-pane fade" id="security" role="tabpanel">
                        <form action="<?= BASE_URL; ?>profile" method="POST">
                            <input type="hidden" name="csrf_token" value="<?= $csrf_token; ?>">
                            <input type="hidden" name="action" value="update_password">
                            <div class="mb-3"><label class="form-label fw-semibold">Mot de passe actuel</label><input type="password" class="form-control" name="old_password" required></div>
                            <hr class="my-4">
                            <div class="row">
                                <div class="col-md-6 mb-3"><label class="form-label fw-semibold text-danger">Nouveau mot de passe</label><input type="password" class="form-control" name="new_password" minlength="6" required></div>
                                <div class="col-md-6 mb-3"><label class="form-label fw-semibold text-danger">Confirmation</label><input type="password" class="form-control" name="confirm_new_password" required></div>
                            </div>
                            <button type="submit" class="btn btn-danger text-light fw-bold px-4 shadow-sm"><i class="bi bi-shield-check me-2"></i>Mettre à jour</button>
                        </form>
                    </div>
                    <div class="tab-pane fade" id="orders" role="tabpanel">
                        <?php if (empty($orders)): ?>
                            <p class="text-muted text-center py-4">Aucune commande trouvée.</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table align-middle">
                                    <thead><tr><th>Commande</th><th>Date</th><th>Total</th><th>Statut</th></tr></thead>
                                    <tbody>
                                        <?php foreach ($orders as $order): ?>
                                            <tr>
                                                <td>#<?= $order['id']; ?></td>
                                                <td><?= date('d/m/Y', strtotime($order['created_at'])); ?></td>
                                                <td><?= number_format($order['total'], 2); ?> TND</td>
                                                <td><span class="badge bg-info text-dark"><?= htmlspecialchars($order['statut']); ?></span></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
