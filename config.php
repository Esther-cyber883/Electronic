<?php
session_start();

/* =====================================================
   CONFIG — EliteTech
   Modifiez les valeurs ci-dessous selon votre serveur
   ===================================================== */

$hote    = 'localhost';
$user    = 'root';
$passe   = '';          // Laissez vide pour WAMP/XAMPP
$base    = 'electronic_store';

/* =====================================================
   CONNEXION PDO
   ===================================================== */
try {
    $pdo = new PDO("mysql:host=$hote;dbname=$base;charset=utf8mb4", $user, $passe);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Créer les tables essentielles si elles manquent dans la base existante
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS categories (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL
        )
    ");
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS accessories (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            brand VARCHAR(100),
            category_id INT,
            price DECIMAL(10,2) NOT NULL,
            stock_quantity INT DEFAULT 0,
            shelf_location VARCHAR(100),
            version VARCHAR(100),
            capacity VARCHAR(100),
            description TEXT,
            date_added DATETIME DEFAULT CURRENT_TIMESTAMP,
            image_url TEXT,
            FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
        )
    ");
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS devices (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            brand VARCHAR(100),
            model_number VARCHAR(100),
            release_year INT,
            image_url TEXT
        )
    ");
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS device_accessory (
            device_id INT NOT NULL,
            accessory_id INT NOT NULL,
            PRIMARY KEY (device_id, accessory_id),
            FOREIGN KEY (device_id) REFERENCES devices(id) ON DELETE CASCADE,
            FOREIGN KEY (accessory_id) REFERENCES accessories(id) ON DELETE CASCADE
        )
    ");
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(100) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            role ENUM('client','admin') DEFAULT 'client',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )
    ");
} catch (PDOException $e) {
    die("
    <div style='font-family:Arial;padding:40px;background:#111;color:#C9A84C;'>
        <h2>Erreur de connexion MySQL</h2>
        <p style='color:#fff'>" . htmlspecialchars($e->getMessage()) . "</p>
        <p style='color:#999'>Verifiez que MySQL est demarré et que config.php est correct.</p>
    </div>");
}

/* =====================================================
   PROTECTION : Toutes les pages necessitent une connexion
   sauf login.php, inscription.php et setup.php
   ===================================================== */
$page_actuelle = basename($_SERVER['PHP_SELF']);
$pages_publiques = ['login.php', 'inscription.php', 'accueil.php', 'a-propos.php', 'setup.php'];

if (!in_array($page_actuelle, $pages_publiques) && !isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
