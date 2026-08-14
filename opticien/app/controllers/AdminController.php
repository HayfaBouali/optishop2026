<?php
// app/controllers/AdminController.php
// Contrôleur d'administration pour la gestion de l'interface opticien

class AdminController extends Controller {
    
    public function dashboard() {
        $this->requireRole('admin');
        
        $db = Database::getConnection();
        
        $stats = [
            'total_ca'        => $db->query("SELECT SUM(total) FROM orders WHERE statut = 'Payée'")->fetchColumn() ?: 0,
            'pending_orders'  => $db->query("SELECT COUNT(*) FROM orders WHERE statut = 'En cours'")->fetchColumn(),
            'total_products'  => $db->query("SELECT COUNT(*) FROM products")->fetchColumn(),
            'total_users'     => $db->query("SELECT COUNT(*) FROM users")->fetchColumn()
        ];
        
        $recentOrders = $db->query("SELECT o.*, u.nom, u.prenom FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 5")->fetchAll();
        
        $this->render('admin_dashboard', [
            'title'        => 'Tableau de bord Administrateur',
            'stats'        => $stats,
            'recentOrders' => $recentOrders
        ]);
    }

    public function products() {
        $this->requireRole('admin');
        $products = Product::filter([]);
        $categories = Category::all();
        $this->render('admin_products', [
            'title'      => 'Gestion du Catalogue',
            'products'   => $products,
            'categories' => $categories
        ]);
    }

