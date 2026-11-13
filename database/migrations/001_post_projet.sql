-- ------------------------------------------------------------------------------
-- Migration 001 : relie chaque post à un projet (post.projet -> projet.id)
-- À exécuter UNE fois sur une base créée avant cette modification.
-- (Une base créée avec le schema.sql actuel contient déjà la colonne.)
-- ------------------------------------------------------------------------------

USE ludik_serious;

ALTER TABLE post ADD COLUMN projet INT NULL AFTER user;

-- Posts existants : rattachés au projet de leur auteur, sinon au premier projet
UPDATE post p
  JOIN `user` u ON u.id = p.user
   SET p.projet = COALESCE(u.projet, (SELECT MIN(id) FROM projet));

ALTER TABLE post
  MODIFY projet INT NOT NULL,
  ADD CONSTRAINT fk_post_projet FOREIGN KEY (projet) REFERENCES projet(id);
