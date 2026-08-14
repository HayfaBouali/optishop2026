<?php
// app/models/Cart.php
// Modèle de gestion du panier d'achat

class Cart {
    private static function init() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    public static function getCart() {
        self::init();
        $items = [];
        $cartData = $_SESSION['cart'];
        
        if (isset($_SESSION['user_id'])) {
            $userId = $_SESSION['user_id'];
            $db = Database::getConnection();
            
            foreach ($cartData as $prodId => $qty) {
                $stmt = $db->prepare("SELECT * FROM cart WHERE user_id = :user_id AND product_id = :product_id");
                $stmt->execute(['user_id' => $userId, 'product_id' => $prodId]);
                if (!$stmt->fetch()) {
                    $ins = $db->prepare("INSERT INTO cart (user_id, product_id, quantite) VALUES (:user_id, :product_id, :quantite)");
                    $ins->execute(['user_id' => $userId, 'product_id' => $prodId, 'quantite' => $qty]);
                }
            }
            
            $stmt = $db->prepare("
                SELECT c.product_id, c.quantite, p.nom, p.prix, p.stock, p.images, p.marque, p.couleur, cat.nom AS categorie_nom
                FROM cart c
                JOIN products p ON c.product_id = p.id
                JOIN categories cat ON p.categorie_id = cat.id
                WHERE c.user_id = :user_id
            ");
            $stmt->execute(['user_id' => $userId]);
            $dbItems = $stmt->fetchAll();
            
            $_SESSION['cart'] = [];
            foreach ($dbItems as $item) {
                $_SESSION['cart'][$item['product_id']] = $item['quantite'];
                $items[] = [
                    'product_id'    => $item['product_id'],
                    'quantite'      => $item['quantite'],
                    'nom'           => $item['nom'],
                    'prix'          => (float)$item['prix'],
                    'stock'         => (int)$item['stock'],
                    'images'        => json_decode($item['images'] ?? '[]', true) ?: ['default.jpg'],
                    'marque'        => $item['marque'],
                    'couleur'       => $item['couleur'],
                    'categorie_nom' => $item['categorie_nom'],
                    'total_ligne'   => (float)$item['prix'] * $item['quantite']
                ];
            }
        } else {
            if (!empty($cartData)) {
                $placeholders = implode(',', array_fill(0, count($cartData), '?'));
                $db = Database::getConnection();
                $stmt = $db->prepare("
                    SELECT p.id, p.nom, p.prix, p.stock, p.images, p.marque, p.couleur, cat.nom AS categorie_nom
                    FROM products p
                    JOIN categories cat ON p.categorie_id = cat.id
                    WHERE p.id IN ($placeholders)
                ");
                $stmt->execute(array_keys($cartData));
                $products = $stmt->fetchAll();
                
                foreach ($products as $p) {
                    $qty = $cartData[$p['id']];
                    $items[] = [
                        'product_id'    => $p['id'],
                        'quantite'      => $qty,
                        'nom'           => $p['nom'],
                        'prix'          => (float)$p['prix'],
                        'stock'         => (int)$p['stock'],
                        'images'        => json_decode($p['images'] ?? '[]', true) ?: ['default.jpg'],
                        'marque'        => $p['marque'],
                        'couleur'       => $p['couleur'],
                        'categorie_nom' => $p['categorie_nom'],
                        'total_ligne'   => (float)$p['prix'] * $qty
                    ];
                }
            }
        }
        return $items;
    }
}

    public static function add($productId, $quantity = 1) {
        self::init();
        $productId = (int)$productId;
        $quantity = (int)$quantity;
        if ($quantity <= 0) return false;
        
        $product = Product::findById($productId);
        if (!$product) return false;
        
        $currentQty = $_SESSION['cart'][$productId] ?? 0;
        $newQty = $currentQty + $quantity;
        
        if ($newQty > $product['stock']) {
            $newQty = $product['stock'];
        }
        
        $_SESSION['cart'][$productId] = $newQty;
        
        if (isset($_SESSION['user_id'])) {
            $userId = $_SESSION['user_id'];
            $db = Database::getConnection();
            
            $stmt = $db->prepare("SELECT id FROM cart WHERE user_id = :user_id AND product_id = :product_id");
            $stmt->execute(['user_id' => $userId, 'product_id' => $productId]);
            $existing = $stmt->fetch();
            
            if ($existing) {
                $up = $db->prepare("UPDATE cart SET quantite = :quantite WHERE id = :id");
                $up->execute(['quantite' => $newQty, 'id' => $existing['id']]);
            } else {
                $ins = $db->prepare("INSERT INTO cart (user_id, product_id, quantite) VALUES (:user_id, :product_id, :quantite)");
                $ins->execute(['user_id' => $userId, 'product_id' => $productId, 'quantite' => $newQty]);
            }
        }
        return true;
    }

    public static function update($productId, $quantity) {
        self::init();
        $productId = (int)$productId;
        $quantity = (int)$quantity;
        
        if ($quantity <= 0) {
            return self::remove($productId);
        }
        
        $product = Product::findById($productId);
        if (!$product) return false;
        
        if ($quantity > $product['stock']) {
            $quantity = $product['stock'];
        }
        
        $_SESSION['cart'][$productId] = $quantity;
        
        if (isset($_SESSION['user_id'])) {
            $userId = $_SESSION['user_id'];
            $db = Database::getConnection();
            $up = $db->prepare("UPDATE cart SET quantite = :quantite WHERE user_id = :user_id AND product_id = :product_id");
            $up->execute(['quantite' => $quantity, 'user_id' => $userId, 'product_id' => $productId]);
        }
        return true;
    }

    public static function remove($productId) {
        self::init();
        $productId = (int)$productId;
        
        if (isset($_SESSION['cart'][$productId])) {
            unset($_SESSION['cart'][$productId]);
        }
        
        if (isset($_SESSION['user_id'])) {
            $userId = $_SESSION['user_id'];
            $db = Database::getConnection();
            $del = $db->prepare("DELETE FROM cart WHERE user_id = :user_id AND product_id = :product_id");
            $del->execute(['user_id' => $userId, 'product_id' => $productId]);
        }
        return true;
    }

    public static function clear() {
        self::init();
        $_SESSION['cart'] = [];
        
        if (isset($_SESSION['user_id'])) {
            $userId = $_SESSION['user_id'];
            $db = Database::getConnection();
            $del = $db->prepare("DELETE FROM cart WHERE user_id = :user_id");
            $del->execute(['user_id' => $userId]);
        }
        return true;
    }

    public static function count() {
        self::init();
        $totalItems = 0;
        foreach ($_SESSION['cart'] as $qty) {
            $totalItems += $qty;
        }
        return $totalItems;
    }

    public static function total() {
        $items = self::getCart();
        $total = 0.0;
        foreach ($items as $item) {
            $total += $item['total_ligne'];
        }
        return $total;
    }
}