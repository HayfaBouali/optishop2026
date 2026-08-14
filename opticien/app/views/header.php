<?php
// app/views/header.php
// Barre de navigation réactive (mobile-first) avec gestion des rôles et switch linguistique

$current_user_role = $_SESSION['user_role'] ?? 'visiteur';
$current_lang      = $_SESSION['lang'] ?? 'fr';
?>
<header class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm border-bottom border-secondary">
    <div class="container">
        <!-- Logo de la marque -->
        <a class="navbar-brand d-flex align-items-center" href="<?php echo BASE_URL; ?>">
            <i class="bi bi-eyeglasses me-2 fs-3 text-info"></i>
            <span class="fw-bold tracking-wider text-light"><?php echo APP_NAME; ?></span>
        </a>

        <!-- Menu Hamburger Mobile -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASE_URL; ?>">
                        <i class="bi bi-house-door me-1"></i><?php echo $translations['menu_home']; ?>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASE_URL; ?>products">
                        <i class="bi bi-grid-3x3-gap me-1"></i><?php echo $translations['menu_catalog']; ?>
                    </a>
                </li>
            </ul>
                <!-- Lien Panier avec Badge dynamique -->
                <a href="<?= BASE_URL; ?>cart" class="btn btn-outline-info btn-sm position-relative">
                    <i class="bi bi-cart3"></i>
                    <span id="cart-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger d-none">0</span>
                </a>


            <!-- Zone Utilitaires : Switch Langues et Profil connecté -->
            <div class="d-flex align-items-center gap-3 flex-wrap">
                
                <!-- Menu de sélection de langue -->
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-light dropdown-toggle d-flex align-items-center gap-1" type="button" id="langSelector" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-translate text-info"></i>
                        <span>
                            <?php 
                                if ($current_lang === 'ar') echo 'العربية';
                                elseif ($current_lang === 'en') echo 'English';
                                else echo 'Français';
                            ?>
                        </span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0" aria-labelledby="langSelector">
                        <li><a class="dropdown-item <?php echo $current_lang === 'fr' ? 'active' : ''; ?>" href="?lang=fr">Français</a></li>
                        <li><a class="dropdown-item <?php echo $current_lang === 'ar' ? 'active' : ''; ?>" href="?lang=ar">العربية</a></li>
                        <li><a class="dropdown-item <?php echo $current_lang === 'en' ? 'active' : ''; ?>" href="?lang=en">English</a></li>
                    </ul>
                </div>

                <!-- Gestion des connexions et de la session utilisateur -->
                <div class="navbar-nav">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <div class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle btn btn-info btn-sm text-dark px-3 fw-semibold d-flex align-items-center gap-1" href="#" id="userMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle fs-5"></i>
                                <span><?php echo htmlspecialchars($_SESSION['user_prenom']); ?></span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0" aria-labelledby="userMenu">
                                <li>
                                    <a class="dropdown-item" href="<?php echo BASE_URL; ?>profile">
                                        <i class="bi bi-person-gear me-2 text-primary"></i><?php echo $translations['menu_profile']; ?>
                                    </a>
                                </li>
                                <?php if ($current_user_role === 'admin'): ?>
                                    <li>
                                        <a class="dropdown-item" href="<?php echo BASE_URL; ?>admin">
                                            <i class="bi bi-speedometer2 me-2 text-danger"></i><?php echo $translations['menu_admin']; ?>
                                        </a>
                                    </li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item text-danger" href="<?php echo BASE_URL; ?>logout">
                                        <i class="bi bi-box-arrow-right me-2"></i><?php echo $translations['menu_logout']; ?>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <div class="d-flex gap-2">
                            <a href="<?php echo BASE_URL; ?>login" class="btn btn-sm btn-outline-info">
                                <i class="bi bi-box-arrow-in-right me-1"></i><?php echo $translations['menu_login']; ?>
                            </a>
                            <a href="<?php echo BASE_URL; ?>register" class="btn btn-sm btn-info text-dark fw-semibold">
                                <i class="bi bi-person-plus me-1"></i><?php echo $translations['menu_register']; ?>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </div>
</header>
