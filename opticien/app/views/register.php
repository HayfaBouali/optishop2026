<!-- app/views/register.php -->
<!-- Formulaire d'inscription réactif et sécurisé -->

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow border-0 rounded-4">
            <div class="card-body p-5">
                <div class="text-center mb-4">
                    <i class="bi bi-person-plus-fill text-info fs-1"></i>
                    <h2 class="fw-bold mt-2 text-dark"><?php echo htmlspecialchars($translations['menu_register']); ?></h2>
                    <p class="text-muted small"><?= htmlspecialchars($translations['register_subtitle'] ?? 'Créez votre espace personnel pour commander vos équipements visuels'); ?></p>
                </div>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger border-0 shadow-sm" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <form action="<?php echo BASE_URL; ?>register" method="POST">
                    <!-- Jeton CSRF requis pour la validation serveur -->
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nom" class="form-label fw-semibold"><?= htmlspecialchars($translations['lastname'] ?? 'Nom'); ?> <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nom" name="nom" value="<?php echo isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : ''; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="prenom" class="form-label fw-semibold"><?= htmlspecialchars($translations['firstname'] ?? 'Prénom'); ?> <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="prenom" name="prenom" value="<?php echo isset($_POST['prenom']) ? htmlspecialchars($_POST['prenom']) : ''; ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold"><?= htmlspecialchars($translations['email'] ?? 'Adresse Email'); ?> <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label fw-semibold"><?= htmlspecialchars($translations['password'] ?? 'Mot de passe'); ?> <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" id="password" name="password" required minlength="6">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="confirm_password" class="form-label fw-semibold"><?= htmlspecialchars($translations['confirm_password'] ?? 'Confirmation'); ?> <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="tel" class="form-label fw-semibold"><?= htmlspecialchars($translations['phone'] ?? 'Numéro de Téléphone'); ?></label>
                        <input type="tel" class="form-control" id="tel" name="tel" value="<?php echo isset($_POST['tel']) ? htmlspecialchars($_POST['tel']) : ''; ?>">
                    </div>

                    <div class="mb-4">
                        <label for="adresse" class="form-label fw-semibold"><?= htmlspecialchars($translations['address'] ?? 'Adresse'); ?></label>
                        <textarea class="form-control" id="adresse" name="adresse" rows="2"><?php echo isset($_POST['adresse']) ? htmlspecialchars($_POST['adresse']) : ''; ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-info w-100 text-dark fw-bold py-2 shadow-sm">
                        <i class="bi bi-person-check-fill me-2"></i><?= htmlspecialchars($translations['register_btn'] ?? 'S\'inscrire'); ?>
                    </button>
                </form>

                <div class="text-center mt-4">
                    <p class="small text-muted mb-0"><?= htmlspecialchars($translations['already_have_account'] ?? 'Vous possédez déjà un compte ?'); ?> 
                        <a href="<?php echo BASE_URL; ?>login" class="text-info fw-bold text-decoration-none"><?= htmlspecialchars($translations['login_here'] ?? 'Connectez-vous ici'); ?></a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
