<!-- app/views/login.php -->
<!-- Vue de connexion sécurisée avec protection CSRF et affichage d'erreur -->

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow border-0 rounded-4">
            <div class="card-body p-5">
                <div class="text-center mb-4">
                    <i class="bi bi-shield-lock-fill text-info fs-1"></i>
                    <h2 class="fw-bold mt-2 text-dark"><?php echo htmlspecialchars($translations['menu_login']); ?></h2>
                    <p class="text-muted small"><?= htmlspecialchars($translations['login_subtitle'] ?? 'Accédez de manière sécurisée à votre compte client'); ?></p>
                </div>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger border-0 shadow-sm" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <form action="<?php echo BASE_URL; ?>login" method="POST">
                    <!-- Sécurité CSRF obligatoire -->
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold"><?= htmlspecialchars($translations['email'] ?? 'Adresse Email'); ?></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-envelope"></i></span>
                            <input type="email" class="form-control bg-light border-start-0" id="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required placeholder="nom@exemple.com">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold"><?= htmlspecialchars($translations['password'] ?? 'Mot de passe'); ?></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-key"></i></span>
                            <input type="password" class="form-control bg-light border-start-0" id="password" name="password" required placeholder="***">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-info w-100 text-dark fw-bold py-2 shadow-sm">
                        <i class="bi bi-box-arrow-in-right me-2"></i><?= htmlspecialchars($translations['login_btn'] ?? 'Se Connecter'); ?>
                    </button>
                </form>

                <div class="text-center mt-4">
                    <p class="small text-muted mb-0"><?= htmlspecialchars($translations['dont_have_account'] ?? "Vous n'avez pas encore de compte ?"); ?> 
                        <a href="<?php echo BASE_URL; ?>register" class="text-info fw-bold text-decoration-none"><?= htmlspecialchars($translations['register_here'] ?? 'Créez-en un ici'); ?></a>
                    </p>
                    <div class="mt-4 p-3 bg-light rounded-3 border">
                        <span class="small text-danger fw-bold d-block"><i class="bi bi-shield-fill-exclamation me-1"></i><?= htmlspecialchars($translations['test_account_title'] ?? 'Espace de Test Opticien :'); ?></span>
                        <code class="small d-block mt-1 text-dark">Email : admin@optishop.tn</code>
                        <code class="small d-block text-dark">MDP : admin123</code>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
