DROP TABLE IF EXISTS ideaCard;
DROP TABLE IF EXISTS user;
DROP TABLE IF EXISTS projet;
DROP TABLE IF EXISTS role;

-- Table role
CREATE TABLE role (
  id INT AUTO_INCREMENT PRIMARY KEY,
  libelle VARCHAR(50) NOT NULL UNIQUE
);

-- Table projet
CREATE TABLE projet (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  libelle VARCHAR(150),
  equipe VARCHAR(100),
  nbMembres INT DEFAULT 0
);

-- Table user
CREATE TABLE user (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(50) NOT NULL,
  prenom VARCHAR(50) NOT NULL,
  mdp VARCHAR(255) NOT NULL,
  role INT NOT NULL,
  projet INT NULL,
  FOREIGN KEY (role) REFERENCES role(id),
  FOREIGN KEY (projet) REFERENCES projet(id)
);

-- Table ideaCard (H07-T1)
CREATE TABLE ideaCard (
  id INT AUTO_INCREMENT PRIMARY KEY,
  libelle VARCHAR(150) NOT NULL,   -- titre de l'idée
  description TEXT,
  dateDePublication DATETIME DEFAULT CURRENT_TIMESTAMP,
  user INT NOT NULL,
  FOREIGN KEY (user) REFERENCES user(id)
);

-- Données de test - role
INSERT INTO role (libelle) VALUES
  ('Utilisateur'),
  ('Gérant'),
  ('Cyber'),
  ('Juridique'),
  ('Responsable Prod'),
  ('Responsable Test'),
  ('Responsable Technique');

-- Données de test - projet
INSERT INTO projet (nom, libelle, equipe, nbMembres) VALUES
  ('Projet A', 'Premier projet de test', 'Équipe Alpha', 2),
  ('Projet B', 'Deuxième projet de test', 'Équipe Beta', 1);

-- Données de test - user
INSERT INTO user (nom, prenom, mdp, role, projet) VALUES
  ('Dupont', 'Jean', 'motdepasse1', 2, 1),
  ('Martin', 'Sophie', 'motdepasse2', 1, 1),
  ('Durand', 'Paul', 'motdepasse3', 5, 2);

-- Données de test - ideaCard
INSERT INTO ideaCard (libelle, description, user) VALUES
  ('Idée 1', 'Description de la première idée.', 1),
  ('Idée 2', 'Description de la deuxième idée.', 2);
  