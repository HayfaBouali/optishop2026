<?php
// app/controllers/OrderController.php
// Contrôleur de gestion des commandes et de l'intégration de paiement simulée (Konnect/Paymee)

class OrderController extends Controller {
    
    public function checkout() {
        $this->requireRole(['client', 'admin']);
        
        $items = Cart::getCart();
        if (empty($items)) {
            $_SESSION['error'] = "Votre panier est vide. Veuillez ajouter des produits avant de commander.";
            header('Location: ' . BASE_URL . 'cart');
            exit();
        }
        
        $total = Cart::total();
        $user = User::findById($_SESSION['user_id']);
        
        $this->render('checkout', [
            'title' => 'Finaliser ma commande',
            'items' => $items,
            'total' => $total,
            'user'  => $user
        ]);
    }

    public function process() {
        $this->requireRole(['client', 'admin']);
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . 'checkout');
            exit();
        }

        if (!$this->validateCsrfToken($_POST['csrf_token'] ?? '')) {
            $_SESSION['error'] = "Token de sécurité expiré. Veuillez réessayer.";
            header('Location: ' . BASE_URL . 'checkout');
            exit();
        }

        $items = Cart::getCart();
        if (empty($items)) {
            $_SESSION['error'] = "Votre panier est vide.";
            header('Location: ' . BASE_URL . 'cart');
            exit();
        }

        $nom       = $this->sanitizeInput($_POST['nom'] ?? '');
        $prenom    = $this->sanitizeInput($_POST['prenom'] ?? '');
        $email     = $this->sanitizeInput($_POST['email'] ?? '');
        $tel       = $this->sanitizeInput($_POST['tel'] ?? '');
        $adresse   = $this->sanitizeInput($_POST['adresse'] ?? '');
        $notes     = $this->sanitizeInput($_POST['notes'] ?? '');

        if (empty($nom) || empty($prenom) || empty($email) || empty($tel) || empty($adresse)) {
            $_SESSION['error'] = "Veuillez remplir toutes les informations de livraison requises.";
            header('Location: ' . BASE_URL . 'checkout');
            exit();
        }

        $modePaiement = $this->sanitizeInput($_POST['mode_paiement'] ?? 'COD');
        if (!in_array($modePaiement, ['COD', 'Konnect', 'Paymee'])) {
            $_SESSION['error'] = "Mode de paiement non supporté.";
            header('Location: ' . BASE_URL . 'checkout');
            exit();
        }

        $total = Cart::total();
        $adresseLivraison = "Nom: $prenom $nom\nEmail: $email\nTel: $tel\nAdresse: $adresse\nNotes: $notes";

        if ($modePaiement === 'COD') {
            $orderId = Order::create($_SESSION['user_id'], $total, 'COD', $adresseLivraison, $items);
            
            if ($orderId) {
                Cart::clear();
                $_SESSION['success'] = "Votre commande a été enregistrée avec succès !";
                header('Location: ' . BASE_URL . 'order/confirmation?id=' . $orderId);
                exit();
            } else {
                $_SESSION['error'] = "Une erreur est survenue lors de la création de la commande. Vérifiez le stock.";
                header('Location: ' . BASE_URL . 'checkout');
                exit();
            }
        } else {
            $_SESSION['pending_order'] = [
                'user_id'           => $_SESSION['user_id'],
                'total'             => $total,
                'mode_paiement'     => $modePaiement,
                'adresse_livraison' => $adresseLivraison,
                'items'             => $items
            ];

            if ($modePaiement === 'Konnect') {
                header('Location: ' . BASE_URL . 'payment/konnect');
                exit();
            } elseif ($modePaiement === 'Paymee') {
                header('Location: ' . BASE_URL . 'payment/paymee');
                exit();
            }
        }
    }

    public function simulateKonnect() {
        $this->requireRole(['client', 'admin']);
        if (!isset($_SESSION['pending_order']) || $_SESSION['pending_order']['mode_paiement'] !== 'Konnect') {
            header('Location: ' . BASE_URL . 'checkout'); exit();
        }
        $this->render('payment_konnect', [
            'title' => 'Paiement Konnect',
            'total' => $_SESSION['pending_order']['total']
        ]);
    }

    public function simulatePaymee() {
        $this->requireRole(['client', 'admin']);
        if (!isset($_SESSION['pending_order']) || $_SESSION['pending_order']['mode_paiement'] !== 'Paymee') {
            header('Location: ' . BASE_URL . 'checkout'); exit();
        }
        $this->render('payment_paymee', [
            'title' => 'Paiement Paymee',
            'total' => $_SESSION['pending_order']['total']
        ]);
    }

    public function confirmPayment() {
        $this->requireRole(['client', 'admin']);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['pending_order'])) {
            header('Location: ' . BASE_URL . 'checkout'); exit();
        }
        $pending = $_SESSION['pending_order'];
        $status = $_POST['payment_status'] ?? 'failed';
        if ($status === 'success') {
            $orderId = Order::create($pending['user_id'], $pending['total'], $pending['mode_paiement'], $pending['adresse_livraison'], $pending['items']);
            if ($orderId) {
                unset($_SESSION['pending_order']);
                Cart::clear();
                $_SESSION['success'] = "Paiement réussi et commande validée !";
                header('Location: ' . BASE_URL . 'order/confirmation?id=' . $orderId);
                exit();
            }
        }
        $_SESSION['error'] = "Le paiement a échoué ou a été annulé.";
        header('Location: ' . BASE_URL . 'checkout');
    }

    public function confirmation() {
        $this->requireRole(['client', 'admin']);
        $orderId = (int)($_GET['id'] ?? 0);
        $order = Order::findById($orderId);
        if (!$order || ($order['user_id'] != $_SESSION['user_id'] && $_SESSION['user_role'] !== 'admin')) {
            header('Location: ' . BASE_URL); exit();
        }
        $this->render('order_confirmation', [
            'title' => 'Confirmation de commande',
            'order' => $order,
            'items' => Order::getItems($orderId)
        ]);
    }
}
