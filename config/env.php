<?php
// config/env.php
// Paramètres propres à l'environnement (à adapter sur chaque machine).
// Chaque valeur peut être surchargée par une vraie variable d'environnement
// (pratique pour Docker / CI) : ex. DB_DRIVER=mysql php -S localhost:8000 -t public

// Moteur de base de données :
//  - 'sqlite' : fichier local créé automatiquement (valeur par défaut, aucun serveur requis)
//  - 'mysql'  : serveur MySQL/MariaDB (WampServer), après import de sql/database.sql
//  - 'memory' : base factice en mémoire (données perdues à chaque requête, pour démo)
$_ENV['DB_DRIVER'] = getenv('DB_DRIVER') ?: 'sqlite';

// SQLite
$_ENV['SQLITE_PATH'] = getenv('SQLITE_PATH') ?: __DIR__ . '/../storage/ludik_serious.sqlite';

// MySQL
$_ENV['SERVEUR_BD'] = getenv('SERVEUR_BD') ?: 'localhost';
$_ENV['NOM_BD'] = getenv('NOM_BD') ?: 'ludik_serious';
$_ENV['USER'] = getenv('DB_USER') ?: 'root';
$_ENV['MDP'] = getenv('DB_PASSWORD') ?: '';
$_ENV['CHARSET'] = 'utf8mb4';

// Fuseau horaire d'affichage des dates (les dates sont stockées en UTC)
$_ENV['TIMEZONE'] = 'Europe/Paris';
