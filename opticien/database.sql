-- Schema de base de données pour OptiShop 2026
CREATE DATABASE IF NOT EXISTS `optishop` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `optishop`;

DROP TABLE IF EXISTS `reviews`;
DROP TABLE IF EXISTS `cart`;
DROP TABLE IF EXISTS `order_items`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `promotions`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `users`;

-- 1. Table des Utilisateurs
CREATE TABLE `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nom` VARCHAR(100) NOT NULL,
    `prenom` VARCHAR(100) NOT NULL,
    `email` VARCHAR(150) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL, -- Bcrypt hash
    `role` ENUM('visiteur', 'client', 'admin') NOT NULL DEFAULT 'client',
    `adresse` TEXT NULL,
    `tel` VARCHAR(20) NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Table des Catégories
CREATE TABLE `categories` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nom` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(100) NOT NULL UNIQUE,
    `description` TEXT NULL,
    `image` VARCHAR(255) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Table des Produits
CREATE TABLE `products` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nom` VARCHAR(150) NOT NULL,
    `description` TEXT NULL,
    `prix` DECIMAL(10,3) NOT NULL, -- Dinars Tunisiens (TND) avec 3 décimales (millimes)
    `stock` INT NOT NULL DEFAULT 0,
    `categorie_id` INT NOT NULL,
    `marque` VARCHAR(100) NULL,
    `couleur` VARCHAR(50) NULL,
    `genre` ENUM('Homme', 'Femme', 'Enfant', 'Unisex') NULL,
    `matiere` VARCHAR(100) NULL,
    `forme` VARCHAR(100) NULL,
    `images` TEXT NULL, -- Stockage au format JSON ou chaîne sérialisée
    FOREIGN KEY (`categorie_id`) REFERENCES `categories`(`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Table des Commandes
CREATE TABLE `orders` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `total` DECIMAL(10,3) NOT NULL,
    `statut` ENUM('En cours', 'Payée', 'Expédiée', 'Livrée', 'Annulée') NOT NULL DEFAULT 'En cours',
    `mode_paiement` VARCHAR(50) NOT NULL, -- 'Konnect', 'Paymee', 'COD' (Paiement à la livraison)
    `adresse_livraison` TEXT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Table des Lignes de Commande
CREATE TABLE `order_items` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `order_id` INT NOT NULL,
    `product_id` INT NOT NULL,
    `quantite` INT NOT NULL DEFAULT 1,
    `prix_unitaire` DECIMAL(10,3) NOT NULL,
    FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Table du Panier
CREATE TABLE `cart` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `product_id` INT NOT NULL,
    `quantite` INT NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Table des Promotions
CREATE TABLE `promotions` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `code` VARCHAR(50) NOT NULL UNIQUE,
    `reduction_pct` INT NOT NULL CHECK (`reduction_pct` BETWEEN 1 AND 100),
    `date_debut` DATE NOT NULL,
    `date_expiration` DATE NOT NULL,
    `actif` TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Table des Avis / Revues
CREATE TABLE `reviews` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `product_id` INT NOT NULL,
    `note` INT NOT NULL CHECK (`note` BETWEEN 1 AND 5),
    `commentaire` TEXT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertion des catégories initiales
INSERT INTO `categories` (`id`, `nom`, `slug`, `description`, `image`) VALUES
(1, 'Lunettes de vue', 'lunettes-de-vue', 'Collection de lunettes de vue de grandes marques pour tous.', 'lunettes_de_vue.jpg'),
(2, 'Lunettes de soleil', 'lunettes-de-soleil', 'Protégez vos yeux du soleil avec élégance et distinction.', 'lunettes_de_soleil.jpg'),
(3, 'Lentilles', 'lentilles', 'Lentilles de contact de qualité ophtalmique (journalières/mensuelles).', 'lentilles.jpg'),
(4, 'Accessoires', 'accessoires', 'Étuis, spray antibuée, lingettes et cordons de lunettes.', 'accessoires.jpg');

-- Insertion d'un compte Administrateur par défaut
-- admin@optishop.tn | Mot de passe : admin123 (bcrypt hash ci-dessous)
INSERT INTO `users` (`nom`, `prenom`, `email`, `password`, `role`, `adresse`, `tel`) VALUES
('Opticien', 'Admin', 'admin@optishop.tn', '$2y$10$Uo7GjYw40q2q7hV9bZ23C.1A6k9F9gZqf9H7bH9/P0M0qgE5m2mDq', 'admin', 'Tunis, Tunisie', '+21620123456');

-- Insertion des produits par défaut (6 produits variés pour le catalogue)
INSERT INTO `products` (`nom`, `description`, `prix`, `stock`, `categorie_id`, `marque`, `couleur`, `genre`, `matiere`, `forme`, `images`) VALUES
('Ray-Ban Aviator Classic', 'La lunette de soleil la plus emblématique du monde, conçue à l\'origine pour les pilotes américains en 1937. Monture dorée classique avec verres minéraux G-15.', 295.000, 15, 2, 'Ray-Ban', 'Or', 'Unisex', 'Métal', 'Pilote', '["aviator_1.jpg", "aviator_2.jpg"]'),
('Oakley Holbrook Prizm', 'Un design classique et intemporel fusionné avec la technologie moderne d\'Oakley, inspiré des héros de l\'écran des années 40, 50 et 60.', 340.000, 8, 2, 'Oakley', 'Noir', 'Homme', 'Plastique', 'Carré', '["holbrook_1.jpg", "holbrook_2.jpg"]'),
('Carrera Vista Tech', 'Monture de lunettes de vue légère avec des branches flexibles en fibre de carbone, parfaite pour un usage quotidien intense.', 240.000, 12, 1, 'Carrera', 'Gris', 'Homme', 'Carbone', 'Rectangle', '["carrera_tech_1.jpg"]'),
('Prada Cinema Royale', 'Monture ultra-féminine à l\'élégance inégalée avec inserts en acétate écaille et branches en métal doré brillant.', 480.000, 0, 1, 'Prada', 'Écaille', 'Femme', 'Acétate', 'Oeil de chat', '["prada_cinema_1.jpg", "prada_cinema_2.jpg"]'),
('Acuvue Oasys HydraLuxe', 'Lentilles de contact jetables journalières dotées d\'une technologie de larme artificielle intégrée pour un confort tout au long de la journée.', 85.000, 50, 3, 'Acuvue', 'Transparent', 'Unisex', 'Hydrogel', 'Ronde', '["acuvue_oasys_1.jpg"]'),
('Spray Nettoyant OptiClean', 'Spray de nettoyage antistatique et antibuée de haute efficacité pour tous les types de verres de lunettes de vue et de soleil.', 15.500, 100, 4, 'OptiClean', 'Bleu', 'Unisex', 'Liquide', 'Autre', '["spray_clean_1.jpg"]');
