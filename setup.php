<?php
/*
 * =====================================================
 * SETUP.PHP — Installation de la base de données
 * -----------------------------------------------------
 * Ouvrez ce fichier une seule fois dans votre navigateur :
 * http://localhost/elitetech/setup.php
 *
 * Cela crée les tables et ajoute un compte admin.
 * Supprimez ou renommez ce fichier après l'installation !
 * =====================================================
 */

session_start();

$hote  = 'localhost';
$user  = 'root';
$passe = '';
$base  = 'electronic_store';

$etapes = [];

try {
    $pdo = new PDO("mysql:host=$hote;dbname=$base;charset=utf8mb4", $user, $passe);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Utiliser la base existante
    $etapes[] = ['ok', "Base de données '$base' utilisée."];

    // Table users
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id           INT AUTO_INCREMENT PRIMARY KEY,
            username     VARCHAR(100) NOT NULL UNIQUE,
            password     VARCHAR(255) NOT NULL,
            role         ENUM('client','admin') DEFAULT 'client',
            created_at   DATETIME DEFAULT CURRENT_TIMESTAMP
        )
    ");
    $etapes[] = ['ok', "Table 'users' créée."];

    // Table categories
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS categories (
            id  INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL
        )
    ");
    $etapes[] = ['ok', "Table 'categories' créée."];

    // Table accessories
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS accessories (
            id           INT AUTO_INCREMENT PRIMARY KEY,
            name         VARCHAR(255) NOT NULL,
            brand        VARCHAR(100),
            category_id  INT,
            price        DECIMAL(10,2) NOT NULL,
            stock_quantity INT DEFAULT 0,
            shelf_location VARCHAR(100),
            version      VARCHAR(100),
            capacity     VARCHAR(100),
            date_added   DATETIME DEFAULT CURRENT_TIMESTAMP,
            image_url    TEXT,
            FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
        )
    ");
    $etapes[] = ['ok', "Table 'accessories' créée."];

    // Table devices
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS devices (
            id           INT AUTO_INCREMENT PRIMARY KEY,
            name         VARCHAR(255) NOT NULL,
            brand        VARCHAR(100),
            model_number VARCHAR(100),
            release_year INT,
            image_url    TEXT
        )
    ");
    $etapes[] = ['ok', "Table 'devices' créée."];

    // Table device_accessory (relation many-to-many)
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS device_accessory (
            device_id INT NOT NULL,
            accessory_id INT NOT NULL,
            PRIMARY KEY (device_id, accessory_id),
            FOREIGN KEY (device_id) REFERENCES devices(id) ON DELETE CASCADE,
            FOREIGN KEY (accessory_id) REFERENCES accessories(id) ON DELETE CASCADE
        )
    ");
    $etapes[] = ['ok', "Table 'device_accessory' créée."];

    /* ─── Compte admin ─── */
    $admin_username = 'admin';
    $admin_password = 'admin123';  // ← CHANGEZ CE MOT DE PASSE !

    $exists = $pdo->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
    $exists->execute([$admin_username]);

    if (!$exists->fetch()) {
        $hash = password_hash($admin_password, PASSWORD_DEFAULT);
        $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?,?,'admin')")
            ->execute([$admin_username, $hash]);
        $etapes[] = ['ok', "Compte admin créé : <strong>$admin_username</strong> / <strong>$admin_password</strong>"];
    } else {
        $etapes[] = ['info', "Compte admin existant, non modifié."];
    }

    /* ─── Catégories de demo ─── */
    $nb_cat = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
    if ($nb_cat == 0) {
        $cats = ['Coques & Protection', 'Chargeurs & Câbles', 'Écouteurs & Audio', 'Montres & Wearables', 'Stockage', 'Accessoires Photo', 'Autres'];
        $stmtCat = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
        foreach ($cats as $c) $stmtCat->execute([$c]);
        $etapes[] = ['ok', count($cats) . " catégories de démonstration ajoutées."];
    }

    /* ─── Accessoires de demo ─── */
    $nb_prod = $pdo->query("SELECT COUNT(*) FROM accessories")->fetchColumn();
    if ($nb_prod == 0) {
        $cat1 = $pdo->query("SELECT id FROM categories WHERE name LIKE 'Coques%' LIMIT 1")->fetchColumn();
        $cat2 = $pdo->query("SELECT id FROM categories WHERE name LIKE 'Chargeurs%' LIMIT 1")->fetchColumn();
        $cat3 = $pdo->query("SELECT id FROM categories WHERE name LIKE 'Écouteurs%' LIMIT 1")->fetchColumn();

        $accessories_demo = [
            ['iPhone 15 Pro Max Case', 'Apple', $cat1, 15000, 12, 'A1', '', '', 'https://images.unsplash.com/photo-1601972599720-36938d4ecd31?w=600&q=80'],
            ['Chargeur Rapide 65W USB-C', 'Baseus', $cat2, 18000, 8, 'B3', '', '', 'https://images.unsplash.com/photo-1609091839311-d5365f9ff1c5?w=600&q=80'],
            ['AirPods Pro 2ème Génération', 'Apple', $cat3, 180000, 3, 'C1', '', '', 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=600&q=80'],
            ['Samsung Galaxy S24 Case', 'Samsung', $cat1, 12000, 20, 'A2', '', '', 'https://images.unsplash.com/photo-1610945264803-c22b62d2a7b3?w=600&q=80'],
            ['Câble USB-C 2m Tressé', 'Anker', $cat2, 8500, 0, 'B1', '', '', 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=600&q=80'],
        ];

        $stmtP = $pdo->prepare("INSERT INTO accessories (name, brand, category_id, price, stock_quantity, shelf_location, version, capacity, image_url) VALUES (?,?,?,?,?,?,?,?,?)");
        foreach ($accessories_demo as $p) $stmtP->execute($p);
        $etapes[] = ['ok', count($accessories_demo) . " accessoires de démonstration ajoutés."];
    }

    /* ─── Devices de demo ─── */
    $nb_devices = $pdo->query("SELECT COUNT(*) FROM devices")->fetchColumn();
    if ($nb_devices == 0) {
        $devices_demo = [
            ['iPhone 15 Pro Max', 'Apple', 'A3088', 2023, 'https://images.unsplash.com/photo-1592286927505-1def25115558?w=600&q=80'],
            ['Samsung Galaxy S24 Ultra', 'Samsung', 'S921', 2024, 'https://images.unsplash.com/photo-1610945264803-c22b62d2a7b3?w=600&q=80'],
            ['MacBook Pro 14"', 'Apple', 'MKGR3LL/A', 2023, 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=600&q=80'],
        ];

        $stmtD = $pdo->prepare("INSERT INTO devices (name, brand, model_number, release_year, image_url) VALUES (?,?,?,?,?)");
        foreach ($devices_demo as $d) $stmtD->execute($d);
        $etapes[] = ['ok', count($devices_demo) . " appareils de démonstration ajoutés."];

        // Créer quelques relations device_accessory de démo
        $iphone_id = $pdo->query("SELECT id FROM devices WHERE name LIKE 'iPhone%' LIMIT 1")->fetchColumn();
        $case_id = $pdo->query("SELECT id FROM accessories WHERE name LIKE '%Case%' LIMIT 1")->fetchColumn();
        $charger_id = $pdo->query("SELECT id FROM accessories WHERE name LIKE 'Chargeur%' LIMIT 1")->fetchColumn();
        
        if ($iphone_id && $case_id) {
            $pdo->prepare("INSERT IGNORE INTO device_accessory (device_id, accessory_id) VALUES (?, ?)")->execute([$iphone_id, $case_id]);
        }
        if ($iphone_id && $charger_id) {
            $pdo->prepare("INSERT IGNORE INTO device_accessory (device_id, accessory_id) VALUES (?, ?)")->execute([$iphone_id, $charger_id]);
        }
        $etapes[] = ['ok', "Relations device-accessory créées."];
    }

    $succes = true;

} catch (PDOException $e) {
    $etapes[] = ['err', "ERREUR : " . htmlspecialchars($e->getMessage())];
    $succes = false;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Installation — EliteTech</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div style="max-width:640px;margin:60px auto;padding:0 20px;">

    <h1 style="font-size:30px;border-left:4px solid var(--or);padding-left:14px;margin-bottom:8px;">
        Installation — EliteTech
    </h1>
    <p style="font-family:Arial;font-size:14px;color:var(--gris3);margin-bottom:32px;padding-left:18px;">
        Configuration de la base de données
    </p>

    <?php foreach ($etapes as [$type, $texte]): ?>
        <div class="alerte alerte-<?= $type === 'ok' ? 'ok' : ($type === 'err' ? 'err' : 'info') ?>"
             style="margin-bottom:10px;">
            <i class="fa fa-<?= $type === 'ok' ? 'check' : ($type === 'err' ? 'times' : 'info') ?>-circle"></i>
            <?= $texte ?>
        </div>
    <?php endforeach; ?>

    <?php if ($succes ?? false): ?>
        <div style="margin-top:32px;background:var(--blanc);border:2px solid var(--or);padding:28px;">
            <h2 style="font-size:20px;margin-bottom:16px;">Installation réussie !</h2>

            <table style="font-family:Arial;font-size:14px;width:100%;border-collapse:collapse;">
                <tr>
                    <td style="padding:8px 0;color:var(--gris3);border-bottom:1px solid var(--gris2);">URL du site</td>
                    <td style="padding:8px 0;font-weight:bold;border-bottom:1px solid var(--gris2);">
                        <a href="login.php" style="color:var(--or);">http://localhost/elitetech/login.php</a>
                    </td>
                </tr>
                <tr>
                    <td style="padding:8px 0;color:var(--gris3);border-bottom:1px solid var(--gris2);">Identifiant admin</td>
                    <td style="padding:8px 0;font-weight:bold;border-bottom:1px solid var(--gris2);">admin</td>
                </tr>
                <tr>
                    <td style="padding:8px 0;color:var(--gris3);">Mot de passe admin</td>
                    <td style="padding:8px 0;font-weight:bold;color:var(--rouge);">admin123 ← CHANGEZ-LE !</td>
                </tr>
            </table>

            <div style="margin-top:24px;display:flex;gap:12px;flex-wrap:wrap;">
                <a href="login.php" class="btn btn-or">
                    <i class="fa fa-sign-in-alt"></i> Aller sur le site
                </a>
                <a href="admin.php" class="btn btn-noir">
                    <i class="fa fa-cog"></i> Espace admin
                </a>
            </div>

            <div style="margin-top:24px;padding:16px;background:#fce4e4;border:1px solid var(--rouge);font-family:Arial;font-size:13px;">
                <i class="fa fa-exclamation-triangle" style="color:var(--rouge);"></i>
                <strong>Important :</strong> Supprimez ou renommez le fichier <strong>setup.php</strong> après l'installation pour la sécurité.
            </div>
        </div>
    <?php endif; ?>

</div>
</body>
</html>
