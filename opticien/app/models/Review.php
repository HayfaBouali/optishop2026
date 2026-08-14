<?php
// app/models/Review.php

class Review {
    public static function create($userId, $productId, $rating, $comment) {
        $db = Database::getConnection();
        $stmt = $db->prepare("INSERT INTO reviews (user_id, product_id, rating, comment) VALUES (:user_id, :product_id, :rating, :comment)");
        return $stmt->execute([
            'user_id'    => $userId,
            'product_id' => $productId,
            'rating'     => $rating,
            'comment'    => $comment
        ]);
    }

    public static function getByProduct($productId) {
        $db = Database::getConnection();
        $stmt = $db->prepare("
            SELECT r.*, u.prenom, u.nom 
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
        $stmt = $db->prepare("SELECT AVG(rating) as avg_rating, COUNT(*) as count FROM reviews WHERE product_id = :product_id");
        $stmt->execute(['product_id' => $productId]);
        return $stmt->fetch();
    }
}
