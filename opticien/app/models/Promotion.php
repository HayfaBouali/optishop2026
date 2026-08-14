<?php
// app/models/Promotion.php
class Promotion {
    
    public static function all() {
        $db = Database::getConnection();
        return $db->query("SELECT * FROM promotions ORDER BY id DESC")->fetchAll();
    }

    public static function findByCode($code) {
        $db = Database::getConnection();
        $stmt = $db->prepare("
            SELECT * FROM promotions 
            WHERE code = :code 
              AND actif = 1 
              AND date_debut <= CURRENT_DATE() 
              AND date_expiration >= CURRENT_DATE()
            LIMIT 1
        ");
        $stmt->execute(['code' => strtoupper(trim($code))]);
        return $stmt->fetch();
    }

    public static function save($data) {
        $db = Database::getConnection();
        if (isset($data['id']) && $data['id'] > 0) {
            $stmt = $db->prepare("
                UPDATE promotions 
                SET code = :code, reduction_pct = :reduction_pct, date_debut = :date_debut, date_expiration = :date_expiration, actif = :actif
                WHERE id = :id
            ");
            return $stmt->execute([
                'id'              => $data['id'],
                'code'            => strtoupper(trim($data['code'])),
                'reduction_pct'   => (int)$data['reduction_pct'],
                'date_debut'      => $data['date_debut'],
                'date_expiration' => $data['date_expiration'],
                'actif'           => (int)($data['actif'] ?? 1)
            ]);
        } else {
            $stmt = $db->prepare("
                INSERT INTO promotions (code, reduction_pct, date_debut, date_expiration, actif)
                VALUES (:code, :reduction_pct, :date_debut, :date_expiration, :actif)
            ");
            return $stmt->execute([
                'code'            => strtoupper(trim($data['code'])),
                'reduction_pct'   => (int)$data['reduction_pct'],
                'date_debut'      => $data['date_debut'],
                'date_expiration' => $data['date_expiration'],
                'actif'           => (int)($data['actif'] ?? 1)
            ]);
        }
    }

    public static function delete($id) {
        $stmt = Database::getConnection()->prepare("DELETE FROM promotions WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
