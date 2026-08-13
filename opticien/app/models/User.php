<?php
// app/models/User.php
// Modèle de gestion des utilisateurs avec requêtes PDO préparées

class User {
    
    /**
     * Recherche un utilisateur par son adresse email unique
     */
    public static function findByEmail($email) {
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }

    /**
     * Recherche un utilisateur par son identifiant unique
     */
    public static function findById($id) {
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Enregistre un nouvel utilisateur client dans la base de données
     */
    public static function create($nom, $prenom, $email, $password, $adresse, $tel) {
        $db = Database::getConnection();
        
        // Hachage cryptographique fort sécurisé par défaut (bcrypt)
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        
        $stmt = $db->prepare("
            INSERT INTO users (nom, prenom, email, password, role, adresse, tel)
            VALUES (:nom, :prenom, :email, :password, 'client', :adresse, :tel)
        ");
        
        return $stmt->execute([
            'nom'      => $nom,
            'prenom'   => $prenom,
            'email'    => $email,
            'password' => $hashedPassword,
            'adresse'  => $adresse,
            'tel'      => $tel
        ]);
    }

    /**
     * Met à jour les informations de profil d'un utilisateur existant
     */
    public static function update($id, $nom, $prenom, $email, $adresse, $tel) {
        $db = Database::getConnection();
        $stmt = $db->prepare("
            UPDATE users 
            SET nom = :nom, prenom = :prenom, email = :email, adresse = :adresse, tel = :tel
            WHERE id = :id
        ");
        return $stmt->execute([
            'id'      => $id,
            'nom'     => $nom,
            'prenom'  => $prenom,
            'email'   => $email,
            'adresse' => $adresse,
            'tel'     => $tel
        ]);
    }

    /**
     * Modifie de manière sécurisée le mot de passe d'un utilisateur
     */
    public static function updatePassword($id, $newPassword) {
        $db = Database::getConnection();
        $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
        $stmt = $db->prepare("UPDATE users SET password = :password WHERE id = :id");
        return $stmt->execute([
            'id'       => $id,
            'password' => $hashedPassword
        ]);
    }
}
