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

        <!-- Statistiques de test rapides -->
        <div class="row mt-4">
            <div class="col-md-4 mb-4">
                <div class="card border-0 rounded-3 shadow-sm bg-light h-100 p-3">
                    <div class="card-body d-flex align-items-center">
                        <i class="bi bi-eyeglasses text-info display-4 me-3"></i>
                        <div>
                            <h6 class="text-muted text-uppercase mb-1 small fw-bold">Stock d'Équipements</h6>
                            <h3 class="fw-bold mb-0">0 Produits</h3>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card border-0 rounded-3 shadow-sm bg-light h-100 p-3">
                    <div class="card-body d-flex align-items-center">
                        <i class="bi bi-cart-check-fill text-warning display-4 me-3"></i>
                        <div>
                            <h6 class="text-muted text-uppercase mb-1 small fw-bold">Commandes Reçues</h6>
                            <h3 class="fw-bold mb-0">0 Commandes</h3>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card border-0 rounded-3 shadow-sm bg-light h-100 p-3">
                    <div class="card-body d-flex align-items-center">
                        <i class="bi bi-people-fill text-success display-4 me-3"></i>
                        <div>
                            <h6 class="text-muted text-uppercase mb-1 small fw-bold">Clients Enregistrés</h6>
                            <h3 class="fw-bold mb-0">1 Client Admin</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Section informative sur la suite du projet -->
        <div class="card border-0 bg-dark text-light p-4 rounded-3 shadow-sm mt-3">
            <h5 class="fw-bold text-info mb-3"><i class="bi bi-list-task me-2"></i>Statut de l'application :</h5>
            <p class="small mb-2"><i class="bi bi-circle-fill text-success me-2" style="font-size: 0.6rem;"></i><strong>Phase 1 achevée</strong> : Base de données, architecture MVC propre, routeur, session de sécurité renforcée, contrôles par rôles et internationalisation opérationnels.</p>
            <p class="small mb-0"><i class="bi bi-circle text-info me-2" style="font-size: 0.6rem;"></i><strong>Phase 2 suivante</strong> : Implémentation du catalogue produit complet, filtrage dynamique, fiche produit détaillée et barre de recherche en temps réel.</p>
        </div>
    </div>
</div>
