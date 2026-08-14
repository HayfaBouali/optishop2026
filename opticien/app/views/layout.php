<?php
// app/views/layout.php
// Layout général gérant dynamiquement la direction d'écriture RTL/LTR et les thèmes

$lang = $_SESSION['lang'] ?? 'fr';
$dir  = ($lang === 'ar') ? 'rtl' : 'ltr';
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? htmlspecialchars($title) . ' - ' . APP_NAME : APP_NAME; ?></title>
    
    <!-- Bootstrap CSS dynamique : LTR standard ou RTL pour l'arabe -->
    <?php if ($lang === 'ar'): ?>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
    <?php else: ?>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <?php endif; ?>
    
    <!-- Bootstrap Icons pour une interface moderne -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        body {
            background-color: #f4f6f9;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .main-content {
            flex: 1;
        }
        /* Ajustements spécifiques à l'écriture arabe RTL */
        body[dir="rtl"] {
            text-align: right;
        }
        /* Transitions douces */
        .card, .btn {
            transition: all 0.2s ease-in-out;
        }
        .card:hover {
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

    <!-- Inclusion du Header -->
    <?php require APP_PATH . '/views/header.php'; ?>

    <!-- Corps principal de la page -->
    <main class="main-content container my-5">
        
        <!-- Affichage des messages flash de succès ou d'erreur -->
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                <?php echo $_SESSION['success']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <?php echo $_SESSION['error']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <!-- Injection de la vue dynamique demandée -->
        <?php echo $content; ?>
    </main>

    <!-- Inclusion du Footer -->
    <?php require APP_PATH . '/views/footer.php'; ?>

    <!-- Bootstrap 5 JS avec dépendance Popper intégrée -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Script Global du Panier Dynamique -->
    <script src="<?= BASE_URL; ?>js/cart.js"></script>

</body>
</html>
