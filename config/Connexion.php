<?php
$env = parse_ini_file(__DIR__ . '/../.env');

$server  = $env['SRVNAME'] ?? 'localhost';
$dbname  = $env['DBNAME'] ?? '';
$user    = $env['USR'] ?? 'root';
$password = $env['PWD'] ?? '';
$charset = $env['CHARSET'] ?? 'utf8mb4';

try {
    $dsn = "mysql:host=$server;dbname=$dbname;charset=$charset";
    $pdo = new PDO($dsn, $user, $password);
    
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch (PDOException $e) {
    echo "Erreur de connexion : " . $e->getMessage();
    exit;
}