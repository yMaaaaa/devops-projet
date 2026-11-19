DROP TABLE IF EXISTS commentaire;
DROP TABLE IF EXISTS poste;
DROP TABLE IF EXISTS user;
DROP TABLE IF EXISTS projet;
DROP TABLE IF EXISTS equipe;
CREATE DATABASE IF NOT EXISTS ludik_serious CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ludik_serious;
-- Table projet
CREATE TABLE projet (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titre VARCHAR(50) NOT NULL,
  description VARCHAR(100),
  FOREIGN KEY (equipe) REFERENCES equipe(id) ON DELETE SET NULL
  nbMembres INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE equipe (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table user
CREATE TABLE user (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(30) NOT NULL,
  prenom VARCHAR(30) NOT NULL,
  mdp VARCHAR(12) NOT NULL,
  role ENUM(
    'Utilisateur',
    'Gérant',
    'Cybersécurité',
    'Consultant Juridique',
    'Responsable Produit',
    'Responsable Expérimentation',
    'Responsable Technique'
  ) NOT NULL DEFAULT 'Utilisateur',
  projet INT NULL,
  FOREIGN KEY (projet) REFERENCES projet(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table poste (H07-T1)
CREATE TABLE post (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titre VARCHAR(50) NOT NULL,   -- titre du poste
  description VARCHAR(100),
  dateDePublication DATETIME DEFAULT CURRENT_TIMESTAMP,
  user INT NOT NULL,
  FOREIGN KEY (user) REFERENCES user(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table commentaire
CREATE TABLE commentaire (
  id INT AUTO_INCREMENT PRIMARY KEY,
  contenu TEXT NOT NULL,
  dateDePublication DATETIME DEFAULT CURRENT_TIMESTAMP,
  user INT NOT NULL,
  post INT NOT NULL,
  FOREIGN KEY (user) REFERENCES user(id),
  FOREIGN KEY (post) REFERENCES post(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Données de test - projet
INSERT INTO projet (nom, titre, equipe, nbMembres) VALUES
  ('Projet A', 'Premier projet de test', 'Équipe Alpha', 2),
  ('Projet B', 'Deuxième projet de test', 'Équipe Beta', 1);

-- Données de test - user
INSERT INTO user (nom, prenom, mdp, role, projet) VALUES
  ('Dupont', 'Jean', 'motdepasse1', 'Gérant', 1),
  ('Martin', 'Sophie', 'motdepasse2', 'Utilisateur', 1),
  ('Durand', 'Paul', 'motdepasse3', 'Responsable Prod', 2);

-- Données de test - poste
INSERT INTO post (titre, description, user) VALUES
  ('Poste 1', 'Description du premier poste.', 1),
  ('Poste 2', 'Description du deuxième poste.', 2);

-- Données de test - commentaire
INSERT INTO commentaire (contenu, user, post) VALUES
  ('Super idée, à creuser !', 2, 1),
  ('Je suis d''accord, à voir avec l''équipe.', 3, 1),
  ('Intéressant, mais à préciser.', 1, 2);