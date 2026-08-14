<?php
// app/models/Category.php
class Category {
    public static function all() {
        return Database::getConnection()->query("SELECT * FROM categories ORDER BY id ASC")->fetchAll();
    }
    
    public static function findById($id) {
        $stmt = Database::getConnection()->prepare("SELECT * FROM categories WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public static function save($data) {
        $db = Database::getConnection();
        if (isset($data['id']) && $data['id'] > 0) {
            $stmt = $db->prepare("
                UPDATE categories 
                SET nom = :nom, slug = :slug, description = :description, image = :image 
                WHERE id = :id
            ");
            return $stmt->execute([
                'id'          => $data['id'],
                'nom'         => $data['nom'],
                'slug'        => $data['slug'],
                'description' => $data['description'],
                'image'       => $data['image'] ?? null
            ]);
        } else {
            $stmt = $db->prepare("
                INSERT INTO categories (nom, slug, description, image) 
                VALUES (:nom, :slug, :description, :image)
            ");
            return $stmt->execute([
                'nom'         => $data['nom'],
                'slug'        => $data['slug'],
                'description' => $data['description'],
                'image'       => $data['image'] ?? null
            ]);
        }
    }

    public static function delete($id) {
        $stmt = Database::getConnection()->prepare("DELETE FROM categories WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
