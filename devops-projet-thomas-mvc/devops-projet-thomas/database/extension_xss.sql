-- ============================================================
--  TP Failles XSS - BTS SIO SLAM
--  Extension de la base "bibliotheque" (suite du TP SQL)
--  À exécuter dans phpMyAdmin (onglet SQL) après init.sql
-- ============================================================

USE bibliotheque;

-- Table des commentaires (vecteur XSS stocké)
CREATE TABLE IF NOT EXISTS commentaires (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  livre_id   INT NOT NULL,
  auteur     VARCHAR(50) NOT NULL,
  contenu    TEXT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Table des profils utilisateurs (vecteur XSS stocké dans le profil)
CREATE TABLE IF NOT EXISTS profils (
  user_id    INT PRIMARY KEY,
  bio        TEXT,
  website    VARCHAR(200)
);

-- Données de test - commentaires
INSERT INTO commentaires (livre_id, auteur, contenu) VALUES
  (1, 'alice', 'Excellent livre, très formateur !'),
  (1, 'bob',   'Un classique indispensable.');

-- Données de test - profils
INSERT INTO profils (user_id, bio, website) VALUES
  (1, 'Administrateur de la bibliothèque', 'http://exemple.com'),
  (2, 'Lectrice passionnée', 'http://alice-blog.fr');

-- Vérification
SELECT 'Extension XSS installée avec succès !' AS message;
SELECT CONCAT(COUNT(*), ' commentaire(s)') AS commentaires FROM commentaires;
SELECT CONCAT(COUNT(*), ' profil(s)')      AS profils      FROM profils;
