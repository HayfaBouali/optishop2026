<?php
// app/controllers/CartController.php
// Contrôleur de gestion du Panier d'achat en MVC et AJAX

class CartController extends Controller {
    
    /**
     * Affiche la page du panier d'achat
     */
    public function index() {
        $items = Cart::getCart();
        $total = Cart::total();
        $count = Cart::count();
        
        $translations = $this->getTranslations();
        
        $this->render('cart', [
            'title' => $translations['menu_cart'] ?? 'Mon Panier',
            'items' => $items,
            'total' => $total,
            'count' => $count
        ]);
    }

    /**
     * Action AJAX/POST pour ajouter un produit au panier
     */
    public function add() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . 'products');
            exit();
        }

        $productId = (int)($_POST['product_id'] ?? 0);
        $quantity  = (int)($_POST['quantity'] ?? 1);

        if ($productId <= 0 || $quantity <= 0) {
            $this->jsonResponse(false, "Paramètres de produit invalides.");
        }

        $product = Product::findById($productId);
        if (!$product) {
            $this->jsonResponse(false, "Ce produit n'existe pas.");
        }

        if ($product['stock'] <= 0) {
            $this->jsonResponse(false, "Ce produit est actuellement en rupture de stock.");
        }

        $success = Cart::add($productId, $quantity);
        
        if ($success) {
            $count = Cart::count();
            $this->jsonResponse(true, "Produit ajouté au panier avec succès !", [
                'count' => $count
            ]);
        } else {
            $this->jsonResponse(false, "Impossible d'ajouter le produit au panier.");
        }
    }

    /**
     * Action AJAX/POST pour modifier la quantité d'un produit
     */
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . 'cart');
            exit();
        }

        $productId = (int)($_POST['product_id'] ?? 0);
        $quantity  = (int)($_POST['quantity'] ?? 0);

        if ($productId <= 0) {
            $this->jsonResponse(false, "Produit invalide.");
        }

        $success = Cart::update($productId, $quantity);

        if ($success) {
            $count = Cart::count();
            $total = Cart::total();
            $items = Cart::getCart();
            
            // Trouver la nouvelle ligne totale
            $lineTotal = 0;
            foreach ($items as $item) {
                if ($item['product_id'] == $productId) {
                    $lineTotal = $item['total_ligne'];
                    break;
                }
            }

            $this->jsonResponse(true, "Panier mis à jour.", [
                'count'     => $count,
                'total'     => $total,
                'lineTotal' => $lineTotal
            ]);
        } else {
            $this->jsonResponse(false, "Erreur lors de la mise à jour de la quantité.");
        }
    }

    /**
     * Action AJAX/POST pour supprimer un produit du panier
     */
    public function remove() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . 'cart');
            exit();
        }

        $productId = (int)($_POST['product_id'] ?? 0);

        if ($productId <= 0) {
            $this->jsonResponse(false, "Produit invalide.");
        }

        $success = Cart::remove($productId);

        if ($success) {
            $count = Cart::count();
            $total = Cart::total();
            $this->jsonResponse(true, "Article retiré du panier.", [
                'count' => $count,
                'total' => $total
            ]);
        } else {
            $this->jsonResponse(false, "Erreur lors de la suppression de l'article.");
        }
    }

    /**
     * Vide complètement le panier d'achat
     */
    public function clear() {
        Cart::clear();
        if (isset($_GET['ajax'])) {
            $this->jsonResponse(true, "Panier entièrement vidé.", ['count' => 0, 'total' => 0]);
        }
        $_SESSION['success'] = "Votre panier a été entièrement vidé.";
        header('Location: ' . BASE_URL . 'cart');
        exit();
    }

    /**
     * Retourne l'état actuel du panier sous forme de JSON (utilisé pour les scripts JS globaux)
     */
    public function getCartData() {
        $items = Cart::getCart();
        $total = Cart::total();
        $count = Cart::count();

        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'items'   => $items,
            'total'   => $total,
            'count'   => $count
        ]);
        exit();
    }

    /**
     * Helper pour envoyer une réponse JSON propre
     */
    private function jsonResponse($success, $message, $extra = []) {
        header('Content-Type: application/json');
        echo json_encode(array_merge([
            'success' => $success,
            'message' => $message
        ], $extra));
        exit();
    }
}
