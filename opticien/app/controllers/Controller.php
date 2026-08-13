<?php
// app/controllers/Controller.php
// Contrôleur de base contenant les utilitaires communs (Render, Sécurité, Rôles)

class Controller {
    
    /**
     * Génère ou récupère un token CSRF unique de session
     */
    protected function getCsrfToken() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /**
     * Valide le token CSRF reçu d'un formulaire
     */
    protected function validateCsrfToken($token) {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }

    /**
     * Protège les routes en vérifiant le rôle requis de l'utilisateur connecté
     */
    protected function requireRole($allowedRoles) {
        if (is_string($allowedRoles)) {
            $allowedRoles = [$allowedRoles];
        }
        
        $role = $_SESSION['user_role'] ?? 'visiteur';
        
        if (!in_array($role, $allowedRoles)) {
            $_SESSION['error'] = "Accès refusé. Vous n'avez pas l'autorisation d'accéder à cette ressource.";
            if ($role === 'visiteur') {
                header('Location: ' . BASE_URL . 'login');
            } else {
                header('Location: ' . BASE_URL);
            }
            exit();
        }
    }

    /**
     * Récupère le dictionnaire complet de la langue active
     */
    protected function getTranslations() {
        $lang = $_SESSION['lang'] ?? 'fr';
        $langFile = ROOT_PATH . "/lang/{$lang}.json";
        
        if (file_exists($langFile)) {
            return json_decode(file_get_contents($langFile), true);
        }
        
        // Fallback en français si non trouvé
        return json_decode(file_get_contents(ROOT_PATH . "/lang/fr.json"), true);
    }

    /**
     * Génère le rendu d'une vue et l'insère dans le Layout global
     */
    protected function render($view, $data = []) {
        // Rend le tableau associatif accessible sous forme de variables distinctes
        extract($data);
        
        $translations = $this->getTranslations();
        $csrf_token = $this->getCsrfToken();
        
        // Démarrage du tampon pour stocker la vue HTML interne
        ob_start();
        $viewFile = APP_PATH . "/views/{$view}.php";
        if (file_exists($viewFile)) {
            require $viewFile;
        } else {
            echo "<div class='alert alert-danger'>La vue '{$view}' est introuvable.</div>";
        }
        $content = ob_get_clean();
        
        // Chargement de l'enveloppe HTML globale (Layout)
        require APP_PATH . "/views/layout.php";
    }

    /**
     * Nettoie les entrées utilisateur pour empêcher les failles XSS
     */
    protected function sanitizeInput($data) {
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }
}
