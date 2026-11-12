DROP TABLE IF EXISTS ideaCard;
DROP TABLE IF EXISTS utilisateur;

-- Table utilisateur
CREATE TABLE utilisateur (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(50) NOT NULL,
  prenom VARCHAR(50) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  motDePasse VARCHAR(255) NOT NULL
  role VARCHAR(30) NOT NULL
);

-- Table ideaCard (H07-T1)
CREATE TABLE ideaCard (
  id INT AUTO_INCREMENT PRIMARY KEY,
  libelle VARCHAR(150) NOT NULL,   -- titre de l'idée
  description TEXT,
  dateDePublication DATETIME DEFAULT CURRENT_TIMESTAMP,
  user INT NOT NULL,
  FOREIGN KEY (user) REFERENCES utilisateur(id)
);

-- Données de test - utilisateur
INSERT INTO utilisateur (nom, prenom, email, motDePasse, role) VALUES
  ('Dupont', 'Jean', 'jean.dupont@mail.fr', 'motdepasse1', 'admin'),
  ('Martin', 'Sophie', 'sophie.martin@mail.fr', 'motdepasse2', 'membre');

-- Données de test - ideaCard<
INSERT INTO ideaCard (libelle, description, user) VALUES
  ('Idée 1', 'Description de la première idée.', 1),
  ('Idée 2', 'Description de la deuxième idée.', 2);