    public function saveProduct() {
        $this->requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $this->validateCsrfToken($_POST['csrf_token'] ?? '')) {
            $data = [
                'nom'          => $this->sanitizeInput($_POST['nom'] ?? ''),
                'description'  => $this->sanitizeInput($_POST['description'] ?? ''),
                'prix'         => (float)($_POST['prix'] ?? 0),
                'stock'        => (int)($_POST['stock'] ?? 0),
                'marque'       => $this->sanitizeInput($_POST['marque'] ?? ''),
                'categorie_id' => (int)($_POST['categorie_id'] ?? 0),
                'genre'        => $this->sanitizeInput($_POST['genre'] ?? ''),
                'couleur'      => $this->sanitizeInput($_POST['couleur'] ?? ''),
                'matiere'      => $this->sanitizeInput($_POST['matiere'] ?? ''),
                'forme'        => $this->sanitizeInput($_POST['forme'] ?? '')
            ];

            if (isset($_POST['id']) && $_POST['id'] > 0) {
                $data['id'] = (int)$_POST['id'];
            }

            if (Product::save($data)) {
                $_SESSION['success'] = "Produit enregistré avec succès.";
            } else {
                $_SESSION['error'] = "Erreur lors de l'enregistrement du produit.";
            }
        }
        header('Location: ' . BASE_URL . 'admin/products');
        exit();
    }

    public function deleteProduct() {
        $this->requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $this->validateCsrfToken($_POST['csrf_token'] ?? '')) {
            $id = (int)$_POST['id'];
            $db = Database::getConnection();
            $stmt = $db->prepare("DELETE FROM products WHERE id = :id");
            $stmt->execute(['id' => $id]);
            $_SESSION['success'] = "Produit supprimé.";
        }
        header('Location: ' . BASE_URL . 'admin/products');
        exit();
    }

    public function orders() {
        $this->requireRole('admin');
        $db = Database::getConnection();
        $orders = $db->query("
            SELECT o.*, u.nom AS user_nom, u.prenom AS user_prenom, u.email AS user_email, u.tel AS user_tel,
                   (SELECT COUNT(*) FROM order_items oi WHERE oi.order_id = o.id) as item_count
            FROM orders o 
            JOIN users u ON o.user_id = u.id 
            ORDER BY o.created_at DESC
        ")->fetchAll();

        $this->render('admin_orders', [
            'title'  => 'Gestion des Commandes',
            'orders' => $orders
        ]);
    }

    public function updateOrderStatus() {
        $this->requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $this->validateCsrfToken($_POST['csrf_token'] ?? '')) {
            $orderId = (int)($_POST['order_id'] ?? 0);
            $statut  = $this->sanitizeInput($_POST['statut'] ?? '');
            
            $validStatuses = ['En cours', 'Payée', 'En préparation', 'Expédiée', 'Livrée', 'Annulée'];
            if ($orderId > 0 && in_array($statut, $validStatuses)) {
                if (Order::updateStatus($orderId, $statut)) {
                    $_SESSION['success'] = "Statut de la commande #$orderId mis à jour ($statut).";
                } else {
                    $_SESSION['error'] = "Impossible de mettre à jour le statut.";
                }
            } else {
                $_SESSION['error'] = "Données de statut invalides.";
            }
        }
        header('Location: ' . BASE_URL . 'admin/orders');
        exit();
    }

    public function categories() {
        $this->requireRole('admin');
        $categories = Category::all();
        $this->render('admin_categories', [
            'title'      => 'Gestion des Catégories',
            'categories' => $categories
        ]);
    }

    public function saveCategory() {
        $this->requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $this->validateCsrfToken($_POST['csrf_token'] ?? '')) {
            $data = [
                'nom'         => $this->sanitizeInput($_POST['nom'] ?? ''),
                'slug'        => $this->sanitizeInput($_POST['slug'] ?? strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $_POST['nom'])))),
                'description' => $this->sanitizeInput($_POST['description'] ?? ''),
                'image'       => $this->sanitizeInput($_POST['image'] ?? '')
            ];
            if (isset($_POST['id']) && $_POST['id'] > 0) {
                $data['id'] = (int)$_POST['id'];
            }
            if (Category::save($data)) {
                $_SESSION['success'] = "Catégorie enregistrée avec succès.";
            } else {
                $_SESSION['error'] = "Erreur lors de l'enregistrement de la catégorie.";
            }
        }
        header('Location: ' . BASE_URL . 'admin/categories');
        exit();
    }

    public function deleteCategory() {
        $this->requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $this->validateCsrfToken($_POST['csrf_token'] ?? '')) {
            $id = (int)$_POST['id'];
            if (Category::delete($id)) {
                $_SESSION['success'] = "Catégorie supprimée.";
            } else {
                $_SESSION['error'] = "Impossible de supprimer cette catégorie (des produits y sont rattachés).";
            }
        }
        header('Location: ' . BASE_URL . 'admin/categories');
        exit();
    }

    public function promotions() {
        $this->requireRole('admin');
        $promotions = Promotion::all();
        $this->render('admin_promotions', [
            'title'      => 'Gestion des Codes Promo',
            'promotions' => $promotions
        ]);
    }

    public function savePromotion() {
        $this->requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $this->validateCsrfToken($_POST['csrf_token'] ?? '')) {
            $data = [
                'code'            => $this->sanitizeInput($_POST['code'] ?? ''),
                'reduction_pct'   => (int)($_POST['reduction_pct'] ?? 0),
                'date_debut'      => $this->sanitizeInput($_POST['date_debut'] ?? ''),
                'date_expiration' => $this->sanitizeInput($_POST['date_expiration'] ?? ''),
                'actif'           => isset($_POST['actif']) ? 1 : 0
            ];
            if (isset($_POST['id']) && $_POST['id'] > 0) {
                $data['id'] = (int)$_POST['id'];
            }
            if (Promotion::save($data)) {
                $_SESSION['success'] = "Code promo enregistré avec succès.";
            } else {
                $_SESSION['error'] = "Erreur lors de l'enregistrement du code promo.";
            }
        }
        header('Location: ' . BASE_URL . 'admin/promotions');
        exit();
    }

    public function deletePromotion() {
        $this->requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $this->validateCsrfToken($_POST['csrf_token'] ?? '')) {
            $id = (int)$_POST['id'];
            if (Promotion::delete($id)) {
                $_SESSION['success'] = "Code promo supprimé.";
            } else {
                $_SESSION['error'] = "Erreur lors de la suppression.";
            }
        }
        header('Location: ' . BASE_URL . 'admin/promotions');
        exit();
    }

    public function clients() {
        $this->requireRole('admin');
        $db = Database::getConnection();
        $clients = $db->query("SELECT * FROM users WHERE role = 'client' ORDER BY created_at DESC")->fetchAll();
        
        $this->render('admin_clients', [
            'title'   => 'Gestion des Clients',
            'clients' => $clients
        ]);
    }

}
