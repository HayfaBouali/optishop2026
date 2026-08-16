<?php
// app/models/Review.php

class Review {
    public static function create($userId, $productId, $rating, $comment) {
        $db = Database::getConnection();
        $stmt = $db->prepare("INSERT INTO reviews (user_id, product_id, note, commentaire) VALUES (:user_id, :product_id, :note, :commentaire)");
        return $stmt->execute([
            'user_id'     => $userId,
            'product_id'  => $productId,
            'note'        => $rating,
            'commentaire' => $comment
        ]);
    }

    public static function getByProduct($productId) {
        $db = Database::getConnection();
        $stmt = $db->prepare("
            SELECT r.id, r.user_id, r.product_id, r.note AS rating, r.commentaire AS comment, r.created_at, u.prenom, u.nom 
            FROM reviews r 
            JOIN users u ON r.user_id = u.id 
            WHERE r.product_id = :product_id 
            ORDER BY r.created_at DESC
        ");
        $stmt->execute(['product_id' => $productId]);
        return $stmt->fetchAll();
    }

    public static function getAverageRating($productId) {
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT AVG(note) as avg_rating, COUNT(*) as count FROM reviews WHERE product_id = :product_id");
        $stmt->execute(['product_id' => $productId]);
        return $stmt->fetch();
    }
}
