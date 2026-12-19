<?php
require __DIR__ . '/config.php';
header('Content-Type: text/plain; charset=utf-8');

try {
    $pdo = new PDO('mysql:host=' . DB_HOST, DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $pdo->exec('CREATE DATABASE IF NOT EXISTS `' . DB_NAME . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    $pdo->exec('USE `' . DB_NAME . '`');
    $pdo->exec("CREATE TABLE IF NOT EXISTS commandes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        ref VARCHAR(20) NOT NULL,
        nom VARCHAR(100) NOT NULL,
        telephone VARCHAR(30) NOT NULL,
        adresse VARCHAR(255) NULL,
        items TEXT NOT NULL,
        total INT NOT NULL,
        statut ENUM('nouvelle','preparee','livree','annulee') NOT NULL DEFAULT 'nouvelle',
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_statut (statut),
        INDEX idx_created (created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $pdo->exec("CREATE TABLE IF NOT EXISTS reservations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        ref VARCHAR(20) NOT NULL,
        nom VARCHAR(100) NOT NULL,
        telephone VARCHAR(30) NOT NULL,
        date_res DATE NOT NULL,
        heure VARCHAR(5) NOT NULL,
        personnes INT NOT NULL DEFAULT 2,
        note TEXT NULL,
        statut ENUM('en_attente','confirmee','annulee') NOT NULL DEFAULT 'en_attente',
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_statut (statut),
        INDEX idx_date (date_res)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    echo "OK — base '" . DB_NAME . "' et tables 'commandes' + 'reservations' prêtes.\nVous pouvez supprimer ce fichier install.php.";
} catch (PDOException $e) {
    http_response_code(500);
    echo "ERREUR : " . $e->getMessage();
}
