<?php
// app/models/Order.php
// Modèle de gestion des Commandes avec transactions sécurisées

class Order {
    
    /**
     * Crée une commande et ses lignes de commandes, et met à jour les stocks
     */
    public static function create($userId, $total, $modePaiement, $adresseLivraison, $items) {
        $db = Database::getConnection();
        
        try {
            // Débuter une transaction SQL pour garantir l'intégrité des données
            $db->beginTransaction();
            
            // 1. Insertion de la commande principale
            $stmt = $db->prepare("
                INSERT INTO orders (user_id, total, statut, mode_paiement, adresse_livraison, created_at)
                VALUES (:user_id, :total, :statut, :mode_paiement, :adresse_livraison, CURRENT_TIMESTAMP)
            ");
            
            // Si c'est en ligne (Konnect/Paymee), le statut par défaut est 'Payée' s'il est payé.
            // Si c'est COD, le statut est 'En cours'.
            $statut = ($modePaiement === 'COD') ? 'En cours' : 'Payée';
            
            $stmt->execute([
                'user_id'           => $userId,
                'total'             => $total,
                'statut'            => $statut,
                'mode_paiement'     => $modePaiement,
                'adresse_livraison' => $adresseLivraison
            ]);
            
            $orderId = $db->lastInsertId();
            
            // 2. Insertion des lignes de commande (order_items) et mise à jour du stock
            foreach ($items as $item) {
                // Insérer la ligne de commande
                $insItem = $db->prepare("
                    INSERT INTO order_items (order_id, product_id, quantite, prix_unitaire)
                    VALUES (:order_id, :product_id, :quantite, :prix_unitaire)
                ");
                $insItem->execute([
                    'order_id'      => $orderId,
                    'product_id'    => $item['product_id'],
                    'quantite'      => $item['quantite'],
                    'prix_unitaire' => $item['prix']
                ]);
                
                // Mettre à jour (décrémenter) le stock du produit
                $upStock = $db->prepare("
                    UPDATE products 
                    SET stock = stock - :quantite 
                    WHERE id = :id AND stock >= :quantite
                ");
                $upStock->execute([
                    'quantite' => $item['quantite'],
                    'id'       => $item['product_id']
                ]);
                
                // Si la mise à jour n'a affecté aucune ligne (stock insuffisant)
                if ($upStock->rowCount() === 0) {
                    throw new Exception("Stock insuffisant pour le produit : " . $item['nom']);
                }
            }
            
            // Validation finale de la transaction
            $db->commit();
            return $orderId;
            
        } catch (Exception $e) {
            // En cas d'erreur, annuler toutes les modifications
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            error_log("Erreur de création de commande : " . $e->getMessage());
            return false;
        }
    }

    /**
     * Récupère une commande par son identifiant unique avec les détails de l'utilisateur
     */
    public static function findById($orderId) {
        $db = Database::getConnection();
        $stmt = $db->prepare("
            SELECT o.*, u.nom AS user_nom, u.prenom AS user_prenom, u.email AS user_email, u.tel AS user_tel
            FROM orders o
            JOIN users u ON o.user_id = u.id
            WHERE o.id = :id
            LIMIT 1
        ");
        $stmt->execute(['id' => $orderId]);
        return $stmt->fetch();
    }

    /**
     * Récupère toutes les lignes de commande associées à une commande donnée
     */
    public static function getItems($orderId) {
        $db = Database::getConnection();
        $stmt = $db->prepare("
            SELECT oi.*, p.nom, p.marque, p.couleur, p.images, c.nom AS categorie_nom
            FROM order_items oi
            JOIN products p ON oi.product_id = p.id
            JOIN categories c ON p.categorie_id = c.id
            WHERE oi.order_id = :order_id
        ");
        $stmt->execute(['order_id' => $orderId]);
        return $stmt->fetchAll();
    }

    /**
     * Récupère toutes les commandes d'un utilisateur spécifique
     */
    public static function getByUser($userId) {
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT * FROM orders WHERE user_id = :user_id ORDER BY id DESC");
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }

    /**
     * Met à jour le statut d'une commande
     */
    public static function updateStatus($orderId, $status) {
        $db = Database::getConnection();
        $stmt = $db->prepare("UPDATE orders SET statut = :statut WHERE id = :id");
        return $stmt->execute(['statut' => $status, 'id' => $orderId]);
    }
}
