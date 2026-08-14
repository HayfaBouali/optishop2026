<?php
class UserController extends Controller {
    public function login() {
        if (isset($_SESSION['user_id'])) { header('Location: '.BASE_URL); exit(); }
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->validateCsrfToken($_POST['csrf_token'] ?? '')) { $error = 'Token de sécurité invalide.'; }
            else {
                $email = $this->sanitizeInput($_POST['email'] ?? '');
                $password = $_POST['password'] ?? '';
                if (empty($email) || empty($password)) { $error = 'Veuillez renseigner tous les champs.'; }
                else {
                    $u = User::findByEmail($email);
                    if ($u && password_verify($password, $u['password'])) {
                        session_regenerate_id(true);
                        $_SESSION['user_id'] = $u['id'];
                        $_SESSION['user_nom'] = $u['nom'];
                        $_SESSION['user_prenom'] = $u['prenom'];
                        $_SESSION['user_email'] = $u['email'];
                        $_SESSION['user_role'] = $u['role'];
                        $_SESSION['success'] = "Connexion réussie ! Bienvenue, " . $u['prenom'];
                        header('Location: '.($u['role']==='admin' ? BASE_URL.'admin' : BASE_URL));
                        exit();
                    } else { $error = 'Identifiants incorrects.'; }
                }
            }
        }
        $this->render('login', ['error' => $error]);
    }
    public function logout() {
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p["path"], $p["domain"], $p["secure"], $p["httponly"]);
        }
        session_destroy();
        session_start();
        $_SESSION['success'] = 'Vous avez été déconnecté avec succès.';
        header('Location: '.BASE_URL.'login'); exit();
    }

    public function register() {
        if (isset($_SESSION['user_id'])) { header('Location: '.BASE_URL); exit(); }
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->validateCsrfToken($_POST['csrf_token'] ?? '')) { $error = 'Token de sécurité invalide.'; }
            else {
                $nom = $this->sanitizeInput($_POST['nom'] ?? '');
                $prenom = $this->sanitizeInput($_POST['prenom'] ?? '');
                $email = $this->sanitizeInput($_POST['email'] ?? '');
                $password = $_POST['password'] ?? '';
                $confirm = $_POST['confirm_password'] ?? '';
                $tel = $this->sanitizeInput($_POST['tel'] ?? '');
                $adresse = $this->sanitizeInput($_POST['adresse'] ?? '');
                if (empty($nom) || empty($prenom) || empty($email) || empty($password) || empty($confirm)) { $error = 'Veuillez remplir tous les champs.'; }
                elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $error = 'Format de l\'adresse email invalide.'; }
                elseif (strlen($password) < 6) { $error = 'Le mot de passe doit faire au moins 6 caractères.'; }
                elseif ($password !== $confirm) { $error = 'Les mots de passe ne correspondent pas.'; }
                else {
                    if (User::findByEmail($email)) { $error = 'Cette adresse email est déjà enregistrée.'; }
                    elseif (User::create($nom, $prenom, $email, $password, $adresse, $tel)) {
                        $_SESSION['success'] = 'Inscription réussie ! Connectez-vous.';
                        header('Location: '.BASE_URL.'login'); exit();
                    } else { $error = 'Une erreur est survenue lors de la création.'; }
                }
            }
        }
        $this->render('register', ['error' => $error]);
    }

    public function profile() {
        $this->requireRole(['client', 'admin']);
        $error = $success = '';
        $u = User::findById($_SESSION['user_id']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->validateCsrfToken($_POST['csrf_token'] ?? '')) { $error = 'Token invalide.'; }
            else {
                $action = $_POST['action'] ?? '';
                if ($action === 'update_profile') {
                    $nom = $this->sanitizeInput($_POST['nom'] ?? '');
                    $prenom = $this->sanitizeInput($_POST['prenom'] ?? '');
                    $email = $this->sanitizeInput($_POST['email'] ?? '');
                    $tel = $this->sanitizeInput($_POST['tel'] ?? '');
                    $adresse = $this->sanitizeInput($_POST['adresse'] ?? '');
                    if (empty($nom) || empty($prenom) || empty($email)) { $error = 'Champs requis.'; }
                    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $error = 'Format d\'email invalide.'; }
                    else {
                        $ex = User::findByEmail($email);
                        if ($ex && $ex['id'] != $u['id']) { $error = 'Email déjà utilisé par un autre compte.'; }
                        elseif (User::update($u['id'], $nom, $prenom, $email, $adresse, $tel)) {
                            $_SESSION['user_nom'] = $nom; $_SESSION['user_prenom'] = $prenom; $_SESSION['user_email'] = $email;
                            $success = 'Profil mis à jour avec succès.';
                            $u = User::findById($u['id']);
                        } else { $error = 'Une erreur est survenue lors de la mise à jour.'; }
                    }
                } elseif ($action === 'update_password') {
                    $old = $_POST['old_password'] ?? '';
                    $new = $_POST['new_password'] ?? '';
                    $conf = $_POST['confirm_new_password'] ?? '';
                    if (empty($old) || empty($new) || empty($conf)) { $error = 'Tous les champs sont obligatoires.'; }
                    elseif (!password_verify($old, $u['password'])) { $error = 'L\'ancien mot de passe est incorrect.'; }
                    elseif (strlen($new) < 6) { $error = 'Le mot de passe doit faire au moins 6 caractères.'; }
                    elseif ($new !== $conf) { $error = 'Les nouveaux mots de passe ne correspondent pas.'; }
                    elseif (User::updatePassword($u['id'], $new)) {
                        $success = 'Mot de passe modifié avec succès.';
                        $u = User::findById($u['id']);
                    } else { $error = 'Erreur lors du changement de mot de passe.'; }
                }
            }
        }
        $orders = Order::getByUser($u['id']);
        foreach ($orders as &$order) {
            $order['items'] = Order::getItems($order['id']);
        }
        unset($order);
        
        $this->render('profile', [
            'user'   => $u, 
            'orders' => $orders,
            'error'  => $error, 
            'success'=> $success
        ]);
    }
}
