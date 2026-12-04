-- ------------------------------------------------------------------------------
-- Jeu de données de départ (à exécuter après Database.sql)
-- Les mots de passe sont stockés en hash bcrypt (password_hash), jamais en clair.
-- ------------------------------------------------------------------------------

USE ludik_serious;
SET NAMES utf8mb4;

-- Compte administrateur
--   Identifiant : Admin.Ludik
--   Mot de passe : Admin2026!
INSERT INTO `user` (nom, prenom, email, mdp, role)
VALUES ('Admin', 'Ludik', 'admin@ludik-serious.fr',
        '$2y$10$jnx78LtupjjbIy/t5erfye1k9OuNO5ppE6l/hwW2MHfHJ70HuERN6',
        'Administrateur');

-- Compte utilisateur
--   Identifiant : Dupont.Jean
--   Mot de passe : User2026!
INSERT INTO `user` (nom, prenom, email, mdp, role)
VALUES ('Dupont', 'Jean', 'jean.dupont@ludik-serious.fr',
        '$2y$10$ACIoM.bCc89uGSdTHx.re.Sktv8kFh6oi6l2nWD5TbvvYQlKMT02q',
        'Utilisateur');

-- insertion du projet "sans projet" pour les post sans projet
INSERT INTO projet (titre) VALUES ('Sans projet');
