DROP TABLE IF EXISTS commentaire;
DROP TABLE IF EXISTS poste;
DROP TABLE IF EXISTS user;
DROP TABLE IF EXISTS projet;

-- Table projet
CREATE TABLE projet (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titre VARCHAR(50) NOT NULL,
  description VARCHAR(100),
  equipe VARCHAR(100),
  nbMembres INT NOT NULL DEFAULT 0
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
  UNIQUE KEY uq_user_login (nom, prenom),  -- identifiant de connexion : nom.prenom
  FOREIGN KEY (projet) REFERENCES projet(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table poste (H07-T1)
CREATE TABLE post (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titre VARCHAR(50) NOT NULL,   -- titre du poste
  description VARCHAR(100),
  dateDePublication DATETIME DEFAULT CURRENT_TIMESTAMP,
  user INT NOT NULL,
  projet INT NOT NULL,          -- projet auquel le post est rattaché
  FOREIGN KEY (user) REFERENCES user(id),
  FOREIGN KEY (projet) REFERENCES projet(id)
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

