USE ludik_serious;

-- Données de test - projet
INSERT INTO projet (titre, description, equipe, nbMembres) VALUES
  ('Projet A', 'Premier projet de test', 'Équipe Alpha', 2),
  ('Projet B', 'Deuxième projet de test', 'Équipe Beta', 1);

-- Données de test - user
-- Identifiant = nom.prenom (ex : dupont.jean)
-- Mots de passe : motdepasse1 / motdepasse2 / motdepasse3 (stockés hachés)
INSERT INTO user (nom, prenom, email, mdp, role, projet) VALUES
  ('Dupont', 'Jean',   'jean.dupont@ludik-serious.test',   '$2y$12$gUQNbx7UhSc2khJpvH/G9Ow36aRPEdMSvF6fknu4gx3Cd9PzlLejS', 'Gérant', 1),
  ('Martin', 'Sophie', 'sophie.martin@ludik-serious.test', '$2y$12$L2NOj1V0JCg1CXHUTAod7.bZJlyJlb82H5g.i5rmNEIywr5PEwnF.', 'Utilisateur', 1),
  ('Durand', 'Paul',   'paul.durand@ludik-serious.test',   '$2y$12$XylUuSYw3WR3Uj7MKEyM8OXUpPrWTfeiLWfcrYFUaRwkZw37f2yh6', 'Responsable Produit', 2);

-- Données de test - poste
INSERT INTO post (titre, description, user, projet) VALUES
  ('Poste 1', 'Description du premier poste.', 1, 1),
  ('Poste 2', 'Description du deuxième poste.', 2, 2);

-- Données de test - commentaire
INSERT INTO commentaire (contenu, user, post) VALUES
  ('Super idée, à creuser !', 2, 1),
  ('Je suis d''accord, à voir avec l''équipe.', 3, 1),
  ('Intéressant, mais à préciser.', 1, 2);
