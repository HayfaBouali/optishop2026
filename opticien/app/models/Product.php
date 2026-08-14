<?php
// app/models/Product.php
class Product {
    public static function findById($id) {
        $stmt = Database::getConnection()->prepare("
            SELECT p.*, c.nom AS categorie_nom 
            FROM products p 
            JOIN categories c ON p.categorie_id = c.id 
            WHERE p.id = :id
        ");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
    public static function getUniqueBrands() {
        return Database::getConnection()->query("SELECT DISTINCT marque FROM products WHERE marque IS NOT NULL AND marque != '' ORDER BY marque ASC")->fetchAll(PDO::FETCH_COLUMN);
    }
    public static function getUniqueColors() {
        return Database::getConnection()->query("SELECT DISTINCT couleur FROM products WHERE couleur IS NOT NULL AND couleur != '' ORDER BY couleur ASC")->fetchAll(PDO::FETCH_COLUMN);
    }
    public static function filter($params = [], $limit = 12, $offset = 0) {
        $db = Database::getConnection();
        $sql = "SELECT p.*, c.nom AS categorie_nom FROM products p JOIN categories c ON p.categorie_id = c.id WHERE 1=1";
        $binds = [];
        if (!empty($params['search'])) {
            $sql .= " AND (p.nom LIKE :search OR p.description LIKE :search OR p.marque LIKE :search)";
            $binds['search'] = '%' . $params['search'] . '%';
        }
        if (!empty($params['categorie_id'])) {
            $sql .= " AND p.categorie_id = :categorie_id";
            $binds['categorie_id'] = $params['categorie_id'];
        }
        if (isset($params['min_prix']) && $params['min_prix'] !== '') {
            $sql .= " AND p.prix >= :min_prix";
            $binds['min_prix'] = (float)$params['min_prix'];
        }
        if (isset($params['max_prix']) && $params['max_prix'] !== '') {
            $sql .= " AND p.prix <= :max_prix";
            $binds['max_prix'] = (float)$params['max_prix'];
        }
        if (!empty($params['marque'])) {
            $sql .= " AND p.marque = :marque";
            $binds['marque'] = $params['marque'];
        }
        if (!empty($params['genre'])) {
            $sql .= " AND p.genre = :genre";
            $binds['genre'] = $params['genre'];
        }
        if (!empty($params['couleur'])) {
            $sql .= " AND p.couleur = :couleur";
            $binds['couleur'] = $params['couleur'];
        }
        $allowedSorts = [
            'prix_asc'  => 'p.prix ASC',
            'prix_desc' => 'p.prix DESC',
            'nom_asc'   => 'p.nom ASC',
            'id_desc'   => 'p.id DESC'
        ];
        $sort = $params['sort'] ?? 'id_desc';
        $orderBy = $allowedSorts[$sort] ?? 'p.id DESC';
        $sql .= " ORDER BY " . $orderBy . " LIMIT :limit OFFSET :offset";
        
        $stmt = $db->prepare($sql);
        foreach ($binds as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->bindValue('limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue('offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    public static function countFiltered($params = []) {
        $db = Database::getConnection();
        $sql = "SELECT COUNT(*) FROM products p WHERE 1=1";
        $binds = [];
        if (!empty($params['search'])) {
            $sql .= " AND (p.nom LIKE :search OR p.description LIKE :search OR p.marque LIKE :search)";
            $binds['search'] = '%' . $params['search'] . '%';
        }
        if (!empty($params['categorie_id'])) {
            $sql .= " AND p.categorie_id = :categorie_id";
            $binds['categorie_id'] = $params['categorie_id'];
        }
        if (isset($params['min_prix']) && $params['min_prix'] !== '') {
            $sql .= " AND p.prix >= :min_prix";
            $binds['min_prix'] = (float)$params['min_prix'];
        }
        if (isset($params['max_prix']) && $params['max_prix'] !== '') {
            $sql .= " AND p.prix <= :max_prix";
            $binds['max_prix'] = (float)$params['max_prix'];
        }
        if (!empty($params['marque'])) {
            $sql .= " AND p.marque = :marque";
            $binds['marque'] = $params['marque'];
        }
        if (!empty($params['genre'])) {
            $sql .= " AND p.genre = :genre";
            $binds['genre'] = $params['genre'];
        }
        if (!empty($params['couleur'])) {
            $sql .= " AND p.couleur = :couleur";
            $binds['couleur'] = $params['couleur'];
        }
        $stmt = $db->prepare($sql);
        foreach ($binds as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->execute();
        return $stmt->fetchColumn();
    }

    public static function save($data) {
        $db = Database::getConnection();
        if (isset($data['id']) && $data['id'] > 0) {
            $stmt = $db->prepare("UPDATE products SET nom = :nom, description = :description, prix = :prix, stock = :stock, marque = :marque, categorie_id = :categorie_id, genre = :genre, couleur = :couleur, matiere = :matiere, forme = :forme WHERE id = :id");
            return $stmt->execute($data);
        } else {
            $stmt = $db->prepare("INSERT INTO products (nom, description, prix, stock, marque, images, categorie_id, genre, couleur, matiere, forme) VALUES (:nom, :description, :prix, :stock, :marque, :images, :categorie_id, :genre, :couleur, :matiere, :forme)");
            $data['images'] = '["default.jpg"]';
            return $stmt->execute($data);
        }
    }
}
