<?php
// public/index.php
// Point d'entrée de l'application OptiShop 2026

require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/routes.php';

// 1. Initialisation de la session de manière hautement sécurisée
if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_lifetime' => 86400,
        'cookie_secure'   => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax'
    ]);
}

// 2. Gestion de l'internationalisation (Langues)
if (isset($_GET['lang'])) {
    $lang = $_GET['lang'];
    if (in_array($lang, ['fr', 'ar', 'en'])) {
        $_SESSION['lang'] = $lang;
        setcookie('lang', $lang, time() + (365 * 24 * 3600), '/');
    }
} elseif (isset($_SESSION['lang'])) {
    $lang = $_SESSION['lang'];
} elseif (isset($_COOKIE['lang'])) {
    $lang = $_COOKIE['lang'];
    $_SESSION['lang'] = $lang;
} else {
    $lang = 'fr';
    $_SESSION['lang'] = $lang;
}

// 3. Autochargement simple pour l'architecture MVC (sans composer)
spl_autoload_register(function ($class) {
    // Essayer de charger depuis controllers/
    $controllerFile = APP_PATH . '/controllers/' . $class . '.php';
    if (file_exists($controllerFile)) {
        require_once $controllerFile;
        return;
    }
    
    // Essayer de charger depuis models/
    $modelFile = APP_PATH . '/models/' . $class . '.php';
    if (file_exists($modelFile)) {
        require_once $modelFile;
        return;
    }
});

// 4. Analyse de l'URI pour le routage
// Récupère l'URL relative par rapport au script index.php pour supporter les clean URLs de XAMPP
$basePath = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$requestUri = str_replace('\\', '/', $_SERVER['REQUEST_URI']);

$requestPath = parse_url($requestUri, PHP_URL_PATH);

if (strpos($requestPath, $basePath) === 0) {
    $route = substr($requestPath, strlen($basePath));
} else {
    $route = $requestPath;
}

$route = '/' . ltrim($route, '/');

// Support fallback par paramètre GET si la réécriture est absente ou limitée
if (isset($_GET['route'])) {
    $route = '/' . ltrim($_GET['route'], '/');
}

// 5. Exécution de la route correspondante
if (isset($routes[$route])) {
    list($controllerName, $actionName) = explode('@', $routes[$route]);
    
    if (class_exists($controllerName)) {
        $controller = new $controllerName();
        if (method_exists($controller, $actionName)) {
            $controller->$actionName();
            exit();
        }
    }
}

// Route par défaut ou 404
header("HTTP/1.1 404 Not Found");
// On simule une route 404 en appelant le système de traduction et de layout de base si nécessaire
$lang = $_SESSION['lang'] ?? 'fr';
$translations = json_decode(file_get_contents(ROOT_PATH . "/lang/{$lang}.json"), true);
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo ($lang === 'ar') ? 'rtl' : 'ltr'; ?>">
<head>
    <meta charset="UTF-8">
    <title>404 - OptiShop</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="height: 100vh;">
    <div class="text-center">
        <h1 class="display-1 fw-bold text-danger">404</h1>
        <h2 class="fw-bold">Page introuvable</h2>
        <p class="text-muted">La route demandée "<?php echo htmlspecialchars($route); ?>" n'est pas définie dans le système.</p>
        <a href="<?php echo BASE_URL; ?>" class="btn btn-primary mt-3">Retour à l'accueil</a>
    </div>
</body>
</html>
