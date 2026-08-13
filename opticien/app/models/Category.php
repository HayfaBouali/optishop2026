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
}
