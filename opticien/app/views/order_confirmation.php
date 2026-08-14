<!-- app/views/order_confirmation.php -->
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 p-5 bg-white mb-4">
            <div class="text-center mb-5">
                <i class="bi bi-check-circle display-1 text-success"></i>
                <h2 class="fw-bold text-dark mt-3">Merci pour votre commande !</h2>
                <p class="text-secondary">Votre commande a bien été enregistrée sous le numéro <strong class="text-dark">#<?= $order['id']; ?></strong>.</p>
                <span class="badge bg-light text-dark border px-3 py-2">
                    Date : <?= date('d/m/Y H:i', strtotime($order['created_at'])); ?>
                </span>
            </div>

            <div class="row g-4 mb-5">
                <div class="col-md-6">
                    <h5 class="fw-bold text-dark mb-3"><i class="bi bi-person-fill text-info me-2"></i>Coordonnées</h5>
                    <p class="text-secondary mb-1">Client : <strong><?= htmlspecialchars($order['user_prenom'] . ' ' . $order['user_nom']); ?></strong></p>
                    <p class="text-secondary mb-1">Email : <?= htmlspecialchars($order['user_email']); ?></p>
                    <p class="text-secondary mb-1">Téléphone : <?= htmlspecialchars($order['user_tel'] ?? 'N/A'); ?></p>
                </div>
                <div class="col-md-6">
                    <h5 class="fw-bold text-dark mb-3"><i class="bi bi-geo-alt-fill text-info me-2"></i>Adresse & Notes</h5>
                    <p class="text-secondary mb-0" style="white-space: pre-line;"><?= htmlspecialchars($order['adresse_livraison']); ?></p>
                </div>
            </div>

            <h5 class="fw-bold text-dark mb-3"><i class="bi bi-list-stars text-info me-2"></i>Détail de la commande</h5>
            <div class="table-responsive mb-4">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr class="small text-uppercase text-muted">
                            <th>Produit</th>
                            <th class="text-center" style="width: 100px;">Prix</th>
                            <th class="text-center" style="width: 100px;">Qté</th>
                            <th class="text-end" style="width: 150px;">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td>
                                    <div class="fw-bold"><?= htmlspecialchars($item['nom']); ?></div>
                                    <div class="small text-muted"><?= htmlspecialchars($item['marque']); ?> | <?= htmlspecialchars($item['couleur'] ?? 'N/A'); ?></div>
                                </td>
                                <td class="text-center"><?= number_format($item['prix_unitaire'], 3, '.', ' '); ?> TND</td>
                                <td class="text-center"><?= $item['quantite']; ?></td>
                                <td class="text-end fw-bold"><?= number_format($item['prix_unitaire'] * $item['quantite'], 3, '.', ' '); ?> TND</td>
                            </tr>
                        <?php endforeach; ?>
                        <tr class="table-light fw-bold fs-5">
                            <td colspan="3" class="text-end">Total TTC :</td>
                            <td class="text-end text-info"><?= number_format($order['total'], 3, '.', ' '); ?> TND</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="row align-items-center bg-light p-3 rounded-4 mb-4">
                <div class="col-md-6 mb-2 mb-md-0">
                    <span class="text-muted">Statut de la commande :</span>
                    <?php if ($order['statut'] === 'Payée'): ?>
                        <span class="badge bg-success px-3 py-2 rounded-pill fw-bold fs-6 shadow-sm"><i class="bi bi-credit-card-fill me-1"></i> Payée</span>
                    <?php else: ?>
                        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold fs-6 shadow-sm"><i class="bi bi-clock-history me-1"></i> En cours</span>
                    <?php endif; ?>
                </div>
                <div class="col-md-6 text-md-end">
                    <span class="text-muted">Mode de paiement :</span>
                    <span class="badge bg-dark text-info px-3 py-2 rounded-pill fw-bold fs-6 shadow-sm">
                        <?= ($order['mode_paiement'] === 'COD') ? 'Paiement à la livraison' : 'En ligne (' . $order['mode_paiement'] . ')'; ?>
                    </span>
                </div>
            </div>

            <div class="text-center">
                <a href="<?= BASE_URL; ?>" class="btn btn-info rounded-pill px-5 py-3 fw-bold text-dark shadow-sm">
                    <i class="bi bi-house-fill me-2"></i>Retourner à l'accueil
                </a>
            </div>
        </div>
    </div>
</div>
